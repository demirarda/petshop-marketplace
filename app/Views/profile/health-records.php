<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="/profile" class="hover:text-primary">Profilim</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li><a href="/profile/pets" class="hover:text-primary">Hayvanlarım</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li class="text-gray-900 dark:text-white"><?= htmlspecialchars($pet['name']) ?> - Sağlık Kayıtları</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">🏥 Sağlık Kayıtları</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2"><?= htmlspecialchars($pet['name']) ?> için sağlık geçmişi</p>
                </div>
                <a href="/profile/pets/<?= $pet['id'] ?>/health-record" 
                   class="px-4 py-2 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-colors">
                    Yeni Kayıt Ekle
                </a>
            </div>
        </div>

        <!-- Pet Info Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-8">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-gray-700 dark:to-gray-600 rounded-full flex items-center justify-center">
                    <span class="text-2xl">
                        <?php
                        $emojis = [
                            'dog' => '🐕',
                            'cat' => '🐈', 
                            'bird' => '🦜',
                            'rabbit' => '🐰',
                            'hamster' => '🐹',
                            'fish' => '🐠',
                            'other' => '🐾'
                        ];
                        echo $emojis[$pet['pet_type']] ?? '🐾';
                        ?>
                    </span>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($pet['name']) ?></h2>
                    <p class="text-gray-600 dark:text-gray-400">
                        <?= ucfirst($pet['pet_type']) ?> - <?= htmlspecialchars($pet['breed'] ?? 'Melez') ?>
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        <?= $pet['gender'] === 'male' ? '♂️ Erkek' : ($pet['gender'] === 'female' ? '♀️ Dişi' : '❓ Bilinmiyor') ?>
                        <?php if ($pet['weight']): ?>
                            • <?= number_format($pet['weight'], 1) ?> kg
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Health Records -->
        <?php if (!empty($healthRecords)): ?>
            <div class="space-y-6">
                <?php foreach ($healthRecords as $record): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    <?= date('d.m.Y', strtotime($record['created_at'])) ?>
                                </h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Dr. <?= htmlspecialchars($record['vet_name']) ?> • <?= htmlspecialchars($record['vet_phone']) ?>
                                </p>
                                <?php if ($record['appointment_reason']): ?>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        Randevu sebebi: <?= htmlspecialchars($record['appointment_reason']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400 rounded-full text-sm font-medium">
                                Veteriner Kaydı
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Diagnosis -->
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-sm">medical_services</span>
                                    Teşhis
                                </h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                    <?= nl2br(htmlspecialchars($record['diagnosis'])) ?>
                                </p>
                            </div>

                            <!-- Treatment -->
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-sm">healing</span>
                                    Tedavi
                                </h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                    <?= nl2br(htmlspecialchars($record['treatment'])) ?>
                                </p>
                            </div>
                        </div>

                        <!-- Medications -->
                        <?php if ($record['medications']): ?>
                            <div class="mt-6">
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-sm">medication</span>
                                    İlaçlar
                                </h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3">
                                    <?= nl2br(htmlspecialchars($record['medications'])) ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <!-- Physical Measurements -->
                        <?php if ($record['weight'] || $record['temperature']): ?>
                            <div class="mt-6">
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-sm">monitor_heart</span>
                                    Fiziksel Ölçümler
                                </h4>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    <?php if ($record['weight']): ?>
                                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3 text-center">
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Kilo</p>
                                            <p class="text-lg font-semibold text-gray-900 dark:text-white"><?= number_format($record['weight'], 1) ?> kg</p>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($record['temperature']): ?>
                                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3 text-center">
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Sıcaklık</p>
                                            <p class="text-lg font-semibold text-gray-900 dark:text-white"><?= number_format($record['temperature'], 1) ?>°C</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Next Appointment -->
                        <?php if ($record['next_appointment_date']): ?>
                            <div class="mt-6">
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-sm">event</span>
                                    Kontrol Randevusu
                                </h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-3">
                                    📅 <?= date('d.m.Y', strtotime($record['next_appointment_date'])) ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <!-- Notes -->
                        <?php if ($record['notes']): ?>
                            <div class="mt-6">
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-sm">note</span>
                                    Ek Notlar
                                </h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                    <?= nl2br(htmlspecialchars($record['notes'])) ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600 mb-4 block">medical_services</span>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Henüz sağlık kaydı yok</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6"><?= htmlspecialchars($pet['name']) ?> için henüz veteriner kaydı bulunmuyor.</p>
                <a href="/profile/pets/<?= $pet['id'] ?>/health-record" 
                   class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-colors">
                    <span class="material-symbols-outlined">add</span>
                    İlk Kaydı Ekle
                </a>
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
