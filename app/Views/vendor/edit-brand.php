<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Marka Düzenle' ?> - PetShop Marketplace</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: "#10B981" } } } };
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
                <i class="fas fa-home w-6"></i><span>Dashboard</span>
            </a>
            <a href="/vendor/products" class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50">
                <i class="fas fa-box w-6"></i><span>Ürünlerim</span>
            </a>
            <a href="/vendor/brands" class="flex items-center gap-3 rounded bg-green-800/50 px-3 py-2 text-sm font-medium">
                <i class="fas fa-tag w-6"></i><span>Markalarım</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="ml-64 flex-1">
        <main class="p-8">
            <div class="max-w-3xl mx-auto">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Marka Düzenle</h1>
                    <p class="mt-2 text-gray-600"><?= htmlspecialchars($brand['name']) ?> markasını düzenleyin</p>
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

                <!-- Form -->
                <div class="bg-white rounded-lg shadow p-6">
                    <form method="POST" action="/vendor/brands/<?= $brand['id'] ?>" class="space-y-6">
                        <input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
                        
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Marka Adı *</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   required
                                   value="<?= htmlspecialchars($brand['name']) ?>"
                                   class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-primary focus:border-primary">
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="3"
                                      class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-primary focus:border-primary"><?= htmlspecialchars($brand['description'] ?? '') ?></textarea>
                        </div>

                        <div>
                            <label for="website" class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                            <input type="url" 
                                   id="website" 
                                   name="website" 
                                   value="<?= htmlspecialchars($brand['website'] ?? '') ?>"
                                   class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-primary focus:border-primary"
                                   placeholder="https://www.markaweb.com">
                        </div>

                        <div class="flex gap-4 pt-4">
                            <button type="submit" class="bg-primary hover:bg-green-600 text-white px-6 py-3 rounded-lg flex-1">
                                <i class="fas fa-save mr-2"></i>
                                Güncelle
                            </button>
                            <a href="/vendor/brands" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg text-center">
                                İptal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
