<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Sosyal Feed</h1>
            <p class="text-gray-600 mt-2">Topluluk paylaşımlarını keşfedin ve kendi deneyimlerinizi paylaşın</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Feed -->
            <div class="lg:col-span-2">
                <!-- Create Post -->
                <?php if ($user): ?>
                <div class="bg-white rounded-lg shadow mb-6 p-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center">
                            <?php if ($user->avatar): ?>
                                <img src="<?= $user->avatar ?>" alt="Avatar" class="w-12 h-12 rounded-full object-cover">
                            <?php else: ?>
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <form id="create-post-form" enctype="multipart/form-data">
                                <textarea id="post-content" 
                                         class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" 
                                         rows="3" 
                                         placeholder="Bugün neler yapıyorsunuz? Evcil hayvanınızla ilgili bir şey paylaşın..."></textarea>
                                
                                <div class="flex items-center justify-between mt-4">
                                    <div class="flex items-center space-x-4">
                                        <label class="cursor-pointer text-gray-500 hover:text-blue-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <input type="file" class="hidden" accept="image/*" id="post-image">
                                        </label>
                                        <label class="cursor-pointer text-gray-500 hover:text-blue-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2z"></path>
                                            </svg>
                                            <input type="file" class="hidden" accept="video/*" id="post-video">
                                        </label>
                                    </div>
                                    <button type="submit" 
                                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                        Paylaş
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Posts Feed -->
                <div id="posts-feed" class="space-y-6">
                    <?php if (!empty($posts)): ?>
                        <?php foreach ($posts as $post): ?>
                            <div class="bg-white rounded-lg shadow p-6">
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
                                </div>
                                <p class="text-gray-800 mb-4"><?= nl2br(htmlspecialchars($post['content'] ?? '')) ?></p>
                                
                                <?php if (!empty($post['image_url'])): ?>
                                    <img src="<?= htmlspecialchars($post['image_url']) ?>" alt="Post" class="w-full h-64 object-cover rounded-lg mb-4">
                                <?php endif; ?>
                                
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-6">
                                        <button class="flex items-center space-x-2 text-gray-500 hover:text-red-500 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                            <span><?= $post['like_count'] ?? 0 ?></span>
                                        </button>
                                        <button class="flex items-center space-x-2 text-gray-500 hover:text-blue-500 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                            </svg>
                                            <span><?= $post['comment_count'] ?? 0 ?></span>
                                        </button>
                                        <button class="flex items-center space-x-2 text-gray-500 hover:text-green-500 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                                            </svg>
                                            <span>Paylaş</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="bg-white rounded-lg shadow p-6 text-center">
                            <p class="text-gray-500">Henüz hiç paylaşım yok. İlk paylaşımı siz yapın!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Trending Topics -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Trend Konular</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">#KöpekBakımı</span>
                            <span class="text-xs text-gray-500">1.2K</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">#KediSağlığı</span>
                            <span class="text-xs text-gray-500">890</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">#VeterinerTavsiyesi</span>
                            <span class="text-xs text-gray-500">756</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">#PetShop</span>
                            <span class="text-xs text-gray-500">634</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">#EvcilHayvan</span>
                            <span class="text-xs text-gray-500">521</span>
                        </div>
                    </div>
                </div>

                <!-- Suggested Users -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Önerilen Kullanıcılar</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Dr. Ayşe Yılmaz</p>
                                    <p class="text-xs text-gray-500">Veteriner</p>
                                </div>
                            </div>
                            <button class="text-xs bg-blue-600 text-white px-3 py-1 rounded-full hover:bg-blue-700 transition-colors">
                                Takip Et
                            </button>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Pet Lover</p>
                                    <p class="text-xs text-gray-500">Kullanıcı</p>
                                </div>
                            </div>
                            <button class="text-xs bg-blue-600 text-white px-3 py-1 rounded-full hover:bg-blue-700 transition-colors">
                                Takip Et
                            </button>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">PetShop Ankara</p>
                                    <p class="text-xs text-gray-500">Mağaza</p>
                                </div>
                            </div>
                            <button class="text-xs bg-blue-600 text-white px-3 py-1 rounded-full hover:bg-blue-700 transition-colors">
                                Takip Et
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Events -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Yaklaşan Etkinlikler</h3>
                    <div class="space-y-4">
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <h4 class="font-medium text-gray-900 text-sm">Pet Bakım Semineri</h4>
                            <p class="text-xs text-gray-500 mt-1">15 Ocak, 14:00</p>
                            <p class="text-xs text-gray-600 mt-1">Online Etkinlik</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <h4 class="font-medium text-gray-900 text-sm">Veteriner Günü</h4>
                            <p class="text-xs text-gray-500 mt-1">20 Ocak, 10:00</p>
                            <p class="text-xs text-gray-600 mt-1">Merkez Klinik</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const createPostForm = document.getElementById('create-post-form');
    const postContent = document.getElementById('post-content');
    const postsFeed = document.getElementById('posts-feed');

    // Create post form submission
    if (createPostForm) {
        createPostForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const content = postContent.value.trim();
            if (!content) return;

            // Create new post element
            const newPost = document.createElement('div');
            newPost.className = 'bg-white rounded-lg shadow p-6';
            newPost.innerHTML = `
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Siz</h3>
                            <p class="text-sm text-gray-500">Şimdi</p>
                        </div>
                    </div>
                </div>
                <p class="text-gray-800 mb-4">${escapeHtml(content)}</p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-6">
                        <button class="flex items-center space-x-2 text-gray-500 hover:text-red-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span>0</span>
                        </button>
                        <button class="flex items-center space-x-2 text-gray-500 hover:text-blue-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <span>0</span>
                        </button>
                        <button class="flex items-center space-x-2 text-gray-500 hover:text-green-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                            <span>Paylaş</span>
                        </button>
                    </div>
                </div>
            `;

            // Insert at the top of feed
            postsFeed.insertBefore(newPost, postsFeed.firstChild);
            
            // Clear form
            postContent.value = '';
        });
    }

    // Like button functionality
    document.addEventListener('click', function(e) {
        if (e.target.closest('button[class*="hover:text-red-500"]')) {
            const button = e.target.closest('button');
            const span = button.querySelector('span');
            const currentCount = parseInt(span.textContent);
            span.textContent = currentCount + 1;
            button.classList.add('text-red-500');
        }
    });

    // Escape HTML function
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});
</script>

