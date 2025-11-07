<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #3B82F6; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .order-details { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; background: #3B82F6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Siparişiniz Alındı!</h1>
        </div>
        
        <div class="content">
            <p>Merhaba <strong><?= htmlspecialchars($user->name) ?></strong>,</p>
            
            <p>Siparişiniz başarıyla alınmıştır. Teşekkür ederiz!</p>
            
            <div class="order-details">
                <h2>Sipariş Detayları</h2>
                <table>
                    <tr>
                        <th>Sipariş No:</th>
                        <td><strong><?= htmlspecialchars($order->order_number) ?></strong></td>
                    </tr>
                    <tr>
                        <th>Tarih:</th>
                        <td><?= date('d.m.Y H:i', strtotime($order->created_at)) ?></td>
                    </tr>
                    <tr>
                        <th>Toplam Tutar:</th>
                        <td><strong><?= number_format($order->total_amount, 2) ?> ₺</strong></td>
                    </tr>
                    <tr>
                        <th>Ödeme Yöntemi:</th>
                        <td><?= $order->payment_method === 'card' ? 'Kredi Kartı' : ($order->payment_method === 'eft' ? 'Havale/EFT' : 'Kapıda Ödeme') ?></td>
                    </tr>
                    <tr>
                        <th>Durum:</th>
                        <td><span style="background: #FEF3C7; color: #92400E; padding: 4px 12px; border-radius: 12px; font-size: 12px;">Bekliyor</span></td>
                    </tr>
                </table>
            </div>
            
            <p>Siparişinizi takip etmek için:</p>
            <a href="<?= ($order->id ?? '') ? 'http://localhost:8000/orders/' . $order->id : 'http://localhost:8000/orders' ?>" class="button">Sipariş Detayları</a>
            
            <p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
                <strong>Sorularınız mı var?</strong><br>
                Bize ulaşın: <a href="mailto:destek@petshop.com">destek@petshop.com</a> | 0555 123 45 67
            </p>
        </div>
        
        <div class="footer">
            <p>&copy; <?= date('Y') ?> PetShop Marketplace. Tüm hakları saklıdır.</p>
        </div>
    </div>
</body>
</html>

