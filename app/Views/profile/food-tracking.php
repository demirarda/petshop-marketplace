<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">🤖 AI Mama Takibi</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">Hayvanlarınızın beslenme programını AI ile takip edin</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-semibold">
                    <?= count($trackings) ?> Aktif Takip
                </span>
            </div>
        </div>

        <?php if (empty($trackings)): ?>
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="inline-block p-8 bg-white dark:bg-gray-800 rounded-2xl shadow-sm">
                    <span class="material-symbols-outlined text-8xl text-gray-300 dark:text-gray-600 mb-4 block">psychology</span>
                    <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300 mb-2">AI Mama Takibi Başlamadı</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-md mx-auto">
                        Mama siparişi verdiğinizde AI takibi otomatik olarak başlar. Hayvanlarınızın beslenme programı AI tarafından optimize edilir.
                    </p>
                    <a href="/products/catalog" 
                       class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary/90 transition-colors">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        Mama Siparişi Ver
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Tracking Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                <?php foreach ($trackings as $tracking): ?>
                    <?php
                    $trackingObj = new \App\Models\PetFoodTracking($tracking);
                    $daysRemaining = $trackingObj->getDaysRemaining();
                    $consumptionPercentage = $trackingObj->getConsumptionPercentage();
                    $isLowStock = $consumptionPercentage >= 80;
                    $isAlmostEmpty = $consumptionPercentage >= 90;
                    ?>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                        <!-- Status Bar -->
                        <div class="h-2 bg-gradient-to-r <?= $isAlmostEmpty ? 'from-red-500 to-red-600' : ($isLowStock ? 'from-yellow-500 to-orange-500' : 'from-green-500 to-blue-500') ?>"></div>
                        
                        <!-- Header -->
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                        <?= htmlspecialchars($tracking['pet_name']) ?>
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        <?= htmlspecialchars($tracking['product_name']) ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <?php if ($isAlmostEmpty): ?>
                                        <span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 px-2 py-1 rounded-full text-xs font-semibold">
                                            ⚠️ Az Kaldı
                                        </span>
                                    <?php elseif ($isLowStock): ?>
                                        <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 px-2 py-1 rounded-full text-xs font-semibold">
                                            📉 Düşük Stok
                                        </span>
                                    <?php else: ?>
                                        <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-2 py-1 rounded-full text-xs font-semibold">
                                            ✅ Normal
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mb-4">
                                <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mb-1">
                                    <span>Kullanım</span>
                                    <span><?= number_format($consumptionPercentage, 1) ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="h-2 rounded-full transition-all duration-300 <?= $isAlmostEmpty ? 'bg-red-500' : ($isLowStock ? 'bg-yellow-500' : 'bg-green-500') ?>" 
                                         style="width: <?= $consumptionPercentage ?>%"></div>
                                </div>
                            </div>

                            <!-- Stats Grid -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Günlük Porsiyon</p>
                                    <p class="font-bold text-gray-900 dark:text-white"><?= number_format($tracking['daily_portion'], 1) ?>g</p>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Kalan Gün</p>
                                    <p class="font-bold text-gray-900 dark:text-white"><?= $daysRemaining ?> gün</p>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Kalan Ağırlık</p>
                                    <p class="font-bold text-gray-900 dark:text-white"><?= number_format($tracking['current_remaining_weight'], 1) ?>kg</p>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Tahmini Bitiş</p>
                                    <p class="font-bold text-gray-900 dark:text-white"><?= date('d M', strtotime($tracking['estimated_end_date'])) ?></p>
                                </div>
                            </div>

                            <!-- AI Notes -->
                            <?php if ($tracking['ai_notes']): ?>
                                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 mb-4">
                                    <p class="text-xs font-semibold text-blue-800 dark:text-blue-200 mb-1 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">psychology</span>
                                        AI Önerisi
                                    </p>
                                    <p class="text-sm text-blue-700 dark:text-blue-300"><?= htmlspecialchars($tracking['ai_notes']) ?></p>
                                </div>
                            <?php endif; ?>

                            <!-- Actions -->
                            <div class="flex gap-2">
                                <a href="/profile/food-tracking/<?= $tracking['id'] ?>" 
                                   class="flex-1 text-center bg-primary text-white py-2 rounded-lg font-medium hover:bg-primary/90 transition-colors">
                                    Detay
                                </a>
                                <button onclick="logConsumption(<?= $tracking['id'] ?>)" 
                                        class="flex-1 text-center bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 rounded-lg font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                    Tüketim Kaydet
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Quick Actions -->
            <div class="mt-8 bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">auto_awesome</span>
                    AI Özellikleri
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                        <span class="material-symbols-outlined text-3xl text-blue-600 dark:text-blue-400 mb-2 block">schedule</span>
                        <h4 class="font-semibold text-blue-900 dark:text-blue-200">Beslenme Programı</h4>
                        <p class="text-sm text-blue-700 dark:text-blue-300">AI önerilen öğün saatleri</p>
                    </div>
                    <div class="text-center p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                        <span class="material-symbols-outlined text-3xl text-green-600 dark:text-green-400 mb-2 block">notifications</span>
                        <h4 class="font-semibold text-green-900 dark:text-green-200">Akıllı Bildirimler</h4>
                        <p class="text-sm text-green-700 dark:text-green-300">Stok azaldığında uyarı</p>
                    </div>
                    <div class="text-center p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                        <span class="material-symbols-outlined text-3xl text-purple-600 dark:text-purple-400 mb-2 block">analytics</span>
                        <h4 class="font-semibold text-purple-900 dark:text-purple-200">Beslenme Analizi</h4>
                        <p class="text-sm text-purple-700 dark:text-purple-300">Tüketim trendleri</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Consumption Log Modal -->
<div id="consumptionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tüketim Kaydet</h3>
            <form id="consumptionForm">
                <input type="hidden" id="trackingId" name="tracking_id">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Tüketilen Miktar (gram)
                        </label>
                        <input type="number" name="consumed_weight" step="0.1" min="0" required
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Tarih
                        </label>
                        <input type="date" name="consumption_date" value="<?= date('Y-m-d') ?>" required
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Notlar (opsiyonel)
                        </label>
                        <textarea name="notes" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white resize-none"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeConsumptionModal()" 
                            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        İptal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-colors">
                        Kaydet
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function logConsumption(trackingId) {
    document.getElementById('trackingId').value = trackingId;
    document.getElementById('consumptionModal').classList.remove('hidden');
}

function closeConsumptionModal() {
    document.getElementById('consumptionModal').classList.add('hidden');
    document.getElementById('consumptionForm').reset();
}

document.getElementById('consumptionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    
    submitBtn.textContent = 'Kaydediliyor...';
    submitBtn.disabled = true;
    
    fetch('/profile/food-tracking/log-consumption', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            closeConsumptionModal();
            location.reload();
        } else {
            alert(data.message || 'Bir hata oluştu.');
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu.');
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
});

// Close modal when clicking outside
document.getElementById('consumptionModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeConsumptionModal();
    }
});
</script>

<style>
.material-symbols-outlined {
    font-variation-settings:
    'FILL' 0,
    'wght' 400,
    'GRAD' 0,
    'opsz' 24
}
</style>
