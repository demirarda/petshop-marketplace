<?php
$title = 'Randevularım';
$description = 'Randevu geçmişiniz';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Randevularım</h1>

    <!-- Sekme Navigasyonu -->
    <div class="mb-8">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <button onclick="showTab('active')" id="active-tab" class="tab-button active py-2 px-1 border-b-2 border-primary text-primary font-medium text-sm">
                    Aktif Randevular
                </button>
                <button onclick="showTab('cancelled')" id="cancelled-tab" class="tab-button py-2 px-1 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm">
                    İptal Edilenler
                </button>
            </nav>
        </div>
    </div>

    <!-- Aktif Randevular Sekmesi -->
    <div id="active-appointments" class="tab-content">
        <?php if (is_array($appointments) && !empty($appointments)): ?>
        <div class="space-y-6">
            <?php foreach ($appointments as $appointment): ?>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-semibold text-gray-900">
                                    <?= htmlspecialchars($appointment['clinic_name']) ?>
                                </h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php
                                    switch ($appointment['status']) {
                                        case 'confirmed':
                                            echo 'bg-green-100 text-green-800';
                                            break;
                                        case 'cancelled':
                                            echo 'bg-red-100 text-red-800';
                                            break;
                                        case 'completed':
                                            echo 'bg-blue-100 text-blue-800';
                                            break;
                                        default:
                                            echo 'bg-gray-100 text-gray-800';
                                    }
                                    ?>">
                                    <?php
                                    switch ($appointment['status']) {
                                        case 'confirmed':
                                            echo 'Onaylandı';
                                            break;
                                        case 'cancelled':
                                            echo 'İptal Edildi';
                                            break;
                                        case 'completed':
                                            echo 'Tamamlandı';
                                            break;
                                        default:
                                            echo ucfirst($appointment['status']);
                                    }
                                    ?>
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Randevu Detayları</h4>
                                    <div class="space-y-1 text-sm text-gray-600">
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-alt mr-2 w-4"></i>
                                            <span><?= date('d.m.Y', strtotime($appointment['date'])) ?></span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-clock mr-2 w-4"></i>
                                            <span><?= date('H:i', strtotime($appointment['time'])) ?></span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-stopwatch mr-2 w-4"></i>
                                            <span><?= $appointment['duration'] ?? 30 ?> dakika</span>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Pet Bilgileri</h4>
                                    <div class="space-y-1 text-sm text-gray-600">
                                        <div class="flex items-center">
                                            <i class="fas fa-paw mr-2 w-4"></i>
                                            <span><?= htmlspecialchars($appointment['pet_name']) ?></span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-tag mr-2 w-4"></i>
                                            <span><?= htmlspecialchars($appointment['pet_type']) ?></span>
                                        </div>
                                        <div class="flex items-center">
                                            <i class="fas fa-birthday-cake mr-2 w-4"></i>
                                            <span><?= $appointment['pet_age'] ? $appointment['pet_age'] . ' ay' : 'Bilinmiyor' ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if ($appointment['reason']): ?>
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-900 mb-2">Randevu Sebebi</h4>
                                    <p class="text-sm text-gray-600"><?= htmlspecialchars($appointment['reason']) ?></p>
                                </div>
                            <?php endif; ?>

                            <div>
                                <h4 class="font-medium text-gray-900 mb-2">Veteriner Bilgileri</h4>
                                <div class="space-y-1 text-sm text-gray-600">
                                    <?php if ($appointment['address']): ?>
                                        <div class="flex items-center">
                                            <i class="fas fa-map-marker-alt mr-2 w-4"></i>
                                            <span><?= htmlspecialchars($appointment['address']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($appointment['vet_phone']): ?>
                                        <div class="flex items-center">
                                            <i class="fas fa-phone mr-2 w-4"></i>
                                            <a href="tel:<?= htmlspecialchars($appointment['vet_phone']) ?>" class="hover:text-blue-600">
                                                <?= htmlspecialchars($appointment['vet_phone']) ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 lg:mt-0 lg:ml-6">
                            <?php if ($appointment['status'] === 'confirmed'): ?>
                                <?php
                                $appointmentDateTime = $appointment['date'] . ' ' . $appointment['time'];
                                $twoHoursBefore = date('Y-m-d H:i:s', strtotime('-2 hours', strtotime($appointmentDateTime)));
                                $canCancel = date('Y-m-d H:i:s') <= $twoHoursBefore;
                                ?>
                                
                                <?php if ($canCancel): ?>
                                    <button onclick="cancelAppointment(<?= $appointment['id'] ?>)" 
                                            class="w-full lg:w-auto px-4 py-2 border border-red-300 text-red-600 rounded-md hover:bg-red-50 transition-colors">
                                        <i class="fas fa-times mr-2"></i>
                                        İptal Et
                                    </button>
                                <?php else: ?>
                                    <div class="text-sm text-gray-500 text-center">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        İptal için çok geç
                                    </div>
                                <?php endif; ?>
                            <?php elseif ($appointment['status'] === 'completed'): ?>
                                <div class="text-sm text-green-600 text-center">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Tamamlandı
                                </div>
                            <?php elseif ($appointment['status'] === 'cancelled'): ?>
                                <div class="text-sm text-red-600 text-center">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    İptal Edildi
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <div class="text-center py-12">
            <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Randevu bulunamadı</h3>
            <p class="text-gray-500 mb-6">Henüz herhangi bir randevunuz bulunmuyor.</p>
            <a href="/appointments" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i>
                Yeni Randevu Al
            </a>
        </div>
    <?php endif; ?>
    </div>

    <!-- İptal Edilen Randevular Sekmesi -->
    <div id="cancelled-appointments" class="tab-content hidden">
        <?php if (is_array($cancelledAppointments) && !empty($cancelledAppointments)): ?>
        <div class="space-y-6">
            <?php foreach ($cancelledAppointments as $appointment): ?>
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-semibold text-gray-900">
                                    <?= htmlspecialchars($appointment['clinic_name']) ?>
                                </h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    İptal Edildi
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt mr-2 w-4 text-gray-500"></i>
                                    <span><?= date('d.m.Y', strtotime($appointment['date'])) ?></span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-clock mr-2 w-4 text-gray-500"></i>
                                    <span><?= $appointment['time'] ?></span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-paw mr-2 w-4 text-gray-500"></i>
                                    <span><?= htmlspecialchars($appointment['pet_name']) ?></span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-birthday-cake mr-2 w-4"></i>
                                    <span><?= $appointment['pet_age'] ? $appointment['pet_age'] . ' ay' : 'Bilinmiyor' ?></span>
                                </div>
                            </div>

                            <?php if ($appointment['reason']): ?>
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-900 mb-2">Randevu Sebebi</h4>
                                    <p class="text-sm text-gray-600"><?= htmlspecialchars($appointment['reason']) ?></p>
                                </div>
                            <?php endif; ?>

                            <div class="bg-red-50 border border-red-200 rounded-md p-3">
                                <div class="flex items-center">
                                    <i class="fas fa-times-circle text-red-500 mr-2"></i>
                                    <span class="text-sm text-red-700">
                                        <strong>İptal Tarihi:</strong> <?= date('d.m.Y H:i', strtotime($appointment['cancelled_at'])) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <div class="text-center py-12">
                <i class="fas fa-ban text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">İptal edilen randevu yok</h3>
                <p class="text-gray-500">Henüz iptal ettiğiniz herhangi bir randevu bulunmuyor.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function showTab(tabName) {
    // Tüm sekmeleri gizle
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Tüm sekme butonlarını deaktif et
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active', 'border-primary', 'text-primary');
        button.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Seçilen sekmeyi göster
    if (tabName === 'active') {
        document.getElementById('active-appointments').classList.remove('hidden');
        document.getElementById('active-tab').classList.add('active', 'border-primary', 'text-primary');
        document.getElementById('active-tab').classList.remove('border-transparent', 'text-gray-500');
    } else if (tabName === 'cancelled') {
        document.getElementById('cancelled-appointments').classList.remove('hidden');
        document.getElementById('cancelled-tab').classList.add('active', 'border-primary', 'text-primary');
        document.getElementById('cancelled-tab').classList.remove('border-transparent', 'text-gray-500');
    }
}

function cancelAppointment(appointmentId) {
    if (confirm('Bu randevuyu iptal etmek istediğinizden emin misiniz?')) {
        fetch('/appointments/' + appointmentId + '/cancel', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Randevunuz iptal edildi.');
                location.reload();
            } else {
                alert(data.message || 'Randevu iptal edilirken bir hata oluştu.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu.');
        });
    }
}
</script>
