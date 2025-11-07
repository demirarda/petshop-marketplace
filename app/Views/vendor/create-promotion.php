<?php
$title = $title ?? 'Yeni Promosyon Oluştur';
$vendor = $vendor ?? null;
$currentPage = 'marketing';

ob_start();
?>

<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Yeni Promosyon Oluştur</h1>
            <p class="text-gray-600">Ürünleriniz için indirim kampanyası oluşturun</p>
        </div>
        <a href="/vendor/marketing/promotions" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            ← Geri Dön
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <form method="POST" action="/vendor/marketing/promotions/store" class="p-6">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
        
        <div class="space-y-6">
            <!-- Basic Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Temel Bilgiler</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Promosyon Adı *</label>
                        <input type="text" name="name" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                               placeholder="Örn: Yaz Kampanyası 2024">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Oranı (%) *</label>
                        <input type="number" name="discount_percentage" required min="1" max="100"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                               placeholder="Örn: 20">
                    </div>
                </div>
            </div>
            
            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                          placeholder="Promosyon hakkında kısa açıklama yazın..."></textarea>
            </div>
            
            <!-- Dates -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tarih Ayarları</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Başlangıç Tarihi *</label>
                        <input type="datetime-local" name="start_date" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bitiş Tarihi *</label>
                        <input type="datetime-local" name="end_date" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>
            </div>
            
            <!-- Settings -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Ayarlar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Sipariş Tutarı (₺)</label>
                        <input type="number" name="min_order_amount" step="0.01" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                               placeholder="Örn: 100">
                        <p class="text-xs text-gray-500 mt-1">Boş bırakılırsa minimum tutar olmaz</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Maksimum İndirim Tutarı (₺)</label>
                        <input type="number" name="max_discount_amount" step="0.01" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                               placeholder="Örn: 500">
                        <p class="text-xs text-gray-500 mt-1">Boş bırakılırsa maksimum tutar olmaz</p>
                    </div>
                </div>
            </div>
            
            <!-- Status -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked
                           class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <span class="ml-2 text-sm text-gray-700">Promosyonu hemen aktif et</span>
                </label>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
            <a href="/vendor/marketing/promotions" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                İptal
            </a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium">
                Promosyonu Oluştur
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>
