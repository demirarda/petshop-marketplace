<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <nav class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                <a href="/" class="hover:text-green-600">Ana Sayfa</a> / 
                <a href="/adoption" class="hover:text-green-600">Sahiplendirme</a> / 
                <span class="text-gray-900 dark:text-white">Yeni İlan</span>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Sahiplendirme İlanı Oluştur</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Sevimli dostlarımıza yeni bir yuva bulun</p>
        </div>

        <div class="max-w-4xl mx-auto">
            <form id="adoptionForm" class="space-y-8" enctype="multipart/form-data">
                <!-- Pet Information -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">
                        <i class="fas fa-paw text-green-600 mr-2"></i>
                        Hayvan Bilgileri
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Title -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                İlan Başlığı <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" required
                                   placeholder="Örn: Sevgili, Bakımlı Golden Retriever Sahiplendirilecek"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <!-- Pet Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Hayvan Türü <span class="text-red-500">*</span>
                            </label>
                            <select name="pet_type" required
                                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">Seçiniz</option>
                                <option value="dog">Köpek</option>
                                <option value="cat">Kedi</option>
                                <option value="bird">Kuş</option>
                                <option value="fish">Balık</option>
                                <option value="other">Diğer</option>
                            </select>
                        </div>

                        <!-- Breed -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cins/Irk</label>
                            <input type="text" name="breed"
                                   placeholder="Örn: Golden Retriever, Tekir"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <!-- Age -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Yaş (Ay)</label>
                            <input type="number" name="age_months" min="0"
                                   placeholder="Örn: 24 (2 yaş)"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <!-- Gender -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cinsiyet</label>
                            <select name="gender"
                                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="unknown">Bilinmiyor</option>
                                <option value="male">Erkek</option>
                                <option value="female">Dişi</option>
                            </select>
                        </div>

                        <!-- Size -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Büyüklük</label>
                            <select name="size"
                                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="small">Küçük</option>
                                <option value="medium" selected>Orta</option>
                                <option value="large">Büyük</option>
                                <option value="extra_large">Çok Büyük</option>
                            </select>
                        </div>

                        <!-- Weight -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ağırlık (kg)</label>
                            <input type="number" name="weight" step="0.1" min="0"
                                   placeholder="Örn: 15.5"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <!-- Color -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Renk</label>
                            <input type="text" name="color"
                                   placeholder="Örn: Altın sarısı, Beyaz-kahverengi"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Location Information -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">
                        <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>
                        Lokasyon Bilgileri
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Şehir/İlçe <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="location" required
                                   placeholder="Örn: İstanbul, Kadıköy"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Adres (Opsiyonel)</label>
                            <input type="text" name="address"
                                   placeholder="Detaylı adres (harita için)"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">
                        <i class="fas fa-align-left text-green-600 mr-2"></i>
                        Açıklama
                    </h2>
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Detaylı Açıklama <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" required rows="6"
                                      placeholder="Hayvan hakkında detaylı bilgi verin: kişiliği, alışkanlıkları, özel durumları vb."
                                      class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sağlık Bilgileri</label>
                            <textarea name="health_info" rows="4"
                                      placeholder="Aşı durumu, sağlık sorunları, veteriner kontrolleri vb."
                                      class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Özel Bakım İhtiyaçları</label>
                            <textarea name="care_requirements" rows="4"
                                      placeholder="Özel diyet, ilaç, bakım ihtiyaçları vb."
                                      class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Photos -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">
                        <i class="fas fa-images text-green-600 mr-2"></i>
                        Fotoğraflar
                    </h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ana Fotoğraf</label>
                            <input type="file" name="photo" accept="image/*"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">JPG, PNG formatları kabul edilir (max 5MB)</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ek Fotoğraflar (Opsiyonel)</label>
                            <input type="file" name="additional_photos[]" accept="image/*" multiple
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Birden fazla fotoğraf seçebilirsiniz</p>
                        </div>
                    </div>
                </div>

                <!-- Contact & Pricing -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">
                        <i class="fas fa-phone text-green-600 mr-2"></i>
                        İletişim & Ücret Bilgileri
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Telefon <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="contact_phone" required
                                   placeholder="05XX XXX XX XX"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">E-posta</label>
                            <input type="email" name="contact_email"
                                   placeholder="ornek@email.com"
                                   class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        </div>

                        <div class="md:col-span-2">
                            <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                                <div class="flex items-center gap-2 text-green-700 dark:text-green-300">
                                    <i class="fas fa-heart-circle-check"></i>
                                    <span class="text-sm font-medium">Sahiplendirme Tamamen Ücretsizdir</span>
                                </div>
                                <p class="text-xs text-green-600 dark:text-green-400 mt-1">
                                    Platformumuzda tüm sahiplendirmeler ücretsizdir. Ücret talep edilemez.
                                </p>
                            </div>
                            <input type="hidden" name="is_free" value="1">
                            <input type="hidden" name="adoption_fee" value="0">
                        </div>

                        <div class="md:col-span-2">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="is_urgent" value="1"
                                       class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Acil Sahiplendirme</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-green-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-700 transition shadow-md">
                        <i class="fas fa-check-circle mr-2"></i>İlanı Oluştur
                    </button>
                    <a href="/adoption" class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        İptal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('adoptionForm');
    // Sahiplendirme her zaman ücretsiz - fee field kaldırıldı

    // Form submission
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Kaydediliyor...';

        const formData = new FormData(form);

        try {
            const response = await fetch('/adoption', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (result.success) {
                alert('İlan başarıyla oluşturuldu!');
                window.location.href = '/adoption/' + result.id;
            } else {
                alert('Hata: ' + (result.message || 'Bir hata oluştu'));
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        } catch (error) {
            alert('Hata: ' + error.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
});
</script>

