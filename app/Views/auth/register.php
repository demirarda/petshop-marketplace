<?php
$title = 'Kayıt Ol';
?>

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <!-- Header Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Header Section -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-12 text-center">
                <div class="mx-auto h-16 w-16 flex items-center justify-center rounded-full bg-white/20 backdrop-blur-sm">
                    <span class="material-symbols-outlined text-3xl text-white">pets</span>
                </div>
                <h2 class="mt-4 text-3xl font-bold text-white">
                    PetShop'a Hoş Geldiniz
                </h2>
                <p class="mt-2 text-blue-100 text-sm">
                    Evcil hayvan dünyasına katılın
                </p>
            </div>

            <!-- Form Section -->
            <div class="px-8 py-8">
                <div class="text-center mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">Hesap Oluşturun</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        Zaten hesabınız var mı? 
                        <a href="/auth/login" class="font-medium text-blue-600 hover:text-blue-500 transition-colors">
                            Giriş yapın
                        </a>
                    </p>
                </div>

                <form class="space-y-5" action="/auth/register" method="POST" enctype="multipart/form-data">
                    <?= \Core\CSRF::field() ?>
                    
                    <!-- Role Selection -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">
                            <span class="material-symbols-outlined text-lg align-middle mr-1">badge</span>
                            Hesap Türü
                        </label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="role" value="customer" checked class="peer sr-only" onchange="toggleRoleFields()">
                                <div class="flex flex-col items-center justify-center p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:border-blue-300 transition-all">
                                    <span class="material-symbols-outlined text-3xl mb-2">person</span>
                                    <span class="text-sm font-medium">Müşteri</span>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="role" value="vendor" class="peer sr-only" onchange="toggleRoleFields()">
                                <div class="flex flex-col items-center justify-center p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:border-blue-300 transition-all">
                                    <span class="material-symbols-outlined text-3xl mb-2">storefront</span>
                                    <span class="text-sm font-medium">Satıcı</span>
                                </div>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="role" value="vet" class="peer sr-only" onchange="toggleRoleFields()">
                                <div class="flex flex-col items-center justify-center p-4 border-2 border-gray-200 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:border-blue-300 transition-all">
                                    <span class="material-symbols-outlined text-3xl mb-2">medical_services</span>
                                    <span class="text-sm font-medium">Veteriner</span>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Name Field -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            <span class="material-symbols-outlined text-lg align-middle mr-1">person</span>
                            Ad Soyad
                        </label>
                        <div class="relative">
                            <input id="name" name="name" type="text" autocomplete="name" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                   placeholder="Adınız ve soyadınız"
                                   value="<?= \Core\View::old('name') ?>">
                        </div>
                        <?php if (\Core\View::hasError('name')): ?>
                            <p class="text-sm text-red-600 flex items-center">
                                <span class="material-symbols-outlined text-sm mr-1">error</span>
                                <?= \Core\View::error('name') ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            <span class="material-symbols-outlined text-lg align-middle mr-1">email</span>
                            E-posta Adresi
                        </label>
                        <div class="relative">
                            <input id="email" name="email" type="email" autocomplete="email" required 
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

                    <!-- Phone Field -->
                    <div class="space-y-2">
                        <label for="phone" class="block text-sm font-medium text-gray-700">
                            <span class="material-symbols-outlined text-lg align-middle mr-1">phone</span>
                            Telefon Numarası
                        </label>
                        <div class="relative">
                            <input id="phone" name="phone" type="tel" autocomplete="tel" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                   placeholder="0555 123 45 67"
                                   value="<?= \Core\View::old('phone') ?>">
                        </div>
                        <?php if (\Core\View::hasError('phone')): ?>
                            <p class="text-sm text-red-600 flex items-center">
                                <span class="material-symbols-outlined text-sm mr-1">error</span>
                                <?= \Core\View::error('phone') ?>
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
                            <input id="password" name="password" type="password" autocomplete="new-password" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                   placeholder="En az 6 karakter">
                            <button type="button" onclick="togglePassword('password')" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <span class="material-symbols-outlined" id="password-icon">visibility</span>
                            </button>
                        </div>
                        <?php if (\Core\View::hasError('password')): ?>
                            <p class="text-sm text-red-600 flex items-center">
                                <span class="material-symbols-outlined text-sm mr-1">error</span>
                                <?= \Core\View::error('password') ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Password Confirmation Field -->
                    <div class="space-y-2">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            <span class="material-symbols-outlined text-lg align-middle mr-1">lock_reset</span>
                            Şifre Tekrarı
                        </label>
                        <div class="relative">
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                   placeholder="Şifrenizi tekrar girin">
                            <button type="button" onclick="togglePassword('password_confirmation')" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <span class="material-symbols-outlined" id="password_confirmation-icon">visibility</span>
                            </button>
                        </div>
                        <?php if (\Core\View::hasError('password_confirmation')): ?>
                            <p class="text-sm text-red-600 flex items-center">
                                <span class="material-symbols-outlined text-sm mr-1">error</span>
                                <?= \Core\View::error('password_confirmation') ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Vendor Fields (hidden by default) -->
                    <div id="vendorFields" class="space-y-5 hidden">
                        <div class="border-t-2 border-dashed border-blue-300 pt-5">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <span class="material-symbols-outlined text-xl mr-2 text-blue-600">storefront</span>
                                Satıcı Bilgileri
                            </h4>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="shop_name" class="block text-sm font-medium text-gray-700">
                                        <span class="material-symbols-outlined text-lg align-middle mr-1">business</span>
                                        Mağaza Adı *
                                    </label>
                                    <input id="shop_name" name="shop_name" type="text" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                           placeholder="Mağazanızın adını girin">
                                </div>
                                
                                <div>
                                    <label for="tax_no" class="block text-sm font-medium text-gray-700">
                                        <span class="material-symbols-outlined text-lg align-middle mr-1">receipt_long</span>
                                        Vergi No
                                    </label>
                                    <input id="tax_no" name="tax_no" type="text" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                           placeholder="Vergi numaranız">
                                </div>
                                
                                <div>
                                    <label for="iban" class="block text-sm font-medium text-gray-700">
                                        <span class="material-symbols-outlined text-lg align-middle mr-1">account_balance</span>
                                        IBAN
                                    </label>
                                    <input id="iban" name="iban" type="text" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                           placeholder="TR00 0000 0000 0000 0000 0000 00">
                                </div>
                                
                                <div>
                                    <label for="vendor_documents" class="block text-sm font-medium text-gray-700">
                                        <span class="material-symbols-outlined text-lg align-middle mr-1">description</span>
                                        Belgeler (Yasal Dokümanlar)
                                    </label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition-all">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="vendor_documents" class="relative cursor-pointer rounded-md font-medium text-blue-600 hover:text-blue-500">
                                                    <span>Dosya seçin</span>
                                                    <input id="vendor_documents" name="vendor_documents[]" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" multiple>
                                                </label>
                                                <p class="pl-1">veya sürükleyin</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PDF, JPG, PNG, DOC (Max 10MB per file)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vet Fields (hidden by default) -->
                    <div id="vetFields" class="space-y-5 hidden">
                        <div class="border-t-2 border-dashed border-purple-300 pt-5">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <span class="material-symbols-outlined text-xl mr-2 text-purple-600">medical_services</span>
                                Veteriner Bilgileri
                            </h4>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="clinic_name" class="block text-sm font-medium text-gray-700">
                                        <span class="material-symbols-outlined text-lg align-middle mr-1">local_hospital</span>
                                        Klİnik Adı *
                                    </label>
                                    <input id="clinic_name" name="clinic_name" type="text" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                           placeholder="Kliniğinizin adını girin">
                                </div>
                                
                                <div>
                                    <label for="license_number" class="block text-sm font-medium text-gray-700">
                                        <span class="material-symbols-outlined text-lg align-middle mr-1">badge</span>
                                        Lisans No *
                                    </label>
                                    <input id="license_number" name="license_number" type="text" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                           placeholder="Veterinerlik lisans numaranız">
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="city" class="block text-sm font-medium text-gray-700">
                                            <span class="material-symbols-outlined text-lg align-middle mr-1">location_city</span>
                                            Şehir *
                                        </label>
                                        <input id="city" name="city" type="text" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                               placeholder="Şehir">
                                    </div>
                                    <div>
                                        <label for="district" class="block text-sm font-medium text-gray-700">
                                            <span class="material-symbols-outlined text-lg align-middle mr-1">place</span>
                                            İlçe
                                        </label>
                                        <input id="district" name="district" type="text" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                               placeholder="İlçe">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700">
                                        <span class="material-symbols-outlined text-lg align-middle mr-1">home</span>
                                        Adres *
                                    </label>
                                    <textarea id="address" name="address" rows="2"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                              placeholder="Tam adres"></textarea>
                                </div>
                                
                                <div>
                                    <label for="vet_documents" class="block text-sm font-medium text-gray-700">
                                        <span class="material-symbols-outlined text-lg align-middle mr-1">description</span>
                                        Belgeler (Diploma, Lisans vb.)
                                    </label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-purple-400 transition-all">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="vet_documents" class="relative cursor-pointer rounded-md font-medium text-purple-600 hover:text-purple-500">
                                                    <span>Dosya seçin</span>
                                                    <input id="vet_documents" name="vet_documents[]" type="file" class="sr-only" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" multiple>
                                                </label>
                                                <p class="pl-1">veya sürükleyin</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PDF, JPG, PNG, DOC (Max 10MB per file)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-start space-x-3">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" required
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        </div>
                        <label for="terms" class="text-sm text-gray-600 leading-5">
                            <a href="/terms" class="text-blue-600 hover:text-blue-500 font-medium transition-colors">Kullanım Şartları</a> ve 
                            <a href="/privacy" class="text-blue-600 hover:text-blue-500 font-medium transition-colors">Gizlilik Politikası</a>'nı kabul ediyorum
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]">
                        <span class="flex items-center justify-center">
                            <span class="material-symbols-outlined mr-2">person_add</span>
                            Hesap Oluştur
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
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        field.type = 'password';
        icon.textContent = 'visibility';
    }
}

