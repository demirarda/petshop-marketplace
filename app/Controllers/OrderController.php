<?php

namespace App\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        if (!$this->requireAuth()) {
            return;
        }

        $page = (int)($_GET['page'] ?? 1);
        $status = $_GET['status'] ?? null;

        // Direct database query since Order::where returns an array
        try {
            $db = \Core\Database::getInstance();
            
            if ($status) {
                $orders = $db->fetchAll(
                    "SELECT * FROM orders 
                     WHERE user_id = ? AND status = ? 
                     ORDER BY created_at DESC 
                     LIMIT 20 OFFSET ?",
                    [$this->user->id, $status, ($page - 1) * 20]
                );
            } else {
                $orders = $db->fetchAll(
                    "SELECT * FROM orders 
                     WHERE user_id = ? 
                     ORDER BY created_at DESC 
                     LIMIT 20 OFFSET ?",
                    [$this->user->id, ($page - 1) * 20]
                );
            }
        } catch (\Exception $e) {
            $orders = [];
        }

        $data = [
            'orders' => $orders,
            'current_status' => $status,
            'page' => $page
        ];

        $this->render('orders.index', $data);
    }

    public function show($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $order = Order::find($id);
        
        if (!$order || $order->user_id != $this->user->id) {
            $this->render('errors.404');
            return;
        }

        $items = $order->items();
        $shippingAddress = $order->shippingAddress();
        $payment = $order->payment();

        $data = [
            'order' => $order,
            'items' => $items,
            'shipping_address' => $shippingAddress,
            'payment' => $payment
        ];

        $this->render('orders.show', $data);
    }

    public function cancel($id)
    {
        if (!$this->requireAuth()) {
            return;
        }

        $order = Order::find($id);
        
        if (!$order || $order->user_id != $this->user->id) {
            $this->json(['success' => false, 'message' => 'Sipariş bulunamadı.']);
            return;
        }

        if (!$order->canBeCancelled()) {
            $this->json(['success' => false, 'message' => 'Bu sipariş iptal edilemez.']);
            return;
        }

        if ($order->cancel()) {
            $this->json(['success' => true, 'message' => 'Sipariş iptal edildi.']);
        } else {
            $this->json(['success' => false, 'message' => 'Sipariş iptal işlemi sırasında hata oluştu.']);
        }
    }
}
