<?php
$title = 'Giriş Yap';
?>

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Header Section -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-12 text-center">
                <div class="mx-auto h-16 w-16 flex items-center justify-center rounded-full bg-white/20 backdrop-blur-sm">
                    <span class="material-symbols-outlined text-3xl text-white">login</span>
                </div>
                <h2 class="mt-4 text-3xl font-bold text-white">
                    Hoş Geldiniz
                </h2>
                <p class="mt-2 text-blue-100 text-sm">
                    Hesabınıza giriş yapın
                </p>
            </div>

            <!-- Form Section -->
            <div class="px-8 py-8">
                <div class="text-center mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">Giriş Yap</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        Hesabınız yok mu? 
                        <a href="/auth/register" class="font-medium text-blue-600 hover:text-blue-500 transition-colors">
                            Kayıt olun
                        </a>
                    </p>
                </div>

                <form class="space-y-5" method="POST" action="/auth/login">
                    <?= \Core\CSRF::field() ?>
                    
                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            <span class="material-symbols-outlined text-lg align-middle mr-1">email</span>
                            E-posta Adresi
                        </label>
                        <div class="relative">
                            <input id="email" name="email" type="email" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                   placeholder="ornek@email.com"
                                   value="<?= \Core\View::old('email') ?>">
                        </div>
                        <?php if (\Core\View::hasError('email')): ?>
                            <p class="text-sm text-red-600 flex items-center">
                                <span class="material-symbols-outlined text-sm mr-1">error</span>
                                <?= \Core\View::error('email') ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            <span class="material-symbols-outlined text-lg align-middle mr-1">lock</span>
                            Şifre
                        </label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400 pr-12"
                                   placeholder="Şifrenizi girin">
                            <button type="button" onclick="togglePassword()" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <span class="material-symbols-outlined" id="password-toggle-icon">visibility</span>
                            </button>
                        </div>
                        <?php if (\Core\View::hasError('password')): ?>
                            <p class="text-sm text-red-600 flex items-center">
                                <span class="material-symbols-outlined text-sm mr-1">error</span>
                                <?= \Core\View::error('password') ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox" 
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">
                                Beni hatırla
                            </label>
                        </div>
                        <div class="text-sm">
                            <a href="/auth/forgot-password" class="font-medium text-blue-600 hover:text-blue-500 transition-colors">
                                Şifremi unuttum
                            </a>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]">
                        <span class="flex items-center justify-center">
                            <span class="material-symbols-outlined mr-2">login</span>
                            Giriş Yap
                        </span>
                    </button>
                </form>

                <!-- Social Login Section -->
                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-500">veya</span>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <button type="button" 
                                class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded-lg shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            <span class="ml-2">Google</span>
                        </button>

                        <button type="button" 
                                class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded-lg shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5" fill="#1877F2" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            <span class="ml-2">Facebook</span>
                        </button>
                    </div>
                </div>

                <!-- Demo Credentials -->
                <div class="mt-8">
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-sm font-medium text-gray-900 mb-4 text-center">Demo Hesaplar</h3>
                        <div class="grid grid-cols-1 gap-3">
                            <button type="button" onclick="fillCredentials('admin@petshop.com', 'password')" 
                                    class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="material-symbols-outlined text-red-600 text-sm">admin_panel_settings</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-sm font-medium text-gray-900">Admin</div>
                                        <div class="text-xs text-gray-500">Tam yetki</div>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-gray-400 text-sm">chevron_right</span>
                            </button>
                            
                            <button type="button" onclick="fillCredentials('vendor@example.com', 'password')" 
                                    class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="material-symbols-outlined text-blue-600 text-sm">store</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-sm font-medium text-gray-900">Satıcı</div>
                                        <div class="text-xs text-gray-500">Ürün yönetimi</div>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-gray-400 text-sm">chevron_right</span>
                            </button>
                            
                            <button type="button" onclick="fillCredentials('vet@example.com', 'password')" 
                                    class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="material-symbols-outlined text-green-600 text-sm">medical_services</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-sm font-medium text-gray-900">Veteriner</div>
                                        <div class="text-xs text-gray-500">Sağlık hizmetleri</div>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-gray-400 text-sm">chevron_right</span>
                            </button>
                            
                            <button type="button" onclick="fillCredentials('user@example.com', 'password')" 
                                    class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="material-symbols-outlined text-gray-600 text-sm">person</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-sm font-medium text-gray-900">Müşteri</div>
                                        <div class="text-xs text-gray-500">Standart hesap</div>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-gray-400 text-sm">chevron_right</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('password-toggle-icon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.textContent = 'visibility_off';
    } else {
        passwordInput.type = 'password';
        toggleIcon.textContent = 'visibility';
    }
}

function fillCredentials(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
    
    // Visual feedback
    const button = event.target.closest('button');
    button.style.backgroundColor = '#f3f4f6';
    setTimeout(() => {
        button.style.backgroundColor = '';
    }, 200);
}

// Social login buttons (placeholder functionality)
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('button[type="button"]').forEach(button => {
        if (button.textContent.includes('Google') || button.textContent.includes('Facebook')) {
            button.addEventListener('click', function() {
                alert('Sosyal medya girişi yakında eklenecek!');
            });
        }
    });
});
</script>