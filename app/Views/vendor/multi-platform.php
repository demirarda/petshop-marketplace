<?php
$title = $title ?? 'Çoklu Platform Desteği';
$platforms = $platforms ?? [];
$vendor = $vendor ?? null;
$currentPage = 'multi-platform';

ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Çoklu Platform Desteği</h1>
    <p class="text-gray-600">Ürünlerinizi farklı platformlarda satın</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Bağlı Platformlar</h3>
        <p class="text-2xl font-bold text-blue-600 mt-2"><?= $platforms['connected_count'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Senkronize Ürün</h3>
        <p class="text-2xl font-bold text-green-600 mt-2"><?= $platforms['synced_products'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Platform Siparişleri</h3>
        <p class="text-2xl font-bold text-purple-600 mt-2"><?= $platforms['platform_orders'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">API Çağrıları</h3>
        <p class="text-2xl font-bold text-orange-600 mt-2"><?= $platforms['api_calls'] ?? 0 ?></p>
    </div>
</div>

<div class="bg-gradient-to-r from-violet-500 to-purple-500 rounded-lg shadow-lg p-8 text-center text-white">
    <h2 class="text-2xl font-bold mb-2">Platform Entegrasyonları Yakında!</h2>
    <p class="text-white/90">Trendyol, Hepsiburada, Amazon gibi platformlara entegrasyon özellikleri geliyor.</p>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>