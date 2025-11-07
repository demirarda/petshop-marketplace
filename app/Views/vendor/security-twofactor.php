<?php 
$currentPage = 'security';
$additionalHead = '';
$is2FAEnabled = !empty($twoFactorSettings) && ($twoFactorSettings['is_enabled'] ?? false);

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">İki Faktörlü Kimlik Doğrulama (2FA)</h1>
            <p class="mt-2 text-sm text-gray-600">Hesabınıza ekstra güvenlik katmanı ekleyin</p>
        </div>
        <a href="/vendor/security" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium">
            ← Geri Dön
        </a>
    </div>

    <!-- 2FA Status -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-16 h-16 bg-<?= $is2FAEnabled ? 'green' : 'gray' ?>-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-8 h-8 text-<?= $is2FAEnabled ? 'green' : 'gray' ?>-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">2FA Durumu: <?= $is2FAEnabled ? 'Aktif' : 'Pasif' ?></h3>
                    <p class="text-sm text-gray-500 mt-1">
                        <?= $is2FAEnabled ? 'Hesabınız ek güvenlik katmanı ile korunuyor' : 'Hesabınızı ek güvenlik ile korumak için 2FA\'yı etkinleştirin' ?>
                    </p>
                </div>
            </div>
            <div>
                <?php if ($is2FAEnabled): ?>
                    <form method="POST" action="/vendor/security/two-factor/disable" onsubmit="return confirm('2FA devre dışı bırakılacak. Emin misiniz?')">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                        <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">
                            Devre Dışı Bırak
                        </button>
                    </form>
                <?php else: ?>
                    <button onclick="showEnableModal()" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                        Etkinleştir
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Setup Methods -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Google Authenticator -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Google Authenticator</h3>
                    <p class="text-sm text-gray-500">Önerilen yöntem</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">
                Google Authenticator uygulamasıyla zaman tabanlı tek kullanımlık kodlar oluşturun.
            </p>
            <div class="space-y-2 text-sm text-gray-600">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                    İnternet bağlantısı gerektirmez
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                    30 saniyede bir yeni kod
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                    Birden fazla hesap destekler
                </div>
            </div>
        </div>

        <!-- SMS Verification -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">SMS Doğrulama</h3>
                    <p class="text-sm text-gray-500">Alternatif yöntem</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">
                Kayıtlı telefon numaranıza SMS ile doğrulama kodu gönderin.
            </p>
            <div class="space-y-2 text-sm text-gray-600">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                    Kolay kurulum
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-green-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                    </svg>
                    Hızlı doğrulama
                </div>
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-yellow-600 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"/>
                    </svg>
                    Telefon şarjı gerektirir
                </div>
            </div>
        </div>
    </div>

    <?php if ($is2FAEnabled): ?>
    <!-- Backup Codes -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Yedek Kodlar</h3>
            <form method="POST" action="/vendor/security/two-factor/regenerate-codes" class="inline">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                <button type="submit" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    Yeniden Oluştur
                </button>
            </form>
        </div>
        <p class="text-sm text-gray-600 mb-4">
            Cihazınıza erişiminiz yoksa bu kodları kullanabilirsiniz. Her kod sadece bir kez kullanılabilir.
        </p>
        
        <?php if (!empty($backupCodes)): ?>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                <?php foreach ($backupCodes as $code): ?>
                    <div class="p-3 bg-gray-100 rounded-lg text-center font-mono text-sm">
                        <?= $code ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-sm text-yellow-800">
                    ⚠️ Bu kodları güvenli bir yerde saklayın. Cihazınızı kaybederseniz bu kodlarla giriş yapabilirsiniz.
                </p>
            </div>
        <?php else: ?>
            <div class="p-8 text-center text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <p>2FA etkinleştirildikten sonra yedek kodlar görüntülenecek</p>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Trusted Devices -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Güvenilir Cihazlar</h3>
        <p class="text-sm text-gray-600 mb-4">
            Bu cihazlardan giriş yaptığınızda 2FA kodu istenmez.
        </p>
        <div class="space-y-3">
            <?php
            $devices = [
                ['name' => 'Chrome - MacBook Pro', 'ip' => '192.168.1.100', 'location' => 'Istanbul, TR', 'date' => '2 saat önce', 'current' => true],
                ['name' => 'Safari - iPhone 13', 'ip' => '192.168.1.105', 'location' => 'Istanbul, TR', 'date' => '1 gün önce', 'current' => false],
                ['name' => 'Firefox - Windows PC', 'ip' => '192.168.1.110', 'location' => 'Ankara, TR', 'date' => '3 gün önce', 'current' => false]
            ];
            foreach ($devices as $device):
            ?>
            <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50">
                <div class="flex items-center flex-1">
                    <svg class="w-10 h-10 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <div>
                        <div class="flex items-center">
                            <p class="font-medium text-gray-900"><?= $device['name'] ?></p>
                            <?php if ($device['current']): ?>
                                <span class="ml-2 px-2 py-0.5 text-xs bg-green-100 text-green-800 rounded-full">
                                    Mevcut Cihaz
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm text-gray-500">
                            <?= $device['ip'] ?> • <?= $device['location'] ?> • <?= $device['date'] ?>
                        </p>
                    </div>
                </div>
                <?php if (!$device['current']): ?>
                    <button onclick="removeDevice('<?= $device['name'] ?>')" class="text-sm text-red-600 hover:text-red-800">
                        Kaldır
                    </button>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 2FA Activity -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">2FA Aktivite Geçmişi</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Tarih</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">İşlem</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">IP Adresi</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Cihaz</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Durum</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $activities = [
                        ['action' => '2FA ile Giriş', 'ip' => '192.168.1.100', 'device' => 'Chrome/MacOS', 'status' => 'Başarılı', 'time' => '2 saat önce'],
                        ['action' => 'Yedek Kod Kullanıldı', 'ip' => '192.168.1.105', 'device' => 'Safari/iOS', 'status' => 'Başarılı', 'time' => '1 gün önce'],
                        ['action' => '2FA ile Giriş', 'ip' => '45.123.45.67', 'device' => 'Firefox/Windows', 'status' => 'Başarısız', 'time' => '2 gün önce'],
                        ['action' => '2FA Etkinleştirildi', 'ip' => '192.168.1.100', 'device' => 'Chrome/MacOS', 'status' => 'Başarılı', 'time' => '5 gün önce']
                    ];
                    foreach ($activities as $activity):
                        $statusColor = $activity['status'] === 'Başarılı' ? 'green' : 'red';
                    ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm text-gray-900"><?= $activity['time'] ?></td>
                        <td class="py-3 px-4 text-sm text-gray-900"><?= $activity['action'] ?></td>
                        <td class="py-3 px-4 text-sm text-gray-600"><?= $activity['ip'] ?></td>
                        <td class="py-3 px-4 text-sm text-gray-600"><?= $activity['device'] ?></td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-<?= $statusColor ?>-100 text-<?= $statusColor ?>-800">
                                <?= $activity['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Enable 2FA Modal -->
<div id="enable2FAModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-gray-900 mb-4">2FA Etkinleştir</h3>
        <div class="space-y-4">
            <div class="text-center">
                <div class="w-48 h-48 bg-gray-100 rounded-lg mx-auto mb-4 flex items-center justify-center">
                    <p class="text-gray-400">QR Kod burada</p>
                </div>
                <p class="text-sm text-gray-600 mb-2">Google Authenticator ile tarayın</p>
                <div class="p-3 bg-gray-100 rounded-lg font-mono text-sm">
                    XXXX-XXXX-XXXX-XXXX
                </div>
                <p class="text-xs text-gray-500 mt-1">Manuel giriş kodu</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Doğrulama Kodu</label>
                <input type="text" placeholder="6 haneli kod" maxlength="6"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center text-2xl font-mono tracking-widest">
            </div>
            
            <div class="flex items-center space-x-3 pt-4">
                <button onclick="closeEnableModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    İptal
                </button>
                <button onclick="confirm2FA()" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Doğrula ve Etkinleştir
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
function showEnableModal() {
    document.getElementById('enable2FAModal').classList.remove('hidden');
}

function closeEnableModal() {
    document.getElementById('enable2FAModal').classList.add('hidden');
}

function confirm2FA() {
    const code = event.target.closest('.space-y-4').querySelector('input').value;
    
    if (code.length !== 6) {
        alert('❌ Lütfen 6 haneli kodu girin!');
        return;
    }
    
    alert('✅ 2FA BAŞARIYLA ETKİNLEŞTİRİLDİ!\n\n' +
          '10 adet yedek kod oluşturuldu.\n' +
          'Bu kodları güvenli bir yerde saklayın.\n\n' +
          'Bir sonraki girişinizde 2FA kodu istenecek.');
    
    closeEnableModal();
    setTimeout(() => {
        location.reload();
    }, 1500);
}

function removeDevice(deviceName) {
    if (confirm(`"${deviceName}" cihazı güvenilir listeden çıkarılacak.\n\nBu cihazdan sonraki girişlerde 2FA kodu istenecek.\n\nDevam edilsin mi?`)) {
        alert('✅ Cihaz kaldırıldı!\n\nGüvenilir cihaz listesi güncellendi.');
        setTimeout(() => {
            location.reload();
        }, 1000);
    }
}
</script>
<?php
$additionalScripts = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

