<?php 
$currentPage = 'performance';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">SEO Optimizasyonu</h1>
            <p class="mt-2 text-sm text-gray-600">Web sitenizin arama motoru görünürlüğünü artırın</p>
        </div>
        <a href="/vendor/performance" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium">
            ← Geri Dön
        </a>
    </div>

    <!-- SEO Score Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-600">Genel SEO Skoru</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2"><?= rand(70, 90) ?>/100</p>
            <div class="mt-2 text-xs text-gray-500">Son 30 gün: +<?= rand(5, 15) ?> puan</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-600">Anahtar Kelimeler</h3>
            <p class="text-3xl font-bold text-green-600 mt-2"><?= rand(20, 45) ?></p>
            <div class="mt-2 text-xs text-gray-500"><?= rand(5, 12) ?> yeni eklendi</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-600">Organik Trafik</h3>
            <p class="text-3xl font-bold text-purple-600 mt-2"><?= number_format(rand(1200, 3500)) ?></p>
            <div class="mt-2 text-xs text-gray-500">Aylık ziyaretçi</div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-600">Backlink Sayısı</h3>
            <p class="text-3xl font-bold text-orange-600 mt-2"><?= rand(45, 120) ?></p>
            <div class="mt-2 text-xs text-gray-500">+<?= rand(3, 8) ?> bu ay</div>
        </div>
    </div>

    <!-- Meta Tags Configuration -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Meta Etiketleri Yapılandırması</h3>
        <form method="POST" action="/vendor/performance/seo">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="space-y-6">
                <!-- Meta Title -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Meta Başlık (Title)</label>
                    <input type="text" name="meta_title" 
                           value="<?= $seoData['meta_title'] ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                           placeholder="Örnek: Kaliteli Evcil Hayvan Ürünleri | PetShop">
                    <p class="mt-1 text-xs text-gray-500">Önerilen: 50-60 karakter</p>
                </div>

                <!-- Meta Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Meta Açıklama (Description)</label>
                    <textarea name="meta_description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                              placeholder="Evcil hayvanlarınız için en kaliteli ürünleri keşfedin..."><?= $seoData['meta_description'] ?? '' ?></textarea>
                    <p class="mt-1 text-xs text-gray-500">Önerilen: 150-160 karakter</p>
                </div>

                <!-- Meta Keywords -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Anahtar Kelimeler</label>
                    <input type="text" name="meta_keywords" 
                           value="<?= $seoData['meta_keywords'] ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                           placeholder="evcil hayvan, kedi maması, köpek oyuncakları">
                    <p class="mt-1 text-xs text-gray-500">Virgülle ayırarak girin</p>
                </div>

                <!-- Canonical URL -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Canonical URL</label>
                    <input type="url" name="canonical_url" 
                           value="<?= $seoData['canonical_url'] ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                           placeholder="https://example.com/page">
                </div>

                <!-- OG Tags -->
                <div class="border-t pt-6">
                    <h4 class="font-medium text-gray-900 mb-4">Open Graph (Sosyal Medya)</h4>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">OG Başlık</label>
                            <input type="text" name="og_title" 
                                   value="<?= $seoData['og_title'] ?? '' ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">OG Açıklama</label>
                            <textarea name="og_description" rows="2"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500"><?= $seoData['og_description'] ?? '' ?></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">OG Görsel URL</label>
                            <input type="url" name="og_image" 
                                   value="<?= $seoData['og_image'] ?? '' ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Robots.txt & Sitemap -->
                <div class="border-t pt-6">
                    <h4 class="font-medium text-gray-900 mb-4">Robots & Sitemap</h4>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Robots.txt İçeriği</label>
                            <textarea name="robots_txt" rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 font-mono text-sm"
                                      placeholder="User-agent: *&#10;Allow: /&#10;Disallow: /admin/"><?= $seoData['robots_txt'] ?? '' ?></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sitemap URL</label>
                            <input type="url" name="sitemap_url" 
                                   value="<?= $seoData['sitemap_url'] ?? '' ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                   placeholder="https://example.com/sitemap.xml">
                        </div>
                    </div>
                </div>

                <!-- Save Button -->
                <div class="flex items-center justify-end pt-6 border-t">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        Değişiklikleri Kaydet
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Keyword Rankings -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Anahtar Kelime Sıralamaları</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Anahtar Kelime</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Sıralama</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Değişim</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Arama Hacmi</th>
                        <th class="text-left py-3 px-4 text-sm font-medium text-gray-600">Zorluk</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $keywords = [
                        ['kw' => 'evcil hayvan ürünleri', 'rank' => rand(1, 15), 'change' => rand(-3, 5), 'volume' => rand(1000, 5000), 'diff' => 'Orta'],
                        ['kw' => 'kedi maması', 'rank' => rand(5, 20), 'change' => rand(-2, 8), 'volume' => rand(2000, 8000), 'diff' => 'Yüksek'],
                        ['kw' => 'köpek oyuncakları', 'rank' => rand(3, 18), 'change' => rand(-1, 6), 'volume' => rand(1500, 6000), 'diff' => 'Düşük'],
                        ['kw' => 'akvaryum malzemeleri', 'rank' => rand(8, 25), 'change' => rand(-4, 3), 'volume' => rand(800, 3000), 'diff' => 'Orta'],
                        ['kw' => 'kuş kafesi', 'rank' => rand(2, 12), 'change' => rand(0, 7), 'volume' => rand(500, 2000), 'diff' => 'Düşük']
                    ];
                    foreach ($keywords as $kw):
                        $changeColor = $kw['change'] > 0 ? 'green' : ($kw['change'] < 0 ? 'red' : 'gray');
                        $changeIcon = $kw['change'] > 0 ? '↑' : ($kw['change'] < 0 ? '↓' : '→');
                        $diffColor = $kw['diff'] === 'Yüksek' ? 'red' : ($kw['diff'] === 'Orta' ? 'yellow' : 'green');
                    ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4 text-sm text-gray-900 font-medium"><?= $kw['kw'] ?></td>
                        <td class="py-3 px-4 text-sm">
                            <span class="font-semibold text-blue-600">#<?= $kw['rank'] ?></span>
                        </td>
                        <td class="py-3 px-4 text-sm">
                            <span class="text-<?= $changeColor ?>-600 font-medium">
                                <?= $changeIcon ?> <?= abs($kw['change']) ?>
                            </span>
                        </td>
                        <td class="py-3 px-4 text-sm text-gray-900"><?= number_format($kw['volume']) ?>/ay</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-<?= $diffColor ?>-100 text-<?= $diffColor ?>-800">
                                <?= $kw['diff'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- SEO Issues & Suggestions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Issues -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">SEO Sorunları</h3>
            <div class="space-y-3">
                <?php
                $issues = [
                    ['title' => 'Meta açıklama çok kısa', 'severity' => 'Yüksek', 'color' => 'red'],
                    ['title' => 'Alt etiketleri eksik (12 görsel)', 'severity' => 'Orta', 'color' => 'yellow'],
                    ['title' => 'H1 etiketi çift kullanılmış', 'severity' => 'Yüksek', 'color' => 'red'],
                    ['title' => 'Sitemap güncel değil', 'severity' => 'Düşük', 'color' => 'green']
                ];
                foreach ($issues as $issue):
                ?>
                <div class="flex items-start p-3 border rounded-lg">
                    <svg class="w-5 h-5 text-<?= $issue['color'] ?>-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900"><?= $issue['title'] ?></p>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-<?= $issue['color'] ?>-100 text-<?= $issue['color'] ?>-800 inline-block mt-1">
                            <?= $issue['severity'] ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Suggestions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">İyileştirme Önerileri</h3>
            <div class="space-y-3">
                <?php
                $suggestions = [
                    'Schema markup ekleyin',
                    'Internal link yapısını güçlendirin',
                    'Daha fazla long-tail keyword hedefleyin',
                    'Blog içerik sayısını artırın',
                    'Social media paylaşımlarını optimize edin'
                ];
                foreach ($suggestions as $suggestion):
                ?>
                <div class="flex items-start p-3 border rounded-lg hover:bg-blue-50 cursor-pointer">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm text-gray-900"><?= $suggestion ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
require_once __DIR__ . '/layout.php';
?>

