<?php
$trackingObj = new \App\Models\PetFoodTracking($tracking);
?>
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="/profile" class="hover:text-primary">Profilim</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li><a href="/profile/food-tracking" class="hover:text-primary">AI Mama Takibi</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li class="text-gray-900 dark:text-white"><?= htmlspecialchars($tracking['pet_name']) ?></li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Pet & Product Info -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden sticky top-8">
                    <!-- Pet Photo -->
                    <div class="relative h-48 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-gray-700 dark:to-gray-600">
                        <img src="<?= $trackingObj->getPhotoUrl() ?>" 
                             alt="<?= htmlspecialchars($tracking['pet_name']) ?>"
                             class="w-full h-full object-cover">
                        <div class="absolute top-4 right-4">
                            <span class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold">
                                <?= $trackingObj->getPetTypeLabel() ?>
                            </span>
                        </div>
                    </div>

                    <!-- Pet Info -->
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                                    <?= htmlspecialchars($tracking['pet_name']) ?>
                                </h1>
                                <p class="text-gray-600 dark:text-gray-400">
                                    <?= htmlspecialchars($tracking['breed'] ?? 'Melez') ?>
                                </p>
                            </div>
                            <span class="text-3xl">
                                <?= $tracking['gender'] === 'male' ? '♂️' : ($tracking['gender'] === 'female' ? '♀️' : '❓') ?>
                            </span>
                        </div>

                        <!-- Product Info -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Mama Bilgileri</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                <span class="font-medium">Ürün:</span> <?= htmlspecialchars($tracking['product_name']) ?>
                            </p>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                <span class="font-medium">Toplam Ağırlık:</span> <?= number_format($tracking['product_weight'], 1) ?> kg
                            </p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                <span class="font-medium">Günlük Porsiyon:</span> <?= number_format($tracking['daily_portion'], 1) ?>g
                            </p>
                        </div>

                        <!-- AI Notes -->
                        <?php if ($tracking['ai_notes']): ?>
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 mb-4">
                                <h4 class="font-semibold text-blue-900 dark:text-blue-200 mb-2 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">psychology</span>
                                    AI Önerisi
                                </h4>
                                <p class="text-sm text-blue-800 dark:text-blue-300"><?= htmlspecialchars($tracking['ai_notes']) ?></p>
                            </div>
                        <?php endif; ?>

                        <!-- Quick Actions -->
                        <div class="space-y-2">
                            <button onclick="showConsumptionModal()" 
                                    class="w-full text-center bg-primary text-white py-3 rounded-lg font-semibold hover:bg-primary/90 transition-colors">
                                Tüketim Kaydet
                            </button>
                            <a href="/profile/food-tracking" 
                               class="block w-full text-center bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-lg font-semibold hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                Geri Dön
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tracking Details & Logs -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Progress Overview -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">analytics</span>
                        Takip Durumu
                    </h2>
                    
                    <?php
                    $daysRemaining = $trackingObj->getDaysRemaining();
                    $consumptionPercentage = $trackingObj->getConsumptionPercentage();
                    $isLowStock = $consumptionPercentage >= 80;
                    $isAlmostEmpty = $consumptionPercentage >= 90;
                    ?>
                    
                    <!-- Progress Bar -->
                    <div class="mb-6">
                        <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mb-2">
                            <span>Kullanım Oranı</span>
                            <span><?= number_format($consumptionPercentage, 1) ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                            <div class="h-3 rounded-full transition-all duration-300 <?= $isAlmostEmpty ? 'bg-red-500' : ($isLowStock ? 'bg-yellow-500' : 'bg-green-500') ?>" 
                                 style="width: <?= $consumptionPercentage ?>%"></div>
                        </div>
                    </div>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= number_format($tracking['current_remaining_weight'], 1) ?></p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Kalan (kg)</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= $daysRemaining ?></p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Kalan Gün</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= number_format($tracking['daily_portion'], 0) ?>g</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Günlük Porsiyon</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= date('d M', strtotime($tracking['estimated_end_date'])) ?></p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Tahmini Bitiş</p>
                        </div>
                    </div>

                    <!-- Status Alert -->
                    <?php if ($isAlmostEmpty): ?>
                        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-4">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-red-600 dark:text-red-400">warning</span>
                                <span class="font-semibold text-red-800 dark:text-red-200">Stok Azaldı!</span>
                            </div>
                            <p class="text-sm text-red-700 dark:text-red-300 mt-1">Mama stokunuz çok azaldı. Hemen yeni mama siparişi verin!</p>
                        </div>
                    <?php elseif ($isLowStock): ?>
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mb-4">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-yellow-600 dark:text-yellow-400">info</span>
                                <span class="font-semibold text-yellow-800 dark:text-yellow-200">Düşük Stok</span>
                            </div>
                            <p class="text-sm text-yellow-700 dark:text-yellow-300 mt-1">Mama stokunuz %20'nin altına düştü. Yeni mama siparişi vermeyi düşünün.</p>
                        </div>
                    <?php else: ?>
                        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 mb-4">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-green-600 dark:text-green-400">check_circle</span>
                                <span class="font-semibold text-green-800 dark:text-green-200">Normal Stok</span>
                            </div>
                            <p class="text-sm text-green-700 dark:text-green-300 mt-1">Mama stokunuz normal seviyede.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Consumption Logs -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">history</span>
                        Tüketim Geçmişi
                    </h3>

                    <?php if (empty($logs)): ?>
                        <div class="text-center py-8">
                            <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600 mb-3 block">event_note</span>
                            <p class="text-gray-500 dark:text-gray-400">Henüz tüketim kaydı yok</p>
                            <button onclick="showConsumptionModal()" 
                                    class="mt-4 text-primary hover:underline font-medium">
                                İlk kaydı ekleyin
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="space-y-3">
                            <?php foreach ($logs as $log): ?>
                                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-primary">restaurant</span>
                                        <div>
                                            <p class="font-semibold text-gray-900 dark:text-white">
                                                <?= number_format($log['consumed_weight'], 1) ?>g tüketildi
                                            </p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                                <?= date('d M Y', strtotime($log['consumption_date'])) ?>
                                            </p>
                                        </div>
                                    </div>
                                    <?php if ($log['notes']): ?>
                                        <div class="text-right">
                                            <p class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($log['notes']) ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Consumption Modal -->
<div id="consumptionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tüketim Kaydet</h3>
            <form id="consumptionForm">
                <input type="hidden" name="tracking_id" value="<?= $tracking['id'] ?>">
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
function showConsumptionModal() {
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
