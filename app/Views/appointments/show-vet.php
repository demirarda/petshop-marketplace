<?php
$title = htmlspecialchars($vet->clinic_name ?? '') . ' - Randevu Al';
$description = htmlspecialchars($vet->clinic_name ?? '') . ' veteriner kliniğinden randevu alın';
?>

<!-- Modern Veterinary Detail Page -->
<div class="bg-background-light dark:bg-background-dark font-display text-zinc-900 dark:text-zinc-100">
    <div class="flex h-auto min-h-screen w-full flex-col overflow-x-hidden">
        <main class="flex-1">
            <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-8">
                    <!-- Breadcrumb -->
                    <nav class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                        <a class="hover:text-primary" href="/appointments">Klinikler</a>
                        <span>/</span>
                        <span class="font-medium text-zinc-800 dark:text-zinc-200"><?= htmlspecialchars($vet->clinic_name ?? '') ?></span>
                    </nav>

                    <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                        <!-- Vet Info -->
                        <div class="md:col-span-2">
                            <h1 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100"><?= htmlspecialchars($vet->clinic_name ?? '') ?></h1>
                            
                            <!-- Rating -->
                            <div class="mt-2 flex items-center gap-2">
                                <?php if (isset($vet->average_rating) && $vet->average_rating > 0): ?>
                                    <div class="flex items-center gap-0.5 text-primary">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <?php if ($i <= $vet->average_rating): ?>
                                                <span class="material-symbols-outlined text-base">star</span>
                                            <?php elseif ($i - 0.5 <= $vet->average_rating): ?>
                                                <span class="material-symbols-outlined text-base">star_half</span>
                                            <?php else: ?>
                                                <span class="material-symbols-outlined text-base text-zinc-300 dark:text-zinc-600">star</span>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="text-sm text-zinc-600 dark:text-zinc-400">
                                        <?= number_format($vet->average_rating, 1) ?> (<?= isset($vet->review_count) ? $vet->review_count : 0 ?> değerlendirme)
                                    </p>
                                <?php else: ?>
                                    <p class="text-sm text-zinc-600 dark:text-zinc-400">Henüz değerlendirilmemiş</p>
                                <?php endif; ?>
                            </div>

                            <!-- Description -->
                            <p class="mt-4 text-zinc-600 dark:text-zinc-400">
                                <?= htmlspecialchars($vet->description ?? 'Profesyonel veteriner hizmetleri sunan modern bir klinik.') ?>
                            </p>

                            <!-- Clinic Details -->
                            <div class="mt-6 rounded-lg border border-zinc-200/80 dark:border-zinc-800/50 bg-white dark:bg-zinc-900/50 p-6">
                                <dl class="grid grid-cols-1 gap-y-4 text-sm sm:grid-cols-2 sm:gap-x-8">
                                    <?php if ($vet->address): ?>
                                        <div>
                                            <dt class="font-medium text-zinc-500 dark:text-zinc-400">Adres</dt>
                                            <dd class="mt-1 text-zinc-800 dark:text-zinc-200"><?= htmlspecialchars($vet->address) ?></dd>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($vet->phone): ?>
                                        <div>
                                            <dt class="font-medium text-zinc-500 dark:text-zinc-400">Telefon</dt>
                                            <dd class="mt-1 text-zinc-800 dark:text-zinc-200">
                                                <a href="tel:<?= htmlspecialchars($vet->phone) ?>" class="hover:text-primary"><?= htmlspecialchars($vet->phone) ?></a>
                                            </dd>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($vet->services): ?>
                                        <div>
                                            <dt class="font-medium text-zinc-500 dark:text-zinc-400">Hizmetler</dt>
                                            <dd class="mt-1 text-zinc-800 dark:text-zinc-200"><?= htmlspecialchars($vet->services) ?></dd>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div>
                                        <dt class="font-medium text-zinc-500 dark:text-zinc-400">Çalışma Saatleri</dt>
                                        <dd class="mt-1 text-zinc-800 dark:text-zinc-200">
                                            <?= htmlspecialchars($vet->working_hours ?? 'Pazartesi-Cuma: 09:00-18:00, Cumartesi: 09:00-17:00, Pazar: Kapalı') ?>
                                        </dd>
                                    </div>
                                    
                                    <div>
                                        <dt class="font-medium text-zinc-500 dark:text-zinc-400">Acil Servis</dt>
                                        <dd class="mt-1 flex items-center gap-2 font-semibold <?= $vet->is_emergency ? 'text-green-600' : 'text-zinc-600 dark:text-zinc-400' ?>">
                                            <span class="material-symbols-outlined text-lg"><?= $vet->is_emergency ? 'verified' : 'cancel' ?></span>
                                            <span><?= $vet->is_emergency ? 'Mevcut' : 'Mevcut Değil' ?></span>
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        <!-- Clinic Image -->
                        <div class="aspect-h-4 aspect-w-3 overflow-hidden rounded-xl">
                            <?php if (!empty($vet->photo_url)): ?>
                                <img alt="<?= htmlspecialchars($vet->clinic_name ?? '') ?>" class="h-full w-full object-cover" src="<?= htmlspecialchars($vet->photo_url) ?>"/>
                            <?php else: ?>
                                <div class="h-full w-full bg-zinc-200 dark:bg-zinc-800 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-6xl text-zinc-400 dark:text-zinc-600">local_hospital</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Available Appointments -->
                    <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                        <div class="flex items-center justify-between mb-5">
                            <h2 class="text-xl font-bold text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary">calendar_month</span>
                                Müsait Randevular
                            </h2>
                            <span class="bg-primary/10 text-primary px-2.5 py-1 rounded-full text-xs font-semibold">
                                <?= count($slots ?? []) ?> Slot
                            </span>
                        </div>
                        
                        <?php if (is_array($slots) && !empty($slots)): ?>
                            <div class="space-y-5">
                                <?php 
                                $groupedSlots = [];
                                $turkishDays = [
                                    'Monday' => 'Pzt',
                                    'Tuesday' => 'Sal',
                                    'Wednesday' => 'Çar',
                                    'Thursday' => 'Per',
                                    'Friday' => 'Cum',
                                    'Saturday' => 'Cmt',
                                    'Sunday' => 'Paz'
                                ];
                                
                                foreach ($slots as $slot) {
                                    $date = date('Y-m-d', strtotime($slot['date']));
                                    $dayName = date('l', strtotime($slot['date']));
                                    $turkishDay = $turkishDays[$dayName] ?? $dayName;
                                    $formattedDate = $turkishDay . ' - ' . date('d M', strtotime($slot['date']));
                                    $groupedSlots[$formattedDate][] = $slot;
                                }
                                
                                foreach ($groupedSlots as $dateLabel => $daySlots): 
                                ?>
                                    <div class="border-l-4 border-primary pl-4">
                                        <div class="flex items-center justify-between mb-3">
                                            <h3 class="text-sm font-bold text-zinc-700 dark:text-zinc-300"><?= $dateLabel ?></h3>
                                            <span class="text-xs text-zinc-500"><?= count($daySlots) ?> müsait</span>
                                        </div>
                                        <div class="flex flex-wrap gap-2">
                                            <?php foreach ($daySlots as $slot): ?>
                                                <button onclick="bookSlot(<?= $slot['id'] ?>, '<?= date('d.m.Y', strtotime($slot['date'])) ?>', '<?= date('H:i', strtotime($slot['start_time'])) ?>')" 
                                                        class="group inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-gradient-to-br from-primary/5 to-primary/10 border border-primary/30 hover:from-primary hover:to-primary/90 hover:text-white hover:border-primary transition-all duration-200">
                                                    <span class="material-symbols-outlined text-sm group-hover:scale-110 transition-transform">schedule</span>
                                                    <span class="text-sm font-semibold"><?= date('H:i', strtotime($slot['start_time'])) ?></span>
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="mt-6 text-center py-8">
                                <span class="material-symbols-outlined text-6xl text-zinc-300 dark:text-zinc-600">event_busy</span>
                                <h4 class="text-lg font-medium text-zinc-600 dark:text-zinc-400 mb-2">Müsait randevu yok</h4>
                                <p class="text-zinc-500 dark:text-zinc-500">Bu veteriner için şu anda müsait randevu saati bulunmuyor.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Booking Modal -->
