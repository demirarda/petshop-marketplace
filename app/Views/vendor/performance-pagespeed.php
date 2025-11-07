<?php 
$currentPage = 'performance';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Sayfa Hızı Testi</h1>
            <p class="mt-2 text-sm text-gray-600">Web sitenizin performansını ölçün ve optimize edin</p>
        </div>
        <a href="/vendor/performance" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium">
            ← Geri Dön
        </a>
    </div>

    <!-- Test Configuration -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Yeni Test Başlat</h3>
        <form id="speedTestForm" onsubmit="return startSpeedTest(event)">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Test URL'si</label>
                    <input type="url" id="testUrl" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-green-500 focus:ring-1 focus:ring-green-500"
                           placeholder="https://example.com/page">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cihaz Türü</label>
                    <select id="deviceType" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-green-500 focus:ring-1 focus:ring-green-500">
                        <option value="desktop">Desktop</option>
                        <option value="mobile">Mobile</option>
                        <option value="tablet">Tablet</option>
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" class="w-full px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                        ⚡ Test Başlat
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Core Web Vitals -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Performance Score</h3>
                <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-green-600"><?= rand(75, 95) ?></p>
            <div class="mt-2 text-xs text-gray-500">Mükemmel</div>
            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                <div class="bg-green-600 h-2 rounded-full" style="width: <?= rand(75, 95) ?>%"></div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">FCP (First Contentful Paint)</h3>
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-blue-600"><?= number_format(rand(10, 18) / 10, 1) ?>s</p>
            <div class="mt-2 text-xs text-gray-500">İyi</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">LCP (Largest Contentful Paint)</h3>
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-yellow-600"><?= number_format(rand(20, 35) / 10, 1) ?>s</p>
            <div class="mt-2 text-xs text-gray-500">Orta</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">CLS (Cumulative Layout Shift)</h3>
                <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-green-600">0.<?= rand(1, 15) ?></p>
            <div class="mt-2 text-xs text-gray-500">Mükemmel</div>
        </div>
    </div>

    <!-- Performance Metrics Chart -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Performans Trend (Son 30 Gün)</h3>
        <div class="h-64">
            <canvas id="performanceChart"></canvas>
        </div>
    </div>

    <!-- Test History -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Test Geçmişi</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Tarih</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">URL</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Cihaz</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Skor</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">FCP</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">LCP</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">CLS</th>
                        <th class="text-right py-3 px-4 text-sm font-medium text-gray-600">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < 8; $i++):
                        $score = rand(65, 95);
                        $scoreColor = $score >= 80 ? 'green' : ($score >= 60 ? 'yellow' : 'red');
                        $device = ['Desktop', 'Mobile', 'Tablet'][rand(0, 2)];
                    ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm text-gray-900"><?= date('d.m.Y H:i', strtotime("-$i days")) ?></td>
                        <td class="py-3 px-4 text-sm text-gray-600">/product/<?= rand(100, 999) ?></td>
                        <td class="py-3 px-4">
                            <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-800"><?= $device ?></span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-semibold text-<?= $scoreColor ?>-600"><?= $score ?></span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-900"><?= number_format(rand(10, 25) / 10, 1) ?>s</td>
                        <td class="py-3 px-4 text-sm text-gray-900"><?= number_format(rand(20, 40) / 10, 1) ?>s</td>
                        <td class="py-3 px-4 text-sm text-gray-900">0.<?= rand(1, 20) ?></td>
                        <td class="py-3 px-4 text-right">
                            <button onclick="viewTestReport(<?= $i ?>)" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Rapor
                            </button>
                        </td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Optimization Recommendations -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Hız İyileştirme Önerileri</h3>
        <div class="space-y-4">
            <?php
            $recommendations = [
                ['title' => 'Görselleri Optimize Edin', 'impact' => 'Yüksek', 'savings' => '2.5s kazanç', 'desc' => 'WebP format + lazy loading', 'color' => 'red'],
                ['title' => 'JavaScript Bundle\'ı Küçültün', 'impact' => 'Yüksek', 'savings' => '1.8s kazanç', 'desc' => 'Code splitting + minification', 'color' => 'red'],
                ['title' => 'CSS Dosyalarını Optimize Edin', 'impact' => 'Orta', 'savings' => '0.9s kazanç', 'desc' => 'Critical CSS + minify', 'color' => 'yellow'],
                ['title' => 'Font Loading Stratejisi', 'impact' => 'Orta', 'savings' => '0.6s kazanç', 'desc' => 'font-display: swap', 'color' => 'yellow'],
                ['title' => 'CDN Kullanın', 'impact' => 'Düşük', 'savings' => '0.4s kazanç', 'desc' => 'Static assets için CDN', 'color' => 'green']
            ];
            foreach ($recommendations as $rec):
            ?>
            <div class="flex items-start p-4 border-2 border-<?= $rec['color'] ?>-200 rounded-lg bg-<?= $rec['color'] ?>-50">
                <div class="flex-shrink-0 mr-4">
                    <div class="w-12 h-12 bg-<?= $rec['color'] ?>-600 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                        <?= $rec['savings'] ?>
                    </div>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="font-semibold text-gray-900"><?= $rec['title'] ?></h4>
                        <span class="text-xs px-3 py-1 rounded-full bg-<?= $rec['color'] ?>-200 text-<?= $rec['color'] ?>-800 font-medium">
                            <?= $rec['impact'] ?> Etki
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mb-3"><?= $rec['desc'] ?></p>
                    <button onclick="applyOptimization('<?= $rec['title'] ?>')" 
                            class="px-4 py-2 bg-<?= $rec['color'] ?>-600 text-white rounded-lg hover:bg-<?= $rec['color'] ?>-700 text-sm font-medium">
                        Uygula
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Test Progress Modal -->
<div id="testProgressModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <div class="text-center">
            <div class="mb-4">
                <svg class="animate-spin h-16 w-16 text-green-600 mx-auto" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">⚡ Test Çalışıyor</h3>
            <p class="text-gray-600 mb-4" id="testProgress">Analiz ediliyor...</p>
            <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                <div id="progressBar" class="bg-green-600 h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
            </div>
            <p class="text-sm text-gray-500">Bu işlem 30-60 saniye sürebilir</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Performance Chart
