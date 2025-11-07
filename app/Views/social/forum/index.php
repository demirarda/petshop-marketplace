<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Forum</h1>
        <a href="/social/forum/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Yeni Konu
        </a>
    </div>

    <!-- Categories Filter -->
    <div class="mb-6">
        <div class="flex space-x-2">
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">Tümü</button>
            <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Beslenme</button>
            <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Tımar</button>
            <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Eğitim</button>
            <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Sağlık</button>
        </div>
    </div>

    <!-- Forum Posts -->
    <div class="space-y-4">
        <?php foreach ($posts as $post): ?>
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">
                        <a href="/social/forum/post/<?= $post['id'] ?>" class="hover:text-blue-600">
                            <?= htmlspecialchars($post['title']) ?>
                        </a>
                    </h3>
                    <p class="text-gray-600 mb-3">
                        <?= htmlspecialchars(substr($post['content'], 0, 150)) ?>...
                    </p>
                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">
                            <?= ucfirst($post['category']) ?>
                        </span>
                        <span>👤 <?= htmlspecialchars($post['author_name']) ?></span>
                        <span>💬 <?= $post['reply_count'] ?> yanıt</span>
                        <span>🕒 <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        <div class="flex space-x-2">
            <button class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">« Önceki</button>
            <button class="px-3 py-2 bg-blue-600 text-white rounded-lg">1</button>
            <button class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">2</button>
            <button class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">3</button>
            <button class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Sonraki »</button>
        </div>
    </div>
</div>
