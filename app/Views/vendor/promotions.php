<?php
$title = $title ?? 'Promosyon Yönetimi';
$promotions = $promotions ?? [];
$vendor = $vendor ?? null;
$currentPage = 'marketing';

ob_start();
?>

<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Promosyon Yönetimi</h1>
            <p class="text-gray-600">Ürünleriniz için promosyon kampanyaları oluşturun ve yönetin</p>
        </div>
        <a href="/vendor/marketing" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            ← Geri Dön
        </a>
    </div>
</div>

<!-- Create Promotion Button -->
<div class="mb-6">
    <a href="/vendor/marketing/promotions/create" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg text-sm font-medium inline-block">
        + Yeni Promosyon Oluştur
    </a>
</div>

<!-- Promotions List -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Aktif Promosyonlar</h3>
    </div>
    <div class="p-6">
        <?php if (!empty($promotions)): ?>
            <div class="space-y-4">
                <?php foreach ($promotions as $promotion): ?>
                    <div class="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h4 class="text-lg font-semibold text-gray-900"><?= htmlspecialchars($promotion['name']) ?></h4>
                                    <span class="px-3 py-1 text-xs rounded-full <?= $promotion['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                        <?= $promotion['is_active'] ? 'Aktif' : 'Pasif' ?>
                                    </span>
                                </div>
                                <p class="text-gray-600 mb-2"><?= htmlspecialchars($promotion['description']) ?></p>
                                <div class="flex items-center gap-4 text-sm text-gray-500">
                                    <span>İndirim: %<?= $promotion['discount_percentage'] ?></span>
                                    <span>•</span>
                                    <span>Başlangıç: <?= date('d.m.Y', strtotime($promotion['start_date'])) ?></span>
                                    <span>•</span>
                                    <span>Bitiş: <?= date('d.m.Y', strtotime($promotion['end_date'])) ?></span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <a href="/vendor/marketing/promotions/<?= $promotion['id'] ?>/edit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                                    Düzenle
                                </a>
                                <form method="POST" action="/vendor/marketing/promotions/<?= $promotion['id'] ?>/delete" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                    <button type="submit" onclick="return confirm('Bu promosyonu silmek istediğinize emin misiniz?')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Promosyon Bulunamadı</h3>
                <p class="mt-1 text-sm text-gray-500">Henüz hiç promosyon oluşturmadınız.</p>
                <div class="mt-6">
                    <a href="/vendor/marketing/promotions/create" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                        + Yeni Promosyon Oluştur
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Toplam Promosyon</div>
        <div class="text-2xl font-bold text-gray-900 mt-2"><?= count($promotions) ?></div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Aktif Promosyon</div>
        <div class="text-2xl font-bold text-green-600 mt-2">
            <?= count(array_filter($promotions, fn($p) => $p['is_active'])) ?>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Pasif Promosyon</div>
        <div class="text-2xl font-bold text-gray-600 mt-2">
            <?= count(array_filter($promotions, fn($p) => !$p['is_active'])) ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>
