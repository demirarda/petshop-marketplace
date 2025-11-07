<?php
$title = $title ?? 'Kupon Düzenle';
$coupon = $coupon ?? [];
$vendor = $vendor ?? null;
$currentPage = 'marketing';

ob_start();
?>

<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Kupon Düzenle</h1>
            <p class="text-gray-600">Kupon bilgilerini güncelleyin</p>
        </div>
        <a href="/vendor/marketing/coupons" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            ← Geri Dön
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <form method="POST" action="/vendor/marketing/coupons/<?= $coupon['id'] ?>/update" class="p-6">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
        
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kupon Kodu *</label>
                    <input type="text" name="code" required value="<?= htmlspecialchars($coupon['code'] ?? '') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           maxlength="50">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Tipi *</label>
                    <select name="type" required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="percentage" <?= ($coupon['type'] ?? '') === 'percentage' ? 'selected' : '' ?>>Yüzde (%)</option>
                        <option value="fixed" <?= ($coupon['type'] ?? '') === 'fixed' ? 'selected' : '' ?>>Sabit Tutar (₺)</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Değeri *</label>
                    <input type="number" name="discount_value" required step="0.01" min="0"
                           value="<?= $coupon['discount_value'] ?? '' ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                    <input type="text" name="description" value="<?= htmlspecialchars($coupon['description'] ?? '') ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kullanım Limiti</label>
                    <input type="number" name="usage_limit" min="1" value="<?= $coupon['usage_limit'] ?? '' ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mevcut Kullanım</label>
                    <input type="text" value="<?= $coupon['usage_count'] ?? 0 ?>" disabled
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                </div>
            </div>
            
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" <?= ($coupon['is_active'] ?? 0) ? 'checked' : '' ?>
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Kupon aktif</span>
                </label>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
            <a href="/vendor/marketing/coupons" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                İptal
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                Değişiklikleri Kaydet
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>
