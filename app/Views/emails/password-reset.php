<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #DC2626; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .alert-box { background: #FEF2F2; border: 1px solid #FCA5A5; padding: 15px; border-radius: 8px; margin: 20px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; background: #DC2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔒 Şifre Sıfırlama</h1>
        </div>
        
        <div class="content">
            <p>Merhaba <strong><?= htmlspecialchars($user->name) ?></strong>,</p>
            
            <p>Hesabınız için şifre sıfırlama talebinde bulundunuz.</p>
            
            <div class="alert-box">
                <p style="margin: 0;"><strong>⚠️ Önemli:</strong> Bu linki kimseyle paylaşmayın. Link 1 saat sonra geçersiz olacaktır.</p>
            </div>
            
            <p>Şifrenizi sıfırlamak için aşağıdaki butona tıklayın:</p>
            
            <a href="http://localhost:8000/auth/reset-password?token=<?= htmlspecialchars($token) ?>" class="button">Şifremi Sıfırla</a>
            
            <p style="font-size: 12px; color: #666; margin-top: 20px;">
                Eğer buton çalışmıyorsa, aşağıdaki linki tarayıcınıza kopyalayın:<br>
                <code style="background: #fff; padding: 5px; display: block; margin-top: 5px; word-break: break-all;">
                    http://localhost:8000/auth/reset-password?token=<?= htmlspecialchars($token) ?>
                </code>
            </p>
            
            <p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
                <strong>Bu isteği siz yapmadıysanız:</strong><br>
                Bu e-postayı görmezden gelebilirsiniz. Şifreniz değişmeyecektir.
            </p>
        </div>
        
        <div class="footer">
            <p>&copy; <?= date('Y') ?> PetShop Marketplace. Tüm hakları saklıdır.</p>
        </div>
    </div>
</body>
</html>

