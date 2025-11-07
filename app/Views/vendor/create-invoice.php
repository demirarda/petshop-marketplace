<?php 
$currentPage = 'advanced-finance';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Yeni Fatura Oluştur</h1>
        <p class="mt-2 text-sm text-gray-600">Fatura detaylarını girin</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="/vendor/advanced-finance/invoices">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Müşteri Adı</label>
                    <input type="text" name="customer_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fatura No</label>
                    <input type="text" name="invoice_number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tutar</label>
                    <input type="number" step="0.01" name="amount" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Vade Tarihi</label>
                    <input type="date" name="due_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
            </div>
            
            <div class="mt-6 flex gap-4">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">
                    Fatura Oluştur
                </button>
                <a href="/vendor/advanced-finance/invoices" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
                    İptal
                </a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>
