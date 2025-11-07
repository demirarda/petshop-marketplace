<?php
// Start output buffering to capture view content
ob_start();
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Bildirimler</h1>
                    <p class="text-gray-600 mt-2">Tüm bildirimlerinizi buradan yönetebilirsiniz</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button id="mark-all-read" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Tümünü Okundu İşaretle
                    </button>
                    <button id="refresh-notifications" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Notification Tabs -->
        <div class="bg-white rounded-lg shadow mb-6">
            <nav class="flex space-x-8 px-6">
                <button class="notification-tab py-4 px-2 border-b-2 border-blue-500 text-blue-600 font-medium" data-tab="all">
                    Tümü
                </button>
                <button class="notification-tab py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium" data-tab="unread">
                    Okunmamış
                </button>
                <button class="notification-tab py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium" data-tab="orders">
                    Siparişler
                </button>
                <button class="notification-tab py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium" data-tab="appointments">
                    Randevular
                </button>
                <button class="notification-tab py-4 px-2 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium" data-tab="social">
                    Sosyal
                </button>
            </nav>
        </div>

        <!-- Notification Preferences -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Bildirim Tercihleri</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900">E-posta Bildirimleri</h4>
                            <p class="text-sm text-gray-500">E-posta ile bildirim alın</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" id="email-notifications" checked>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900">Push Bildirimleri</h4>
                            <p class="text-sm text-gray-500">Tarayıcı push bildirimleri</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" id="push-notifications" checked>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900">SMS Bildirimleri</h4>
                            <p class="text-sm text-gray-500">SMS ile bildirim alın</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" id="sms-notifications">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900">Uygulama İçi Bildirimler</h4>
                            <p class="text-sm text-gray-500">Uygulama içinde bildirim görüntüle</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" id="in-app-notifications" checked>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900">Promosyon Bildirimleri</h4>
                            <p class="text-sm text-gray-500">İndirim ve promosyon haberleri</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" id="promotion-notifications" checked>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900">Randevu Hatırlatmaları</h4>
                            <p class="text-sm text-gray-500">Veteriner randevu hatırlatmaları</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" id="appointment-reminders" checked>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="bg-white rounded-lg shadow">
            <div id="notifications-list" class="divide-y divide-gray-200">
                <!-- Sample Notifications -->
                <div class="notification-item p-6 hover:bg-gray-50 cursor-pointer" data-id="1" data-type="order">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium text-gray-900">Siparişiniz Hazırlandı</h3>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">2 saat önce</span>
                                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">Sipariş #12345 kargoya verildi. Takip numarası: TR123456789</p>
                            <div class="mt-2">
                                <button class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">Siparişi Görüntüle</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="notification-item p-6 hover:bg-gray-50 cursor-pointer" data-id="2" data-type="appointment">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium text-gray-900">Randevu Hatırlatması</h3>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">5 saat önce</span>
                                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">Yarın saat 14:00'te Dr. Ahmet Yılmaz ile randevunuz var.</p>
                            <div class="mt-2">
                                <button class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">Randevuyu Görüntüle</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="notification-item p-6 hover:bg-gray-50 cursor-pointer" data-id="3" data-type="social">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium text-gray-900">Yeni Takipçi</h3>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">1 gün önce</span>
                                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">Dr. Ayşe Yılmaz sizi takip etmeye başladı.</p>
                            <div class="mt-2">
                                <button class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded">Profili Görüntüle</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="notification-item p-6 hover:bg-gray-50 cursor-pointer" data-id="4" data-type="promotion">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium text-gray-900">Özel İndirim</h3>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">2 gün önce</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">Köpek mamalarında %20 indirim fırsatı! Son 3 gün.</p>
                            <div class="mt-2">
                                <button class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded">İndirimi Görüntüle</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="notification-item p-6 hover:bg-gray-50 cursor-pointer" data-id="5" data-type="order">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium text-gray-900">Sipariş Teslim Edildi</h3>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">3 gün önce</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">Sipariş #12344 başarıyla teslim edildi. Değerlendirme yapmak ister misiniz?</p>
                            <div class="mt-2">
                                <button class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Değerlendir</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Load More -->
            <div class="p-6 border-t border-gray-200 text-center">
                <button id="load-more" class="text-blue-600 hover:text-blue-800 font-medium">
                    Daha Fazla Yükle
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentTab = 'all';
    let currentPage = 1;

    // Tab switching
    document.querySelectorAll('.notification-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            currentTab = this.dataset.tab;
            
            // Update active tab
            document.querySelectorAll('.notification-tab').forEach(t => {
                t.classList.remove('border-blue-500', 'text-blue-600');
                t.classList.add('border-transparent', 'text-gray-500');
            });
            this.classList.add('border-blue-500', 'text-blue-600');
            this.classList.remove('border-transparent', 'text-gray-500');
            
            // Filter notifications
            filterNotifications();
        });
    });

    // Filter notifications by type
    function filterNotifications() {
        const notifications = document.querySelectorAll('.notification-item');
        notifications.forEach(notification => {
            const type = notification.dataset.type;
            let show = false;
            
            switch(currentTab) {
                case 'all':
                    show = true;
                    break;
                case 'unread':
                    show = notification.querySelector('.bg-blue-600') !== null;
                    break;
                case 'orders':
                    show = type === 'order';
                    break;
                case 'appointments':
                    show = type === 'appointment';
                    break;
                case 'social':
                    show = type === 'social';
                    break;
            }
            
            notification.style.display = show ? 'block' : 'none';
        });
    }

    // Mark notification as read
    document.addEventListener('click', function(e) {
        const notificationItem = e.target.closest('.notification-item');
        if (notificationItem) {
            const notificationId = notificationItem.dataset.id;
            const unreadIndicator = notificationItem.querySelector('.bg-blue-600');
            
            if (unreadIndicator) {
                unreadIndicator.remove();
                // Here you would send a request to mark as read
                console.log('Marking notification as read:', notificationId);
            }
        }
    });

    // Mark all as read
    document.getElementById('mark-all-read').addEventListener('click', function() {
        const unreadIndicators = document.querySelectorAll('.bg-blue-600');
        unreadIndicators.forEach(indicator => {
            indicator.remove();
        });
        console.log('Marking all notifications as read');
    });

    // Refresh notifications
    document.getElementById('refresh-notifications').addEventListener('click', function() {
        console.log('Refreshing notifications');
        // Here you would reload notifications from server
    });

    // Load more notifications
    document.getElementById('load-more').addEventListener('click', function() {
        currentPage++;
        console.log('Loading more notifications, page:', currentPage);
        // Here you would load more notifications
    });

    // Update notification preferences
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const setting = this.id;
            const enabled = this.checked;
            console.log('Updating notification preference:', setting, enabled);
            // Here you would send preference update to server
        });
    });
});
</script>

<?php
$content = ob_get_clean();

// Set layout variables
$title = 'Bildirimler';
$site_name = 'PetShop Marketplace';
$site_description = 'Bildirim merkezi';
$user = \Core\Auth::user();

