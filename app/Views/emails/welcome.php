<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 100%); color: white; padding: 40px 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .feature-box { background: white; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; background: #3B82F6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Hoş Geldiniz!</h1>
            <p>PetShop Marketplace Ailesine Katıldınız</p>
        </div>
        
        <div class="content">
            <p>Merhaba <strong><?= htmlspecialchars($user->name) ?></strong>,</p>
            
            <p>PetShop Marketplace'e hoş geldiniz! Evcil hayvanınız için en kaliteli ürünleri ve hizmetleri sunmaktan mutluluk duyarız.</p>
            
            <h3>🎁 Neler Yapabilirsiniz?</h3>
            
            <div class="feature-box">
                <strong>🛍️ Alışveriş Yapın</strong>
                <p>Binlerce ürün arasından evcil hayvanınız için en uygun olanları seçin.</p>
            </div>
            
            <div class="feature-box">
                <strong>🏥 Randevu Alın</strong>
                <p>Veteriner kliniklerimizden online randevu alın.</p>
            </div>
            
            <div class="feature-box">
                <strong>📢 İlan Verin</strong>
                <p>Kayıp evcil hayvan ilanı veya çiftleştirme ilanı verin.</p>
            </div>
            
            <div class="feature-box">
                <strong>🤖 AI Asistan</strong>
                <p>Yapay zeka destekli chatbot ile sorularınıza anında yanıt alın.</p>
            </div>
            
            <a href="http://localhost:8000/products" class="button">Alışverişe Başla</a>
            
            <p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
                <strong>Yardıma mı ihtiyacınız var?</strong><br>
                Destek ekibimiz: <a href="mailto:destek@petshop.com">destek@petshop.com</a> | 0555 123 45 67
            </p>
        </div>
        
        <div class="footer">
            <p>&copy; <?= date('Y') ?> PetShop Marketplace. Tüm hakları saklıdır.</p>
            <p><a href="http://localhost:8000" style="color: #3B82F6;">www.petshop.com</a></p>
        </div>
    </div>
</body>
</html>

