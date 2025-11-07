<?php
$title = 'Erişim Reddedildi';
http_response_code(403);
?>

<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 text-center">
        <div>
            <div class="mx-auto h-24 w-24 flex items-center justify-center rounded-full bg-red-100">
                <i class="fas fa-ban text-4xl text-red-600"></i>
            </div>
            <h2 class="mt-6 text-center text-6xl font-extrabold text-gray-900">
                403
            </h2>
            <h3 class="mt-2 text-center text-2xl font-bold text-gray-900">
                Erişim Reddedildi
            </h3>
            <p class="mt-4 text-center text-lg text-gray-600">
                Bu sayfaya erişim yetkiniz bulunmamaktadır.
            </p>
        </div>

        <div class="space-y-4">
            <a href="/" class="btn btn-primary w-full">
                <i class="fas fa-home mr-2"></i>
                Ana Sayfaya Dön
            </a>
            
            <?php if (!\Core\Auth::check()): ?>
                <a href="/auth/login" class="btn btn-outline w-full">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Giriş Yap
                </a>
            <?php endif; ?>
        </div>

        <div class="text-center">
            <p class="text-sm text-gray-500">
                Sorun devam ederse, lütfen 
                <a href="/contact" class="text-blue-600 hover:text-blue-500">bizimle iletişime geçin</a>
            </p>
        </div>
    </div>
</div>
