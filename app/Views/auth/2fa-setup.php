<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 600px;
        }
        .qr-code-container {
            text-align: center;
            margin: 30px 0;
        }
        .qr-code {
            border: 3px solid #e9ecef;
            border-radius: 15px;
            padding: 20px;
            background: white;
            display: inline-block;
        }
        .secret-key {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            word-break: break-all;
            margin: 20px 0;
        }
        .backup-codes {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .backup-code {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #856404;
            margin: 5px 0;
        }
        .step {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #007bff;
        }
        .step-number {
            background: #007bff;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="text-center mb-4">
                <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                <h2 class="fw-bold">İki Aşamalı Doğrulama Kurulumu</h2>
                <p class="text-muted">Hesabınızı daha güvenli hale getirin</p>
            </div>

            <?php if (isset($_SESSION['flash'])): ?>
                <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <div class="step">
                <div class="d-flex align-items-center mb-3">
                    <span class="step-number">1</span>
                    <h5 class="mb-0">Authenticator Uygulaması İndirin</h5>
                </div>
                <p class="mb-3">Telefonunuza bir authenticator uygulaması indirin:</p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fab fa-google-play text-success me-2"></i>
                            <strong>Google Authenticator</strong>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-mobile-alt text-primary me-2"></i>
                            <strong>Microsoft Authenticator</strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-shield-alt text-info me-2"></i>
                            <strong>Authy</strong>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-lock text-warning me-2"></i>
                            <strong>1Password</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="step">
                <div class="d-flex align-items-center mb-3">
                    <span class="step-number">2</span>
                    <h5 class="mb-0">QR Kodu Tarayın</h5>
                </div>
                <p class="mb-3">Authenticator uygulamanızla aşağıdaki QR kodu tarayın:</p>
                
                <div class="qr-code-container">
                    <div class="qr-code">
                        <img src="<?= htmlspecialchars($qrCodeUrl) ?>" alt="QR Code" class="img-fluid">
                    </div>
                </div>

                <div class="text-center">
                    <small class="text-muted">QR kodu tarayamıyor musunuz?</small>
                    <button class="btn btn-link btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#manualSecret">
                        Manuel olarak girin
                    </button>
                </div>

                <div class="collapse" id="manualSecret">
                    <div class="mt-3">
                        <label class="form-label">Secret Key:</label>
                        <div class="secret-key">
                            <?= htmlspecialchars($secret) ?>
                        </div>
                        <small class="text-muted">Bu kodu authenticator uygulamanıza manuel olarak girebilirsiniz.</small>
                    </div>
                </div>
            </div>

            <div class="step">
                <div class="d-flex align-items-center mb-3">
                    <span class="step-number">3</span>
                    <h5 class="mb-0">Doğrulama Kodunu Girin</h5>
                </div>
                <p class="mb-3">Authenticator uygulamanızdan aldığınız 6 haneli kodu girin:</p>
                
                <form method="POST" action="/auth/2fa/verify-setup">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    
                    <div class="mb-3">
                        <label for="code" class="form-label">Doğrulama Kodu</label>
                        <input type="text" 
                               class="form-control form-control-lg text-center" 
                               id="code" 
                               name="code" 
                               maxlength="6" 
                               pattern="[0-9]{6}"
                               placeholder="123456"
                               required>
                        <div class="form-text">6 haneli sayısal kod</div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-check me-2"></i>
                            Doğrula ve Etkinleştir
                        </button>
                    </div>
                </form>
            </div>

            <div class="backup-codes">
                <h6 class="fw-bold text-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Yedek Kodlarınızı Güvenli Bir Yerde Saklayın
                </h6>
                <p class="mb-3">Telefonunuzu kaybederseniz bu kodları kullanarak hesabınıza erişebilirsiniz:</p>
                
                <div class="row">
                    <?php foreach ($backupCodes as $index => $code): ?>
                        <div class="col-md-6 col-lg-4 mb-2">
                            <div class="backup-code"><?= htmlspecialchars($code) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="alert alert-warning mt-3 mb-0">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Bu kodları güvenli bir yerde saklayın. Her kod sadece bir kez kullanılabilir.
                    </small>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="/profile" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Profil Sayfasına Dön
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus on code input
        document.getElementById('code').focus();
        
        // Format code input (numbers only)
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        // Auto-submit when 6 digits entered
        document.getElementById('code').addEventListener('input', function(e) {
            if (this.value.length === 6) {
                setTimeout(() => {
                    this.form.submit();
                }, 500);
            }
        });
    </script>
</body>
</html>
