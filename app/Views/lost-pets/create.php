<div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <nav class="mb-4">
                <ol class="flex items-center space-x-2 text-sm text-gray-500">
                    <li><a href="/" class="hover:text-blue-600">Ana Sayfa</a></li>
                    <li class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="/lost-pets" class="hover:text-blue-600">Kayıp Hayvanlar</a>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-gray-900">Yeni İlan</span>
                    </li>
                </ol>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900">Kayıp Hayvan İlanı Oluştur</h1>
            <p class="text-gray-600 mt-2">Kayıp evcil hayvanınızı bulmanıza yardımcı olalım</p>
        </div>

        <div class="max-w-4xl mx-auto">
            <form id="lostPetForm" class="space-y-8">
                <!-- Pet Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">
                        <i class="fas fa-paw text-red-600 mr-2"></i>
                        Kayıp Hayvan Bilgileri
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Title -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                İlan Başlığı <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" required
                                   placeholder="Örn: Kayıp Golden Retriever - Kadıköy"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        </div>

                        <!-- Pet Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Hayvan Adı <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="pet_name" required
                                   placeholder="Örn: Pamuk, Minnoş"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        </div>

                        <!-- Pet Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Hayvan Türü <span class="text-red-500">*</span>
                            </label>
                            <select name="pet_type" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                                <option value="">Seçiniz</option>
                                <option value="dog">Köpek</option>
                                <option value="cat">Kedi</option>
                                <option value="bird">Kuş</option>
                                <option value="rabbit">Tavşan</option>
                                <option value="hamster">Hamster</option>
                                <option value="other">Diğer</option>
                            </select>
                        </div>

                        <!-- Breed -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cins/Irk</label>
                            <input type="text" name="breed"
                                   placeholder="Örn: Golden Retriever, Tekir"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        </div>

                        <!-- Color -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Renk/Desen <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="color" required
                                   placeholder="Örn: Altın sarısı, Beyaz-kahverengi"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        </div>

                        <!-- Age -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Yaş (Yaklaşık)</label>
                            <input type="text" name="age"
                                   placeholder="Örn: 3 yaşında, 8 aylık"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        </div>

                        <!-- Gender -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cinsiyet</label>
                            <select name="gender"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                                <option value="">Seçiniz</option>
                                <option value="male">Erkek</option>
                                <option value="female">Dişi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Lost Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">
                        <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                        Kaybolma Bilgileri
                    </h2>
                    
                    <div class="space-y-6">
                        <!-- Last Seen Address -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Son Görüldüğü Yer <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="last_seen_address" required
                                   placeholder="Örn: Kadıköy Parkı yanı, Bağdat Caddesi"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        </div>

                        <!-- Lost Date and Time (combined as last_seen_at) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Kaybolma Tarihi <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="lost_date" required
                                       max="<?= date('Y-m-d') ?>"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kaybolma Saati</label>
                                <input type="time" id="lost_time" value="12:00"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            </div>
                        </div>
                        
                        <!-- Hidden field for combined datetime -->
                        <input type="hidden" name="last_seen_at" id="last_seen_at">

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Detaylı Açıklama <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" required rows="6"
                                      placeholder="Evcil hayvanınızın fiziksel özellikleri, özel işaretleri, davranış özellikleri ve kaybolma anındaki durumu hakkında detaylı bilgi verin."
                                      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent resize-vertical"></textarea>
                        </div>

                        <!-- Special Features -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Özel İşaretler</label>
                            <input type="text" name="special_features"
                                   placeholder="Örn: Sağ kulağında beyaz leke, tasma ile kayboldu"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">
                        <i class="fas fa-phone text-red-600 mr-2"></i>
                        İletişim Bilgileri
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Telefon <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="contact_phone" required
                                   placeholder="0532 123 45 67"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">E-posta</label>
                            <input type="email" name="contact_email"
                                   placeholder="ornek@email.com"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        </div>
                    </div>

                    <!-- Reward -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ödül (İsteğe bağlı)</label>
                        <input type="number" name="reward" step="0.01" min="0"
                               placeholder="Bulan kişiye verilecek ödül miktarı (₺)"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Important Notice -->
                <div class="bg-red-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-red-900 mb-4">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Önemli Hatırlatmalar
                    </h3>
                    <ul class="space-y-2 text-sm text-red-800">
                        <li class="flex items-start">
                            <i class="fas fa-check text-red-600 mt-1 mr-2"></i>
                            Bulunduğu bölgeyi ve çevresini arayın
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-red-600 mt-1 mr-2"></i>
                            Çevredeki veteriner klinikleri ve barınakları arayın
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-red-600 mt-1 mr-2"></i>
                            Net fotoğraflar ekleyin (yakında eklenecek)
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-red-600 mt-1 mr-2"></i>
                            Telefonunuza yanıt verebileceğinizden emin olun
                        </li>
                    </ul>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-4">
                    <a href="/lost-pets" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        İptal
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                        <i class="fas fa-bullhorn mr-2"></i>
                        İlanı Yayınla
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('lostPetForm');
    const lostDateInput = document.getElementById('lost_date');
    const lostTimeInput = document.getElementById('lost_time');
    const lastSeenAtInput = document.getElementById('last_seen_at');

    // Combine date and time before submit
    function updateLastSeenAt() {
        const date = lostDateInput.value;
        const time = lostTimeInput.value || '12:00';
        if (date) {
            lastSeenAtInput.value = date + ' ' + time + ':00';
        }
    }

    lostDateInput.addEventListener('change', updateLastSeenAt);
    lostTimeInput.addEventListener('change', updateLastSeenAt);

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Update combined datetime
        updateLastSeenAt();
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Yükleniyor...';
        submitBtn.disabled = true;

        // Collect form data
        const formData = new FormData(form);
        
        // Send AJAX request to /lost-pets (not /lost-pets/create)
        fetch('/lost-pets', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('İlan başarıyla oluşturuldu!');
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    window.location.href = '/lost-pets';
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
            submitBtn.disabled = false;
        });
    });
});
</script>