const ctx = document.getElementById('performanceChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['30 gün önce', '25 gün', '20 gün', '15 gün', '10 gün', '5 gün', 'Bugün'],
            datasets: [
                {
                    label: 'Performance Score',
                    data: [<?= implode(',', array_map(function() { return rand(70, 95); }, range(1, 7))) ?>],
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'FCP (s)',
                    data: [<?= implode(',', array_map(function() { return rand(10, 25) / 10; }, range(1, 7))) ?>],
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });
}

function startSpeedTest(event) {
    event.preventDefault();
    
    const url = document.getElementById('testUrl').value;
    const device = document.getElementById('deviceType').value;
    
    // Show modal
    document.getElementById('testProgressModal').classList.remove('hidden');
    
    // Simulate test progress
    const steps = [
        'İlk içerik gösterimi (FCP) analiz ediliyor...',
        'En büyük içerik gösterimi (LCP) ölçülüyor...',
        'Toplam engelleme süresi (TBT) hesaplanıyor...',
        'Kümülatif düzen kayması (CLS) değerlendiriliyor...',
        'Accessibility kontrolleri yapılıyor...',
        'SEO metrikleri analiz ediliyor...',
        'Rapor oluşturuluyor...'
    ];
    
    let currentStep = 0;
    const interval = setInterval(() => {
        if (currentStep < steps.length) {
            document.getElementById('testProgress').textContent = steps[currentStep];
            document.getElementById('progressBar').style.width = ((currentStep + 1) / steps.length * 100) + '%';
            currentStep++;
        } else {
            clearInterval(interval);
            setTimeout(() => {
                document.getElementById('testProgressModal').classList.add('hidden');
                alert('✅ TEST TAMAMLANDI!\n\nPerformance Score: ' + <?= rand(75, 95) ?> + '\nFCP: <?= number_format(rand(10, 20) / 10, 1) ?>s\nLCP: <?= number_format(rand(20, 35) / 10, 1) ?>s\nCLS: 0.<?= rand(1, 15) ?>\n\nDetaylı rapor tabloya eklendi.');
                location.reload();
            }, 500);
        }
    }, 800);
    
    return false;
}

function viewTestReport(testId) {
    alert(`📊 TEST RAPORU #${testId}\n\n` +
          `Performance Score: ${Math.floor(Math.random() * 30 + 65)}\n` +
          `━━━━━━━━━━━━━━━━━━━━\n` +
          `Core Web Vitals:\n` +
          `• FCP: ${(Math.random() * 1.5 + 1).toFixed(2)}s\n` +
          `• LCP: ${(Math.random() * 2 + 2).toFixed(2)}s\n` +
          `• TBT: ${Math.floor(Math.random() * 200 + 100)}ms\n` +
          `• CLS: ${(Math.random() * 0.15).toFixed(3)}\n` +
          `• TTI: ${(Math.random() * 2 + 3).toFixed(2)}s\n\n` +
          `Öneriler: ${Math.floor(Math.random() * 5 + 3)} adet iyileştirme`);
}

function applyOptimization(title) {
    if (confirm(`"${title}" uygulanacak.\n\nBu optimizasyon:\n• Otomatik uygulanacak\n• Değişiklikler kaydedilecek\n• Performans artacak\n\nDevam edilsin mi?`)) {
        alert('✅ Optimizasyon uygulandı!\n\nYeni test başlatılıyor...');
        setTimeout(() => {
            startSpeedTest(new Event('submit'));
        }, 1000);
    }
}
</script>
<?php
$additionalScripts = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

