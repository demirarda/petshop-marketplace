<?php

namespace App\Controllers;

use Core\PaymentGateway;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Refund;

class PaymentController extends Controller
{
    public function process($orderId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $order = Order::find($orderId);
        
        if (!$order || $order->user_id != $this->user->id) {
            $this->render('errors.404');
            return;
        }

        if ($order->payment_status === 'paid') {
            $this->flash('info', 'Bu sipariş zaten ödenmiş.');
            $this->redirect('/orders/' . $order->id);
            return;
        }

        $data = $_POST;
        $rules = [
            'payment_method' => 'required|in:card,eft,cod'
        ];

        if (!$this->validate($data, $rules)) {
            $this->back();
            return;
        }

        $paymentMethod = $data['payment_method'];

        if ($paymentMethod === 'card') {
            return $this->processCardPayment($order);
        } elseif ($paymentMethod === 'eft') {
            return $this->processEftPayment($order);
        } else {
            // COD - Kapıda Ödeme
            $order->payment_method = 'cod';
            $order->payment_status = 'pending';
            $order->status = 'pending';
            $order->save();

            $this->flash('success', 'Siparişiniz onaylandı. Kapıda ödeme ile teslim alacaksınız.');
            $this->redirect('/orders/' . $order->id);
        }
    }

    private function processCardPayment($order)
    {
        $gateway = new PaymentGateway();
        $result = $gateway->createPayment($order);

        if ($result['success']) {
            // Create payment record
            $payment = new Payment([
                'order_id' => $order->id,
                'provider' => 'iyzico',
                'provider_transaction_id' => $result['payment_id'] ?? null,
                'status' => 'pending',
                'amount' => $order->total_amount,
                'commission_total' => $order->getTotalCommission(),
                'net_total' => $order->getNetTotal(),
                'currency' => 'TRY',
                'payment_method' => 'card'
            ]);
            $payment->save();

            // Update order
            $order->payment_method = 'card';
            $order->save();

            // Return checkout form for Iyzico
            if (isset($result['checkout_form_content'])) {
                echo $result['checkout_form_content'];
                return;
            }

            // Redirect to PayTR
            if (isset($result['token'])) {
                $this->redirect('https://www.paytr.com/odeme/guvenli/' . $result['token']);
                return;
            }
        }

        $this->flash('error', 'Ödeme işlemi başlatılamadı: ' . ($result['error'] ?? 'Bilinmeyen hata'));
        $this->redirect('/checkout');
    }

    private function processEftPayment($order)
    {
        // EFT payment processing
        $payment = new Payment([
            'order_id' => $order->id,
            'provider' => 'manual',
            'status' => 'pending',
            'amount' => $order->total_amount,
            'commission_total' => $order->getTotalCommission(),
            'net_total' => $order->getNetTotal(),
            'currency' => 'TRY',
            'payment_method' => 'eft'
        ]);
        $payment->save();

        $order->payment_method = 'eft';
        $order->status = 'pending';
        $order->save();

        $this->flash('success', 'EFT ödeme talimatları e-posta adresinize gönderildi. Ödeme yapıldıktan sonra siparişiniz onaylanacaktır.');
        $this->redirect('/orders/' . $order->id);
    }