<div id="bookingModal" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-900/75 hidden">
    <div class="w-full max-w-md rounded-xl bg-background-light dark:bg-background-dark p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold">Randevu Oluştur</h2>
            <button onclick="closeBookingModal()" class="text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <form id="bookingForm" class="mt-6 space-y-4">
            <input type="hidden" id="slotId" name="slot_id">
            <input type="hidden" name="vet_id" value="<?= $vet->id ?>">
            
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="appointmentDate">Randevu Tarihi</label>
                <input class="mt-1 block w-full rounded border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 focus:border-primary focus:ring-primary" 
                       id="appointmentDate" type="text" readonly/>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="appointmentTime">Randevu Saati</label>
                <input class="mt-1 block w-full rounded border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 focus:border-primary focus:ring-primary" 
                       id="appointmentTime" type="text" readonly/>
            </div>
            
            <!-- Pet Selection -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="pet_id">Hangi Hayvan İçin? *</label>
                <select class="mt-1 block w-full rounded border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 focus:border-primary focus:ring-primary" 
                        id="pet_id" name="pet_id" required>
                    <option value="">Hayvan seçin</option>
                    <?php if (\Core\Auth::check()): ?>
                        <?php
                        $db = \Core\Database::getInstance();
                        $userPets = $db->fetchAll(
                            "SELECT * FROM user_pets WHERE user_id = ? AND is_active = 1 ORDER BY name",
                            [\Core\Auth::user()->id]
                        );
                        ?>
                        <?php foreach ($userPets as $pet): ?>
                            <option value="<?= $pet['id'] ?>">
                                <?= htmlspecialchars($pet['name']) ?> 
                                (<?= ucfirst($pet['pet_type']) ?> - <?= htmlspecialchars($pet['breed'] ?? 'Melez') ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <?php if (!\Core\Auth::check()): ?>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                        Hayvan seçmek için <a href="/login" class="text-primary hover:underline">giriş yapın</a>
                    </p>
                <?php elseif (empty($userPets ?? [])): ?>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                        <a href="/profile/pets/create" class="text-primary hover:underline">Hayvan ekleyin</a> önce
                    </p>
                <?php endif; ?>
            </div>
            
            <!-- Pet Info Display (when selected) -->
            <div id="selectedPetInfo" class="hidden bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 border border-blue-200 dark:border-blue-800">
                <h4 class="font-semibold text-blue-900 dark:text-blue-200 mb-2">Seçilen Hayvan Bilgileri</h4>
                <div id="petInfoContent" class="text-sm text-blue-800 dark:text-blue-300"></div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="reason">Randevu Sebebi *</label>
                <textarea class="mt-1 block w-full rounded border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 focus:border-primary focus:ring-primary" 
                          id="reason" name="reason" rows="3" required placeholder="Randevu sebebinizi açıklayın..."></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300" for="phone">Telefon *</label>
                <input class="mt-1 block w-full rounded border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 focus:border-primary focus:ring-primary" 
                       id="phone" name="phone" type="tel" required/>
            </div>
            
            <div class="pt-4">
                <button class="w-full rounded-lg bg-primary py-2.5 text-sm font-bold text-white hover:bg-primary/90" type="submit">
                    Randevu Oluştur
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Pet data for display
const petData = <?= json_encode($userPets ?? []) ?>;

function bookSlot(slotId, date, time) {
    document.getElementById('slotId').value = slotId;
    document.getElementById('appointmentDate').value = date;
    document.getElementById('appointmentTime').value = time;
    document.getElementById('bookingModal').classList.remove('hidden');
}

function closeBookingModal() {
    document.getElementById('bookingModal').classList.add('hidden');
}

// Show pet info when selected
document.getElementById('pet_id').addEventListener('change', function() {
    const selectedPetId = this.value;
    const petInfoDiv = document.getElementById('selectedPetInfo');
    const petInfoContent = document.getElementById('petInfoContent');
    
    if (selectedPetId && petData.length > 0) {
        const selectedPet = petData.find(pet => pet.id == selectedPetId);
        if (selectedPet) {
            petInfoContent.innerHTML = `
                <div class="grid grid-cols-2 gap-2">
                    <div><strong>Ad:</strong> ${selectedPet.name}</div>
                    <div><strong>Tür:</strong> ${selectedPet.pet_type}</div>
                    <div><strong>Irk:</strong> ${selectedPet.breed || 'Melez'}</div>
                    <div><strong>Cinsiyet:</strong> ${selectedPet.gender === 'male' ? 'Erkek' : (selectedPet.gender === 'female' ? 'Dişi' : 'Bilinmiyor')}</div>
                    <div><strong>Yaş:</strong> ${selectedPet.birth_date ? Math.floor((new Date() - new Date(selectedPet.birth_date)) / (1000 * 60 * 60 * 24 * 365)) + ' yaş' : 'Bilinmiyor'}</div>
                    <div><strong>Kilo:</strong> ${selectedPet.weight ? selectedPet.weight + ' kg' : 'Bilinmiyor'}</div>
                </div>
            `;
            petInfoDiv.classList.remove('hidden');
        }
    } else {
        petInfoDiv.classList.add('hidden');
    }
});

document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    
    fetch('/appointments/book', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('Randevunuz başarıyla oluşturuldu!');
            closeBookingModal();
            location.reload(); // Refresh to update available slots
        } else {
            alert(result.message || 'Randevu oluşturulurken bir hata oluştu.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu.');
    });
});
</script>