function toggleRoleFields() {
    const role = document.querySelector('input[name="role"]:checked').value;
    const vendorFields = document.getElementById('vendorFields');
    const vetFields = document.getElementById('vetFields');
    
    // Hide all extra fields first
    vendorFields.classList.add('hidden');
    vetFields.classList.add('hidden');
    
    // Show relevant fields based on role
    if (role === 'vendor') {
        vendorFields.classList.remove('hidden');
    } else if (role === 'vet') {
        vetFields.classList.remove('hidden');
    }
}

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    
    // Password confirmation validation
    function validatePasswordConfirmation() {
        if (password.value !== passwordConfirmation.value) {
            passwordConfirmation.setCustomValidity('Şifreler eşleşmiyor');
        } else {
            passwordConfirmation.setCustomValidity('');
        }
    }
    
    password.addEventListener('input', validatePasswordConfirmation);
    passwordConfirmation.addEventListener('input', validatePasswordConfirmation);
    
    // Form submission
    form.addEventListener('submit', function(e) {
        validatePasswordConfirmation();
        
        // Validate role-specific required fields
        const role = document.querySelector('input[name="role"]:checked').value;
        if (role === 'vendor') {
            const shopName = document.getElementById('shop_name');
            if (!shopName.value.trim()) {
                shopName.setCustomValidity('Mağaza adı gereklidir');
                shopName.reportValidity();
                e.preventDefault();
                return;
            }
        } else if (role === 'vet') {
            const clinicName = document.getElementById('clinic_name');
            const licenseNumber = document.getElementById('license_number');
            const city = document.getElementById('city');
            const address = document.getElementById('address');
            
            let isValid = true;
            if (!clinicName.value.trim()) {
                clinicName.setCustomValidity('Klİnik adı gereklidir');
                clinicName.reportValidity();
                isValid = false;
            }
            if (!licenseNumber.value.trim()) {
                licenseNumber.setCustomValidity('Lisans numarası gereklidir');
                licenseNumber.reportValidity();
                isValid = false;
            }
            if (!city.value.trim()) {
                city.setCustomValidity('Şehir gereklidir');
                city.reportValidity();
                isValid = false;
            }
            if (!address.value.trim()) {
                address.setCustomValidity('Adres gereklidir');
                address.reportValidity();
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                return;
            }
        }
        
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });

    // Social login buttons (placeholder functionality)
    document.querySelectorAll('button[type="button"]').forEach(button => {
        if (button.textContent.includes('Google') || button.textContent.includes('Facebook')) {
            button.addEventListener('click', function() {
                alert('Sosyal medya girişi yakında eklenecek!');
            });
        }
    });
});
</script>
