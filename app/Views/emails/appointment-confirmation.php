<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #3B82F6; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .appointment-box { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #3B82F6; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; background: #3B82F6; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📅 Randevu Onayı</h1>
        </div>
        
        <div class="content">
            <p>Merhaba <strong><?= htmlspecialchars($user->name) ?></strong>,</p>
            
            <p>Randevunuz başarıyla oluşturulmuştur.</p>
            
            <div class="appointment-box">
                <h2 style="margin-top: 0;">🏥 <?= htmlspecialchars($vet->clinic_name) ?></h2>
                <p><strong>📍 Adres:</strong> <?= htmlspecialchars($vet->address) ?></p>
                <p><strong>📞 Telefon:</strong> <?= htmlspecialchars($vet->phone) ?></p>
                <p><strong>📅 Tarih:</strong> <?= date('d.m.Y', strtotime($appointment->start_time)) ?></p>
                <p><strong>⏰ Saat:</strong> <?= date('H:i', strtotime($appointment->start_time)) ?></p>
                <p><strong>🐾 Hayvan:</strong> <?= htmlspecialchars($appointment->pet_name) ?> (<?= htmlspecialchars($appointment->pet_type) ?>)</p>
            </div>
            
            <p><strong>ℹ️ Önemli Notlar:</strong></p>
            <ul>
                <li>Lütfen randevu saatinden 10 dakika önce klinikte olun</li>
                <li>Evcil hayvanınızın sağlık karnesi yanınızda olsun</li>
                <li>Randevuyu iptal etmek isterseniz en az 24 saat önceden bildirin</li>
            </ul>
            
            <a href="http://localhost:8000/appointments/my-appointments" class="button">Randevularım</a>
            
            <p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
                <strong>Sorularınız mı var?</strong><br>
                Kliniğe ulaşın: <a href="tel:<?= $vet->phone ?>"><?= htmlspecialchars($vet->phone) ?></a>
            </p>
        </div>
        
        <div class="footer">
            <p>&copy; <?= date('Y') ?> PetShop Marketplace. Tüm hakları saklıdır.</p>
        </div>
    </div>
</body>
</html>

