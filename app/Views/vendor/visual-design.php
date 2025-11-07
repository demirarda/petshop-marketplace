<?php
$title = $title ?? 'Görsel ve Tasarım Araçları';
$design = $design ?? [];
$vendor = $vendor ?? null;
$currentPage = 'visual-design';

ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Görsel ve Tasarım Araçları</h1>
    <p class="text-gray-600">Profesyonel görseller oluşturun</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Toplam Görsel</h3>
        <p class="text-2xl font-bold text-pink-600 mt-2"><?= $design['total_images'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Banner Tasarımları</h3>
        <p class="text-2xl font-bold text-purple-600 mt-2"><?= $design['total_banners'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">AR/VR Projeler</h3>
        <p class="text-2xl font-bold text-blue-600 mt-2"><?= $design['ar_vr_projects'] ?? 0 ?></p>
    </div>
</div>

<!-- Design Tools -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Görsel Galerisi</h3>
            <div class="p-2 bg-pink-100 rounded-lg">
                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Ürün görsellerinizi yönetin</p>
        <button onclick="openUploadModal()" class="inline-flex items-center text-pink-600 hover:text-pink-700 font-medium">
            Görsel Yükle
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
        </button>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Banner Oluşturucu</h3>
            <div class="p-2 bg-purple-100 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Profesyonel banner'lar tasarlayın</p>
        <a href="/vendor/visual-design/banner-creator" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium">
            Yeni Banner
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Görsel Optimizasyon</h3>
            <div class="p-2 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Görselleri otomatik optimize edin</p>
        <a href="/vendor/visual-design/optimization" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Optimize Et
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
        </a>
    </div>
</div>

<!-- Recent Uploads -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Son Yüklenen Görseller</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <?php if (!empty($recentUploads)): ?>
            <?php foreach (array_slice($recentUploads, 0, 6) as $upload): ?>
                <div class="relative group">
                    <img src="<?= $upload['url'] ?? '/uploads/placeholder.jpg' ?>" alt="Upload" class="w-full h-32 object-cover rounded-lg">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-opacity rounded-lg flex items-center justify-center">
                        <button class="opacity-0 group-hover:opacity-100 text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p>Henüz görsel yüklenmemiş</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Design Templates -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Hazır Tasarım Şablonları</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-pink-500 transition-colors cursor-pointer">
            <div class="text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h4 class="font-medium text-gray-900 mb-1">Ürün Kartı</h4>
                <p class="text-sm text-gray-500">Modern ürün görseli şablonu</p>
            </div>
        </div>

        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-purple-500 transition-colors cursor-pointer">
            <div class="text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                </svg>
                <h4 class="font-medium text-gray-900 mb-1">Kampanya Banner</h4>
                <p class="text-sm text-gray-500">İndirim ve kampanya banner'ı</p>
            </div>
        </div>

        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-blue-500 transition-colors cursor-pointer">
            <div class="text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <h4 class="font-medium text-gray-900 mb-1">Sosyal Medya</h4>
                <p class="text-sm text-gray-500">Instagram & Facebook post</p>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div id="uploadModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Görsel Yükle</h3>
            <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            <p class="text-sm text-gray-600 mb-2">Dosyaları buraya sürükleyin veya</p>
            <button class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700">
                Dosya Seç
            </button>
            <p class="text-xs text-gray-500 mt-2">PNG, JPG, GIF - Max 5MB</p>
        </div>
        
        <div class="mt-4 flex justify-end space-x-2">
            <button onclick="closeUploadModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                İptal
            </button>
            <button class="px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700">
                Yükle
            </button>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
function openUploadModal() {
    document.getElementById('uploadModal').classList.remove('hidden');
}

function closeUploadModal() {
    document.getElementById('uploadModal').classList.add('hidden');
}

function openBannerCreator() {
    alert('Banner Oluşturucu açılıyor...\n\nBuradan şablon seçip özelleştirebileceksiniz:\n- Boyut seçimi\n- Metin ekleme\n- Renk paleti\n- Logo yerleştirme');
}

function optimizeImages() {
    alert('Görsel Optimizasyon başlatılıyor...\n\nTüm görselleriniz otomatik olarak:\n- Boyutlandırılacak\n- Sıkıştırılacak\n- WebP formatına çevrilecek\n- Yükleme hızı artırılacak');
}

// Close modal when clicking outside
document.getElementById('uploadModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeUploadModal();
    }
});
</script>
<?php
$additionalScripts = ob_get_clean();
include 'layout.php';
?>