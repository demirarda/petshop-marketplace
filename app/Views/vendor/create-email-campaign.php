<?php 
$additionalHead = '';
$currentPage = 'marketing';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Yeni E-posta Kampanyası</h1>
        <p class="mt-2 text-sm text-gray-600">E-posta kampanyanızın detaylarını girin</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="/vendor/marketing/email-campaigns">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="space-y-6">
                <!-- Campaign Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Kampanya Adı</label>
                    <input type="text" name="name" id="name" required 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                           placeholder="Örn: Bahar İndirimleri 2024">
                </div>

                <!-- Email Subject -->
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700">E-posta Konusu</label>
                    <input type="text" name="subject" id="subject" required 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                           placeholder="Alıcıların göreceği konu">
                </div>

                <!-- Email Content -->
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700">E-posta İçeriği</label>
                    <textarea name="content" id="content" rows="12" required
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                              placeholder="E-posta içeriğinizi buraya yazın..."></textarea>
                    <p class="mt-2 text-sm text-gray-500">HTML formatında içerik ekleyebilirsiniz</p>
                </div>

                <!-- Target Audience -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hedef Kitle</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="radio" name="audience" value="all" checked class="text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">Tüm Müşteriler</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="audience" value="subscribers" class="text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">Sadece Aboneler</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="audience" value="active" class="text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">Aktif Müşteriler</span>
                        </label>
                    </div>
                </div>

                <!-- Send Options -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gönderim Seçeneği</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="radio" name="send_type" value="draft" checked class="text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">Taslak Olarak Kaydet</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="send_type" value="immediate" class="text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">Hemen Gönder</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="send_type" value="schedule" class="text-purple-600 focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-700">Zamanla</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                    <a href="/vendor/marketing/email-campaigns" class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        İptal
                    </a>
                    <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-md text-sm font-medium hover:bg-purple-700">
                        Kampanya Oluştur
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>
