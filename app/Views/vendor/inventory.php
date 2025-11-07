<?php 
$currentPage = 'logistics';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Stok Yönetimi</h1>
        <p class="mt-2 text-sm text-gray-600">Ürün stoklarınızı kontrol edin ve güncelleyin</p>
    </div>

    <!-- Inventory Stats -->
    <div class="grid grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Toplam Ürün</h3>
            <p class="text-2xl font-bold text-gray-900 mt-2">0</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Düşük Stok</h3>
            <p class="text-2xl font-bold text-red-600 mt-2">0</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Stok Dışı</h3>
            <p class="text-2xl font-bold text-orange-600 mt-2">0</p>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold">Ürün Stokları</h2>
            <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                Toplu Güncelle
            </button>
        </div>

        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <p class="mt-2 text-sm text-gray-500">Stok bilgisi bulunmamaktadır</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

