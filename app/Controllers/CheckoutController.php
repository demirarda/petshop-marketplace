<?php

namespace App\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Address;

class CheckoutController extends Controller
{
    public function index()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $cart = $_SESSION['cart'] ?? [];
        
        if (empty($cart)) {
            $this->flash('error', 'Sepetiniz boş.');
            $this->redirect('/cart');
            return;
        }

        $cartItems = [];
        $total = 0;
        $shippingAmount = 0;

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if ($product && $product->isActive() && $product->isInStock()) {
                $itemTotal = $product->price * $item['quantity'];
                $total += $itemTotal;
                
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'total' => $itemTotal
                ];
            }
        }

        if (empty($cartItems)) {
            $this->flash('error', 'Sepetinizde geçerli ürün bulunmuyor.');
            $this->redirect('/cart');
            return;
        }

        $addresses = Address::where('user_id', '=', $this->user->id);
        $defaultAddress = Address::getDefaultForUser($this->user->id);

        $data = [
            'cart_items' => $cartItems,
            'total' => $total,
            'shipping_amount' => $shippingAmount,
            'grand_total' => $total + $shippingAmount,
            'addresses' => $addresses,
            'default_address' => $defaultAddress
        ];

        $this->render('checkout.index', $data);
    }

    public function process()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $data = $_POST;
        $rules = [
            'payment_method' => 'required|in:eft,cod,card',
            'shipping_address_id' => 'required|integer',
            'notes' => 'max:500'
        ];

        if (!$this->validate($data, $rules)) {
            $this->back();
            return;
        }

        $cart = $_SESSION['cart'] ?? [];
        
        if (empty($cart)) {
            $this->flash('error', 'Sepetiniz boş.');
            $this->redirect('/cart');
            return;
        }

        // Validate shipping address
        $shippingAddress = Address::find($data['shipping_address_id']);
        if (!$shippingAddress || $shippingAddress->user_id != $this->user->id) {
            $this->flash('error', 'Geçersiz teslimat adresi.');
            $this->back();
            return;
        }

        // Validate cart items and calculate totals
        $cartItems = [];
        $total = 0;
        $shippingAmount = 0;

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if (!$product || !$product->isActive() || !$product->isInStock()) {
                $this->flash('error', 'Sepetinizde geçersiz ürün bulundu.');
                $this->redirect('/cart');
                return;
            }

            if ($item['quantity'] > $product->stock) {
                $this->flash('error', 'Yeterli stok yok: ' . $product->title);
                $this->redirect('/cart');
                return;
            }

            $itemTotal = $product->price * $item['quantity'];
            $total += $itemTotal;
            
            $cartItems[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'total' => $itemTotal
            ];
        }

        $grandTotal = $total + $shippingAmount;

        // Create order
        $order = new Order([
            'user_id' => $this->user->id,
            'order_number' => Order::generateOrderNumber(),
            'status' => 'pending',
            'payment_method' => $data['payment_method'],
            'payment_status' => 'pending',
            'total_amount' => $grandTotal,
            'shipping_amount' => $shippingAmount,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'shipping_address_id' => $shippingAddress->id,
            'billing_address_id' => $shippingAddress->id, // Same as shipping for now
            'notes' => $data['notes'] ?? null
        ]);

        if (!$order->save()) {
            $this->flash('error', 'Sipariş oluşturma işlemi sırasında bir hata oluştu.');
            $this->back();
            return;
        }

        // Create order items and reduce stock
        foreach ($cartItems as $item) {
            $orderItem = OrderItem::createFromCartItem([
                'product_id' => $item['product']->id,
                'quantity' => $item['quantity']
            ], $order->id);

            if (!$orderItem) {
                $this->flash('error', 'Sipariş kalemleri oluşturulurken hata oluştu.');
                $this->back();
                return;
            }

            // Reduce stock
            $item['product']->reduceStock($item['quantity']);
        }

        // Create payment record
        $payment = new Payment([
            'order_id' => $order->id,
            'provider' => $data['payment_method'] === 'card' ? 'iyzico' : 'manual',
            'status' => 'pending',
            'amount' => $grandTotal,
            'commission_total' => $order->getTotalCommission(),
            'net_total' => $order->getNetTotal(),
            'currency' => 'TRY',
            'payment_method' => $data['payment_method']
        ]);

        $payment->save();

        // Clear cart
        $_SESSION['cart'] = [];
        
        // Send order confirmation email
        try {
            \Core\Mailer::sendOrderConfirmation($order, $this->user);
        } catch (\Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
        }

        // Redirect based on payment method
        if ($data['payment_method'] === 'card') {
            // TODO: Redirect to payment gateway
            $this->redirect('/checkout/success/' . $order->id);
        } else {
            // For EFT and COD, mark as paid for now
            $order->markAsPaid();
            $payment->markAsCompleted();
            
            $this->redirect('/checkout/success/' . $order->id);
        }
    }

    public function success($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $order = Order::find($id);
        
        if (!$order || $order->user_id != $this->user->id) {
            $this->render('errors.404');
            return;
        }

        $this->render('checkout.success', ['order' => $order]);
    }
}
