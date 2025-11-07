<?php 
$currentPage = 'logistics';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tedarikçi Yönetimi</h1>
            <p class="mt-2 text-sm text-gray-600">Tedarikçilerinizi görüntüleyin ve yönetin</p>
        </div>
        <a href="/vendor/logistics/suppliers/create" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium">
            + Yeni Tedarikçi Ekle
        </a>
    </div>

    <!-- Supplier Stats -->
    <div class="grid grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Toplam Tedarikçi</h3>
            <p class="text-2xl font-bold text-gray-900 mt-2">0</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Aktif Tedarikçi</h3>
            <p class="text-2xl font-bold text-green-600 mt-2">0</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Ortalama Teslimat Süresi</h3>
            <p class="text-2xl font-bold text-blue-600 mt-2">0 gün</p>
        </div>
    </div>

    <!-- Suppliers List -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold mb-4">Tedarikçiler</h2>
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <p class="mt-2 text-sm text-gray-500">Henüz tedarikçi bulunmamaktadır</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

