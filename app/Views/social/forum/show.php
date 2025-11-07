<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="/social/forum" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Forum'a Dön
            </a>
        </div>

        <!-- Forum Post -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                        <?php if (!empty($post['author_avatar'])): ?>
                            <img src="<?= htmlspecialchars($post['author_avatar']) ?>" alt="Avatar" class="w-10 h-10 rounded-full object-cover">
                        <?php else: ?>
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($post['author_name'] ?? 'Bilinmeyen Kullanıcı') ?></h3>
                        <p class="text-sm text-gray-500"><?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                    <?= htmlspecialchars($post['category'] ?? 'Genel') ?>
                </span>
            </div>
            
            <h1 class="text-2xl font-bold text-gray-900 mb-4"><?= htmlspecialchars($post['title'] ?? 'Başlıksız') ?></h1>
            <div class="text-gray-800 mb-6"><?= nl2br(htmlspecialchars($post['content'] ?? '')) ?></div>
            
            <div class="flex items-center justify-between border-t pt-4">
                <div class="flex items-center space-x-6">
                    <button class="flex items-center space-x-2 text-gray-500 hover:text-red-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span><?= $post['like_count'] ?? 0 ?></span>
                    </button>
                    <span class="text-gray-500">
                        <?= count($replies ?? []) ?> cevap
                    </span>
                </div>
            </div>
        </div>

        <!-- Reply Form -->
        <?php if ($user): ?>
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Cevap Yaz</h3>
            <form action="/social/forum/reply" method="POST">
                <?= \Core\CSRF::field() ?>
                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                <textarea name="content" rows="4" 
                         class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" 
                         placeholder="Cevabınızı yazın..." required></textarea>
                <div class="mt-4 flex justify-end">
                    <button type="submit" 
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Cevap Gönder
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- Replies -->
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-900">Cevaplar</h3>
            
            <?php if (!empty($replies)): ?>
                <?php foreach ($replies as $reply): ?>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gray-500 rounded-full flex items-center justify-center">
                                    <?php if (!empty($reply['author_avatar'])): ?>
                                        <img src="<?= htmlspecialchars($reply['author_avatar']) ?>" alt="Avatar" class="w-8 h-8 rounded-full object-cover">
                                    <?php else: ?>
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900"><?= htmlspecialchars($reply['author_name'] ?? 'Bilinmeyen Kullanıcı') ?></h4>
                                    <p class="text-sm text-gray-500"><?= date('d.m.Y H:i', strtotime($reply['created_at'])) ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="text-gray-800"><?= nl2br(htmlspecialchars($reply['content'] ?? '')) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <p class="text-gray-500">Henüz hiç cevap yok. İlk cevabı siz verin!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
