<?php

namespace App\Controllers;

use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();
        $total = $this->getCartTotal($cart);


        $data = [
            'cart' => $cart,
            'total' => $total
        ];

        $this->render('cart.index', $data);
    }

    public function add()
    {

        // Get JSON or POST data
        $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $rules = [
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ];

        if (!$this->validateCartData($data, $rules)) {
            $this->json(['success' => false, 'message' => 'Geçersiz veri.'], 400);
            return;
        }

        $product = Product::find($data['product_id']);
        if (!$product || !$product->isActive()) {
            $this->json(['success' => false, 'message' => 'Ürün bulunamadı.'], 404);
            return;
        }

        $cart = $this->getCart();
        $currentQuantity = 0;
        $productExists = false;

        // Check if product already exists in cart and get current quantity
        foreach ($cart as $item) {
            if ($item['product_id'] == $data['product_id']) {
                $currentQuantity = $item['quantity'];
                $productExists = true;
                break;
            }
        }

        // Check stock availability (current cart quantity + new quantity)
        $totalQuantity = $currentQuantity + $data['quantity'];
        if ($product->stock < $totalQuantity) {
            $this->json(['success' => false, 'message' => 'Yetersiz stok. Mevcut stok: ' . $product->stock . ', Sepette: ' . $currentQuantity], 400);
            return;
        }

        // Update existing item or add new item
        if ($productExists) {
            // Update existing item
            foreach ($cart as &$item) {
                if ($item['product_id'] == $data['product_id']) {
                    $item['quantity'] += $data['quantity'];
                    break;
                }
            }
        } else {
            // Add new item
            $cart[] = [
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity']
            ];
        }

        $this->saveCart($cart);
        
        $this->json([
            'success' => true,
            'message' => 'Ürün sepete eklendi.',
            'cart_count' => $this->getCartItemCount()
        ]);
    }

    public function update()
    {

        // Get JSON or POST data
        $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $rules = [
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0'
        ];

        if (!$this->validateCartData($data, $rules)) {
            $this->json(['success' => false, 'message' => 'Geçersiz veri.'], 400);
            return;
        }

        $cart = $this->getCart();

        if ($data['quantity'] == 0) {
            // Remove item
            $cart = array_filter($cart, function($item) use ($data) {
                return $item['product_id'] != $data['product_id'];
            });
        } else {
            // Update quantity
            foreach ($cart as &$item) {
                if ($item['product_id'] == $data['product_id']) {
                    $item['quantity'] = $data['quantity'];
                    break;
                }
            }
        }

        $this->saveCart($cart);

        $this->json([
            'success' => true,
            'message' => 'Sepet güncellendi.',
            'cart_count' => $this->getCartItemCount()
        ]);
    }

    public function remove($productId)
    {

        $cart = $this->getCart();
        $cart = array_filter($cart, function($item) use ($productId) {
            return $item['product_id'] != $productId;
        });

        $this->saveCart($cart);

        $this->json([
            'success' => true,
            'message' => 'Ürün sepetten çıkarıldı.',
            'cart_count' => $this->getCartItemCount()
        ]);
    }

    public function clear()
    {

        $this->saveCart([]);

        $this->json([
            'success' => true,
            'message' => 'Sepet temizlendi.',
            'cart_count' => 0
        ]);
    }

    public function count()
    {
        $count = $this->getCartItemCount();
        
        $this->json([
            'success' => true,
            'count' => $count
        ]);
    }

    private function getCart()
    {
        // Get user ID or use guest session
        $userId = \Core\Auth::check() ? \Core\Auth::user()->id : 'guest';
        $cartKey = 'cart_' . $userId;
        
        $cart = $_SESSION[$cartKey] ?? [];
        
        // Load product data for each item (always reload to ensure fresh data)
        foreach ($cart as &$item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                // Store only necessary product data, not the full object
                $item['product'] = [
                    'id' => $product->id,
                    'title' => $product->title,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'image' => $product->getMainImage() // Use getMainImage() method
                ];
            }
        }

        return $cart;
    }

    private function saveCart($cart)
    {
        // Get user ID or use guest session
        $userId = \Core\Auth::check() ? \Core\Auth::user()->id : 'guest';
        $cartKey = 'cart_' . $userId;
        
        // Remove product objects before saving to session (they can't be serialized)
        $cleanCart = [];
        foreach ($cart as $item) {
            $cleanItem = [
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity']
            ];
            $cleanCart[] = $cleanItem;
        }
        
        $_SESSION[$cartKey] = $cleanCart;
    }

    private function getCartItemCount()
    {
        $cart = $this->getCart();
        $count = 0;
        foreach ($cart as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    private function getCartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            if (isset($item['product'])) {
                // Product is now an array, not an object
                $price = is_array($item['product']) ? $item['product']['price'] : $item['product']->price;
                $total += $price * $item['quantity'];
            }
        }
        return $total;
    }

    private function validateCartData($data, $rules)
    {
        foreach ($rules as $field => $rule) {
            if (strpos($rule, 'required') !== false && empty($data[$field])) {
                return false;
            }
            
            if (strpos($rule, 'integer') !== false && !is_numeric($data[$field])) {
                return false;
            }
            
            if (strpos($rule, 'min:') !== false) {
                $min = (int)substr($rule, strpos($rule, 'min:') + 4);
                if (isset($rule, $min) && (int)$data[$field] < $min) {
                    return false;
                }
            }
        }
        return true;
    }
}