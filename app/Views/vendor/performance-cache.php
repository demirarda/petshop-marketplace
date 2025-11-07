<?php 
$currentPage = 'performance';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Cache Yönetimi</h1>
            <p class="mt-2 text-sm text-gray-600">Önbellek ayarlarını yapılandırın ve performansı artırın</p>
        </div>
        <a href="/vendor/performance" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium">
            ← Geri Dön
        </a>
    </div>

    <!-- Cache Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Hit Rate</h3>
                <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-green-600"><?= rand(75, 92) ?>%</p>
            <div class="mt-2 text-xs text-gray-500">Mükemmel performans</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Cache Size</h3>
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-blue-600"><?= rand(120, 450) ?> MB</p>
            <div class="mt-2 text-xs text-gray-500">/ 1 GB limit</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Cached Items</h3>
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-purple-600"><?= number_format(rand(5000, 15000)) ?></p>
            <div class="mt-2 text-xs text-gray-500">Aktif kayıt</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-medium text-gray-600">Response Time</h3>
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <p class="text-3xl font-bold text-orange-600"><?= rand(8, 25) ?> ms</p>
            <div class="mt-2 text-xs text-gray-500">Ortalama</div>
        </div>
    </div>

    <!-- Cache Settings Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Cache Ayarları</h3>
        <form method="POST" action="/vendor/performance/cache">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="space-y-6">
                <!-- Cache Driver -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cache Sürücüsü</label>
                    <select name="cache_driver" id="cacheDriver" onchange="toggleDriverSettings()"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                        <option value="file" <?= ($cacheSettings['cache_driver'] ?? '') === 'file' ? 'selected' : '' ?>>File (Dosya Tabanlı)</option>
                        <option value="redis" <?= ($cacheSettings['cache_driver'] ?? '') === 'redis' ? 'selected' : '' ?>>Redis</option>
                        <option value="memcached" <?= ($cacheSettings['cache_driver'] ?? '') === 'memcached' ? 'selected' : '' ?>>Memcached</option>
                        <option value="array" <?= ($cacheSettings['cache_driver'] ?? '') === 'array' ? 'selected' : '' ?>>Array (Geliştirme)</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Redis ve Memcached yüksek performans sağlar</p>
                </div>

                <!-- Cache TTL -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Varsayılan TTL (Saniye)</label>
                    <input type="number" name="cache_ttl" value="<?= $cacheSettings['cache_ttl'] ?? 3600 ?>" min="60" max="86400"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    <p class="mt-1 text-xs text-gray-500">3600 = 1 saat, 86400 = 1 gün</p>
                </div>

                <!-- Cache Enabled -->
                <div class="flex items-center">
                    <input type="checkbox" name="cache_enabled" id="cacheEnabled" 
                           <?= ($cacheSettings['cache_enabled'] ?? 1) ? 'checked' : '' ?>
                           class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                    <label for="cacheEnabled" class="ml-2 text-sm text-gray-900">Cache sistemini etkinleştir</label>
                </div>

                <!-- Redis Settings -->
                <div id="redisSettings" class="hidden space-y-4 p-4 border border-gray-200 rounded-lg bg-gray-50">
                    <h4 class="font-medium text-gray-900">Redis Ayarları</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Host</label>
                            <input type="text" name="redis_host" value="<?= $cacheSettings['redis_host'] ?? '127.0.0.1' ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Port</label>
                            <input type="number" name="redis_port" value="<?= $cacheSettings['redis_port'] ?? 6379 ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password (Opsiyonel)</label>
                            <input type="password" name="redis_password" value="<?= $cacheSettings['redis_password'] ?? '' ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                </div>

                <!-- Memcached Settings -->
                <div id="memcachedSettings" class="hidden space-y-4 p-4 border border-gray-200 rounded-lg bg-gray-50">
                    <h4 class="font-medium text-gray-900">Memcached Ayarları</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Host</label>
                            <input type="text" name="memcached_host" value="<?= $cacheSettings['memcached_host'] ?? '127.0.0.1' ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Port</label>
                            <input type="number" name="memcached_port" value="<?= $cacheSettings['memcached_port'] ?? 11211 ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                    </div>
                </div>

                <!-- Save Button -->
                <div class="flex items-center justify-end pt-4 border-t">
                    <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
                        Ayarları Kaydet
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Quick Cache Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Tüm Cache'i Temizle</h3>
            <p class="text-sm text-gray-600 mb-4">Tüm önbellek verilerini siler. Site yeniden cache oluşturacaktır.</p>
            <button onclick="clearCache('all')" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">
                🗑️ Tümünü Temizle
            </button>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Sayfa Cache</h3>
            <p class="text-sm text-gray-600 mb-4">Sadece HTML sayfa önbelleğini temizler.</p>
            <button onclick="clearCache('page')" class="w-full px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium">
                📄 Sayfa Cache
            </button>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Asset Cache</h3>
            <p class="text-sm text-gray-600 mb-4">CSS, JS ve görsel önbelleğini temizler.</p>
            <button onclick="clearCache('assets')" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                🎨 Asset Cache
            </button>
        </div>
    </div>

    <!-- Cache Types -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Cache Türleri</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php
            $cacheTypes = [
                ['name' => 'Page Cache', 'size' => rand(50, 150) . ' MB', 'items' => rand(500, 1500), 'color' => 'blue'],
                ['name' => 'Object Cache', 'size' => rand(30, 100) . ' MB', 'items' => rand(2000, 5000), 'color' => 'green'],
                ['name' => 'Query Cache', 'size' => rand(20, 80) . ' MB', 'items' => rand(1000, 3000), 'color' => 'purple'],
                ['name' => 'CSS/JS Cache', 'size' => rand(10, 40) . ' MB', 'items' => rand(100, 300), 'color' => 'yellow'],
                ['name' => 'Image Cache', 'size' => rand(100, 300) . ' MB', 'items' => rand(500, 2000), 'color' => 'pink'],
                ['name' => 'API Cache', 'size' => rand(5, 25) . ' MB', 'items' => rand(200, 800), 'color' => 'indigo']
            ];
            foreach ($cacheTypes as $type):
            ?>
            <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50">
                <div class="flex items-center flex-1">
                    <div class="w-10 h-10 bg-<?= $type['color'] ?>-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-<?= $type['color'] ?>-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900"><?= $type['name'] ?></h4>
                        <p class="text-sm text-gray-500"><?= $type['size'] ?> • <?= number_format($type['items']) ?> item</p>
                    </div>
                </div>
                <button onclick="clearCache('<?= strtolower(str_replace(' ', '_', $type['name'])) ?>')" 
                        class="px-3 py-1 text-sm bg-<?= $type['color'] ?>-600 text-white rounded hover:bg-<?= $type['color'] ?>-700">
                    Temizle
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Cache Performance Chart -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Cache Performans Trend</h3>
        <div class="h-64">
            <canvas id="cacheChart"></canvas>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Cache Performance Chart
