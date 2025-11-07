<?php
$title = $title ?? 'Sadakat Programı';
$loyalty = $loyalty ?? [];
$vendor = $vendor ?? null;
$currentPage = 'marketing';

ob_start();
?>

<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Sadakat Programı</h1>
            <p class="text-gray-600">Müşteri sadakat programınızı yönetin</p>
        </div>
        <a href="/vendor/marketing" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            ← Geri Dön
        </a>
    </div>
</div>

<!-- Loyalty Settings -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-6">Program Ayarları</h3>
    <form method="POST" action="/vendor/marketing/loyalty/update">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Puan Kazanma Oranı</label>
                <input type="number" name="points_per_lira" value="<?= $loyalty['points_per_lira'] ?? 1 ?>" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                <p class="text-xs text-gray-500 mt-1">Her 1 TL harcama için kazanılan puan</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Puan Değeri (TL)</label>
                <input type="number" step="0.01" name="lira_per_point" value="<?= $loyalty['lira_per_point'] ?? 0.01 ?>" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                <p class="text-xs text-gray-500 mt-1">Her 1 puan kaç TL değerinde</p>
            </div>
        </div>
        
        <!-- Tier Settings -->
        <div class="mb-6">
            <h4 class="text-base font-semibold text-gray-900 mb-4">Seviye Ayarları</h4>
            
            <div class="space-y-4">
                <!-- Bronze Tier -->
                <div class="border border-amber-200 rounded-lg p-4 bg-amber-50">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-lg">🥉</span>
                        <h5 class="font-semibold text-gray-900">Bronz Seviye</h5>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Harcama</label>
                            <input type="number" name="tier_1_threshold" value="<?= $loyalty['tier_1_threshold'] ?? 0 ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ek İndirim (%)</label>
                            <input type="number" name="tier_1_discount" value="<?= $loyalty['tier_1_discount'] ?? 5 ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Seviye Adı</label>
                            <input type="text" name="tier_1_name" value="<?= $loyalty['tier_1_name'] ?? 'Bronze' ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>
                </div>
                
                <!-- Silver Tier -->
                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-lg">🥈</span>
                        <h5 class="font-semibold text-gray-900">Gümüş Seviye</h5>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Harcama</label>
                            <input type="number" name="tier_2_threshold" value="<?= $loyalty['tier_2_threshold'] ?? 500 ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ek İndirim (%)</label>
                            <input type="number" name="tier_2_discount" value="<?= $loyalty['tier_2_discount'] ?? 10 ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Seviye Adı</label>
                            <input type="text" name="tier_2_name" value="<?= $loyalty['tier_2_name'] ?? 'Silver' ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>
                </div>
                
                <!-- Gold Tier -->
                <div class="border border-yellow-200 rounded-lg p-4 bg-yellow-50">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-lg">🥇</span>
                        <h5 class="font-semibold text-gray-900">Altın Seviye</h5>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Harcama</label>
                            <input type="number" name="tier_3_threshold" value="<?= $loyalty['tier_3_threshold'] ?? 1000 ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ek İndirim (%)</label>
                            <input type="number" name="tier_3_discount" value="<?= $loyalty['tier_3_discount'] ?? 15 ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Seviye Adı</label>
                            <input type="text" name="tier_3_name" value="<?= $loyalty['tier_3_name'] ?? 'Gold' ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex justify-end">
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium">
                Ayarları Kaydet
            </button>
        </div>
    </form>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Toplam Üye</div>
        <div class="text-2xl font-bold text-purple-600 mt-2"><?= $loyalty['total_members'] ?? 0 ?></div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Verilen Puan</div>
        <div class="text-2xl font-bold text-blue-600 mt-2"><?= number_format($loyalty['total_points_issued'] ?? 0) ?></div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Kullanılan Puan</div>
        <div class="text-2xl font-bold text-green-600 mt-2"><?= number_format($loyalty['total_points_redeemed'] ?? 0) ?></div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-sm font-medium text-gray-600">Ortalama Puan</div>
        <div class="text-2xl font-bold text-orange-600 mt-2"><?= number_format($loyalty['avg_points_per_member'] ?? 0) ?></div>
    </div>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>
