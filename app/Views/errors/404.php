<?php
$title = 'Sayfa Bulunamadı';
http_response_code(404);
?>

<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 text-center">
        <div>
            <div class="mx-auto h-24 w-24 flex items-center justify-center rounded-full bg-red-100">
                <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
            </div>
            <h2 class="mt-6 text-center text-6xl font-extrabold text-gray-900">
                404
            </h2>
            <h3 class="mt-2 text-center text-2xl font-bold text-gray-900">
                Sayfa Bulunamadı
            </h3>
            <p class="mt-4 text-center text-lg text-gray-600">
                Aradığınız sayfa mevcut değil veya taşınmış olabilir.
            </p>
        </div>

        <div class="space-y-4">
            <a href="/" class="btn btn-primary w-full">
                <i class="fas fa-home mr-2"></i>
                Ana Sayfaya Dön
            </a>
            
            <button onclick="history.back()" class="btn btn-outline w-full">
                <i class="fas fa-arrow-left mr-2"></i>
                Geri Dön
            </button>
        </div>

        <div class="text-center">
            <p class="text-sm text-gray-500">
                Sorun devam ederse, lütfen 
                <a href="/contact" class="text-blue-600 hover:text-blue-500">bizimle iletişime geçin</a>
            </p>
        </div>
    </div>
</div>
