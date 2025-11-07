<?php
$title = $title ?? 'Gelişmiş Finansal Yönetim';
$finance = $finance ?? [];
$vendor = $vendor ?? null;
$currentPage = 'advanced-finance';

ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Gelişmiş Finansal Yönetim</h1>
    <p class="text-gray-600">İşletmenizin finansal durumunu detaylı olarak yönetin</p>
</div>

<!-- Financial Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Gelir</p>
                <p class="text-2xl font-bold text-gray-900">₺<?= number_format($finance['total_revenue'] ?? 0, 2) ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Gider</p>
                <p class="text-2xl font-bold text-gray-900">₺<?= number_format($finance['total_expenses'] ?? 0, 2) ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Net Kar</p>
                <p class="text-2xl font-bold text-gray-900">₺<?= number_format(($finance['total_revenue'] ?? 0) - ($finance['total_expenses'] ?? 0), 2) ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Kar Marjı</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($finance['profit_margin'] ?? 0, 1) ?>%</p>
            </div>
        </div>
    </div>
</div>

<!-- Features -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Nakit Akışı</h3>
            <div class="p-2 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Gelir ve gider akışınızı izleyin</p>
        <a href="/vendor/advanced-finance/cashflow" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Görüntüle
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Faturalar</h3>
            <div class="p-2 bg-green-100 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Fatura oluşturun ve yönetin</p>
        <a href="/vendor/advanced-finance/invoices" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Görüntüle
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Vergi Yönetimi</h3>
            <div class="p-2 bg-purple-100 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Vergi hesaplamalarını otomatikleştirin</p>
        <a href="/vendor/advanced-finance/taxes" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Görüntüle
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</div>

<!-- Additional Features -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Gider Yönetimi</h3>
            <a href="/vendor/advanced-finance/expenses" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                Tümünü Gör →
            </a>
        </div>
        <p class="text-gray-600 mb-4">İşletme giderlerinizi kategorize edin ve takip edin</p>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div>
                    <p class="font-medium text-gray-900">Malzeme Giderleri</p>
                    <p class="text-sm text-gray-500">Son 30 gün</p>
                </div>
                <span class="text-lg font-bold text-gray-900">₺<?= number_format($finance['material_expenses'] ?? 0, 2) ?></span>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div>
                    <p class="font-medium text-gray-900">Kargo Giderleri</p>
                    <p class="text-sm text-gray-500">Son 30 gün</p>
                </div>
                <span class="text-lg font-bold text-gray-900">₺<?= number_format($finance['shipping_expenses'] ?? 0, 2) ?></span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Finansal Raporlar</h3>
            <a href="/vendor/advanced-finance/reports" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                Tümünü Gör →
            </a>
        </div>
        <p class="text-gray-600 mb-4">Detaylı finansal raporlar oluşturun</p>
        <div class="space-y-2">
            <button onclick="generateReport('profit-loss')" class="w-full text-left p-3 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                <p class="font-medium text-gray-900">Gelir-Gider Raporu</p>
                <p class="text-sm text-gray-500">Aylık kar/zarar analizi</p>
            </button>
            <button onclick="generateReport('balance-sheet')" class="w-full text-left p-3 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                <p class="font-medium text-gray-900">Bilanço Raporu</p>
                <p class="text-sm text-gray-500">Varlık ve yükümlülükler</p>
            </button>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
function generateReport(type) {
    const reportNames = {
        'profit-loss': 'Gelir-Gider Raporu',
        'balance-sheet': 'Bilanço Raporu'
    };
    
    alert(`${reportNames[type]} oluşturuluyor...\n\nRapor hazırlandığında e-posta adresinize gönderilecektir.`);
    
    // In real implementation, this would trigger a background job
    // fetch(`/vendor/advanced-finance/reports/generate?type=${type}`, {
    //     method: 'POST',
    //     headers: { 'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?? '' ?>' }
    // });
}
</script>
<?php
$additionalScripts = ob_get_clean();
include 'layout.php';
?>