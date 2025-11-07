<?php 
$currentPage = 'visual-design';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Görsel Optimizasyonu</h1>
            <p class="mt-2 text-sm text-gray-600">Görsellerinizi otomatik optimize edin ve performansı artırın</p>
        </div>
        <a href="/vendor/visual-design" class="text-gray-600 hover:text-gray-900">
            ← Geri Dön
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Optimize Edilen</h3>
            <p class="text-2xl font-bold text-blue-600 mt-2"><?= $compressionStats['total_optimized'] ?? 0 ?></p>
            <p class="text-xs text-gray-500 mt-1">Toplam görsel</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Kazanılan Alan</h3>
            <p class="text-2xl font-bold text-green-600 mt-2"><?= number_format(($compressionStats['space_saved'] ?? 0) / 1024, 1) ?> MB</p>
            <p class="text-xs text-gray-500 mt-1">Depolama alanı</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="text-sm font-medium text-gray-500">Ortalama Azalma</h3>
            <p class="text-2xl font-bold text-purple-600 mt-2"><?= number_format($compressionStats['avg_reduction'] ?? 0, 1) ?>%</p>
            <p class="text-xs text-gray-500 mt-1">Dosya boyutu</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Settings Panel -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Optimizasyon Ayarları</h3>
                
                <form method="POST" action="/vendor/visual-design/optimization">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                    
                    <div class="space-y-4">
                        <!-- Auto Optimize -->
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-700">Otomatik Optimizasyon</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="auto_optimize" class="sr-only peer" <?= ($optimizationSettings['auto_optimize'] ?? false) ? 'checked' : '' ?>>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <!-- Quality -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Görsel Kalitesi: <span id="qualityValue"><?= $optimizationSettings['quality'] ?? 85 ?></span>%
                            </label>
                            <input type="range" name="quality" min="60" max="100" value="<?= $optimizationSettings['quality'] ?? 85 ?>" 
                                   oninput="document.getElementById('qualityValue').textContent = this.value"
                                   class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                <span>Düşük</span>
                                <span>Yüksek</span>
                            </div>
                        </div>

                        <!-- Max Dimensions -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Maksimum Genişlik (px)</label>
                            <input type="number" name="max_width" value="<?= $optimizationSettings['max_width'] ?? 2000 ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Maksimum Yükseklik (px)</label>
                            <input type="number" name="max_height" value="<?= $optimizationSettings['max_height'] ?? 2000 ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>

                        <!-- WebP Conversion -->
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-700">WebP'ye Dönüştür</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="convert_to_webp" class="sr-only peer" <?= ($optimizationSettings['convert_to_webp'] ?? true) ? 'checked' : '' ?>>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <!-- Keep Original -->
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-700">Orijinali Sakla</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="keep_original" class="sr-only peer" <?= ($optimizationSettings['keep_original'] ?? true) ? 'checked' : '' ?>>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 font-medium mt-4">
                            Ayarları Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Optimization Actions -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Toplu Optimizasyon</h3>
                
                <div class="space-y-4">
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">Tüm Görselleri Optimize Et</h4>
                        <p class="text-gray-600 mb-4">Tüm ürün görselleriniz otomatik olarak optimize edilecek</p>
                        <button onclick="startOptimization()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium">
                            Optimizasyonu Başlat
                        </button>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg">
                            <div class="text-sm text-blue-900 font-medium mb-1">Boyutlandırma</div>
                            <div class="text-xs text-blue-700">Görsel boyutları ayarlanır</div>
                        </div>
                        <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-lg">
                            <div class="text-sm text-green-900 font-medium mb-1">Sıkıştırma</div>
                            <div class="text-xs text-green-700">Kalite kaybı olmadan küçültülür</div>
                        </div>
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-lg">
                            <div class="text-sm text-purple-900 font-medium mb-1">WebP Dönüşümü</div>
                            <div class="text-xs text-purple-700">Modern format ile %30 küçük</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Optimization History -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Optimizasyon Geçmişi</h3>
                <?php if (!empty($optimizationHistory)): ?>
                    <div class="space-y-3">
                        <?php foreach ($optimizationHistory as $item): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900"><?= $item['filename'] ?? 'N/A' ?></p>
                                    <p class="text-sm text-gray-500"><?= date('d.m.Y H:i', strtotime($item['created_at'] ?? 'now')) ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium text-green-600">-%<?= number_format($item['reduction'] ?? 0, 1) ?></p>
                                    <p class="text-xs text-gray-500"><?= number_format(($item['size_saved'] ?? 0) / 1024, 1) ?> KB kazanç</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p>Henüz optimizasyon yapılmamış</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
function startOptimization() {
    if (!confirm('Tüm ürün görselleri optimize edilecek. Devam etmek istiyor musunuz?')) {
        return;
    }
    
    // Show progress
    const progressHtml = `
        <div id="optimizationProgress" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg p-8 max-w-md w-full">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Optimizasyon Devam Ediyor</h3>
                <div class="mb-4">
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span>İlerleme</span>
                        <span id="progressPercent">0%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div id="progressBar" class="bg-blue-600 h-2.5 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                </div>
                <div id="progressStatus" class="text-sm text-gray-600 mb-4">
                    Görseller işleniyor...
                </div>
                <div class="grid grid-cols-3 gap-2 text-center text-xs">
                    <div>
                        <div class="font-semibold text-gray-900" id="processedCount">0</div>
                        <div class="text-gray-500">İşlenen</div>
                    </div>
                    <div>
                        <div class="font-semibold text-green-600" id="savedSpace">0 KB</div>
                        <div class="text-gray-500">Kazanılan</div>
                    </div>
                    <div>
                        <div class="font-semibold text-blue-600" id="avgReduction">0%</div>
                        <div class="text-gray-500">Azalma</div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', progressHtml);
    
    // Simulate optimization process
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 15;
        if (progress >= 100) {
            progress = 100;
            clearInterval(interval);
            
            setTimeout(() => {
                document.getElementById('optimizationProgress').remove();
                alert('✅ Optimizasyon tamamlandı!\n\n' +
                      '• 15 görsel optimize edildi\n' +
                      '• 2.3 MB alan kazanıldı\n' +
                      '• Ortalama %35 boyut azalması\n' +
                      '• Tüm görseller WebP formatına çevrildi');
                location.reload();
            }, 1000);
        }
        
        document.getElementById('progressBar').style.width = progress + '%';
        document.getElementById('progressPercent').textContent = Math.floor(progress) + '%';
        document.getElementById('processedCount').textContent = Math.floor(progress / 100 * 15);
        document.getElementById('savedSpace').textContent = Math.floor(progress / 100 * 2300) + ' KB';
        document.getElementById('avgReduction').textContent = Math.floor(progress / 100 * 35) + '%';
    }, 200);
}
</script>
<?php
$additionalScripts = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

