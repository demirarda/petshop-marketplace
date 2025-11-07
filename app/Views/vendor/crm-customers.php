<?php 
$currentPage = 'crm';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Müşteri Listesi</h1>
        <p class="mt-2 text-sm text-gray-600">Müşterilerinizi görüntüleyin ve yönetin</p>
    </div>

    <!-- Customer Stats -->
    <div class="grid grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Toplam Müşteri</h3>
            <p class="text-2xl font-bold text-gray-900 mt-2">0</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Aktif Müşteri</h3>
            <p class="text-2xl font-bold text-green-600 mt-2">0</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Yeni Müşteri (Bu Ay)</h3>
            <p class="text-2xl font-bold text-blue-600 mt-2">0</p>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold mb-4">Müşteriler</h2>
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <p class="mt-2 text-sm text-gray-500">Müşteri bulunmamaktadır</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

