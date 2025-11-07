<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İki Aşamalı Doğrulama Ayarları</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .settings-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            padding: 30px;
            margin: 20px 0;
        }
        .status-badge {
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 20px;
        }
        .backup-code {
            font-family: 'Courier New', monospace;
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 6px;
            margin: 5px;
            display: inline-block;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-shield-alt me-2"></i>İki Aşamalı Doğrulama</h2>
                    <a href="/profile" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Profil
                    </a>
                </div>

                <?php if (isset($_SESSION['flash'])): ?>
                    <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['flash']); ?>
                <?php endif; ?>

                <div class="settings-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="mb-1">Durum</h5>
                            <p class="text-muted mb-0">Hesabınızın güvenlik seviyesi</p>
                        </div>
                        <?php if ($two_factor_enabled): ?>
                            <span class="status-badge bg-success text-white">
                                <i class="fas fa-check me-1"></i>Etkin
                            </span>
                        <?php else: ?>
                            <span class="status-badge bg-warning text-dark">
                                <i class="fas fa-exclamation-triangle me-1"></i>Devre Dışı
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($two_factor_enabled): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>İki aşamalı doğrulama etkin!</strong> Hesabınız ekstra güvenlik katmanı ile korunuyor.
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <h6>Yedek Kodlar</h6>
                                <p class="text-muted small">Telefonunuzu kaybederseniz bu kodları kullanabilirsiniz:</p>
                                
                                <?php if (!empty($backup_codes)): ?>
                                    <div class="mb-3">
                                        <?php foreach ($backup_codes as $code): ?>
                                            <span class="backup-code"><?= htmlspecialchars($code) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <small class="text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Her kod sadece bir kez kullanılabilir. Güvenli bir yerde saklayın.
                                    </small>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Yedek kodlarınız tükenmiş. Yeni kodlar için 2FA'yı yeniden kurun.
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <h6>İşlemler</h6>
                                <div class="d-grid gap-2">
                                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#disableModal">
                                        <i class="fas fa-times me-2"></i>2FA'yı Devre Dışı Bırak
                                    </button>
                                    <a href="/auth/2fa/setup" class="btn btn-outline-secondary">
                                        <i class="fas fa-cog me-2"></i>Yeniden Kur
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>İki aşamalı doğrulama devre dışı.</strong> Hesabınızı daha güvenli hale getirmek için etkinleştirin.
                        </div>

                        <div class="text-center">
                            <a href="/auth/2fa/setup" class="btn btn-primary btn-lg">
                                <i class="fas fa-shield-alt me-2"></i>
                                2FA'yı Etkinleştir
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="settings-card">
                    <h5><i class="fas fa-info-circle me-2"></i>Nasıl Çalışır?</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-mobile-alt fa-2x text-primary mb-2"></i>
                                <h6>1. Uygulama İndirin</h6>
                                <p class="small text-muted">Google Authenticator veya benzeri bir uygulama indirin</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-qrcode fa-2x text-success mb-2"></i>
                                <h6>2. QR Kod Tarayın</h6>
                                <p class="small text-muted">Uygulama ile QR kodu tarayarak hesabınızı bağlayın</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center mb-3">
                                <i class="fas fa-key fa-2x text-warning mb-2"></i>
                                <h6>3. Kod Girin</h6>
                                <p class="small text-muted">Her girişte uygulamadan aldığınız kodu girin</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Disable 2FA Modal -->
    <div class="modal fade" id="disableModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i>
                        2FA'yı Devre Dışı Bırak
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Dikkat!</strong> Bu işlem hesabınızın güvenliğini azaltacaktır.
                    </div>
                    
                    <p>İki aşamalı doğrulamayı devre dışı bırakmak için mevcut doğrulama kodunuzu girin:</p>
                    
                    <form method="POST" action="/auth/2fa/disable">
                        <input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
                        
                        <div class="mb-3">
                            <label for="code" class="form-label">Doğrulama Kodu</label>
                            <input type="text" 
                                   class="form-control text-center" 
                                   id="code" 
                                   name="code" 
                                   maxlength="6" 
                                   pattern="[0-9]{6}"
                                   placeholder="123456"
                                   required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times me-2"></i>
                                2FA'yı Devre Dışı Bırak
                            </button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                İptal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Format code input (numbers only)
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>
