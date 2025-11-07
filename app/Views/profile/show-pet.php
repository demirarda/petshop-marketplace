<?php
$petObj = new \App\Models\UserPet($pet);
?>
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="/profile" class="hover:text-primary">Profilim</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li><a href="/profile/pets" class="hover:text-primary">Hayvanlarım</a></li>
                <li><span class="material-symbols-outlined text-xs">chevron_right</span></li>
                <li class="text-gray-900 dark:text-white"><?= htmlspecialchars($pet['name']) ?></li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Pet Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden sticky top-8">
                    <!-- Photo -->
                    <div class="relative h-64 bg-gradient-to-br from-blue-100 to-purple-100 dark:from-gray-700 dark:to-gray-600">
                        <img src="<?= $petObj->getPhotoUrl() ?>" 
                             alt="<?= htmlspecialchars($pet['name']) ?>"
                             class="w-full h-full object-cover">
                        <div class="absolute top-4 right-4">
                            <span class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-semibold">
                                <?= $petObj->getPetTypeLabel() ?>
                            </span>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                                    <?= htmlspecialchars($pet['name']) ?>
                                </h1>
                                <p class="text-gray-600 dark:text-gray-400">
                                    <?= htmlspecialchars($pet['breed'] ?? 'Melez') ?>
                                </p>
                            </div>
                            <span class="text-3xl">
                                <?= $pet['gender'] === 'male' ? '♂️' : ($pet['gender'] === 'female' ? '♀️' : '❓') ?>
                            </span>
                        </div>

                        <!-- Stats -->
                        <div class="space-y-3 mb-6">
                            <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Yaş</span>
                                <span class="font-semibold text-gray-900 dark:text-white"><?= $petObj->getAge() ?></span>
                            </div>
                            <?php if ($pet['weight']): ?>
                                <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Kilo</span>
                                    <span class="font-semibold text-gray-900 dark:text-white"><?= number_format($pet['weight'], 1) ?> kg</span>
                                </div>
                            <?php endif; ?>
                            <?php if ($pet['color']): ?>
                                <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Renk</span>
                                    <span class="font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($pet['color']) ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($pet['microchip_number']): ?>
                                <div class="flex items-center justify-between py-2">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Mikroçip</span>
                                    <span class="font-mono text-sm text-green-600 dark:text-green-400"><?= htmlspecialchars($pet['microchip_number']) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Actions -->
                        <div class="space-y-2">
                            <a href="/profile/pets/<?= $pet['id'] ?>/edit" 
                               class="block w-full text-center bg-primary text-white py-3 rounded-lg font-semibold hover:bg-primary/90 transition-colors">
                                Düzenle
                            </a>
                            <button onclick="confirmDelete(<?= $pet['id'] ?>)" 
                                    class="block w-full text-center bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-lg font-semibold hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                Sil
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Health Records & Notes -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Special Notes -->
                <?php if ($pet['special_notes']): ?>
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl p-6">
                        <h3 class="font-semibold text-yellow-900 dark:text-yellow-200 mb-2 flex items-center gap-2">
                            <span class="material-symbols-outlined">warning</span>
                            Önemli Notlar
                        </h3>
                        <p class="text-yellow-800 dark:text-yellow-300"><?= nl2br(htmlspecialchars($pet['special_notes'])) ?></p>
                    </div>
                <?php endif; ?>

                <!-- Health Records -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">medical_services</span>
                            Sağlık Kayıtları
                        </h2>
                        <div class="flex gap-2">
                            <a href="/profile/pets/<?= $pet['id'] ?>/health-records" 
                               class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg font-medium hover:bg-blue-200 transition-colors flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                                Tüm Kayıtlar
                            </a>
                            <button onclick="showAddRecordModal()" 
                                    class="bg-primary/10 text-primary px-4 py-2 rounded-lg font-medium hover:bg-primary/20 transition-colors flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">add</span>
                                Kayıt Ekle
                            </button>
                        </div>
                    </div>

                    <?php if (empty($healthRecords)): ?>
                        <div class="text-center py-8">
                            <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600 mb-3 block">event_note</span>
                            <p class="text-gray-500 dark:text-gray-400">Henüz sağlık kaydı yok</p>
                            <button onclick="showAddRecordModal()" 
                                    class="mt-4 text-primary hover:underline font-medium">
                                İlk kaydı ekleyin
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($healthRecords as $record): ?>
                                <?php
                                $typeIcons = [
                                    'vaccination' => 'vaccines',
                                    'checkup' => 'stethoscope',
                                    'illness' => 'medical_information',
                                    'surgery' => 'healing',
                                    'medication' => 'medication'
                                ];
                                $typeColors = [
                                    'vaccination' => 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-700 dark:text-green-300',
                                    'checkup' => 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300',
                                    'illness' => 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-700 dark:text-red-300',
                                    'surgery' => 'bg-purple-50 dark:bg-purple-900/20 border-purple-200 dark:border-purple-800 text-purple-700 dark:text-purple-300',
                                    'medication' => 'bg-orange-50 dark:bg-orange-900/20 border-orange-200 dark:border-orange-800 text-orange-700 dark:text-orange-300'
                                ];
                                $icon = $typeIcons[$record['record_type']] ?? 'event_note';
                                $colorClass = $typeColors[$record['record_type']] ?? 'bg-gray-50 dark:bg-gray-700 border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300';
                                ?>
                                <div class="border <?= $colorClass ?> rounded-lg p-4">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start gap-3 flex-1">
                                            <span class="material-symbols-outlined mt-0.5"><?= $icon ?></span>
                                            <div class="flex-1">
                                                <h4 class="font-semibold mb-1"><?= htmlspecialchars($record['title']) ?></h4>
                                                <?php if ($record['description']): ?>
                                                    <p class="text-sm opacity-90 mb-2"><?= htmlspecialchars($record['description']) ?></p>
                                                <?php endif; ?>
                                                <div class="flex flex-wrap gap-3 text-xs opacity-80">
                                                    <span>📅 <?= date('d M Y', strtotime($record['record_date'])) ?></span>
                                                    <?php if ($record['clinic_name']): ?>
                                                        <span>🏥 <?= htmlspecialchars($record['clinic_name']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($record['next_due_date']): ?>
                                                    <div class="mt-2 text-xs font-semibold">
                                                        ⏰ Sonraki: <?= date('d M Y', strtotime($record['next_due_date'])) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(petId) {
    if (confirm('Bu hayvanı silmek istediğinizden emin misiniz?')) {
        fetch(`/profile/pets/${petId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.href = '/profile/pets';
            } else {
                alert(data.message || 'Bir hata oluştu.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu.');
        });
    }
}

function showAddRecordModal() {
    alert('Sağlık kaydı ekleme özelliği yakında eklenecek!');
}
</script>

<style>
.material-symbols-outlined {
    font-variation-settings:
    'FILL' 0,
    'wght' 400,
    'GRAD' 0,
    'opsz' 24
}
</style>

