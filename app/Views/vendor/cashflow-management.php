<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div class="flex items-center">
                    <h1 class="text-3xl font-bold text-gray-900">
                        <i class="fas fa-money-bill-wave text-green-600 mr-3"></i>
                        Nakit Akışı Yönetimi
                    </h1>
                </div>
                <div class="flex space-x-3">
                    <a href="/vendor/advanced-finance" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Geri Dön
                    </a>
                    <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Yeni İşlem
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Cashflow Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-arrow-up text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Toplam Gelir</p>
                        <p class="text-2xl font-bold text-gray-900">₺<?= number_format($cashflow['total_income'] ?? 0, 2) ?></p>
                        <p class="text-xs text-green-600">Bu ay</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-600">
                        <i class="fas fa-arrow-down text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Toplam Gider</p>
                        <p class="text-2xl font-bold text-gray-900">₺<?= number_format($cashflow['total_expenses'] ?? 0, 2) ?></p>
                        <p class="text-xs text-red-600">Bu ay</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-wallet text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Net Kar</p>
                        <p class="text-2xl font-bold text-gray-900">₺<?= number_format(($cashflow['total_income'] ?? 0) - ($cashflow['total_expenses'] ?? 0), 2) ?></p>
                        <p class="text-xs text-blue-600">Bu ay</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Büyüme Oranı</p>
                        <p class="text-2xl font-bold text-gray-900">+<?= number_format($cashflow['growth_rate'] ?? 0, 1) ?>%</p>
                        <p class="text-xs text-purple-600">Geçen aya göre</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cashflow Chart and Recent Transactions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cashflow Chart -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">
                        <i class="fas fa-chart-area mr-2 text-blue-600"></i>
                        Nakit Akışı Grafiği
                    </h2>
                </div>
                <div class="p-6">
                    <canvas id="cashflowChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">
                        <i class="fas fa-history mr-2 text-green-600"></i>
                        Son İşlemler
                    </h2>
                </div>
                <div class="p-6">
                    <?php if (!empty($cashflow['transactions'])): ?>
                        <div class="space-y-4">
                            <?php foreach ($cashflow['transactions'] as $transaction): ?>
                                <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-full <?= $transaction['type'] === 'income' ? 'bg-green-500' : 'bg-red-500' ?> flex items-center justify-center">
                                            <i class="fas <?= $transaction['type'] === 'income' ? 'fa-arrow-up' : 'fa-arrow-down' ?> text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($transaction['description']) ?></p>
                                            <p class="text-xs text-gray-500"><?= date('d.m.Y H:i', strtotime($transaction['created_at'])) ?></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium <?= $transaction['type'] === 'income' ? 'text-green-600' : 'text-red-600' ?>">
                                            <?= $transaction['type'] === 'income' ? '+' : '-' ?>₺<?= number_format($transaction['amount'], 2) ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="fas fa-receipt text-gray-300 text-4xl mb-4"></i>
                            <p class="text-gray-500">Henüz işlem bulunmuyor</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Cashflow Chart
        const ctx = document.getElementById('cashflowChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran'],
                datasets: [{
                    label: 'Gelir',
                    data: [12000, 15000, 18000, 16000, 20000, 22000],
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Gider',
                    data: [8000, 9000, 11000, 10000, 12000, 13000],
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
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
    </script>
</body>
</html>
