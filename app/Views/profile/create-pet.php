<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="/profile" class="hover:text-primary">Profilim</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li><a href="/profile/pets" class="hover:text-primary">Hayvanlarım</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li class="text-gray-900 dark:text-white">Yeni Hayvan</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">🐾 Yeni Hayvan Ekle</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Evcil hayvanınızın bilgilerini ekleyerek sağlık takibini kolaylaştırın</p>
        </div>

        <div class="max-w-3xl">
            <form id="petForm" class="space-y-6">
                <!-- Basic Information -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">pets</span>
                        Temel Bilgiler
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Hayvan Adı <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" required
                                   placeholder="Örn: Pamuk, Max, Minnoş"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tür <span class="text-red-500">*</span>
                            </label>
                            <select name="pet_type" required id="pet_type"
                                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                                <option value="">Seçiniz</option>
                                <option value="dog">🐕 Köpek</option>
                                <option value="cat">🐈 Kedi</option>
                                <option value="bird">🦜 Kuş</option>
                                <option value="rabbit">🐰 Tavşan</option>
                                <option value="hamster">🐹 Hamster</option>
                                <option value="fish">🐠 Balık</option>
                                <option value="other">🐾 Diğer</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cinsiyet</label>
                            <select name="gender"
                                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                                <option value="unknown">Bilinmiyor</option>
                                <option value="male">♂️ Erkek</option>
                                <option value="female">♀️ Dişi</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Irk/Cins</label>
                            <select name="breed" id="breed_select"
                                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                                <option value="">Önce tür seçin</option>
                            </select>
                            <input type="text" name="breed_custom" id="breed_custom" placeholder="Özel ırk yazın"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white mt-2 hidden">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Renk</label>
                            <input type="text" name="color"
                                   placeholder="Örn: Sarı, Siyah-Beyaz, Tekir"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Doğum Tarihi</label>
                            <input type="date" name="birth_date"
                                   max="<?= date('Y-m-d') ?>"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kilo (kg)</label>
                            <input type="number" name="weight" step="0.1" min="0"
                                   placeholder="Örn: 15.5"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Mikroçip Numarası</label>
                            <input type="text" name="microchip_number"
                                   placeholder="15 haneli mikroçip numarası"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Açıklama</label>
                            <textarea name="description" rows="3"
                                      placeholder="Hayvanınız hakkında kısa bilgi..."
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white resize-none"></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Özel Notlar</label>
                            <textarea name="special_notes" rows="2"
                                      placeholder="Alerjiler, kullanılan ilaçlar, özel bakım gereksinimleri..."
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-6">
                    <h3 class="font-semibold text-blue-900 dark:text-blue-200 mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined">info</span>
                        Neden Hayvanımı Kaydetmeliyim?
                    </h3>
                    <ul class="space-y-2 text-sm text-blue-800 dark:text-blue-300">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">check_circle</span>
                            <span>Veteriner randevularınızı hayvanınıza göre organize edin</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">check_circle</span>
                            <span>Aşı ve sağlık kontrol takibini kolayca yapın</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">check_circle</span>
                            <span>Geçmiş sağlık kayıtlarını tek yerden görüntüleyin</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">check_circle</span>
                            <span>Hayvanınıza özel ürün önerileri alın</span>
                        </li>
                    </ul>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end gap-4">
                    <a href="/profile/pets" 
                       class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        İptal
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary/90 transition-colors">
                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined">save</span>
                            Kaydet
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Breed data for different pet types
const breedData = {
    dog: [
        'Golden Retriever', 'Husky', 'Labrador', 'German Shepherd', 'Chihuahua', 
        'Yorkshire Terrier', 'Pomeranian', 'Maltese', 'Beagle', 'Bulldog',
        'Cocker Spaniel', 'Border Collie', 'Australian Shepherd', 'Rottweiler',
        'Doberman', 'Great Dane', 'Saint Bernard', 'Melez'
    ],
    cat: [
        'British Shorthair', 'Persian', 'Maine Coon', 'Siamese', 'Ragdoll',
        'Bengal', 'Sphynx', 'Scottish Fold', 'Abyssinian', 'Tekir',
        'Van Kedisi', 'Angora', 'Melez'
    ],
    bird: [
        'Budgie (Muhabbet Kuşu)', 'Cockatiel (Sultan Papağanı)', 'African Grey',
        'Kanarya', 'Finch', 'Lovebird', 'Cockatoo', 'Amazon Papağanı'
    ],
    rabbit: [
        'Holland Lop', 'Flemish Giant', 'Netherland Dwarf', 'Lionhead',
        'Rex', 'Mini Rex', 'Angora', 'Melez'
    ],
    hamster: [
        'Syrian (Suriye Hamsteri)', 'Dwarf Campbell', 'Roborovski',
        'Chinese Hamster', 'Melez'
    ],
    fish: [
        'Goldfish (Japon Balığı)', 'Betta (Beta Balığı)', 'Guppy',
        'Tetra', 'Cichlid', 'Koi', 'Melek Balığı'
    ],
    other: [
        'Guinea Pig (Gine Domuzu)', 'Chinchilla', 'Ferret (Gelincik)',
        'Iguana', 'Turtle (Kaplumbağa)', 'Hedgehog (Kirpi)', 'Diğer'
    ]
};

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('petForm');
    const petTypeSelect = document.getElementById('pet_type');
    const breedSelect = document.getElementById('breed_select');
    const breedCustom = document.getElementById('breed_custom');

    // Update breed options when pet type changes
    petTypeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        breedSelect.innerHTML = '<option value="">Seçiniz</option>';
        
        if (breedData[selectedType]) {
            breedData[selectedType].forEach(breed => {
                const option = document.createElement('option');
                option.value = breed;
                option.textContent = breed;
                breedSelect.appendChild(option);
            });
            
            // Add "Diğer" option
            const otherOption = document.createElement('option');
            otherOption.value = 'other';
            otherOption.textContent = 'Diğer (Özel yazın)';
            breedSelect.appendChild(otherOption);
        }
    });

    // Show/hide custom breed input
    breedSelect.addEventListener('change', function() {
        if (this.value === 'other') {
            breedCustom.classList.remove('hidden');
            breedCustom.required = true;
        } else {
            breedCustom.classList.add('hidden');
            breedCustom.required = false;
        }
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="flex items-center gap-2"><span class="material-symbols-outlined animate-spin">progress_activity</span>Kaydediliyor...</span>';
        submitBtn.disabled = true;

        const formData = new FormData(form);
        
        // Handle breed selection
        const selectedBreed = breedSelect.value;
        if (selectedBreed === 'other') {
            formData.set('breed', breedCustom.value);
        } else {
            formData.set('breed', selectedBreed);
        }
        
        fetch('/profile/pets', {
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
            submitBtn.disabled = false;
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

