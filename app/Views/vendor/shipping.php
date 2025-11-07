<?php 
$currentPage = 'logistics';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kargo Yönetimi</h1>
            <p class="mt-2 text-sm text-gray-600">Gönderilerinizi takip edin ve yönetin</p>
        </div>
        <a href="/vendor/logistics/shipping/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
            + Yeni Gönderi Oluştur
        </a>
    </div>

    <!-- Shipment Stats -->
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <p class="text-sm text-gray-600">Beklemede</p>
            <p class="text-2xl font-bold text-yellow-600">0</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <p class="text-sm text-gray-600">Hazırlanıyor</p>
            <p class="text-2xl font-bold text-blue-600">0</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <p class="text-sm text-gray-600">Kargoda</p>
            <p class="text-2xl font-bold text-purple-600">0</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <p class="text-sm text-gray-600">Teslim Edildi</p>
            <p class="text-2xl font-bold text-green-600">0</p>
        </div>
    </div>

    <!-- Shipments List -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold mb-4">Gönderiler</h2>
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <p class="mt-2 text-sm text-gray-500">Henüz gönderi bulunmamaktadır</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

