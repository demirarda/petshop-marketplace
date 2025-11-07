<?php
$title = $title ?? 'Yeni Kupon Oluştur';
$vendor = $vendor ?? null;
$currentPage = 'marketing';

ob_start();
?>

<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Yeni Kupon Oluştur</h1>
            <p class="text-gray-600">İndirim kuponu oluşturun</p>
        </div>
        <a href="/vendor/marketing/coupons" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            ← Geri Dön
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <form method="POST" action="/vendor/marketing/coupons/store" class="p-6">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
        
        <div class="space-y-6">
            <!-- Basic Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Temel Bilgiler</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kupon Kodu *</label>
                        <input type="text" name="code" required 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Örn: SUMMER2024" maxlength="50">
                        <p class="text-xs text-gray-500 mt-1">Benzersiz bir kupon kodu girin (büyük harf önerilir)</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Tipi *</label>
                        <select name="type" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                onchange="toggleDiscountType(this.value)">
                            <option value="percentage">Yüzde (%)</option>
                            <option value="fixed">Sabit Tutar (₺)</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Discount Value -->
            <div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Değeri *</label>
                        <div class="relative">
                            <input type="number" name="discount_value" required step="0.01" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Örn: 20">
                            <div id="discountSuffix" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-500">
                                %
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                        <input type="text" name="description"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Örn: Yaz indirimi">
                    </div>
                </div>
            </div>
            
            <!-- Dates -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Geçerlilik Tarihleri</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Başlangıç Tarihi</label>
                        <input type="datetime-local" name="start_date"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Boş bırakılırsa hemen başlar</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bitiş Tarihi</label>
                        <input type="datetime-local" name="end_date"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Boş bırakılırsa süresiz olur</p>
                    </div>
                </div>
            </div>
            
            <!-- Limits -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Kullanım Limitleri</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kullanım Limiti</label>
                        <input type="number" name="usage_limit" min="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Örn: 100">
                        <p class="text-xs text-gray-500 mt-1">Boş bırakılırsa sınırsız</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Sipariş Tutarı (₺)</label>
                        <input type="number" name="min_order_amount" step="0.01" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Örn: 100">
                        <p class="text-xs text-gray-500 mt-1">Boş bırakılırsa minimum tutar olmaz</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Maksimum İndirim (₺)</label>
                        <input type="number" name="max_discount_amount" step="0.01" min="0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Örn: 500">
                        <p class="text-xs text-gray-500 mt-1">Yüzde indirimlerde maksimum tutar</p>
                    </div>
                </div>
            </div>
            
            <!-- Status -->
            <div class="border-t border-gray-200 pt-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Kuponu hemen aktif et</span>
                </label>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
            <a href="/vendor/marketing/coupons" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                İptal
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                Kuponu Oluştur
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
ob_start();
?>

<script>
function toggleDiscountType(type) {
    const suffix = document.getElementById('discountSuffix');
    suffix.textContent = type === 'percentage' ? '%' : '₺';
}
</script>

<?php
$additionalScripts = ob_get_clean();
include 'layout.php';
?>