const ctx = document.getElementById('cacheChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['7 gün önce', '6 gün', '5 gün', '4 gün', '3 gün', '2 gün', 'Dün', 'Bugün'],
            datasets: [
                {
                    label: 'Hit Rate (%)',
                    data: [<?= implode(',', array_map(function() { return rand(70, 92); }, range(1, 8))) ?>],
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y'
                },
                {
                    label: 'Response Time (ms)',
                    data: [<?= implode(',', array_map(function() { return rand(8, 30); }, range(1, 8))) ?>],
                    borderColor: 'rgb(249, 115, 22)',
                    backgroundColor: 'rgba(249, 115, 22, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Hit Rate (%)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Response Time (ms)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    }
                }
            }
        }
    });
}

function toggleDriverSettings() {
    const driver = document.getElementById('cacheDriver').value;
    document.getElementById('redisSettings').classList.add('hidden');
    document.getElementById('memcachedSettings').classList.add('hidden');
    
    if (driver === 'redis') {
        document.getElementById('redisSettings').classList.remove('hidden');
    } else if (driver === 'memcached') {
        document.getElementById('memcachedSettings').classList.remove('hidden');
    }
}

// Initialize on load
toggleDriverSettings();

function clearCache(type) {
    const typeNames = {
        'all': 'Tüm Cache',
        'page': 'Sayfa Cache',
        'assets': 'Asset Cache',
        'page_cache': 'Page Cache',
        'object_cache': 'Object Cache',
        'query_cache': 'Query Cache',
        'css/js_cache': 'CSS/JS Cache',
        'image_cache': 'Image Cache',
        'api_cache': 'API Cache'
    };
    
    const typeName = typeNames[type] || type;
    
    if (confirm(`${typeName} temizlenecek.\n\nBu işlem:\n• Önbelleği siler\n• Performansı geçici düşürebilir\n• Yeni cache oluşturulacak\n\nDevam edilsin mi?`)) {
        // Show loading
        const btn = event.target;
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Temizleniyor...';
        
        // Simulate cache clear
        setTimeout(() => {
            btn.textContent = originalText;
            btn.disabled = false;
            alert(`✅ ${typeName} başarıyla temizlendi!\n\nYeni cache oluşturuluyor...`);
            
            // Reload to update stats
            setTimeout(() => {
                location.reload();
            }, 1000);
        }, 1500);
    }
}
</script>
<?php
$additionalScripts = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

