<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">🐾 Hayvanlarım</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">Evcil hayvanlarınızı yönetin ve sağlık takibini yapın</p>
            </div>
            <a href="/profile/pets/create" 
               class="bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary/90 transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined">add</span>
                Yeni Hayvan Ekle
            </a>
        </div>

        <?php if (empty($pets)): ?>
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="inline-block p-8 bg-white dark:bg-gray-800 rounded-2xl shadow-sm">
                    <span class="material-symbols-outlined text-8xl text-gray-300 dark:text-gray-600 mb-4 block">pets</span>
                    <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300 mb-2">Henüz Hayvan Eklemediniz</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-md mx-auto">
                        İlk evcil hayvanınızı ekleyerek sağlık takibini kolaylaştırın, randevularınızı yönetin.
                    </p>
                    <a href="/profile/pets/create" 
                       class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary/90 transition-colors">
                        <span class="material-symbols-outlined">add_circle</span>
                        İlk Hayvanımı Ekle
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Pets Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php 
                foreach ($pets as $pet):
                    $petObj = new \App\Models\UserPet($pet);
                ?>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group">
                        <!-- Pet Photo -->
                        <div class="relative h-48 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-gray-700 dark:to-gray-600">
                            <img src="<?= $petObj->getPhotoUrl() ?>" 
                                 alt="<?= htmlspecialchars($pet['name']) ?>"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute top-3 right-3 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold">
                                <?= $petObj->getPetTypeLabel() ?>
                            </div>
                        </div>

                        <!-- Pet Info -->
                        <div class="p-5">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                        <?= htmlspecialchars($pet['name']) ?>
                                    </h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        <?= htmlspecialchars($pet['breed'] ?? 'Melez') ?>
                                    </p>
                                </div>
                                <span class="text-2xl">
                                    <?= $pet['gender'] === 'male' ? '♂️' : ($pet['gender'] === 'female' ? '♀️' : '❓') ?>
                                </span>
                            </div>

                            <!-- Quick Stats -->
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Yaş</p>
                                    <p class="font-semibold text-gray-900 dark:text-white"><?= $petObj->getAge() ?></p>
                                </div>
                                <?php if ($pet['weight']): ?>
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Kilo</p>
                                        <p class="font-semibold text-gray-900 dark:text-white"><?= number_format($pet['weight'], 1) ?> kg</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Color & Microchip -->
                            <div class="flex flex-wrap gap-2 mb-4">
                                <?php if ($pet['color']): ?>
                                    <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 py-1 rounded-full">
                                        <?= htmlspecialchars($pet['color']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($pet['microchip_number']): ?>
                                    <span class="text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-2 py-1 rounded-full flex items-center gap-1">
                                        <span class="material-symbols-outlined" style="font-size: 14px;">verified</span>
                                        Mikroçipli
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Health Alerts -->
                            <?php
                            $nextVaccination = $petObj->getNextVaccination();
                            $upcomingCheckup = $petObj->getUpcomingCheckup();
                            ?>
                            <?php if ($nextVaccination || $upcomingCheckup): ?>
                                <div class="mb-4 space-y-2">
                                    <?php if ($nextVaccination): ?>
                                        <div class="text-xs bg-yellow-50 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-200 px-3 py-2 rounded-lg flex items-center gap-2">
                                            <span class="material-symbols-outlined" style="font-size: 16px;">vaccines</span>
                                            <span>Aşı: <?= date('d M Y', strtotime($nextVaccination['next_due_date'])) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($upcomingCheckup): ?>
                                        <div class="text-xs bg-blue-50 dark:bg-blue-900/20 text-blue-800 dark:text-blue-200 px-3 py-2 rounded-lg flex items-center gap-2">
                                            <span class="material-symbols-outlined" style="font-size: 16px;">medical_services</span>
                                            <span>Kontrol: <?= date('d M Y', strtotime($upcomingCheckup['next_due_date'])) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Actions -->
                            <div class="flex gap-2">
                                <a href="/profile/pets/<?= $pet['id'] ?>" 
                                   class="flex-1 text-center bg-primary/10 text-primary py-2 rounded-lg font-medium hover:bg-primary/20 transition-colors">
                                    Detay
                                </a>
                                <a href="/profile/pets/<?= $pet['id'] ?>/edit" 
                                   class="flex-1 text-center bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-2 rounded-lg font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                    Düzenle
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.material-symbols-outlined {
    font-variation-settings:
    'FILL' 0,
    'wght' 400,
    'GRAD' 0,
    'opsz' 24
}
</style>

