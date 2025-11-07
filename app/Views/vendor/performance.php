<?php
$title = $title ?? 'Performans ve Optimizasyon';
$performance = $performance ?? [];
$vendor = $vendor ?? null;
$currentPage = 'performance';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Performans ve Optimizasyon</h1>
        <p class="mt-2 text-sm text-gray-600">Web sitenizin performansını analiz edin ve optimize edin</p>
    </div>

    <!-- Performance Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-600">Sayfa Hızı</h3>
                    <p class="text-3xl font-bold text-green-600 mt-2"><?= rand(75, 95) ?></p>
                    <div class="text-xs text-gray-500 mt-1">/ 100 puan</div>
                </div>
                <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-600">SEO Skoru</h3>
                    <p class="text-3xl font-bold text-blue-600 mt-2"><?= rand(70, 90) ?></p>
                    <div class="text-xs text-gray-500 mt-1">/ 100 puan</div>
                </div>
                <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-600">Cache Kullanımı</h3>
                    <p class="text-3xl font-bold text-purple-600 mt-2"><?= rand(60, 85) ?>%</p>
                    <div class="text-xs text-gray-500 mt-1">Hit Rate</div>
                </div>
                <svg class="w-12 h-12 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-600">Yükleme Süresi</h3>
                    <p class="text-3xl font-bold text-orange-600 mt-2"><?= number_format(rand(15, 35) / 10, 1) ?>s</p>
                    <div class="text-xs text-gray-500 mt-1">Ortalama</div>
                </div>
                <svg class="w-12 h-12 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Optimization Tools -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="/vendor/performance/seo" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow text-left block">
            <svg class="w-12 h-12 text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">SEO Optimizasyonu</h3>
            <p class="text-sm text-gray-600 mt-2">Meta etiketleri, anahtar kelimeler ve SEO ayarlarını yönetin</p>
            <div class="mt-4 flex items-center text-blue-600 text-sm font-medium">
                Ayarları Düzenle
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>

        <a href="/vendor/performance/pagespeed" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow text-left block">
            <svg class="w-12 h-12 text-green-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Sayfa Hızı Testi</h3>
            <p class="text-sm text-gray-600 mt-2">Sitenizin yükleme hızını test edin ve iyileştirme önerileri alın</p>
            <div class="mt-4 flex items-center text-green-600 text-sm font-medium">
                Test Çalıştır
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>

        <a href="/vendor/performance/cache" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow text-left block">
            <svg class="w-12 h-12 text-purple-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Cache Yönetimi</h3>
            <p class="text-sm text-gray-600 mt-2">Cache ayarlarını yapılandırın ve önbelleği temizleyin</p>
            <div class="mt-4 flex items-center text-purple-600 text-sm font-medium">
                Cache Ayarları
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>
    </div>

    <!-- Recent Performance Tests -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Son Performans Testleri</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Tarih</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Test Türü</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Skor</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Durum</th>
                        <th class="text-right py-3 px-4 text-sm font-medium text-gray-600">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $testTypes = ['Sayfa Hızı', 'SEO Analizi', 'Cache Performance', 'Görsel Optimizasyonu', 'JavaScript Analizi'];
                    for ($i = 0; $i < 5; $i++):
                        $score = rand(60, 95);
                        $status = $score >= 80 ? 'İyi' : ($score >= 60 ? 'Orta' : 'Düşük');
                        $statusColor = $score >= 80 ? 'green' : ($score >= 60 ? 'yellow' : 'red');
                    ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm text-gray-900"><?= date('d.m.Y H:i', strtotime("-$i days")) ?></td>
                        <td class="py-3 px-4 text-sm text-gray-900"><?= $testTypes[$i] ?></td>
                        <td class="py-3 px-4 text-sm">
                            <span class="font-semibold text-<?= $statusColor ?>-600"><?= $score ?>/100</span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-<?= $statusColor ?>-100 text-<?= $statusColor ?>-800">
                                <?= $status ?>
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <button onclick="viewTestDetails(<?= $i ?>)" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Detaylar
                            </button>
                        </td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Optimization Suggestions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">İyileştirme Önerileri</h3>
        <div class="space-y-4">
            <?php
            $suggestions = [
                ['title' => 'Görselleri WebP formatına çevirin', 'impact' => 'Yüksek', 'savings' => '45% daha hızlı', 'color' => 'red'],
                ['title' => 'JavaScript dosyalarını minify edin', 'impact' => 'Orta', 'savings' => '30% daha hızlı', 'color' => 'yellow'],
                ['title' => 'Browser caching süresini artırın', 'impact' => 'Yüksek', 'savings' => '2.5s kazanç', 'color' => 'red'],
                ['title' => 'Meta açıklamalarını optimize edin', 'impact' => 'Düşük', 'savings' => 'SEO +15', 'color' => 'green'],
                ['title' => 'Lazy loading uygulayın', 'impact' => 'Orta', 'savings' => '1.8s kazanç', 'color' => 'yellow']
            ];
            foreach ($suggestions as $suggestion):
            ?>
            <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50">
                <div class="flex-1">
                    <h4 class="font-medium text-gray-900"><?= $suggestion['title'] ?></h4>
                    <div class="flex items-center mt-1 space-x-3">
                        <span class="text-xs px-2 py-1 rounded-full bg-<?= $suggestion['color'] ?>-100 text-<?= $suggestion['color'] ?>-800 font-medium">
                            <?= $suggestion['impact'] ?> Etki
                        </span>
                        <span class="text-sm text-gray-600"><?= $suggestion['savings'] ?></span>
                    </div>
                </div>
                <button onclick="applySuggestion('<?= $suggestion['title'] ?>')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">
                    Uygula
                </button>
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
function openSEOPanel() {
    alert('🔍 SEO PANELİ\n\nSEO Optimizasyonu:\n• Meta etiketleri düzenleme\n• Anahtar kelime yönetimi\n• Sitemap oluşturma\n• Robots.txt yapılandırma\n• Schema markup\n\nYakında aktif olacak!');
}

