<?php 
$currentPage = 'logistics';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Yeni Kargo Oluştur</h1>
        <p class="mt-2 text-sm text-gray-600">Gönderi detaylarını girin</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="/vendor/logistics/shipping">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="space-y-6">
                <!-- Order Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Sipariş Seç</label>
                    <?php if (!empty($orders)): ?>
                        <select name="order_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Sipariş seçin...</option>
                            <?php foreach ($orders as $order): ?>
                                <option value="<?= $order['id'] ?>">
                                    Sipariş #<?= $order['id'] ?> - <?= $order['customer_name'] ?? 'N/A' ?> - ₺<?= number_format($order['total'] ?? 0, 2) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <p class="mt-1 text-sm text-gray-500">Bekleyen sipariş bulunmamaktadır</p>
                    <?php endif; ?>
                </div>

                <!-- Shipping Method -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kargo Firması</label>
                    <select name="carrier" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Kargo firması seçin...</option>
                        <option value="yurtici">Yurtiçi Kargo</option>
                        <option value="aras">Aras Kargo</option>
                        <option value="mng">MNG Kargo</option>
                        <option value="ptt">PTT Kargo</option>
                        <option value="ups">UPS</option>
                        <option value="dhl">DHL</option>
                    </select>
                </div>

                <!-- Tracking Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Takip Numarası</label>
                    <input type="text" name="tracking_number" required 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="Örn: 1234567890">
                </div>

                <!-- Estimated Delivery -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tahmini Teslimat Tarihi</label>
                    <input type="date" name="estimated_delivery" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Notlar</label>
                    <textarea name="notes" rows="3" 
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                              placeholder="Ek notlar..."></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                    <a href="/vendor/logistics/shipping" class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        İptal
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                        Kargo Oluştur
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

