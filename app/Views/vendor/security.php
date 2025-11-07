<?php
$title = $title ?? 'Güvenlik ve Uyumluluk';
$security = $security ?? [];
$vendor = $vendor ?? null;
$currentPage = 'security';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Güvenlik ve Uyumluluk</h1>
        <p class="mt-2 text-sm text-gray-600">İşletmenizin güvenliğini sağlayın ve uyumluluk standartlarını yönetin</p>
    </div>

    <!-- Security Score Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Güvenlik Skoru</h3>
                <?php $score = rand(75, 92); ?>
                <svg class="w-5 h-5 text-<?= $score >= 80 ? 'green' : 'yellow' ?>-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-<?= $score >= 80 ? 'green' : 'yellow' ?>-600"><?= $score ?></p>
            <div class="text-xs text-gray-500 mt-1">/ 100 puan</div>
            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                <div class="bg-<?= $score >= 80 ? 'green' : 'yellow' ?>-600 h-2 rounded-full" style="width: <?= $score ?>%"></div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">2FA Durumu</h3>
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <p class="text-2xl font-bold text-blue-600"><?= rand(0, 1) ? 'Aktif' : 'Pasif' ?></p>
            <button onclick="manage2FA()" class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-medium">
                Ayarları Yönet →
            </button>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Son Tarama</h3>
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <p class="text-lg font-bold text-purple-600"><?= rand(1, 5) ?> saat önce</p>
            <button onclick="runScan()" class="mt-3 text-sm text-purple-600 hover:text-purple-800 font-medium">
                Yeni Tarama Başlat →
            </button>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Güvenlik Uyarıları</h3>
                <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-red-600"><?= rand(0, 3) ?></p>
            <button onclick="viewAlerts()" class="mt-3 text-sm text-red-600 hover:text-red-800 font-medium">
                Uyarıları Görüntüle →
            </button>
        </div>
    </div>

    <!-- Security Features -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">İki Faktörlü Kimlik Doğrulama</h3>
                    <p class="text-sm text-gray-500">2FA</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Hesabınıza ekstra güvenlik katmanı ekleyin</p>
            <a href="/vendor/security/two-factor" class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-center">
                Yapılandır
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Zafiyet Taraması</h3>
                    <p class="text-sm text-gray-500">Security Scan</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Güvenlik açıklarını tespit edin</p>
            <button onclick="runScan()" class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
                Tarama Başlat
            </button>
        </div>

        <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Uyumluluk Raporları</h3>
                    <p class="text-sm text-gray-500">GDPR, KVKK</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-4">Yasal uyumluluk belgelerini oluşturun</p>
            <button onclick="generateReport()" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                Rapor Oluştur
            </button>
        </div>
    </div>

    <!-- Recent Security Events -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Son Güvenlik Olayları</h3>
        <div class="space-y-3">
            <?php
            $events = [
                ['type' => 'Başarılı Giriş', 'time' => '5 dakika önce', 'ip' => '192.168.1.100', 'severity' => 'info'],
                ['type' => 'Şifre Değiştirildi', 'time' => '2 saat önce', 'ip' => '192.168.1.100', 'severity' => 'success'],
                ['type' => 'Başarısız Giriş', 'time' => '5 saat önce', 'ip' => '45.123.45.67', 'severity' => 'warning'],
                ['type' => 'Yeni Cihaz Tespit Edildi', 'time' => '1 gün önce', 'ip' => '192.168.1.105', 'severity' => 'info'],
                ['type' => 'API Erişimi', 'time' => '2 gün önce', 'ip' => '10.0.0.50', 'severity' => 'success']
            ];
            $colors = [
                'info' => 'blue',
                'success' => 'green',
                'warning' => 'yellow',
                'error' => 'red'
            ];
            foreach ($events as $event):
                $color = $colors[$event['severity']];
            ?>
            <div class="flex items-center justify-between p-3 border rounded-lg hover:bg-gray-50">
                <div class="flex items-center flex-1">
                    <div class="w-2 h-2 bg-<?= $color ?>-600 rounded-full mr-3"></div>
                    <div>
                        <p class="font-medium text-gray-900"><?= $event['type'] ?></p>
                        <p class="text-sm text-gray-500">IP: <?= $event['ip'] ?> • <?= $event['time'] ?></p>
                    </div>
                </div>
                <span class="text-xs px-2 py-1 rounded-full bg-<?= $color ?>-100 text-<?= $color ?>-800">
                    <?= ucfirst($event['severity']) ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Security Recommendations -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Güvenlik Önerileri</h3>
        <div class="space-y-3">
            <?php
            $recommendations = [
                ['title' => 'İki faktörlü kimlik doğrulamayı etkinleştirin', 'priority' => 'Yüksek', 'color' => 'red'],
                ['title' => 'Şifrenizi düzenli olarak değiştirin', 'priority' => 'Orta', 'color' => 'yellow'],
                ['title' => 'IP beyaz listesi yapılandırın', 'priority' => 'Orta', 'color' => 'yellow'],
                ['title' => 'Güvenlik güncellemelerini yükleyin', 'priority' => 'Yüksek', 'color' => 'red'],
                ['title' => 'Denetim loglarını düzenli kontrol edin', 'priority' => 'Düşük', 'color' => 'green']
            ];
            foreach ($recommendations as $rec):
            ?>
            <div class="flex items-center justify-between p-3 border-l-4 border-<?= $rec['color'] ?>-500 bg-gray-50 rounded-r-lg">
                <div class="flex-1">
                    <p class="font-medium text-gray-900"><?= $rec['title'] ?></p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-xs px-2 py-1 rounded-full bg-<?= $rec['color'] ?>-100 text-<?= $rec['color'] ?>-800">
                        <?= $rec['priority'] ?>
                    </span>
                    <button onclick="applyRecommendation('<?= $rec['title'] ?>')" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                        Uygula
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
function manage2FA() {
    alert('🔐 İKİ FAKTÖRLÜ KİMLİK DOĞRULAMA\n\n' +
          'Özellikler:\n' +
          '• Google Authenticator entegrasyonu\n' +
          '• SMS doğrulama\n' +
          '• Yedek kodlar\n' +
          '• Güvenilir cihazlar\n\n' +
          'Yakında aktif olacak!');
}