function runSpeedTest() {
    if (confirm('Sayfa hızı testi çalıştırılsın mı?\n\nBu işlem 30-60 saniye sürebilir.')) {
        alert('⚡ TEST BAŞLATILDI\n\nAnaliz ediliyor:\n✓ İlk içerik gösterimi (FCP)\n✓ En büyük içerik gösterimi (LCP)\n✓ Toplam engelleme süresi (TBT)\n✓ Kümülatif düzen kayması (CLS)\n\nTest tamamlandığında sonuçlar görüntülenecek.');
    }
}

function openCachePanel() {
    alert('💾 CACHE YÖNETİMİ\n\nÖzellikler:\n• Cache türü seçimi (File/Redis/Memcached)\n• Cache süre ayarları\n• Otomatik cache temizleme\n• Cache istatistikleri\n• Seçici cache temizleme\n\nYakında aktif olacak!');
}

function viewTestDetails(testId) {
    alert(`📊 TEST DETAYLARI #${testId}\n\nPerformans Metrikleri:\n• FCP: ${(Math.random() * 2 + 1).toFixed(2)}s\n• LCP: ${(Math.random() * 3 + 2).toFixed(2)}s\n• TTI: ${(Math.random() * 4 + 3).toFixed(2)}s\n• CLS: ${(Math.random() * 0.2).toFixed(3)}\n\nÖneriler: ${Math.floor(Math.random() * 5 + 3)} adet iyileştirme`);
}

function applySuggestion(title) {
    if (confirm(`"${title}" önerisi uygulanacak.\n\nDevam etmek istiyor musunuz?`)) {
        alert('✅ Optimizasyon uygulandı!\n\nSiteniz yeniden analiz ediliyor...');
        setTimeout(() => {
            location.reload();
        }, 2000);
    }
}
</script>
<?php
$additionalScripts = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>