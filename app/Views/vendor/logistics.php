<?php
$title = $title ?? 'Lojistik ve Tedarik Zinciri';
$logistics = $logistics ?? [];
$vendor = $vendor ?? null;
$currentPage = 'logistics';

ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Lojistik ve Tedarik Zinciri</h1>
    <p class="text-gray-600">Kargo, stok ve tedarikçi yönetimi</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">📦 Kargo Yönetimi</h3>
        <p class="text-gray-600 mb-4">Gönderileri takip edin</p>
        <div class="text-2xl font-bold text-blue-600"><?= $logistics['total_shipments'] ?? 0 ?></div>
        <div class="text-sm text-gray-500">Toplam Gönderi</div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">📊 Stok Yönetimi</h3>
        <p class="text-gray-600 mb-4">Stok seviyelerini kontrol edin</p>
        <div class="text-2xl font-bold text-green-600"><?= $logistics['total_products'] ?? 0 ?></div>
        <div class="text-sm text-gray-500">Ürün Stoğu</div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">🏭 Tedarikçiler</h3>
        <p class="text-gray-600 mb-4">Tedarikçilerinizi yönetin</p>
        <div class="text-2xl font-bold text-purple-600"><?= $logistics['total_suppliers'] ?? 0 ?></div>
        <div class="text-sm text-gray-500">Tedarikçi</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Kargo Yönetimi</h3>
            <div class="p-2 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Gönderilerinizi takip edin ve yönetin</p>
        <a href="/vendor/logistics/shipping" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Yönet
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Stok Yönetimi</h3>
            <div class="p-2 bg-green-100 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Envanter seviyelerini kontrol edin</p>
        <a href="/vendor/logistics/inventory" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Yönet
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Tedarikçiler</h3>
            <div class="p-2 bg-purple-100 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Tedarikçilerinizi yönetin</p>
        <a href="/vendor/logistics/suppliers" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Yönet
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Son Gönderiler</h3>
        <?php if (!empty($recentShipments)): ?>
            <div class="space-y-3">
                <?php foreach (array_slice($recentShipments, 0, 5) as $shipment): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">#<?= $shipment['tracking_number'] ?? 'N/A' ?></p>
                            <p class="text-sm text-gray-500"><?= $shipment['carrier'] ?? 'N/A' ?></p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                            <?= ucfirst($shipment['status'] ?? 'pending') ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <p>Henüz gönderi bulunmuyor</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Düşük Stoklu Ürünler</h3>
        <?php if (!empty($lowStockItems)): ?>
            <div class="space-y-3">
                <?php foreach (array_slice($lowStockItems, 0, 5) as $item): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900"><?= $item['title'] ?? 'N/A' ?></p>
                            <p class="text-sm text-gray-500">Stok: <?= $item['stock'] ?? 0 ?></p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                            Düşük Stok
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>Tüm ürünler yeterli stokta</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>