<?php 
$currentPage = 'crm';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Yeni Destek Talebi Oluştur</h1>
        <p class="mt-2 text-sm text-gray-600">Müşteri adına destek talebi oluşturun</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="/vendor/crm/tickets">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="space-y-6">
                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                    <select name="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Kategori seçin...</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= is_array($category) ? $category['name'] : $category ?>">
                                <?= is_array($category) ? $category['name'] : $category ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Priority -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Öncelik</label>
                    <select name="priority" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Öncelik seçin...</option>
                        <?php foreach ($priorities as $priority): ?>
                            <option value="<?= is_array($priority) ? $priority['name'] : $priority ?>">
                                <?= is_array($priority) ? $priority['name'] : $priority ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Subject -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Konu</label>
                    <input type="text" name="subject" required 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="Talep konusunu girin...">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Açıklama</label>
                    <textarea name="description" rows="6" required
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              placeholder="Detaylı açıklama..."></textarea>
                </div>

                <!-- Customer Email (optional) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Müşteri E-posta (Opsiyonel)</label>
                    <input type="email" name="customer_email" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="musteri@email.com">
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                    <a href="/vendor/crm/tickets" class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        İptal
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                        Talep Oluştur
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

