<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Marka Yönetimi' ?> - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="fixed flex h-full w-64 flex-col bg-blue-700 text-white">
        <div class="border-b border-white/20 p-6 text-center">
            <h1 class="text-xl font-bold">🛡️ Admin Panel</h1>
        </div>
        <nav class="flex-grow space-y-2 p-4">
            <a href="/admin" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-blue-800/50">
                <i class="fas fa-home w-6"></i><span>Dashboard</span>
            </a>
            <a href="/admin/users" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-blue-800/50">
                <i class="fas fa-users w-6"></i><span>Kullanıcılar</span>
            </a>
            <a href="/admin/products" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-blue-800/50">
                <i class="fas fa-box w-6"></i><span>Ürünler</span>
            </a>
            <a href="/admin/orders" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-blue-800/50">
                <i class="fas fa-shopping-cart w-6"></i><span>Siparişler</span>
            </a>
            <a href="/admin/vendors" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-blue-800/50">
                <i class="fas fa-store w-6"></i><span>Satıcılar</span>
            </a>
            <a href="/admin/brands" class="flex items-center gap-3 rounded bg-blue-800/50 px-3 py-2 text-sm font-medium">
                <i class="fas fa-tag w-6"></i><span>Markalar</span>
            </a>
            <a href="/admin/vets" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-blue-800/50">
                <i class="fas fa-stethoscope w-6"></i><span>Veterinerler</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="ml-64 flex-1">
        <main class="p-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Marka Yönetimi</h1>
                <p class="mt-2 text-gray-600">Sistemdeki tüm markaları yönetin</p>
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

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Toplam Marka</p>
                            <p class="text-2xl font-bold text-gray-900"><?= count($brands) ?></p>
                        </div>
                        <i class="fas fa-tag text-blue-500 text-3xl"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Sistem Markaları</p>
                            <p class="text-2xl font-bold text-gray-900">
                                <?= count(array_filter($brands, fn($b) => empty($b['vendor_id']))) ?>
                            </p>
                        </div>
                        <i class="fas fa-shield-alt text-green-500 text-3xl"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Vendor Markaları</p>
                            <p class="text-2xl font-bold text-gray-900">
                                <?= count(array_filter($brands, fn($b) => !empty($b['vendor_id']))) ?>
                            </p>
                        </div>
                        <i class="fas fa-store text-purple-500 text-3xl"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Aktif Markalar</p>
                            <p class="text-2xl font-bold text-gray-900">
                                <?= count(array_filter($brands, fn($b) => $b['is_active'] == 1)) ?>
                            </p>
                        </div>
                        <i class="fas fa-check-circle text-green-500 text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- Brands Table -->
            <div class="bg-white rounded-lg shadow">
                <?php if (!empty($brands)): ?>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Marka</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sahip</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Açıklama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ürün Sayısı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($brands as $brand): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="font-medium text-gray-900"><?= htmlspecialchars($brand['name']) ?></div>
                                                <div class="text-sm text-gray-500"><?= htmlspecialchars($brand['slug']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if (empty($brand['vendor_id'])): ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-shield-alt mr-1"></i>
                                                Sistem
                                            </span>
                                        <?php else: ?>
                                            <span class="text-sm text-gray-600">
                                                <?= htmlspecialchars($brand['vendor_name'] ?? 'Vendor #' . $brand['vendor_id']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-600 max-w-xs truncate">
                                            <?= htmlspecialchars($brand['description'] ?? '-') ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <?= $brand['product_count'] ?? 0 ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <form method="POST" action="/admin/brands/<?= $brand['id'] ?>/toggle" class="inline">
                                            <input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
                                            <button type="submit" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $brand['is_active'] == 1 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                                <?= $brand['is_active'] == 1 ? 'Aktif' : 'Pasif' ?>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <?php if ($brand['product_count'] == 0): ?>
                                            <form method="POST" action="/admin/brands/<?= $brand['id'] ?>" class="inline" onsubmit="return confirm('Bu markayı silmek istediğinizden emin misiniz?');">
                                                <input type="hidden" name="_method" value="DELETE">
                                                <input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
                                                <button type="submit" class="text-red-600 hover:text-red-800">
                                                    <i class="fas fa-trash"></i> Sil
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button disabled class="text-gray-300 cursor-not-allowed" title="Bu marka ürünlerde kullanılıyor">
                                                <i class="fas fa-trash"></i> Sil
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="text-center py-12">
                        <i class="fas fa-tag text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Henüz marka eklenmemiş</h3>
                        <p class="text-gray-600">Vendor'lar marka eklediğinde buradan yönetebilirsiniz.</p>
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>
</div>
</body>
</html>
