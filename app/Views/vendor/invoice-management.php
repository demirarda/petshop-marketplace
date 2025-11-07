<?php 
$currentPage = 'advanced-finance';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Fatura Yönetimi</h1>
        <p class="mt-2 text-sm text-gray-600">Faturalarınızı oluşturun ve yönetin</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-semibold">Fatura Listesi</h2>
            <a href="/vendor/advanced-finance/invoices/create" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                Yeni Fatura Oluştur
            </a>
        </div>

        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <p class="mt-2 text-sm text-gray-500">Henüz fatura bulunmamaktadır</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>
