<?php

namespace Core;

class PaymentGateway
{
    private $config;
    private $provider;

    public function __construct($provider = 'iyzico')
    {
        $this->config = require __DIR__ . '/../config/payment.php';
        $this->provider = $provider;
    }

    public function createPayment($order, $cardData = null)
    {
        switch ($this->provider) {
            case 'iyzico':
                return $this->createIyzicoPayment($order, $cardData);
            case 'paytr':
                return $this->createPaytrPayment($order, $cardData);
            default:
                throw new \Exception("Unsupported payment provider: {$this->provider}");
        }
    }

    private function createIyzicoPayment($order, $cardData)
    {
        $config = $this->config['iyzico'];
        
        // Iyzico API entegrasyonu
        $request = [
            'locale' => 'tr',
            'conversationId' => $order->order_number,
            'price' => number_format($order->total_amount, 2, '.', ''),
            'paidPrice' => number_format($order->total_amount, 2, '.', ''),
            'currency' => 'TRY',
            'installment' => 1,
            'basketId' => $order->id,
            'paymentChannel' => 'WEB',
            'paymentGroup' => 'PRODUCT',
            'callbackUrl' => url('/payment/callback'),
            'enabledInstallments' => [2, 3, 6, 9],
            'buyer' => [
                'id' => $order->user_id,
                'name' => $order->user()->name,
                'surname' => '',
                'email' => $order->user()->email,
                'identityNumber' => '',
                'lastLoginDate' => date('Y-m-d H:i:s'),
                'registrationDate' => $order->user()->created_at,
                'registrationAddress' => $order->shippingAddress()->getFullAddress(),
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                'city' => $order->shippingAddress()->city,
                'country' => 'Turkey',
                'zipCode' => $order->shippingAddress()->post_code
            ],
            'shippingAddress' => [
                'contactName' => $order->user()->name,
                'city' => $order->shippingAddress()->city,
                'country' => 'Turkey',
                'address' => $order->shippingAddress()->getFullAddress(),
                'zipCode' => $order->shippingAddress()->post_code
            ],
            'billingAddress' => [
                'contactName' => $order->user()->name,
                'city' => $order->shippingAddress()->city,
                'country' => 'Turkey',
                'address' => $order->shippingAddress()->getFullAddress(),
                'zipCode' => $order->shippingAddress()->post_code
            ],
            'basketItems' => $this->getBasketItems($order)
        ];

        // API çağrısı
        $response = $this->callIyzicoAPI('payment/iyzipos/checkoutform/initialize/auth', $request);
        
        if ($response['status'] === 'success') {
            return [
                'success' => true,
                'payment_id' => $response['paymentId'],
                'checkout_form_content' => $response['checkoutFormContent'],
                'token' => $response['token']
            ];
        }

        return [
            'success' => false,
            'error' => $response['errorMessage'] ?? 'Payment initialization failed'
        ];
    }

    private function createPaytrPayment($order, $cardData)
    {
        $config = $this->config['paytr'];
        
        // PayTR API entegrasyonu
        $merchant_id = $config['merchant_id'];
        $merchant_key = $config['merchant_key'];
        $merchant_salt = $config['merchant_salt'];

        $email = $order->user()->email;
        $payment_amount = $order->total_amount * 100; // Kuruş cinsinden
        $merchant_oid = $order->order_number;
        $user_name = $order->user()->name;
        $user_address = $order->shippingAddress()->getFullAddress();
        $user_phone = $order->user()->phone;
        $user_basket = base64_encode(json_encode($this->getPaytrBasketItems($order)));

        $hash_str = $merchant_id . $user_ip . $merchant_oid . $email . $payment_amount . $user_basket . 0 . 0 . 0 . $merchant_salt;
        $paytr_token = base64_encode(hash_hmac('sha256', $hash_str, $merchant_key, true));

        $post_vals = [
            'merchant_id' => $merchant_id,
            'user_ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            'merchant_oid' => $merchant_oid,
            'email' => $email,
            'payment_amount' => $payment_amount,
            'paytr_token' => $paytr_token,
            'user_basket' => $user_basket,
            'debug_on' => 1,
            'no_installment' => 0,
            'max_installment' => 0,
            'user_name' => $user_name,
            'user_address' => $user_address,
            'user_phone' => $user_phone,
            'merchant_ok_url' => url('/payment/success'),
            'merchant_fail_url' => url('/payment/fail'),
            'timeout_limit' => 30,
            'currency' => 'TL'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://www.paytr.com/odeme/api/get-token");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_vals);
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);

        $result = curl_exec($ch);
        
        if (curl_errno($ch)) {
            return [
                'success' => false,
                'error' => 'Payment API connection failed'
            ];
        }

        curl_close($ch);
        $result = json_decode($result, true);

        if ($result['status'] === 'success') {
            return [
                'success' => true,
                'token' => $result['token']
            ];
        }

        return [
            'success' => false,
            'error' => $result['reason'] ?? 'Payment initialization failed'
        ];
    }

