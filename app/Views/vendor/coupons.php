<?php
$title = $title ?? 'Kupon Yönetimi';
$coupons = $coupons ?? [];
$vendor = $vendor ?? null;
$currentPage = 'marketing';

ob_start();
?>

<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Kupon Yönetimi</h1>
            <p class="text-gray-600">İndirim kuponları oluşturun ve yönetin</p>
        </div>
        <a href="/vendor/marketing" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            ← Geri Dön
        </a>
    </div>
</div>

<!-- Create Coupon Button -->
<div class="mb-6">
    <a href="/vendor/marketing/coupons/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-medium inline-block">
        + Yeni Kupon Oluştur
    </a>
</div>

<!-- Coupons List -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Kuponlar</h3>
    </div>
    <div class="p-6">
        <?php if (!empty($coupons)): ?>
            <div class="space-y-4">
                <?php foreach ($coupons as $coupon): ?>
                    <div class="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h4 class="text-lg font-semibold text-gray-900"><?= htmlspecialchars($coupon['code']) ?></h4>
                                    <span class="px-3 py-1 text-xs rounded-full <?= $coupon['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                        <?= $coupon['is_active'] ? 'Aktif' : 'Pasif' ?>
                                    </span>
                                </div>
                                <p class="text-gray-600 mb-2"><?= htmlspecialchars($coupon['description'] ?? '') ?></p>
                                <div class="flex items-center gap-4 text-sm text-gray-500">
                                    <span>İndirim: 
                                        <?php if ($coupon['type'] === 'percentage'): ?>
                                            %<?= $coupon['discount_value'] ?>
                                        <?php else: ?>
                                            ₺<?= number_format($coupon['discount_value'], 2) ?>
                                        <?php endif; ?>
                                    </span>
                                    <span>•</span>
                                    <span>Kullanım: <?= $coupon['usage_count'] ?? 0 ?> / <?= $coupon['usage_limit'] ?? '∞' ?></span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <a href="/vendor/marketing/coupons/<?= $coupon['id'] ?>/edit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                                    Düzenle
                                </a>
                                <form method="POST" action="/vendor/marketing/coupons/<?= $coupon['id'] ?>/delete" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                    <button type="submit" onclick="return confirm('Bu kuponu silmek istediğinize emin misiniz?')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                                        Sil
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Kupon Bulunamadı</h3>
                <p class="mt-1 text-sm text-gray-500">Henüz hiç kupon oluşturmadınız.</p>
                <div class="mt-6">
                    <a href="/vendor/marketing/coupons/create" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        + Yeni Kupon Oluştur
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Toplam Kupon</div>
        <div class="text-2xl font-bold text-gray-900 mt-2"><?= count($coupons) ?></div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Aktif Kupon</div>
        <div class="text-2xl font-bold text-green-600 mt-2">
            <?= count(array_filter($coupons, fn($c) => $c['is_active'])) ?>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Toplam Kullanım</div>
        <div class="text-2xl font-bold text-blue-600 mt-2">
            <?= array_sum(array_column($coupons, 'usage_count')) ?>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Toplam İndirim</div>
        <div class="text-2xl font-bold text-purple-600 mt-2">
            ₺<?= number_format(array_sum(array_map(fn($c) => ($c['usage_count'] ?? 0) * $c['discount_value'], $coupons)), 2) ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>
