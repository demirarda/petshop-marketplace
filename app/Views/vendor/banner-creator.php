<?php 
$currentPage = 'visual-design';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Banner Oluşturucu</h1>
            <p class="mt-2 text-sm text-gray-600">Profesyonel banner tasarımları oluşturun</p>
        </div>
        <a href="/vendor/visual-design" class="text-gray-600 hover:text-gray-900">
            ← Geri Dön
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel - Options -->
        <div class="space-y-6">
            <!-- Template Selection -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Şablon Seçimi</h3>
                <div class="space-y-2">
                    <?php foreach ($templates as $template): ?>
                        <button onclick="selectTemplate(<?= $template['id'] ?>, '<?= $template['name'] ?>', <?= $template['width'] ?>, <?= $template['height'] ?>)" 
                                class="w-full text-left p-3 border rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors template-btn">
                            <div class="font-medium text-gray-900"><?= $template['name'] ?></div>
                            <div class="text-sm text-gray-500"><?= $template['width'] ?> x <?= $template['height'] ?>px</div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Text Options -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Metin Ekle</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Başlık</label>
                        <input type="text" id="bannerTitle" placeholder="Başlık metni..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alt Başlık</label>
                        <input type="text" id="bannerSubtitle" placeholder="Alt başlık..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Font</label>
                        <select id="bannerFont" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                            <?php foreach ($fonts as $font): ?>
                                <option value="<?= $font ?>"><?= $font ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Color Palette -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Renk Paleti</h3>
                <div class="space-y-3">
                    <?php foreach ($colors as $palette): ?>
                        <button onclick="selectColorPalette('<?= $palette['name'] ?>')" class="w-full text-left p-3 border rounded-lg hover:border-purple-500 transition-colors">
                            <div class="font-medium text-gray-900 mb-2"><?= $palette['name'] ?></div>
                            <div class="flex gap-2">
                                <?php foreach ($palette['colors'] as $color): ?>
                                    <div class="w-8 h-8 rounded-full border-2 border-white shadow" style="background-color: <?= $color ?>"></div>
                                <?php endforeach; ?>
                            </div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <button onclick="previewBanner()" class="w-full mb-3 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium">
                    Önizleme
                </button>
                <button onclick="saveBanner()" class="w-full bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 font-medium">
                    Banner'ı Kaydet
                </button>
            </div>
        </div>

        <!-- Center Panel - Canvas -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Önizleme - <span id="templateName">Şablon Seçin</span>
                </h3>
                
                <div id="bannerCanvas" class="border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50" style="min-height: 400px;">
                    <div class="text-center text-gray-400">
                        <svg class="mx-auto h-16 w-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-lg">Sol taraftan bir şablon seçin</p>
                        <p class="text-sm mt-2">Metin ve renk ekleyerek özelleştirin</p>
                    </div>
                </div>

                <!-- Banner Preview Area (when template selected) -->
                <div id="bannerPreview" class="hidden">
                    <div id="previewContainer" class="relative overflow-hidden rounded-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-8">
                            <h2 id="previewTitle" class="text-4xl font-bold mb-4" style="font-family: Arial;">Banner Başlığı</h2>
                            <p id="previewSubtitle" class="text-xl opacity-90">Alt başlık metni</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Banners -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Kayıtlı Banner'larım</h3>
                <?php if (!empty($banners)): ?>
                    <div class="grid grid-cols-2 gap-4">
                        <?php foreach ($banners as $banner): ?>
                            <div class="border rounded-lg p-3 hover:shadow-md transition-shadow">
                                <img src="<?= $banner['url'] ?? '' ?>" alt="Banner" class="w-full h-24 object-cover rounded mb-2">
                                <p class="text-sm font-medium text-gray-900"><?= $banner['name'] ?? 'Banner' ?></p>
                                <p class="text-xs text-gray-500"><?= $banner['dimensions'] ?? '' ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 text-gray-500">
                        <p>Henüz kayıtlı banner bulunmuyor</p>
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
let selectedTemplate = null;

function selectTemplate(id, name, width, height) {
    selectedTemplate = { id, name, width, height };
    document.getElementById('templateName').textContent = name;
    document.getElementById('bannerCanvas').classList.add('hidden');
    document.getElementById('bannerPreview').classList.remove('hidden');
    
    // Update preview container size
    const container = document.getElementById('previewContainer');
    const aspectRatio = height / width;
    container.style.paddingBottom = (aspectRatio * 100) + '%';
    container.style.height = '400px';
    
    // Highlight selected template
    document.querySelectorAll('.template-btn').forEach(btn => {
        btn.classList.remove('border-purple-500', 'bg-purple-50');
    });
    event.target.closest('.template-btn').classList.add('border-purple-500', 'bg-purple-50');
    
    updatePreview();
}

function updatePreview() {
    const title = document.getElementById('bannerTitle').value || 'Banner Başlığı';
    const subtitle = document.getElementById('bannerSubtitle').value || 'Alt başlık metni';
    const font = document.getElementById('bannerFont').value;
    
    document.getElementById('previewTitle').textContent = title;
    document.getElementById('previewTitle').style.fontFamily = font;
    document.getElementById('previewSubtitle').textContent = subtitle;
    document.getElementById('previewSubtitle').style.fontFamily = font;
}

function selectColorPalette(name) {
    const palettes = {
        'Modern': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        'Nature': 'linear-gradient(135deg, #56ab2f 0%, #a8e063 100%)',
        'Sunset': 'linear-gradient(135deg, #ff6a00 0%, #ee0979 100%)',
        'Ocean': 'linear-gradient(135deg, #2e3192 0%, #1bffff 100%)'
    };
    
    if (palettes[name]) {
        document.getElementById('previewContainer').style.background = palettes[name];
    }
}

function previewBanner() {
    if (!selectedTemplate) {
        alert('Lütfen önce bir şablon seçin');
        return;
    }
    updatePreview();
    alert('Banner önizlemesi güncellendi!');
}

function saveBanner() {
    if (!selectedTemplate) {
        alert('Lütfen önce bir şablon seçin');
        return;
    }
    
    const title = document.getElementById('bannerTitle').value;
    const subtitle = document.getElementById('bannerSubtitle').value;
    const font = document.getElementById('bannerFont').value;
    
    alert(`Banner kaydediliyor...\n\nŞablon: ${selectedTemplate.name}\nBoyut: ${selectedTemplate.width}x${selectedTemplate.height}\nBaşlık: ${title}\nAlt Başlık: ${subtitle}\nFont: ${font}`);
    
    // In real implementation, send to backend
    // fetch('/vendor/visual-design/banners', { method: 'POST', ... });
}

// Auto-update preview on input
document.getElementById('bannerTitle')?.addEventListener('input', updatePreview);
document.getElementById('bannerSubtitle')?.addEventListener('input', updatePreview);
document.getElementById('bannerFont')?.addEventListener('change', updatePreview);
</script>
<?php
$additionalScripts = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