    public function verifyPayment($token, $provider = null)
    {
        $provider = $provider ?: $this->provider;
        
        switch ($provider) {
            case 'iyzico':
                return $this->verifyIyzicoPayment($token);
            case 'paytr':
                return $this->verifyPaytrPayment($token);
            default:
                throw new \Exception("Unsupported payment provider: {$provider}");
        }
    }

    private function verifyIyzicoPayment($token)
    {
        $request = [
            'locale' => 'tr',
            'token' => $token
        ];

        $response = $this->callIyzicoAPI('payment/iyzipos/checkoutform/auth/ecom/detail', $request);
        
        if ($response['status'] === 'success') {
            return [
                'success' => true,
                'payment_id' => $response['paymentId'],
                'conversation_id' => $response['conversationId'],
                'price' => $response['price'],
                'paid_price' => $response['paidPrice'],
                'installment' => $response['installment'],
                'currency' => $response['currency'],
                'payment_status' => $response['paymentStatus'],
                'fraud_status' => $response['fraudStatus'],
                'merchant_commission_rate' => $response['merchantCommissionRate'],
                'merchant_commission_rate_amount' => $response['merchantCommissionRateAmount'],
                'iyzi_commission_rate_amount' => $response['iyziCommissionRateAmount'],
                'iyzi_commission_fee' => $response['iyziCommissionFee'],
                'card_type' => $response['cardType'],
                'card_association' => $response['cardAssociation'],
                'card_family' => $response['cardFamily'],
                'card_token' => $response['cardToken'],
                'card_user_key' => $response['cardUserKey'],
                'bin_number' => $response['binNumber'],
                'last_four_digits' => $response['lastFourDigits']
            ];
        }

        return [
            'success' => false,
            'error' => $response['errorMessage'] ?? 'Payment verification failed'
        ];
    }

    private function verifyPaytrPayment($token)
    {
        $config = $this->config['paytr'];
        
        $merchant_key = $config['merchant_key'];
        $merchant_salt = $config['merchant_salt'];

        $hash = base64_encode(hash_hmac('sha256', $token . $merchant_salt, $merchant_key, true));

        $post_vals = [
            'merchant_oid' => $_POST['merchant_oid'] ?? '',
            'status' => $_POST['status'] ?? '',
            'total_amount' => $_POST['total_amount'] ?? '',
            'hash' => $hash
        ];

        if ($_POST['status'] === 'success') {
            $hash_check = base64_encode(hash_hmac('sha256', $post_vals['merchant_oid'] . $merchant_salt . $post_vals['status'] . $post_vals['total_amount'], $merchant_key, true));
            
            if ($hash_check === $_POST['hash']) {
                return [
                    'success' => true,
                    'order_id' => $post_vals['merchant_oid'],
                    'amount' => $post_vals['total_amount'] / 100, // TL'ye çevir
                    'status' => 'success'
                ];
            }
        }

        return [
            'success' => false,
            'error' => 'Payment verification failed'
        ];
    }

    private function callIyzicoAPI($endpoint, $data)
    {
        $config = $this->config['iyzico'];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $config['base_url'] . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: ' . $config['authorization']
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $result = curl_exec($ch);
        curl_close($ch);

        return json_decode($result, true);
    }

    private function getBasketItems($order)
    {
        $items = [];
        foreach ($order->items() as $item) {
            $items[] = [
                'id' => $item->product_id,
                'name' => $item->product()->title,
                'category1' => $item->product()->category()->name,
                'category2' => '',
                'itemType' => 'PHYSICAL',
                'price' => number_format($item->unit_price, 2, '.', '')
            ];
        }
        return $items;
    }

    private function getPaytrBasketItems($order)
    {
        $items = [];
        foreach ($order->items() as $item) {
            $items[] = [
                $item->product()->title,
                number_format($item->unit_price, 2, '.', ''),
                $item->qty
            ];
        }
        return $items;
    }

    public function refundPayment($paymentId, $amount, $reason = '')
    {
        switch ($this->provider) {
            case 'iyzico':
                return $this->refundIyzicoPayment($paymentId, $amount, $reason);
            case 'paytr':
                return $this->refundPaytrPayment($paymentId, $amount, $reason);
            default:
                throw new \Exception("Unsupported payment provider: {$this->provider}");
        }
    }

    private function refundIyzicoPayment($paymentId, $amount, $reason)
    {
        $request = [
            'locale' => 'tr',
            'conversationId' => 'refund_' . time(),
            'paymentId' => $paymentId,
            'price' => number_format($amount, 2, '.', ''),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
        ];

        $response = $this->callIyzicoAPI('payment/iyzipos/refund', $request);
        
        return [
            'success' => $response['status'] === 'success',
            'refund_id' => $response['paymentId'] ?? null,
            'amount' => $response['price'] ?? $amount
        ];
    }

    private function refundPaytrPayment($paymentId, $amount, $reason)
    {
        // PayTR iade işlemi
        return [
            'success' => false,
            'error' => 'PayTR refund not implemented yet'
        ];
    }
}
