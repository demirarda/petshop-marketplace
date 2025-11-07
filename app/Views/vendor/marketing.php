<?php
$title = $title ?? 'Pazarlama Araçları';
$marketing = $marketing ?? [];
$vendor = $vendor ?? null;
$currentPage = 'marketing';

// Start capturing additional head content
ob_start();
?>

<style>
    .marketing-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .marketing-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .marketing-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }
</style>
<?php
$additionalHead = ob_get_clean();

// Start capturing content
ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Pazarlama Araçları</h1>
    <p class="text-gray-600">İşletmenizi büyütmek için güçlü pazarlama araçlarını kullanın</p>
</div>

<!-- Marketing Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="marketing-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="marketing-icon bg-blue-500">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Aktif Promosyonlar</p>
                <p class="text-2xl font-bold text-gray-900"><?= count($marketing['active_promotions'] ?? []) ?></p>
            </div>
        </div>
    </div>

    <div class="marketing-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="marketing-icon bg-green-500">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M7 4V2C7 1.45 7.45 1 8 1H16C16.55 1 17 1.45 17 2V4H20C20.55 4 21 4.45 21 5S20.55 6 20 6H19V19C19 20.1 18.1 21 17 21H7C5.9 21 5 20.1 5 19V6H4C3.45 6 3 5.55 3 5S3.45 4 4 4H7ZM9 3V4H15V3H9ZM7 6V19H17V6H7Z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Kullanılan Kuponlar</p>
                <p class="text-2xl font-bold text-gray-900"><?= $marketing['coupons_used'] ?? 0 ?></p>
            </div>
        </div>
    </div>

    <div class="marketing-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="marketing-icon bg-purple-500">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Sadakat Puanı</p>
                <p class="text-2xl font-bold text-gray-900"><?= $marketing['loyalty_score'] ?? 0 ?></p>
            </div>
        </div>
    </div>

    <div class="marketing-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="marketing-icon bg-red-500">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">E-posta Açılma Oranı</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($marketing['email_open_rate'] ?? 0, 1) ?>%</p>
            </div>
        </div>
    </div>
</div>

<!-- Marketing Tools -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Promotions -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Promosyonlar</h3>
            <a href="/vendor/marketing/promotions" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                Promosyonları Yönet
            </a>
        </div>
        <div class="space-y-4">
            <?php if (!empty($marketing['active_promotions'])): ?>
                <?php foreach ($marketing['active_promotions'] as $promotion): ?>
                    <div class="border rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-gray-900"><?= htmlspecialchars($promotion['name']) ?></h4>
                                <p class="text-sm text-gray-600"><?= htmlspecialchars($promotion['description']) ?></p>
                                <p class="text-xs text-gray-500"><?= date('d.m.Y', strtotime($promotion['start_date'])) ?> - <?= date('d.m.Y', strtotime($promotion['end_date'])) ?></p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full <?= $promotion['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                <?= ucfirst($promotion['status']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Henüz aktif promosyon bulunmuyor</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Coupons -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Kuponlar</h3>
            <a href="/vendor/marketing/coupons" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                Kuponları Yönet
            </a>
        </div>
        <div class="space-y-4">
            <?php if (!empty($marketing['coupons'])): ?>
                <?php foreach ($marketing['coupons'] as $coupon): ?>
                    <div class="border rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-gray-900"><?= htmlspecialchars($coupon['code']) ?></h4>
                                <p class="text-sm text-gray-600"><?= htmlspecialchars($coupon['description']) ?></p>
                                <p class="text-xs text-gray-500">İndirim: %<?= $coupon['discount_percentage'] ?></p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full <?= $coupon['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                <?= ucfirst($coupon['status']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">Henüz kupon bulunmuyor</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Loyalty Program -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-900">Sadakat Programı</h3>
            <a href="/vendor/marketing/loyalty" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                Ayarları Düzenle
            </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center">
            <div class="text-2xl font-bold text-purple-600"><?= $marketing['loyalty_members'] ?? 0 ?></div>
            <div class="text-sm text-gray-600">Aktif Üye</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-purple-600"><?= number_format($marketing['loyalty_points_issued'] ?? 0) ?></div>
            <div class="text-sm text-gray-600">Verilen Puan</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-purple-600"><?= number_format($marketing['loyalty_points_redeemed'] ?? 0) ?></div>
            <div class="text-sm text-gray-600">Kullanılan Puan</div>
        </div>
    </div>
</div>

<!-- Email Campaigns -->
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-900">E-posta Kampanyaları</h3>
        <a href="/vendor/marketing/email-campaigns/create" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            Yeni Kampanya
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center p-4 bg-gray-50 rounded-lg">
            <div class="text-2xl font-bold text-gray-900"><?= $marketing['email_subscribers'] ?? 0 ?></div>
            <div class="text-sm text-gray-600">Abone Sayısı</div>
        </div>
        <div class="text-center p-4 bg-gray-50 rounded-lg">
            <div class="text-2xl font-bold text-gray-900"><?= number_format($marketing['email_open_rate'] ?? 0, 1) ?>%</div>
            <div class="text-sm text-gray-600">Açılma Oranı</div>
        </div>
        <div class="text-center p-4 bg-gray-50 rounded-lg">
            <div class="text-2xl font-bold text-gray-900"><?= number_format($marketing['email_click_rate'] ?? 0, 1) ?>%</div>
            <div class="text-sm text-gray-600">Tıklama Oranı</div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>