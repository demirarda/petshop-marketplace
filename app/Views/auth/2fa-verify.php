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
            max-width: 450px;
        }
        .verification-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #28a745, #20c997);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .code-input {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 8px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 15px;
            transition: all 0.3s ease;
        }
        .code-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .backup-link {
            color: #6c757d;
            text-decoration: none;
            font-size: 14px;
        }
        .backup-link:hover {
            color: #007bff;
            text-decoration: underline;
        }
        .timer {
            font-size: 14px;
            color: #6c757d;
            margin-top: 10px;
        }
        .progress-ring {
            width: 40px;
            height: 40px;
            margin: 0 auto;
        }
        .progress-ring circle {
            fill: transparent;
            stroke: #e9ecef;
            stroke-width: 3;
            stroke-linecap: round;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
        .progress-ring .progress {
            stroke: #007bff;
            stroke-dasharray: 94.2;
            stroke-dashoffset: 94.2;
            transition: stroke-dashoffset 1s linear;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="text-center mb-4">
                <div class="verification-icon">
                    <i class="fas fa-shield-alt fa-2x text-white"></i>
                </div>
                <h2 class="fw-bold">İki Aşamalı Doğrulama</h2>
                <p class="text-muted">Authenticator uygulamanızdan aldığınız kodu girin</p>
            </div>

            <?php if (isset($_SESSION['flash'])): ?>
                <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <form method="POST" action="/auth/2fa/verify">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                
                <div class="mb-4">
                    <label for="code" class="form-label text-center d-block">Doğrulama Kodu</label>
                    <input type="text" 
                           class="form-control code-input" 
                           id="code" 
                           name="code" 
                           maxlength="6" 
                           pattern="[0-9]{6}"
                           placeholder="000000"
                           required
                           autocomplete="off">
                    
                    <div class="timer text-center">
                        <svg class="progress-ring" viewBox="0 0 40 40">
                            <circle cx="20" cy="20" r="17"></circle>
                            <circle class="progress" cx="20" cy="20" r="17"></circle>
                        </svg>
                        <div class="mt-2">
                            <small id="countdown">30</small> saniye
                        </div>
                    </div>
                </div>
                
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-check me-2"></i>
                        Doğrula
                    </button>
                </div>
            </form>

            <div class="text-center">
                <a href="#" class="backup-link" data-bs-toggle="modal" data-bs-target="#backupModal">
                    <i class="fas fa-key me-1"></i>
                    Yedek kod kullan
                </a>
            </div>

            <div class="text-center mt-4">
                <a href="/auth/logout" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Çıkış Yap
                </a>
            </div>
        </div>
    </div>

    <!-- Backup Code Modal -->
    <div class="modal fade" id="backupModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-key me-2"></i>
                        Yedek Kod Kullan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">
                        Telefonunuzu kaybettiyseniz veya authenticator uygulamanıza erişemiyorsanız, 
                        yedek kodlarınızdan birini kullanabilirsiniz.
                    </p>
                    
                    <form method="POST" action="/auth/2fa/verify">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        
                        <div class="mb-3">
                            <label for="backupCode" class="form-label">Yedek Kod</label>
                            <input type="text" 
                                   class="form-control text-center" 
                                   id="backupCode" 
                                   name="code" 
                                   maxlength="8" 
                                   pattern="[A-Z0-9]{8}"
                                   placeholder="XXXXXXXX"
                                   required>
                            <div class="form-text">8 karakterli yedek kodunuzu girin</div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-unlock me-2"></i>
                                Yedek Kod ile Giriş
                            </button>
                        </div>
                    </form>
                </div>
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
        
        // Format backup code input (uppercase letters and numbers only)
        document.getElementById('backupCode').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^A-Z0-9]/g, '').toUpperCase();
        });
        
        // Timer countdown
        let timeLeft = 30;
        const countdownElement = document.getElementById('countdown');
        const progressCircle = document.querySelector('.progress');
        const circumference = 2 * Math.PI * 17; // radius = 17
        
        function updateTimer() {
            countdownElement.textContent = timeLeft;
            
            // Update progress circle
            const offset = circumference - (timeLeft / 30) * circumference;
            progressCircle.style.strokeDashoffset = offset;
            
            if (timeLeft <= 0) {
                timeLeft = 30;
                // Refresh page to get new code
                location.reload();
            } else {
                timeLeft--;
            }
        }
        
        // Start timer
        setInterval(updateTimer, 1000);
        
        // Update progress circle initially
        progressCircle.style.strokeDasharray = circumference;
        progressCircle.style.strokeDashoffset = circumference;
    </script>
</body>
</html>