    public function callback()
    {
        $token = $_GET['token'] ?? null;
        $status = $_GET['status'] ?? null;

        if (!$token) {
            $this->flash('error', 'Geçersiz ödeme token\'ı.');
            $this->redirect('/');
            return;
        }

        $gateway = new PaymentGateway();
        $result = $gateway->verifyPayment($token);

        if ($result['success']) {
            // Find payment by token or order number
            $payment = Payment::first('provider_transaction_id', '=', $result['payment_id'] ?? null);
            
            if (!$payment) {
                // Try to find by order number
                $orderNumber = $result['conversation_id'] ?? null;
                if ($orderNumber) {
                    $order = Order::first('order_number', '=', $orderNumber);
                    if ($order) {
                        $payment = Payment::first('order_id', '=', $order->id);
                    }
                }
            }

            if ($payment) {
                $payment->status = 'completed';
                $payment->provider_transaction_id = $result['payment_id'] ?? $payment->provider_transaction_id;
                $payment->gateway_response = json_encode($result);
                $payment->processed_at = date('Y-m-d H:i:s');
                $payment->save();

                // Update order
                $order = $payment->order();
                $order->payment_status = 'paid';
                $order->status = 'paid';
                $order->markAsPaid();

                // Update vendor balances
                $this->updateVendorBalances($order);

                $this->flash('success', 'Ödemeniz başarıyla alındı. Siparişiniz hazırlanmaya başlandı.');
                $this->redirect('/orders/' . $order->id);
            } else {
                $this->flash('error', 'Ödeme kaydı bulunamadı.');
                $this->redirect('/');
            }
        } else {
            $this->flash('error', 'Ödeme doğrulaması başarısız: ' . ($result['error'] ?? 'Bilinmeyen hata'));
            $this->redirect('/checkout');
        }
    }

    public function success()
    {
        $this->flash('success', 'Ödemeniz başarıyla tamamlandı!');
        $this->redirect('/orders');
    }

    public function fail()
    {
        $this->flash('error', 'Ödeme işlemi başarısız oldu. Lütfen tekrar deneyin.');
        $this->redirect('/checkout');
    }

    private function updateVendorBalances($order)
    {
        foreach ($order->items() as $item) {
            $vendor = $item->vendor();
            if ($vendor) {
                $vendor->addBalance($item->net_to_vendor);
            }
        }
    }

    public function refund($orderId)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $order = Order::find($orderId);
        
        if (!$order || $order->user_id != $this->user->id) {
            $this->render('errors.404');
            return;
        }

        if (!$order->canBeRefunded()) {
            $this->flash('error', 'Bu sipariş iade edilemez.');
            $this->redirect('/orders/' . $order->id);
            return;
        }

        $data = $_POST;
        $rules = [
            'amount' => 'required|numeric|min:0.01|max:' . $order->total_amount,
            'reason' => 'required|min:10|max:500'
        ];

        if (!$this->validate($data, $rules)) {
            $this->back();
            return;
        }

        $payment = $order->payment();
        if (!$payment || $payment->provider === 'manual') {
            // Manual refund for EFT/COD
            $refund = new Refund([
                'order_id' => $order->id,
                'amount' => $data['amount'],
                'reason' => $data['reason'],
                'status' => 'requested',
                'requested_by' => $this->user->id
            ]);
            $refund->save();

            $this->flash('success', 'İade talebiniz alındı. En kısa sürede işleme alınacaktır.');
        } else {
            // Gateway refund
            $gateway = new PaymentGateway();
            $result = $gateway->refundPayment($payment->provider_transaction_id, $data['amount'], $data['reason']);

            if ($result['success']) {
                $refund = new Refund([
                    'order_id' => $order->id,
                    'amount' => $data['amount'],
                    'reason' => $data['reason'],
                    'status' => 'completed',
                    'provider_ref' => $result['refund_id'] ?? null,
                    'requested_by' => $this->user->id,
                    'processed_at' => date('Y-m-d H:i:s')
                ]);
                $refund->save();

                // Update vendor balance
                foreach ($order->items() as $item) {
                    $vendor = $item->vendor();
                    if ($vendor) {
                        $refundAmount = ($data['amount'] / $order->total_amount) * $item->net_to_vendor;
                        $vendor->subtractBalance($refundAmount);
                    }
                }

                $this->flash('success', 'İade işlemi başarıyla tamamlandı.');
            } else {
                $this->flash('error', 'İade işlemi başarısız: ' . ($result['error'] ?? 'Bilinmeyen hata'));
            }
        }

        $this->redirect('/orders/' . $order->id);
    }
}
