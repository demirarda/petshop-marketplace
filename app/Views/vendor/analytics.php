<?php
$title = $title ?? 'Gelişmiş Analitik';
$analytics = $analytics ?? [];
$vendor = $vendor ?? null;
$currentPage = 'analytics';

// Start capturing additional head content
ob_start();
?>
<style>
    .metric-card {
        transition: transform 0.2s ease-in-out;
    }
    .metric-card:hover {
        transform: translateY(-2px);
    }
    .growth-positive {
        color: #10B981;
    }
    .growth-negative {
        color: #EF4444;
    }
    .chart-container {
        position: relative;
        height: 300px;
    }
</style>
<?php
$additionalHead = ob_get_clean();

// Start capturing content
ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Gelişmiş Analitik</h1>
    <p class="text-gray-600">İşletmenizin performansını detaylı olarak analiz edin</p>
</div>

<!-- Period Selection -->
<div class="mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Analiz Dönemi</h2>
            <select id="periodSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                <option value="7">Son 7 Gün</option>
                <option value="30" selected>Son 30 Gün</option>
                <option value="90">Son 3 Ay</option>
                <option value="365">Son 1 Yıl</option>
            </select>
        </div>
    </div>
</div>

<!-- Key Metrics -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Revenue -->
    <div class="metric-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Gelir</p>
                <p class="text-2xl font-bold text-gray-900">₺<?= number_format($analytics['total_revenue'] ?? 0, 2) ?></p>
                <p class="text-xs <?= ($analytics['revenue_growth'] ?? 0) >= 0 ? 'growth-positive' : 'growth-negative' ?>">
                    <?= ($analytics['revenue_growth'] ?? 0) >= 0 ? '+' : '' ?><?= number_format($analytics['revenue_growth'] ?? 0, 1) ?>%
                </p>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="metric-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Sipariş</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($analytics['total_orders'] ?? 0) ?></p>
                <p class="text-xs <?= ($analytics['orders_growth'] ?? 0) >= 0 ? 'growth-positive' : 'growth-negative' ?>">
                    <?= ($analytics['orders_growth'] ?? 0) >= 0 ? '+' : '' ?><?= number_format($analytics['orders_growth'] ?? 0, 1) ?>%
                </p>
            </div>
        </div>
    </div>

    <!-- Average Order Value -->
    <div class="metric-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Ortalama Sipariş Değeri</p>
                <p class="text-2xl font-bold text-gray-900">₺<?= number_format($analytics['avg_order_value'] ?? 0, 2) ?></p>
                <p class="text-xs <?= ($analytics['aov_growth'] ?? 0) >= 0 ? 'growth-positive' : 'growth-negative' ?>">
                    <?= ($analytics['aov_growth'] ?? 0) >= 0 ? '+' : '' ?><?= number_format($analytics['aov_growth'] ?? 0, 1) ?>%
                </p>
            </div>
        </div>
    </div>

    <!-- Conversion Rate -->
    <div class="metric-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Dönüşüm Oranı</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($analytics['conversion_rate'] ?? 0, 1) ?>%</p>
                <p class="text-xs <?= ($analytics['conversion_growth'] ?? 0) >= 0 ? 'growth-positive' : 'growth-negative' ?>">
                    <?= ($analytics['conversion_growth'] ?? 0) >= 0 ? '+' : '' ?><?= number_format($analytics['conversion_growth'] ?? 0, 1) ?>%
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Revenue Chart -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Gelir Trendi</h3>
        <div class="chart-container">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Orders Chart -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Sipariş Trendi</h3>
        <div class="chart-container">
            <canvas id="ordersChart"></canvas>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">En Çok Satan Ürünler</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ürün</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satış</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gelir</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trend</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (!empty($analytics['top_products'])): ?>
                    <?php foreach ($analytics['top_products'] as $product): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full" src="<?= htmlspecialchars($product['image'] ?? '/images/placeholder.jpg') ?>" alt="">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($product['name']) ?></div>
                                        <div class="text-sm text-gray-500">SKU: <?= htmlspecialchars($product['sku']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= number_format($product['sales']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₺<?= number_format($product['revenue'], 2) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full <?= $product['trend'] >= 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                    <?= $product['trend'] >= 0 ? '+' : '' ?><?= number_format($product['trend'], 1) ?>%
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Henüz satış verisi bulunmuyor</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Export Options -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Analiz Raporu Dışa Aktar</h3>
    <div class="flex space-x-4">
        <button onclick="exportAnalytics('pdf')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            <i class="fas fa-file-pdf mr-2"></i>PDF İndir
        </button>
        <button onclick="exportAnalytics('excel')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            <i class="fas fa-file-excel mr-2"></i>Excel İndir
        </button>
        <button onclick="exportAnalytics('csv')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            <i class="fas fa-file-csv mr-2"></i>CSV İndir
        </button>
    </div>
</div>

<?php
$content = ob_get_clean();

// Start capturing additional scripts
ob_start();
?>

<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($analytics['chart_labels'] ?? ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran']) ?>,
            datasets: [{
                label: 'Gelir (₺)',
                data: <?= json_encode($analytics['revenue_data'] ?? [12000, 15000, 18000, 16000, 20000, 22000]) ?>,
                borderColor: 'rgb(16, 185, 129)',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₺' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Orders Chart
    const ordersCtx = document.getElementById('ordersChart').getContext('2d');
    new Chart(ordersCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($analytics['chart_labels'] ?? ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran']) ?>,
            datasets: [{
                label: 'Sipariş Sayısı',
                data: <?= json_encode($analytics['orders_data'] ?? [45, 52, 48, 61, 55, 67]) ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.5)',
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Export functions
    function exportAnalytics(format) {
        const period = document.getElementById('periodSelect').value;
        const url = `/vendor/analytics/export?format=${format}&period=${period}`;
        window.open(url, '_blank');
    }

    // Period change handler
    document.getElementById('periodSelect').addEventListener('change', function() {
        const period = this.value;
        window.location.href = `/vendor/analytics?period=${period}`;
    });
</script>

<?php
$additionalScripts = ob_get_clean();
include 'layout.php';
?>