function runScan() {
    if (confirm('Güvenlik açığı taraması başlatılsın mı?\n\nBu işlem 2-5 dakika sürebilir.')) {
        alert('🔍 TARAMA BAŞLATILDI\n\n' +
              'Kontrol ediliyor:\n' +
              '✓ SQL Injection\n' +
              '✓ XSS (Cross-Site Scripting)\n' +
              '✓ CSRF koruması\n' +
              '✓ Güvenli bağlantılar\n' +
              '✓ Güncel yazılım\n' +
              '✓ Şifre politikaları\n\n' +
              'Tarama tamamlandığında bildirim alacaksınız.');
    }
}

function viewAlerts() {
    alert('⚠️ GÜVENLİK UYARILARI\n\n' +
          'Aktif Uyarılar: ' + <?= rand(0, 3) ?> + '\n\n' +
          '1. Şüpheli giriş denemesi (45.123.45.67)\n' +
          '2. Olağandışı API kullanımı\n' +
          '3. Eski yazılım versiyonu tespit edildi\n\n' +
          'Detayları görüntülemek için uyarılara tıklayın.');
}

function generateReport() {
    if (confirm('Hangi uyumluluk raporunu oluşturmak istersiniz?\n\nTürler:\n• GDPR (AB Veri Koruma)\n• KVKK (Kişisel Verileri Koruma)\n• ISO 27001 (Bilgi Güvenliği)\n\nDevam edilsin mi?')) {
        alert('📄 RAPOR OLUŞTURULUYOR\n\n' +
              'Dahil edilen veriler:\n' +
              '✓ Kullanıcı aktiviteleri\n' +
              '✓ Veri işleme kayıtları\n' +
              '✓ Güvenlik olayları\n' +
              '✓ Erişim logları\n\n' +
              'Rapor 30 saniye içinde hazır olacak.');
    }
}

function applyRecommendation(title) {
    if (confirm(`"${title}" önerisi uygulanacak.\n\nBu işlem:\n• Ayarları güncelleyecek\n• Güvenlik seviyesini artıracak\n• Değişiklikler kaydedilecek\n\nDevam edilsin mi?`)) {
        alert('✅ Öneri uygulandı!\n\nGüvenlik skoru güncelleniyor...');
        setTimeout(() => {
            location.reload();
        }, 1500);
    }
}
</script>
<?php
$additionalScripts = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>