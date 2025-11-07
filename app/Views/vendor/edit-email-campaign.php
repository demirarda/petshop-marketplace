<?php 
$additionalHead = '';
$currentPage = 'marketing';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Kampanyayı Düzenle</h1>
        <p class="mt-2 text-sm text-gray-600">E-posta kampanyanızı güncelleyin</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="/vendor/marketing/email-campaigns/<?= $campaign['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="space-y-6">
                <!-- Campaign Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Kampanya Adı</label>
                    <input type="text" name="name" id="name" required 
                           value="<?= htmlspecialchars($campaign['name'] ?? '') ?>"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                </div>

                <!-- Email Subject -->
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700">E-posta Konusu</label>
                    <input type="text" name="subject" id="subject" required 
                           value="<?= htmlspecialchars($campaign['subject'] ?? '') ?>"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                </div>

                <!-- Email Content -->
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700">E-posta İçeriği</label>
                    <textarea name="content" id="content" rows="12" required
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"><?= htmlspecialchars($campaign['content'] ?? '') ?></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                    <a href="/vendor/marketing/email-campaigns" class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        İptal
                    </a>
                    <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-md text-sm font-medium hover:bg-purple-700">
                        Güncelle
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

