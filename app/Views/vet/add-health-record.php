<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="/vet/dashboard" class="hover:text-primary">Veteriner Paneli</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li class="text-gray-900 dark:text-white">Sağlık Kaydı Ekle</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">🏥 Sağlık Kaydı Ekle</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Randevu sonrası sağlık kaydını oluşturun</p>
        </div>

        <div class="max-w-4xl">
            <!-- Appointment Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">event</span>
                    Randevu Bilgileri
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Müşteri Bilgileri</h3>
                        <p class="text-gray-600 dark:text-gray-400">👤 <?= htmlspecialchars($appointment['customer_name']) ?></p>
                        <p class="text-gray-600 dark:text-gray-400">📞 <?= htmlspecialchars($appointment['customer_phone']) ?></p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Hayvan Bilgileri</h3>
                        <p class="text-gray-600 dark:text-gray-400">🐾 <?= htmlspecialchars($appointment['pet_name']) ?></p>
                        <p class="text-gray-600 dark:text-gray-400"><?= ucfirst($appointment['pet_type']) ?> - <?= htmlspecialchars($appointment['breed'] ?? 'Melez') ?></p>
                        <?php if ($appointment['weight']): ?>
                            <p class="text-gray-600 dark:text-gray-400">⚖️ <?= number_format($appointment['weight'], 1) ?> kg</p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Randevu Tarihi</h3>
                        <p class="text-gray-600 dark:text-gray-400">📅 <?= date('d.m.Y', strtotime($appointment['date'])) ?></p>
                        <p class="text-gray-600 dark:text-gray-400">🕐 <?= date('H:i', strtotime($appointment['start_time'])) ?> - <?= date('H:i', strtotime($appointment['end_time'])) ?></p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Randevu Sebebi</h3>
                        <p class="text-gray-600 dark:text-gray-400"><?= htmlspecialchars($appointment['reason']) ?></p>
                    </div>
                </div>
            </div>

            <!-- Health Record Form -->
            <form id="healthRecordForm" class="space-y-6">
                <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">
                <input type="hidden" name="pet_id" value="<?= $appointment['pet_id'] ?>">
                
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">medical_services</span>
                        Sağlık Kaydı
                    </h2>
                    
                    <div class="space-y-6">
                        <!-- Diagnosis -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Teşhis <span class="text-red-500">*</span>
                            </label>
                            <textarea name="diagnosis" required rows="4"
                                      placeholder="Hayvanın durumu, tespit edilen hastalık veya sorun..."
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white resize-none"></textarea>
                        </div>

                        <!-- Treatment -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tedavi <span class="text-red-500">*</span>
                            </label>
                            <textarea name="treatment" required rows="4"
                                      placeholder="Uygulanan tedavi, işlemler, operasyonlar..."
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white resize-none"></textarea>
                        </div>

                        <!-- Medications -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                İlaçlar
                            </label>
                            <textarea name="medications" rows="3"
                                      placeholder="Verilen ilaçlar, dozaj, kullanım süresi..."
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white resize-none"></textarea>
                        </div>

                        <!-- Physical Measurements -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Kilo (kg)
                                </label>
                                <input type="number" name="weight" step="0.1" min="0" max="1000"
                                       value="<?= $appointment['weight'] ?? '' ?>"
                                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Vücut Sıcaklığı (°C)
                                </label>
                                <input type="number" name="temperature" step="0.1" min="30" max="45"
                                       placeholder="Normal: 37.5-39.5°C"
                                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                            </div>
                        </div>

                        <!-- Next Appointment -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Kontrol Randevusu
                            </label>
                            <input type="date" name="next_appointment_date" 
                                   min="<?= date('Y-m-d') ?>"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kontrol için yeni randevu tarihi (opsiyonel)</p>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Ek Notlar
                            </label>
                            <textarea name="notes" rows="3"
                                      placeholder="Ek bilgiler, öneriler, dikkat edilmesi gerekenler..."
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end gap-4">
                    <a href="/vet/dashboard" 
                       class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        İptal
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary/90 transition-colors">
                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined">save</span>
                            Sağlık Kaydını Kaydet
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('healthRecordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="flex items-center gap-2"><span class="material-symbols-outlined animate-spin">progress_activity</span>Kaydediliyor...</span>';
    submitBtn.disabled = true;

    const formData = new FormData(this);
    
    fetch('/vet/health-records', {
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
            window.location.href = '/vet/dashboard';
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
        submitBtn.disabled = false;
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
