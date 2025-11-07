<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Gruplar</h1>
        <a href="/social/groups/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Grup Oluştur
        </a>
    </div>

    <!-- Search and Filter -->
    <div class="mb-6">
        <div class="flex space-x-4">
            <div class="flex-1">
                <input type="text" placeholder="Grup ara..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option>Tüm Kategoriler</option>
                <option>Köpek</option>
                <option>Kedi</option>
                <option>Kuş</option>
                <option>Balık</option>
            </select>
        </div>
    </div>

    <!-- Groups Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($groups as $group): ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
            <div class="p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-semibold text-gray-900">
                        <?= htmlspecialchars($group['name']) ?>
                    </h3>
                    <?php if ($group['is_public']): ?>
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        Herkese Açık
                    </span>
                    <?php else: ?>
                    <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full">
                        Özel
                    </span>
                    <?php endif; ?>
                </div>
                
                <p class="text-gray-600 mb-4">
                    <?= htmlspecialchars($group['description']) ?>
                </p>
                
                <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                    <div class="flex items-center">
                        <span class="mr-2">👥</span>
                        <?= $group['member_count'] ?> üye
                    </div>
                    <div class="flex items-center">
                        <span class="mr-2">👤</span>
                        <?= htmlspecialchars($group['created_by']) ?>
                    </div>
                </div>
                
                <div class="flex space-x-2">
                    <button class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700">
                        Katıl
                    </button>
                    <button class="bg-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-300">
                        Görüntüle
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Popular Groups -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Popüler Gruplar</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg p-4 text-white">
                <h3 class="font-semibold mb-2">🐕 Köpek Severler</h3>
                <p class="text-sm opacity-90">2,341 üye</p>
            </div>
            <div class="bg-gradient-to-r from-pink-500 to-red-600 rounded-lg p-4 text-white">
                <h3 class="font-semibold mb-2">🐱 Kedi Ailesi</h3>
                <p class="text-sm opacity-90">1,876 üye</p>
            </div>
            <div class="bg-gradient-to-r from-green-500 to-teal-600 rounded-lg p-4 text-white">
                <h3 class="font-semibold mb-2">🐦 Kuş Dostları</h3>
                <p class="text-sm opacity-90">892 üye</p>
            </div>
            <div class="bg-gradient-to-r from-yellow-500 to-orange-600 rounded-lg p-4 text-white">
                <h3 class="font-semibold mb-2">🐠 Akvaryum</h3>
                <p class="text-sm opacity-90">654 üye</p>
            </div>
        </div>
    </div>

    <!-- My Groups -->
    <?php if ($user): ?>
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Gruplarım</h2>
        <div class="bg-gray-50 rounded-lg p-6">
            <p class="text-gray-600">Henüz hiçbir gruba katılmadınız.</p>
            <a href="/social/groups" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">
                Grupları keşfet →
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>
