<?php 
$pageTitle = 'Favorilerim';
require_once __DIR__ . '/../layouts/app.php';

ob_start();
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Favorilerim</h1>
            <p class="mt-2 text-sm text-gray-600">Beğendiğiniz ürünler, veterinerler ve satıcılar</p>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-white rounded-lg shadow-sm mb-6">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                    <a href="/favorites" class="<?= !isset($_GET['type']) ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Tümü
                    </a>
                    <a href="/favorites?type=product" class="<?= (isset($_GET['type']) && $_GET['type'] == 'product') ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Ürünler
                    </a>
                    <a href="/favorites?type=vendor" class="<?= (isset($_GET['type']) && $_GET['type'] == 'vendor') ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Satıcılar
                    </a>
                    <a href="/favorites?type=vet" class="<?= (isset($_GET['type']) && $_GET['type'] == 'vet') ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Veterinerler
                    </a>
                </nav>
            </div>
        </div>

        <!-- Favorites List -->
        <?php if (empty($favorites)): ?>
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Favori bulunamadı</h3>
                <p class="mt-1 text-sm text-gray-500">
                    <?php if (isset($_GET['type'])): ?>
                        Bu kategoride favori eklemediniz.
                    <?php else: ?>
                        Henüz hiç favori eklemediniz.
                    <?php endif; ?>
                </p>
                <div class="mt-6">
                    <a href="/products" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
                        Ürünlere Göz At
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <?php foreach ($favorites as $favorite): ?>
                    <?php
                    $itemType = $favorite['item_type'] ?? 'product';
                    $itemId = $favorite['item_id'] ?? 0;
                    
                    // Determine the link and image based on type
                    $link = '/';
                    $image = '/uploads/placeholder.jpg';
                    $title = 'Başlık';
                    $subtitle = '';
                    
                    if ($itemType == 'product') {
                        $link = "/products/{$itemId}";
                        $title = $favorite['title'] ?? 'Ürün';
                        $subtitle = number_format($favorite['price'] ?? 0, 2) . ' TL';
                    } elseif ($itemType == 'vendor') {
                        $link = "/vendors/{$itemId}";
                        $title = $favorite['shop_name'] ?? 'Satıcı';
                        $subtitle = $favorite['email'] ?? '';
                    } elseif ($itemType == 'vet') {
                        $link = "/vets/{$itemId}";
                        $title = $favorite['name'] ?? 'Veteriner';
                        $subtitle = $favorite['specialization'] ?? '';
                    }
                    ?>
                    
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-200">
                        <div class="relative">
                            <a href="<?= $link ?>" class="block">
                                <div class="aspect-w-1 aspect-h-1 bg-gray-200">
                                    <img src="<?= $image ?>" alt="<?= htmlspecialchars($title) ?>" class="w-full h-48 object-cover">
                                </div>
                            </a>
                            <button onclick="toggleFavorite('<?= $itemType ?>', <?= $itemId ?>)" class="absolute top-2 right-2 p-2 bg-white rounded-full shadow-sm hover:shadow-md transition-shadow">
                                <svg class="w-6 h-6 text-red-500 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="p-4">
                            <a href="<?= $link ?>" class="block">
                                <h3 class="text-lg font-medium text-gray-900 truncate"><?= htmlspecialchars($title) ?></h3>
                                <?php if ($subtitle): ?>
                                    <p class="mt-1 text-sm text-gray-500 truncate"><?= htmlspecialchars($subtitle) ?></p>
                                <?php endif; ?>
                            </a>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <?php 
                                    $typeLabels = [
                                        'product' => 'Ürün',
                                        'vendor' => 'Satıcı',
                                        'vet' => 'Veteriner'
                                    ];
                                    echo $typeLabels[$itemType] ?? ucfirst($itemType);
                                    ?>
                                </span>
                                <a href="<?= $link ?>" class="text-sm font-medium text-purple-600 hover:text-purple-500">
                                    Detaylar →
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleFavorite(itemType, itemId) {
    fetch(`/favorites/toggle/${itemType}/${itemId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?? '' ?>'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove from view without page reload
            location.reload();
        } else {
            alert(data.message || 'İşlem başarısız oldu.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu.');
    });
}
</script>

<?php
$content = ob_get_clean();
echo $content;
?>

