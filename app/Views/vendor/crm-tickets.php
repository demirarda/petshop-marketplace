<?php 
$currentPage = 'crm';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Destek Talepleri</h1>
            <p class="mt-2 text-sm text-gray-600">Müşteri destek taleplerini görüntüleyin ve yanıtlayın</p>
        </div>
        <a href="/vendor/crm/tickets/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
            + Yeni Talep Oluştur
        </a>
    </div>

    <!-- Ticket Stats -->
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <p class="text-sm text-gray-600">Açık</p>
            <p class="text-2xl font-bold text-yellow-600">0</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <p class="text-sm text-gray-600">Devam Eden</p>
            <p class="text-2xl font-bold text-blue-600">0</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <p class="text-sm text-gray-600">Çözüldü</p>
            <p class="text-2xl font-bold text-green-600">0</p>
        </div>
        <div class="bg-white p-4 rounded-lg shadow-sm">
            <p class="text-sm text-gray-600">Kapalı</p>
            <p class="text-2xl font-bold text-gray-600">0</p>
        </div>
    </div>

    <!-- Tickets List -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-semibold mb-4">Talepler</h2>
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
            </svg>
            <p class="mt-2 text-sm text-gray-500">Henüz destek talebi bulunmamaktadır</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

