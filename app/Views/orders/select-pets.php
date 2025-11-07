<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">🤖 AI Mama Takibi</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Mamanızı hangi hayvanlarınız için kullanacaksınız? AI size özel beslenme planı hazırlayacak!</p>
        </div>

        <!-- Product Info -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-8">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl text-primary">pets</span>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($order['product_name']) ?></h2>
                    <p class="text-gray-600 dark:text-gray-400">Ağırlık: <?= number_format($order['product_weight'], 1) ?> kg</p>
                    <p class="text-sm text-gray-500 dark:text-gray-500">Sipariş #<?= $order['id'] ?></p>
                </div>
            </div>
        </div>

        <?php if (empty($pets)): ?>
            <!-- No Pets State -->
            <div class="text-center py-16">
                <div class="inline-block p-8 bg-white dark:bg-gray-800 rounded-2xl shadow-sm">
                    <span class="material-symbols-outlined text-8xl text-gray-300 dark:text-gray-600 mb-4 block">pets</span>
                    <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300 mb-2">Henüz Hayvan Eklememişsiniz</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-md mx-auto">
                        AI mama takibi için önce hayvanlarınızı profilinize eklemeniz gerekiyor.
                    </p>
                    <a href="/profile/pets/create" 
                       class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary/90 transition-colors">
                        <span class="material-symbols-outlined">add_circle</span>
                        İlk Hayvanımı Ekle
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Pet Selection Form -->
            <form id="petSelectionForm" class="space-y-6">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <input type="hidden" name="product_id" value="<?= $order['product_id'] ?>">
                
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">pets</span>
                        Hayvanlarınızı Seçin
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($pets as $pet): ?>
                            <label class="relative cursor-pointer">
                                <input type="checkbox" name="pet_ids[]" value="<?= $pet['id'] ?>" 
                                       class="sr-only peer">
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border-2 border-transparent peer-checked:border-primary peer-checked:bg-primary/5 transition-all duration-200 hover:shadow-md">
                                    <!-- Pet Photo -->
                                    <div class="w-full h-32 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-gray-600 dark:to-gray-500 rounded-lg mb-3 overflow-hidden">
                                        <?php
                                        $petObj = new \App\Models\UserPet($pet);
                                        $photoUrl = $petObj->getPhotoUrl();
                                        ?>
                                        <img src="<?= $photoUrl ?>" 
                                             alt="<?= htmlspecialchars($pet['name']) ?>"
                                             class="w-full h-full object-cover">
                                    </div>
                                    
                                    <!-- Pet Info -->
                                    <div class="text-center">
                                        <h4 class="font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($pet['name']) ?></h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400"><?= htmlspecialchars($pet['breed'] ?? 'Melez') ?></p>
                                        <div class="flex items-center justify-center gap-2 mt-2 text-xs">
                                            <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded-full">
                                                <?= $petObj->getPetTypeLabel() ?>
                                            </span>
                                            <span class="bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-300 px-2 py-1 rounded-full">
                                                <?= $petObj->getAge() ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Selection Indicator -->
                                    <div class="absolute top-2 right-2 w-6 h-6 bg-white dark:bg-gray-800 rounded-full border-2 border-gray-300 dark:border-gray-600 peer-checked:border-primary peer-checked:bg-primary flex items-center justify-center transition-all duration-200">
                                        <span class="material-symbols-outlined text-sm text-primary opacity-0 peer-checked:opacity-100 transition-opacity duration-200">check</span>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- AI Preview -->
                <div id="aiPreview" class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-900/20 dark:to-purple-900/20 rounded-xl p-6 border border-blue-200 dark:border-blue-800 hidden">
                    <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-200 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined">psychology</span>
                        AI Önerileriniz
                    </h3>
                    <div id="aiRecommendations" class="space-y-3">
                        <!-- AI recommendations will be populated here -->
                    </div>
                </div>

                <!-- Benefits -->
                <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-6 border border-green-200 dark:border-green-800">
                    <h3 class="font-semibold text-green-900 dark:text-green-200 mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined">auto_awesome</span>
                        AI Mama Takibi Faydaları
                    </h3>
                    <ul class="space-y-2 text-sm text-green-800 dark:text-green-300">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">check_circle</span>
                            <span>Hayvanınızın yaşı, kilosu ve cinsine göre günlük porsiyon hesaplama</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">check_circle</span>
                            <span>Mama biteceği tarihi önceden hesaplama ve hatırlatma</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">check_circle</span>
                            <span>Beslenme programı ve öğün saatleri önerisi</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">check_circle</span>
                            <span>Stok azaldığında otomatik bildirim</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">check_circle</span>
                            <span>Sağlık durumuna göre beslenme önerileri</span>
                        </li>
                    </ul>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end gap-4">
                    <a href="/profile/orders" 
                       class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        İptal
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary/90 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled>
                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined">psychology</span>
                            AI Takibi Başlat
                        </span>
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('petSelectionForm');
    const submitBtn = form.querySelector('button[type="submit"]');
    const aiPreview = document.getElementById('aiPreview');
    const aiRecommendations = document.getElementById('aiRecommendations');
    const checkboxes = form.querySelectorAll('input[type="checkbox"]');

    // Enable/disable submit button based on selection
    function updateSubmitButton() {
        const selectedPets = Array.from(checkboxes).filter(cb => cb.checked);
        submitBtn.disabled = selectedPets.length === 0;
        
        if (selectedPets.length > 0) {
            submitBtn.innerHTML = `
                <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined">psychology</span>
                    AI Takibi Başlat (${selectedPets.length} hayvan)
                </span>
            `;
            showAIPreview(selectedPets);
        } else {
            submitBtn.innerHTML = `
                <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined">psychology</span>
                    AI Takibi Başlat
                </span>
            `;
            aiPreview.classList.add('hidden');
        }
    }

    // Show AI preview for selected pets
    function showAIPreview(selectedPets) {
        aiPreview.classList.remove('hidden');
        
        let recommendations = '';
        selectedPets.forEach(pet => {
            const petName = pet.closest('label').querySelector('h4').textContent;
            const petType = pet.closest('label').querySelector('.bg-blue-100').textContent;
            const petAge = pet.closest('label').querySelector('.bg-gray-100').textContent;
            
            recommendations += `
                <div class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-blue-200 dark:border-blue-700">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-2">${petName}</h4>
                    <div class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                        <p>• ${petType} - ${petAge}</p>
                        <p>• Günlük önerilen porsiyon: <span class="font-semibold text-primary">~150g</span></p>
                        <p>• Beslenme sıklığı: <span class="font-semibold text-primary">2 öğün/gün</span></p>
                        <p>• Tahmini bitiş: <span class="font-semibold text-primary">~45 gün</span></p>
                    </div>
                </div>
            `;
        });
        
        aiRecommendations.innerHTML = recommendations;
    }

    // Add event listeners
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSubmitButton);
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const selectedPets = Array.from(checkboxes).filter(cb => cb.checked);
        if (selectedPets.length === 0) {
            alert('Lütfen en az bir hayvan seçin.');
            return;
        }
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="flex items-center gap-2"><span class="material-symbols-outlined animate-spin">progress_activity</span>AI Hesaplıyor...</span>';
        submitBtn.disabled = true;

        const formData = new FormData(form);
        
        fetch('/orders/setup-food-tracking', {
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
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else {
                alert(data.message || 'Bir hata oluştu.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = true;
        });
    });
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

@keyframes spin {
    to { transform: rotate(360deg); }
}

.animate-spin {
    animation: spin 1s linear infinite;
}
</style>
