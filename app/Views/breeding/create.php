<div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <nav class="mb-4">
                <ol class="flex items-center space-x-2 text-sm text-gray-500">
                    <li><a href="/" class="hover:text-blue-600">Ana Sayfa</a></li>
                    <li class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="/breeding" class="hover:text-blue-600">Çiftleştirme İlanları</a>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-gray-900">Yeni İlan</span>
                    </li>
                </ol>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900">Yeni Çiftleştirme İlanı</h1>
            <p class="text-gray-600 mt-2">Evcil hayvanınız için çiftleştirme ilanı oluşturun</p>
        </div>

        <div class="max-w-4xl mx-auto">
            <form id="breedingForm" class="space-y-8">
                <!-- Pet Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">
                        <i class="fas fa-paw text-blue-600 mr-2"></i>
                        Evcil Hayvan Bilgileri
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Title -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                İlan Başlığı <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" required
                                   placeholder="Örn: Golden Retriever erkek çiftleştirme"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Pet Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pet Türü <span class="text-red-500">*</span>
                            </label>
                            <select name="pet_type" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Seçiniz</option>
                                <option value="dog">Köpek</option>
                                <option value="cat">Kedi</option>
                                <option value="bird">Kuş</option>
                                <option value="rabbit">Tavşan</option>
                                <option value="hamster">Hamster</option>
                                <option value="fish">Balık</option>
                                <option value="other">Diğer</option>
                            </select>
                        </div>

                        <!-- Breed -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cins</label>
                            <input type="text" name="breed"
                                   placeholder="Örn: Golden Retriever, British Shorthair"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Gender -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Cinsiyet <span class="text-red-500">*</span>
                            </label>
                            <select name="gender" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Seçiniz</option>
                                <option value="male">Erkek</option>
                                <option value="female">Dişi</option>
                            </select>
                        </div>

                        <!-- Age -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Yaş (Ay) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="age_months" required min="1" max="240"
                                   placeholder="Örn: 24"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Weight -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kilo (kg)</label>
                            <input type="number" name="weight" step="0.1" min="0"
                                   placeholder="Örn: 25.5"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Color -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Renk</label>
                            <input type="text" name="color"
                                   placeholder="Örn: Altın sarısı, Beyaz, Siyah"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Location -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Lokasyon <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="location" required
                                   placeholder="Örn: İstanbul, Kadıköy"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">
                        <i class="fas fa-file-alt text-blue-600 mr-2"></i>
                        Açıklama
                    </h2>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Detaylı Açıklama <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" required rows="6"
                                  placeholder="Evcil hayvanınız hakkında detaylı bilgi verin. Karakteri, sağlık durumu, çiftleştirme deneyimi, özel notlar vb. bilgileri paylaşın."
                                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-vertical"></textarea>
                        <p class="text-sm text-gray-500 mt-2">
                            Minimum 50 karakter. Bu bilgiler çiftleştirme arayan kişiler için çok önemli.
                        </p>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">
                        <i class="fas fa-money-bill-wave text-blue-600 mr-2"></i>
                        Fiyatlandırma
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <input type="checkbox" id="is_free" name="is_free" value="1" 
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_free" class="ml-2 block text-sm text-gray-900">
                                Ücretsiz çiftleştirme
                            </label>
                        </div>
                        
                        <div id="price_section" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fiyat (₺)</label>
                            <input type="number" name="price" step="0.01" min="0"
                                   placeholder="Örn: 500.00"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">
                        <i class="fas fa-phone text-blue-600 mr-2"></i>
                        İletişim Bilgileri
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
                            <input type="tel" name="contact_phone"
                                   placeholder="Örn: 0532 123 45 67"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">E-posta</label>
                            <input type="email" name="contact_email"
                                   placeholder="ornek@email.com"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="bg-blue-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4">
                        <i class="fas fa-info-circle mr-2"></i>
                        Önemli Bilgiler
                    </h3>
                    <ul class="space-y-2 text-sm text-blue-800">
                        <li class="flex items-start">
                            <i class="fas fa-check text-blue-600 mt-1 mr-2"></i>
                            Çiftleştirme öncesi sağlık kontrollerini yaptırın
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-blue-600 mt-1 mr-2"></i>
                            Evcil hayvanınızın aşılarının güncel olduğundan emin olun
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-blue-600 mt-1 mr-2"></i>
                            Karşı tarafla detaylı görüşme yapın
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-blue-600 mt-1 mr-2"></i>
                            Güvenli ve hijyenik ortam sağlayın
                        </li>
                    </ul>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-4">
                    <a href="/breeding" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        İptal
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>
                        İlanı Yayınla
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('breedingForm');
    const isFreeCheckbox = document.getElementById('is_free');
    const priceSection = document.getElementById('price_section');
    const priceInput = document.querySelector('input[name="price"]');

    // Toggle price section based on free checkbox
    isFreeCheckbox.addEventListener('change', function() {
        if (this.checked) {
            priceSection.classList.add('hidden');
            priceInput.value = '';
        } else {
            priceSection.classList.remove('hidden');
        }
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Yükleniyor...';
        submitBtn.disabled = true;

        // Collect form data
        const formData = new FormData(form);
        
        // Send AJAX request
        fetch('/breeding', {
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
