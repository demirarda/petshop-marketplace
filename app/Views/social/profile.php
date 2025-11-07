<?php
// Start output buffering to capture view content
ob_start();
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Profile Header -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
            <!-- Cover Photo -->
            <div class="h-48 bg-gradient-to-r from-blue-500 to-purple-600 relative">
                <?php if ($is_own_profile): ?>
                    <button class="absolute top-4 right-4 bg-white bg-opacity-20 text-white px-4 py-2 rounded-lg hover:bg-opacity-30 transition-all">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                        </svg>
                        Kapak Fotoğrafı Düzenle
                    </button>
                <?php endif; ?>
            </div>
            
            <!-- Profile Info -->
            <div class="px-6 pb-6 relative">
                <!-- Profile Picture -->
                <div class="absolute -top-16 left-6">
                    <div class="w-32 h-32 bg-white rounded-full border-4 border-white shadow-lg overflow-hidden">
                        <?php if ($profile && $profile['avatar']): ?>
                            <img src="<?= $profile['avatar'] ?>" alt="Profil Fotoğrafı" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Profile Actions -->
                <div class="flex justify-end pt-4">
                    <?php if ($is_own_profile): ?>
                        <a href="/social/profile/edit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            Profili Düzenle
                        </a>
                    <?php else: ?>
                        <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors mr-3">
                            Takip Et
                        </button>
                        <button class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition-colors">
                            Mesaj Gönder
                        </button>
                    <?php endif; ?>
                </div>

                <!-- User Info -->
                <div class="mt-8">
                    <h1 class="text-3xl font-bold text-gray-900"><?= \Core\View::e($user['name'] ?? 'Kullanıcı') ?></h1>
                    <?php if ($profile && $profile['bio']): ?>
                        <p class="text-gray-600 mt-2"><?= \Core\View::e($profile['bio']) ?></p>
                    <?php endif; ?>
                    
                    <div class="flex items-center mt-4 space-x-6 text-sm text-gray-500">
                        <?php if ($profile && $profile['location']): ?>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <?= \Core\View::e($profile['location']) ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <?= date('d.m.Y', strtotime($user['created_at'] ?? 'now')) ?> tarihinde katıldı
                        </div>
                    </div>

                    <!-- Social Links -->
                    <?php if ($profile && $profile['social_links'] && !empty($profile['social_links'])): ?>
                        <div class="flex items-center mt-4 space-x-4">
                            <?php foreach ($profile['social_links'] as $platform => $url): ?>
                                <?php if ($url): ?>
                                    <a href="<?= \Core\View::e($url) ?>" target="_blank" class="text-gray-400 hover:text-gray-600 transition-colors">
                                        <?php if ($platform === 'facebook'): ?>
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                            </svg>
                                        <?php elseif ($platform === 'twitter'): ?>
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                            </svg>
                                        <?php elseif ($platform === 'instagram'): ?>
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.62 5.367 11.987 11.988 11.987s11.987-5.367 11.987-11.987C24.004 5.367 18.637.001 12.017.001zM8.449 16.988c-1.297 0-2.448-.49-3.323-1.297C4.198 14.895 3.708 13.744 3.708 12.447s.49-2.448 1.418-3.323c.875-.807 2.026-1.297 3.323-1.297s2.448.49 3.323 1.297c.928.875 1.418 2.026 1.418 3.323s-.49 2.448-1.418 3.244c-.875.807-2.026 1.297-3.323 1.297zm7.83-9.281H8.72v6.562h7.559V7.707zm-7.559 8.267c-.928 0-1.679-.751-1.679-1.679s.751-1.679 1.679-1.679 1.679.751 1.679 1.679-.751 1.679-1.679 1.679zm7.559-8.267v8.267c0 .928-.751 1.679-1.679 1.679H8.72c-.928 0-1.679-.751-1.679-1.679V7.707c0-.928.751-1.679 1.679-1.679h7.559c.928 0 1.679.751 1.679 1.679z"/>
                                            </svg>
                                        <?php endif; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Profile Navigation -->
        <div class="bg-white rounded-lg shadow mb-8">
            <nav class="flex space-x-8 px-6">
                <button class="profile-tab py-4 px-2 border-b-2 border-blue-500 text-blue-600 font-medium" data-tab="posts">
                    Gönderiler
                </button>
                <button class="profile-tab py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium" data-tab="achievements">
                    Başarımlar
                </button>
                <button class="profile-tab py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium" data-tab="activity">
                    Aktivite
                </button>
                <button class="profile-tab py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium" data-tab="pets">
                    Evcil Hayvanlar
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Posts Tab -->
            <div id="posts-tab" class="tab-panel">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php if ($posts && !empty($posts)): ?>
                        <?php foreach ($posts as $post): ?>
                            <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
                                <?php if (isset($post['media_url']) && $post['media_url']): ?>
                                    <img src="<?= \Core\View::e($post['media_url']) ?>" alt="Gönderi" class="w-full h-48 object-cover rounded-t-lg">
                                <?php endif; ?>
                                <div class="p-4">
                                    <p class="text-gray-800"><?= \Core\View::e($post['content']) ?></p>
                                    <div class="flex items-center justify-between mt-4 text-sm text-gray-500">
                                        <div class="flex items-center space-x-4">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                                </svg>
                                                <?= $post['like_count'] ?? 0 ?>
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                </svg>
                                                <?= $post['comment_count'] ?? 0 ?>
                                            </span>
                                        </div>
                                        <span><?= date('d.m.Y', strtotime($post['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-span-full text-center py-12">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Henüz gönderi yok</h3>
                            <p class="text-gray-500">Bu kullanıcı henüz hiç gönderi paylaşmamış.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Achievements Tab -->
            <div id="achievements-tab" class="tab-panel hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Başarımlar ve Rozetler</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php if ($achievements && !empty($achievements)): ?>
                            <?php foreach ($achievements as $achievement): ?>
                                <div class="text-center p-6 bg-gray-50 rounded-lg">
                                    <div class="text-4xl mb-3"><?= $achievement['icon'] ?? '🏆' ?></div>
                                    <h4 class="font-semibold text-gray-900 mb-2"><?= \Core\View::e($achievement['name']) ?></h4>
                                    <p class="text-sm text-gray-600"><?= \Core\View::e($achievement['description']) ?></p>
                                    <p class="text-xs text-gray-500 mt-2"><?= date('d.m.Y', strtotime($achievement['unlocked_at'])) ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-span-full text-center py-12">
                                <div class="text-6xl mb-4">🎯</div>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">Henüz başarım yok</h3>
                                <p class="text-gray-500">Platformu kullanmaya başladığınızda başarımlar kazanacaksınız.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Activity Tab -->
            <div id="activity-tab" class="tab-panel hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Son Aktiviteler</h3>
                    <div class="space-y-4">
                        <!-- Activity items would be loaded here -->
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Profil oluşturuldu</p>
                                <p class="text-sm text-gray-500"><?= date('d.m.Y H:i', strtotime($user['created_at'] ?? 'now')) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pets Tab -->
            <div id="pets-tab" class="tab-panel hidden">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Evcil Hayvanlar</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Pet cards would be loaded here -->
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Henüz evcil hayvan eklenmemiş</h3>
                            <p class="text-gray-500">Bu kullanıcı henüz evcil hayvan bilgisi paylaşmamış.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    const tabButtons = document.querySelectorAll('.profile-tab');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.dataset.tab;

            // Update active tab button
            tabButtons.forEach(btn => {
                btn.classList.remove('border-blue-500', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            this.classList.add('border-blue-500', 'text-blue-600');
            this.classList.remove('border-transparent', 'text-gray-500');

            // Show target tab panel
            tabPanels.forEach(panel => {
                panel.classList.add('hidden');
            });
            document.getElementById(targetTab + '-tab').classList.remove('hidden');
        });
    });

    // Follow button functionality
    const followButton = document.querySelector('button:contains("Takip Et")');
    if (followButton) {
        followButton.addEventListener('click', function() {
            // Implement follow functionality
            console.log('Follow user');
        });
    }
});
</script>

<?php
$content = ob_get_clean();

// Set layout variables
$title = ($user['name'] ?? 'Kullanıcı') . ' - Profil';
$site_name = 'PetShop Marketplace';
$site_description = 'Kullanıcı profili';
$user = \Core\Auth::user();

