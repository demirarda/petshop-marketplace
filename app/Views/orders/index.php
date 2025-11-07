<?php 
$pageTitle = 'Siparişlerim';
require_once __DIR__ . '/../layouts/app.php';

ob_start();
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Siparişlerim</h1>
            <p class="mt-2 text-sm text-gray-600">Tüm siparişlerinizi buradan takip edebilirsiniz</p>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-white rounded-lg shadow-sm mb-6">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                    <a href="/orders" class="<?= !isset($_GET['status']) ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Tümü
                    </a>
                    <a href="/orders?status=pending" class="<?= (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Beklemede
                    </a>
                    <a href="/orders?status=processing" class="<?= (isset($_GET['status']) && $_GET['status'] == 'processing') ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Hazırlanıyor
                    </a>
                    <a href="/orders?status=shipped" class="<?= (isset($_GET['status']) && $_GET['status'] == 'shipped') ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Kargoda
                    </a>
                    <a href="/orders?status=delivered" class="<?= (isset($_GET['status']) && $_GET['status'] == 'delivered') ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Teslim Edildi
                    </a>
                    <a href="/orders?status=cancelled" class="<?= (isset($_GET['status']) && $_GET['status'] == 'cancelled') ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        İptal Edildi
                    </a>
                </nav>
            </div>
        </div>

        <!-- Orders List -->
        <?php if (empty($orders)): ?>
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Sipariş bulunamadı</h3>
                <p class="mt-1 text-sm text-gray-500">
                    <?php if (isset($_GET['status'])): ?>
                        Bu durumda sipariş bulunmamaktadır.
                    <?php else: ?>
                        Henüz hiç sipariş vermediniz.
                    <?php endif; ?>
                </p>
                <div class="mt-6">
                    <a href="/products" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
                        Alışverişe Başla
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($orders as $order): ?>
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Sipariş #<?= $order['id'] ?? 'N/A' ?></p>
                                        <p class="text-sm text-gray-500"><?= isset($order['created_at']) ? date('d.m.Y H:i', strtotime($order['created_at'])) : 'N/A' ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <?php 
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'processing' => 'bg-blue-100 text-blue-800',
                                        'shipped' => 'bg-purple-100 text-purple-800',
                                        'delivered' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800'
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Beklemede',
                                        'processing' => 'Hazırlanıyor',
                                        'shipped' => 'Kargoda',
                                        'delivered' => 'Teslim Edildi',
                                        'cancelled' => 'İptal Edildi'
                                    ];
                                    $status = $order['status'] ?? 'pending';
                                    ?>
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?= $statusColors[$status] ?? 'bg-gray-100 text-gray-800' ?>">
                                        <?= $statusLabels[$status] ?? ucfirst($status) ?>
                                    </span>
                                    <p class="text-lg font-semibold text-gray-900"><?= number_format($order['total'] ?? 0, 2) ?> TL</p>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-500">Ödeme Yöntemi: <?= ucfirst($order['payment_method'] ?? 'N/A') ?></p>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <a href="/orders/<?= $order['id'] ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                            Detayları Gör
                                        </a>
                                        <?php if (in_array($status, ['pending', 'processing'])): ?>
                                            <button onclick="cancelOrder(<?= $order['id'] ?>)" class="inline-flex items-center px-4 py-2 border border-red-300 shadow-sm text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50">
                                                İptal Et
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination (if needed) -->
            <?php if (count($orders) >= 20): ?>
                <div class="mt-6 flex justify-center">
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?= $page - 1 ?><?= isset($_GET['status']) ? '&status=' . $_GET['status'] : '' ?>" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                Önceki
                            </a>
                        <?php endif; ?>
                        <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">
                            Sayfa <?= $page ?>
                        </span>
                        <a href="?page=<?= $page + 1 ?><?= isset($_GET['status']) ? '&status=' . $_GET['status'] : '' ?>" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            Sonraki
                        </a>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function cancelOrder(orderId) {
    if (confirm('Bu siparişi iptal etmek istediğinizden emin misiniz?')) {
        fetch(`/orders/${orderId}/cancel`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?? '' ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message || 'İptal işlemi başarısız oldu.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu.');
        });
    }
}
</script>

<?php
$content = ob_get_clean();
echo $content;
?>

