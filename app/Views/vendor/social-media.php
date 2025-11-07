<?php
$title = $title ?? 'Sosyal Medya Yönetimi';
$social = $social ?? [];
$vendor = $vendor ?? null;
$currentPage = 'social-media';

// Start capturing additional head content
ob_start();
?>

<style>
    .social-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .social-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .platform-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .instagram-gradient {
        background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    }
    .facebook-gradient {
        background: linear-gradient(135deg, #4267B2 0%, #1877F2 100%);
    }
    .twitter-gradient {
        background: linear-gradient(135deg, #1DA1F2 0%, #0D8BD9 100%);
    }
    .tiktok-gradient {
        background: linear-gradient(135deg, #000000 0%, #FF0050 100%);
    }
    .youtube-gradient {
        background: linear-gradient(135deg, #FF0000 0%, #CC0000 100%);
    }
    .social-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }
</style>
<?php
$additionalHead = ob_get_clean();

// Start capturing content
ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Sosyal Medya Yönetimi</h1>
    <p class="text-gray-600">Sosyal medya hesaplarınızı yönetin ve içerik paylaşın</p>
</div>

<!-- Social Media Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="social-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="social-icon facebook-gradient">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Facebook</p>
                <p class="text-2xl font-bold text-gray-900"><?= $social['facebook_followers'] ?? 0 ?></p>
                <p class="text-xs text-gray-500">Takipçi</p>
            </div>
        </div>
    </div>

    <div class="social-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="social-icon instagram-gradient">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.62 5.367 11.987 11.988 11.987 6.62 0 11.987-5.367 11.987-11.987C24.014 5.367 18.637.001 12.017.001zM8.449 16.988c-1.297 0-2.448-.49-3.323-1.297C4.198 14.895 3.708 13.744 3.708 12.447s.49-2.448 1.297-3.323c.875-.807 2.026-1.297 3.323-1.297s2.448.49 3.323 1.297c.807.875 1.297 2.026 1.297 3.323s-.49 2.448-1.297 3.323c-.875.807-2.026 1.297-3.323 1.297zm7.718-1.297c-.875.807-2.026 1.297-3.323 1.297s-2.448-.49-3.323-1.297c-.807-.875-1.297-2.026-1.297-3.323s.49-2.448 1.297-3.323c.875-.807 2.026-1.297 3.323-1.297s2.448.49 3.323 1.297c.807.875 1.297 2.026 1.297 3.323s-.49 2.448-1.297 3.323z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Instagram</p>
                <p class="text-2xl font-bold text-gray-900"><?= $social['instagram_followers'] ?? 0 ?></p>
                <p class="text-xs text-gray-500">Takipçi</p>
            </div>
        </div>
    </div>

    <div class="social-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="social-icon twitter-gradient">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Twitter</p>
                <p class="text-2xl font-bold text-gray-900"><?= $social['twitter_followers'] ?? 0 ?></p>
                <p class="text-xs text-gray-500">Takipçi</p>
            </div>
        </div>
    </div>

    <div class="social-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="social-icon tiktok-gradient">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">TikTok</p>
                <p class="text-2xl font-bold text-gray-900"><?= $social['tiktok_followers'] ?? 0 ?></p>
                <p class="text-xs text-gray-500">Takipçi</p>
            </div>
        </div>
    </div>
</div>

<!-- Connected Accounts -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-900">Bağlı Hesaplar</h3>
        <button onclick="openConnectModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            + Hesap Bağla
        </button>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="border rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="social-icon facebook-gradient mr-3">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Facebook</h4>
                        <p class="text-sm text-gray-600">@petmarket</p>
                    </div>
                </div>
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                    Bağlı
                </span>
            </div>
        </div>

        <div class="border rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="social-icon instagram-gradient mr-3">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 6.62 5.367 11.987 11.988 11.987 6.62 0 11.987-5.367 11.987-11.987C24.014 5.367 18.637.001 12.017.001zM8.449 16.988c-1.297 0-2.448-.49-3.323-1.297C4.198 14.895 3.708 13.744 3.708 12.447s.49-2.448 1.297-3.323c.875-.807 2.026-1.297 3.323-1.297s2.448.49 3.323 1.297c.807.875 1.297 2.026 1.297 3.323s-.49 2.448-1.297 3.323c-.875.807-2.026 1.297-3.323 1.297zm7.718-1.297c-.875.807-2.026 1.297-3.323 1.297s-2.448-.49-3.323-1.297c-.807-.875-1.297-2.026-1.297-3.323s.49-2.448 1.297-3.323c.875-.807 2.026-1.297 3.323-1.297s2.448.49 3.323 1.297c.807.875 1.297 2.026 1.297 3.323s-.49 2.448-1.297 3.323z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Instagram</h4>
                        <p class="text-sm text-gray-600">@petmarket</p>
                    </div>
                </div>
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                    Bağlı
                </span>
            </div>
        </div>

        <div class="border rounded-lg p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="social-icon twitter-gradient mr-3">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">Twitter</h4>
                        <p class="text-sm text-gray-600">@petmarket</p>
                    </div>
                </div>
                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                    Bağlı Değil
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Posts -->
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-900">Son Paylaşımlar</h3>
        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            Yeni Paylaşım
        </button>
    </div>
    <div class="space-y-4">
        <?php if (!empty($social['recent_posts'])): ?>
            <?php foreach ($social['recent_posts'] as $post): ?>
                <div class="border rounded-lg p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <div class="social-icon <?= $post['platform'] ?>-gradient mr-3">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <!-- Platform icon -->
                                    </svg>
                                </div>
                                <h4 class="font-medium text-gray-900"><?= htmlspecialchars($post['title']) ?></h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-2"><?= htmlspecialchars($post['content']) ?></p>
                            <div class="flex items-center text-xs text-gray-500">
                                <span><?= date('d.m.Y H:i', strtotime($post['created_at'])) ?></span>
                                <span class="mx-2">•</span>
                                <span><?= ucfirst($post['platform']) ?></span>
                                <span class="mx-2">•</span>
                                <span><?= $post['likes'] ?> beğeni</span>
                            </div>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full <?= $post['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                            <?= ucfirst($post['status']) ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-gray-500 text-center py-8">Henüz paylaşım bulunmuyor</p>
        <?php endif; ?>
    </div>
</div>

<!-- Connect Account Modal -->
<div id="connectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Sosyal Medya Hesabı Bağla</h3>
            <button onclick="closeConnectModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Facebook -->
            <button onclick="connectPlatform('facebook')" class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition-colors">
                <div class="social-icon facebook-gradient mr-3" style="width: 40px; height: 40px; font-size: 16px;">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </div>
                <div class="text-left">
                    <h4 class="font-medium text-gray-900">Facebook</h4>
                    <p class="text-sm text-gray-500">Hesabınızı bağlayın</p>
                </div>
            </button>

            <!-- Instagram -->
            <button onclick="connectPlatform('instagram')" class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition-colors">
                <div class="social-icon instagram-gradient mr-3" style="width: 40px; height: 40px; font-size: 16px;">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/>
                    </svg>
                </div>
                <div class="text-left">
                    <h4 class="font-medium text-gray-900">Instagram</h4>
                    <p class="text-sm text-gray-500">Hesabınızı bağlayın</p>
                </div>
            </button>

            <!-- Twitter -->
            <button onclick="connectPlatform('twitter')" class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition-colors">
                <div class="social-icon twitter-gradient mr-3" style="width: 40px; height: 40px; font-size: 16px;">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                    </svg>
                </div>
                <div class="text-left">
                    <h4 class="font-medium text-gray-900">Twitter/X</h4>
                    <p class="text-sm text-gray-500">Hesabınızı bağlayın</p>
                </div>
            </button>

            <!-- LinkedIn -->
            <button onclick="connectPlatform('linkedin')" class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition-colors">
                <div class="social-icon" style="width: 40px; height: 40px; font-size: 16px; background: #0077B5;">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                </div>
                <div class="text-left">
                    <h4 class="font-medium text-gray-900">LinkedIn</h4>
                    <p class="text-sm text-gray-500">Hesabınızı bağlayın</p>
                </div>
            </button>

            <!-- TikTok -->
            <button onclick="connectPlatform('tiktok')" class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition-colors">
                <div class="social-icon tiktok-gradient mr-3" style="width: 40px; height: 40px; font-size: 16px;">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                    </svg>
                </div>
                <div class="text-left">
                    <h4 class="font-medium text-gray-900">TikTok</h4>
                    <p class="text-sm text-gray-500">Hesabınızı bağlayın</p>
                </div>
            </button>

            <!-- YouTube -->
            <button onclick="connectPlatform('youtube')" class="flex items-center p-4 border rounded-lg hover:bg-gray-50 transition-colors">
                <div class="social-icon youtube-gradient mr-3" style="width: 40px; height: 40px; font-size: 16px;">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                </div>
                <div class="text-left">
                    <h4 class="font-medium text-gray-900">YouTube</h4>
                    <p class="text-sm text-gray-500">Kanalınızı bağlayın</p>
                </div>
            </button>
        </div>
        
        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
            <p class="text-sm text-blue-800">
                <strong>Not:</strong> Sosyal medya hesaplarınızı bağlamak için her platformun API erişimi gereklidir. Bağlantı sonrası içerik paylaşabilir ve performans metriklerini görüntüleyebilirsiniz.
            </p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
function openConnectModal() {
    document.getElementById('connectModal').classList.remove('hidden');
}

function closeConnectModal() {
    document.getElementById('connectModal').classList.add('hidden');
}

function connectPlatform(platform) {
    // Simulated OAuth flow
    alert(`${platform.charAt(0).toUpperCase() + platform.slice(1)} hesabı bağlama işlemi başlatılıyor...\n\nGerçek uygulamada OAuth yetkilendirme sayfasına yönlendirileceksiniz.`);
    
    // In real implementation, redirect to OAuth URL
    // window.location.href = `/vendor/social-media/connect?platform=${platform}`;
    
    closeConnectModal();
}

// Close modal when clicking outside
document.getElementById('connectModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeConnectModal();
    }
});
</script>
<?php
$additionalScripts = ob_get_clean();
include 'layout.php';
?>