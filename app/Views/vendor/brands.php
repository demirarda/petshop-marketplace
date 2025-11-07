<?php
// Vendor sidebar'ı için include oluşturalım
$sidebarMenuItems = [
    ['href' => '/vendor', 'icon' => 'home', 'label' => 'Dashboard', 'active' => false],
    ['href' => '/vendor/products', 'icon' => 'box', 'label' => 'Ürünlerim', 'active' => false],
    ['href' => '/vendor/orders', 'icon' => 'receipt', 'label' => 'Siparişlerim', 'active' => false],
    ['href' => '/vendor/brands', 'icon' => 'tag', 'label' => 'Markalarım', 'active' => true],
    ['href' => '/vendor/finance', 'icon' => 'dollar', 'label' => 'Finansal', 'active' => false],
    ['href' => '/vendor/reports', 'icon' => 'chart', 'label' => 'Raporlar', 'active' => false],
    ['href' => '/vendor/settings', 'icon' => 'settings', 'label' => 'Ayarlar', 'active' => false],
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Markalarım' ?> - PetShop Marketplace</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <script>
        tailwind.config = {
          theme: {
            extend: {
              colors: {
                primary: "#10B981",
              }
            }
          }
        };
    </script>
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="fixed flex h-full w-64 flex-col bg-green-700 text-white">
        <div class="border-b border-white/20 p-6 text-center">
            <h1 class="text-xl font-bold">🐾 Vendor Panel</h1>
        </div>
        <nav class="flex-grow space-y-2 p-4">
            <a href="/vendor" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50">
                <i class="fas fa-home w-6"></i>
                <span>Dashboard</span>
            </a>
            <a href="/vendor/products" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50">
                <i class="fas fa-box w-6"></i>
                <span>Ürünlerim</span>
            </a>
            <a href="/vendor/orders" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50">
                <i class="fas fa-receipt w-6"></i>
                <span>Siparişlerim</span>
            </a>
            <a href="/vendor/brands" class="flex items-center gap-3 rounded bg-green-800/50 px-3 py-2 text-sm font-medium">
                <i class="fas fa-tag w-6"></i>
                <span>Markalarım</span>
            </a>
            <a href="/vendor/finance" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50">
                <i class="fas fa-dollar-sign w-6"></i>
                <span>Finansal</span>
            </a>
            <a href="/vendor/reports" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50">
                <i class="fas fa-chart-bar w-6"></i>
                <span>Raporlar</span>
            </a>
            <a href="/vendor/settings" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50">
                <i class="fas fa-cog w-6"></i>
                <span>Ayarlar</span>
            </a>
        </nav>
        <div class="border-t border-white/20 p-4">
            <a href="/auth/logout" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-600">
                <i class="fas fa-sign-out-alt w-6"></i>
                <span>Çıkış Yap</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="ml-64 flex-1">
        <main class="p-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Markalarım</h1>
                        <p class="mt-2 text-gray-600">Ürünlerinizde kullanabileceğiniz markalarınızı yönetin</p>
                    </div>
                    <a href="/vendor/brands/create" class="bg-primary hover:bg-green-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                        <i class="fas fa-plus"></i>
                        <span>Yeni Marka Ekle</span>
                    </a>
                </div>
            </div>

            <!-- Flash Messages -->
            <?php if (isset($_SESSION['flash'])): ?>
                <?php foreach ($_SESSION['flash'] as $type => $message): ?>
                    <div class="mb-4 p-4 rounded-lg <?= $type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>
                    <?php unset($_SESSION['flash'][$type]); ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Brands List -->
            <div class="bg-white rounded-lg shadow">
                <?php if (!empty($brands)): ?>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Marka Adı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Açıklama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Website</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ürün Sayısı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($brands as $brand): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900"><?= htmlspecialchars($brand['name']) ?></div>
                                        <div class="text-sm text-gray-500"><?= htmlspecialchars($brand['slug']) ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-600 max-w-xs truncate">
                                            <?= htmlspecialchars($brand['description'] ?? '-') ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if (!empty($brand['website'])): ?>
                                            <a href="<?= htmlspecialchars($brand['website']) ?>" target="_blank" class="text-primary hover:underline text-sm">
                                                <i class="fas fa-external-link-alt mr-1"></i>
                                                Website
                                            </a>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-sm">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <?= $brand['product_count'] ?? 0 ?> ürün
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex gap-2">
                                            <a href="/vendor/brands/<?= $brand['id'] ?>/edit" class="text-primary hover:text-green-700">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($brand['product_count'] == 0): ?>
                                                <form method="POST" action="/vendor/brands/<?= $brand['id'] ?>" class="inline" onsubmit="return confirm('Bu markayı silmek istediğinizden emin misiniz?');">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
                                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <button disabled class="text-gray-300 cursor-not-allowed" title="Bu marka ürünlerde kullanılıyor">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="text-center py-12">
                        <i class="fas fa-tag text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Henüz marka eklemediniz</h3>
                        <p class="text-gray-600 mb-6">Ürünlerinize marka eklemek için yeni bir marka oluşturun.</p>
                        <a href="/vendor/brands/create" class="bg-primary hover:bg-green-600 text-white px-6 py-3 rounded-lg inline-flex items-center gap-2">
                            <i class="fas fa-plus"></i>
                            <span>İlk Markanızı Ekleyin</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>
</div>
</body>
</html>
