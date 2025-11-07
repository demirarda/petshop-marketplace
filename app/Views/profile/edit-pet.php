<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="/profile" class="hover:text-primary">Profilim</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li><a href="/profile/pets" class="hover:text-primary">Hayvanlarım</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li class="text-gray-900 dark:text-white"><?= htmlspecialchars($pet['name']) ?> Düzenle</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">🐾 Hayvan Düzenle</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2"><?= htmlspecialchars($pet['name']) ?> için bilgileri güncelleyin</p>
        </div>

        <div class="max-w-3xl">
            <form id="petForm" class="space-y-6">
                <input type="hidden" name="_method" value="PUT">
                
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
                            <input type="text" name="name" required value="<?= htmlspecialchars($pet['name']) ?>"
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
                                <option value="dog" <?= $pet['pet_type'] === 'dog' ? 'selected' : '' ?>>🐕 Köpek</option>
                                <option value="cat" <?= $pet['pet_type'] === 'cat' ? 'selected' : '' ?>>🐈 Kedi</option>
                                <option value="bird" <?= $pet['pet_type'] === 'bird' ? 'selected' : '' ?>>🦜 Kuş</option>
                                <option value="rabbit" <?= $pet['pet_type'] === 'rabbit' ? 'selected' : '' ?>>🐰 Tavşan</option>
                                <option value="hamster" <?= $pet['pet_type'] === 'hamster' ? 'selected' : '' ?>>🐹 Hamster</option>
                                <option value="fish" <?= $pet['pet_type'] === 'fish' ? 'selected' : '' ?>>🐠 Balık</option>
                                <option value="other" <?= $pet['pet_type'] === 'other' ? 'selected' : '' ?>>🐾 Diğer</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cinsiyet</label>
                            <select name="gender"
                                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                                <option value="unknown" <?= $pet['gender'] === 'unknown' ? 'selected' : '' ?>>Bilinmiyor</option>
                                <option value="male" <?= $pet['gender'] === 'male' ? 'selected' : '' ?>>♂️ Erkek</option>
                                <option value="female" <?= $pet['gender'] === 'female' ? 'selected' : '' ?>>♀️ Dişi</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Irk/Cins</label>
                            <select name="breed" id="breed_select"
                                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                                <option value="">Seçiniz</option>
                            </select>
                            <input type="text" name="breed_custom" id="breed_custom" placeholder="Özel ırk yazın"
                                   value="<?= htmlspecialchars($pet['breed']) ?>"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white mt-2 hidden">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Renk</label>
                            <input type="text" name="color" value="<?= htmlspecialchars($pet['color'] ?? '') ?>"
                                   placeholder="Örn: Sarı, Siyah-Beyaz, Tekir"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Doğum Tarihi</label>
                            <input type="date" name="birth_date" value="<?= $pet['birth_date'] ?? '' ?>"
                                   max="<?= date('Y-m-d') ?>"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kilo (kg)</label>
                            <input type="number" name="weight" step="0.1" min="0" value="<?= $pet['weight'] ?? '' ?>"
                                   placeholder="Örn: 15.5"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Mikroçip Numarası</label>
                            <input type="text" name="microchip_number" value="<?= htmlspecialchars($pet['microchip_number'] ?? '') ?>"
                                   placeholder="15 haneli mikroçip numarası"
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Açıklama</label>
                            <textarea name="description" rows="3"
                                      placeholder="Hayvanınız hakkında kısa bilgi..."
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white resize-none"><?= htmlspecialchars($pet['description'] ?? '') ?></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Özel Notlar</label>
                            <textarea name="special_notes" rows="2"
                                      placeholder="Alerjiler, kullanılan ilaçlar, özel bakım gereksinimleri..."
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white resize-none"><?= htmlspecialchars($pet['special_notes'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Current Pet Info -->
                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-6 border border-blue-200 dark:border-blue-800">
                    <h3 class="font-semibold text-blue-900 dark:text-blue-200 mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined">info</span>
                        Mevcut Hayvan Bilgileri
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-blue-800 dark:text-blue-300 font-medium">Tür:</span>
                            <span class="text-blue-700 dark:text-blue-400 ml-2">
                                <?php
                                $types = [
                                    'dog' => '🐕 Köpek',
                                    'cat' => '🐈 Kedi', 
                                    'bird' => '🦜 Kuş',
                                    'rabbit' => '🐰 Tavşan',
                                    'hamster' => '🐹 Hamster',
                                    'fish' => '🐠 Balık',
                                    'other' => '🐾 Diğer'
                                ];
                                echo $types[$pet['pet_type']] ?? 'Bilinmiyor';
                                ?>
                            </span>
                        </div>
                        <div>
                            <span class="text-blue-800 dark:text-blue-300 font-medium">Irk:</span>
                            <span class="text-blue-700 dark:text-blue-400 ml-2"><?= htmlspecialchars($pet['breed'] ?? 'Belirtilmemiş') ?></span>
                        </div>
                        <div>
                            <span class="text-blue-800 dark:text-blue-300 font-medium">Cinsiyet:</span>
                            <span class="text-blue-700 dark:text-blue-400 ml-2">
                                <?= $pet['gender'] === 'male' ? '♂️ Erkek' : ($pet['gender'] === 'female' ? '♀️ Dişi' : '❓ Bilinmiyor') ?>
                            </span>
                        </div>
                        <div>
                            <span class="text-blue-800 dark:text-blue-300 font-medium">Kilo:</span>
                            <span class="text-blue-700 dark:text-blue-400 ml-2"><?= $pet['weight'] ? number_format($pet['weight'], 1) . ' kg' : 'Belirtilmemiş' ?></span>
                        </div>
                    </div>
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
                            Güncelle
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
    const currentBreed = '<?= htmlspecialchars($pet['breed'] ?? '') ?>';

    // Initialize breed options for current pet type
    function initializeBreedOptions() {
        const selectedType = petTypeSelect.value;
        breedSelect.innerHTML = '<option value="">Seçiniz</option>';
        
        if (breedData[selectedType]) {
            breedData[selectedType].forEach(breed => {
                const option = document.createElement('option');
                option.value = breed;
                option.textContent = breed;
                if (breed === currentBreed) {
                    option.selected = true;
                }
                breedSelect.appendChild(option);
            });
            
            // Add "Diğer" option
            const otherOption = document.createElement('option');
            otherOption.value = 'other';
            otherOption.textContent = 'Diğer (Özel yazın)';
            if (currentBreed && !breedData[selectedType].includes(currentBreed)) {
                otherOption.selected = true;
                breedCustom.classList.remove('hidden');
                breedCustom.required = true;
            }
            breedSelect.appendChild(otherOption);
        }
    }

    // Initialize on page load
    initializeBreedOptions();

    // Update breed options when pet type changes
    petTypeSelect.addEventListener('change', function() {
        initializeBreedOptions();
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
        submitBtn.innerHTML = '<span class="flex items-center gap-2"><span class="material-symbols-outlined animate-spin">progress_activity</span>Güncelleniyor...</span>';
        submitBtn.disabled = true;

        const formData = new FormData(form);
        
        // Handle breed selection
        const selectedBreed = breedSelect.value;
        if (selectedBreed === 'other') {
            formData.set('breed', breedCustom.value);
        } else {
            formData.set('breed', selectedBreed);
        }
        
        fetch('/profile/pets/<?= $pet['id'] ?>', {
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
