<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">🏥 Veteriner Paneli</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Randevularınızı yönetin ve sağlık kayıtları ekleyin</p>
        </div>


        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900/20 dark:text-blue-400">
                        <span class="material-symbols-outlined text-2xl">calendar_today</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Bugünkü Randevular</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= count($todayAppointments ?? []) ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 dark:bg-green-900/20 dark:text-green-400">
                        <span class="material-symbols-outlined text-2xl">event_available</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Toplam Randevu</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= count($appointments ?? []) ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 dark:bg-purple-900/20 dark:text-purple-400">
                        <span class="material-symbols-outlined text-2xl">medical_services</span>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Sağlık Kayıtları</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">-</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Appointments -->
        <?php if (!empty($todayAppointments)): ?>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">today</span>
                    Bugünkü Randevular
                </h2>
                
                <div class="space-y-4">
                    <?php foreach ($todayAppointments as $appointment): ?>
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h3 class="font-semibold text-gray-900 dark:text-white">
                                            <?= htmlspecialchars($appointment['customer_name']) ?>
                                        </h3>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            <?= date('H:i', strtotime($appointment['start_time'])) ?> - <?= date('H:i', strtotime($appointment['end_time'])) ?>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400">
                                        <span>🐾 <?= htmlspecialchars($appointment['pet_name']) ?> (<?= ucfirst($appointment['pet_type']) ?>)</span>
                                        <span>📞 <?= htmlspecialchars($appointment['customer_phone']) ?></span>
                                    </div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        <?= htmlspecialchars($appointment['reason']) ?>
                                    </p>
                                </div>
                                <div class="flex gap-2">
                                    <a href="/vet/appointments/<?= $appointment['id'] ?>/health-record" 
                                       class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
                                        Sağlık Kaydı Ekle
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- All Appointments -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">event</span>
                Tüm Randevular
            </h2>
            
            <?php if (!empty($appointments)): ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Müşteri</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Hayvan</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Tarih/Saat</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Sebep</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Durum</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $appointment): ?>
                                <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="py-3 px-4">
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($appointment['customer_name']) ?></p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400"><?= htmlspecialchars($appointment['customer_phone']) ?></p>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($appointment['pet_name']) ?></p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400"><?= ucfirst($appointment['pet_type']) ?> - <?= htmlspecialchars($appointment['breed'] ?? 'Melez') ?></p>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white"><?= date('d.m.Y', strtotime($appointment['date'])) ?></p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400"><?= date('H:i', strtotime($appointment['start_time'])) ?> - <?= date('H:i', strtotime($appointment['end_time'])) ?></p>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <p class="text-sm text-gray-600 dark:text-gray-400"><?= htmlspecialchars($appointment['reason']) ?></p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium <?= $appointment['status'] === 'confirmed' ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' ?>">
                                            <?= $appointment['status'] === 'confirmed' ? 'Onaylandı' : ucfirst($appointment['status']) ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex gap-2">
                                            <?php if ($appointment['status'] === 'confirmed'): ?>
                                                <a href="/vet/appointments/<?= $appointment['id'] ?>/health-record" 
                                                   class="px-3 py-1 bg-primary text-white rounded text-sm hover:bg-primary/90 transition-colors">
                                                    Sağlık Kaydı
                                                </a>
                                            <?php else: ?>
                                                <span class="px-3 py-1 bg-gray-100 text-gray-500 rounded text-sm">
                                                    Tamamlandı
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-8">
                    <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600 mb-3 block">event_busy</span>
                    <p class="text-gray-500 dark:text-gray-400">Henüz randevu yok</p>
                </div>
            <?php endif; ?>
        </div>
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