<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Raporlar & Analitik' ?> - PetShop Marketplace</title>
    <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect"/>
    <link as="style" href="https://fonts.googleapis.com/css2?display=swap&amp;family=Public+Sans:wght@400;500;700;900" onload="this.rel='stylesheet'" rel="stylesheet"/>
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                primary: "#10B981", // Green for vendor
                "background-light": "#F9FAFB",
                "background-dark": "#1F2937",
                "card-light": "#FFFFFF",
                "card-dark": "#374151",
                "text-light": "#111827",
                "text-dark": "#F9FAFB",
                "accent-light": "#34D399",
                "accent-dark": "#059669"
              },
              fontFamily: {
                display: ["Public Sans"],
              },
              borderRadius: {
                DEFAULT: "0.25rem",
                lg: "0.5rem",
                xl: "0.75rem",
                full: "9999px"
              },
            },
          },
        };
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display">
<div class="flex min-h-screen">
<aside class="fixed flex h-full w-64 flex-col bg-green-700 text-white">
<div class="border-b border-white/20 p-6 text-center">
<div class="flex items-center justify-center gap-3">
<svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path d="M36.7273 44C33.9891 44 31.6043 39.8386 30.3636 33.69C29.123 39.8386 26.7382 44 24 44C21.2618 44 18.877 39.8386 17.6364 33.69C16.3957 39.8386 14.0109 44 11.2727 44C7.25611 44 4 35.0457 4 24C4 12.9543 7.25611 4 11.2727 4C14.0109 4 16.3957 8.16144 17.6364 14.31C18.877 8.16144 21.2618 4 24 4C26.7382 4 29.123 8.16144 30.3636 14.31C31.6043 8.16144 33.9891 4 36.7273 4C40.7439 4 44 12.9543 44 24C44 35.0457 40.7439 44 36.7273 44Z" fill="currentColor"></path>
</svg>
<h1 class="text-xl font-bold">Vendor Panel</h1>
                        </div>
                    </div>
<nav class="flex-grow space-y-2 p-4">
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,115.55V208a16,16,0,0,1-16,16H168a16,16,0,0,1-16-16V168a8,8,0,0,0-8-8H112a8,8,0,0,0-8,8v40a16,16,0,0,1-16,16H48a16,16,0,0,1-16-16V115.55a16,16,0,0,1,5.17-11.78l80-75.48.11-.11a16,16,0,0,1,21.53,0,1.14,1.14,0,0,0,.11.11l80,75.48A16,16,0,0,1,224,115.55Z"></path>
</svg>
<span>Dashboard</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/products">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M223.68,66.15,135.68,18a15.88,15.88,0,0,0-15.36,0l-88,48.17a16,16,0,0,0-8.32,14v95.64a16,16,0,0,0,8.32,14l88,48.17a15.88,15.88,0,0,0,15.36,0l88-48.17a16,16,0,0,0,8.32-14V80.18A16,16,0,0,0,223.68,66.15ZM128,32l80.34,44-29.77,16.3-80.35-44ZM128,120,47.66,76l33.9-18.56,80.34,44ZM40,90l80,43.78v85.79L40,175.82Zm176,85.78h0l-80,43.79V133.82l32-17.51V152a8,8,0,0,0,16,0V107.55L216,90v85.77Z"></path>
</svg>
<span>Ürünlerim</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/orders">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M72,104a8,8,0,0,1,8-8h96a8,8,0,0,1,0,16H80A8,8,0,0,1,72,104Zm8,40h96a8,8,0,0,0,0-16H80a8,8,0,0,0,0,16ZM232,56V208a8,8,0,0,1-11.58,7.15L192,200.94l-28.42,14.21a8,8,0,0,1-7.16,0L128,200.94,99.58,215.15a8,8,0,0,1-7.16,0L64,200.94,35.58,215.15A8,8,0,0,1,24,208V56A16,16,0,0,1,40,40H216A16,16,0,0,1,232,56Zm-16,0H40V195.06l20.42-10.22a8,8,0,0,1,7.16,0L96,199.06l28.42-14.22a8,8,0,0,1,7.16,0L160,199.06l28.42-14.22a8,8,0,0,1,7.16,0L216,195.06Z"></path>
</svg>
<span>Siparişlerim</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/finance">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm48-88a48,48,0,1,1-48-48A48,48,0,0,1,176,128Z"></path>
</svg>
<span>Finansal</span>
</a>
<a class="flex items-center gap-3 rounded bg-green-800/50 px-3 py-2 text-sm font-medium" href="/vendor/reports">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,128a8,8,0,0,1-8,8H128a8,8,0,0,1,0-16h88A8,8,0,0,1,224,128ZM128,72h88a8,8,0,0,0,0-16H128a8,8,0,0,0,0,16Zm88,112H128a8,8,0,0,0,0,16h88a8,8,0,0,0,0-16ZM82.34,42.34,56,68.69,45.66,58.34A8,8,0,0,0,34.34,69.66l16,16a8,8,0,0,0,11.32,0l32-32A8,8,0,0,0,82.34,42.34Zm0,64L56,132.69,45.66,122.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Zm0,64L56,196.69,45.66,186.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Z"></path>
</svg>
<span>Raporlar</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/settings">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,128a8,8,0,0,1-8,8H128a8,8,0,0,1,0-16h88A8,8,0,0,1,224,128ZM128,72h88a8,8,0,0,0,0-16H128a8,8,0,0,0,0,16Zm88,112H128a8,8,0,0,0,0,16h88a8,8,0,0,0,0-16ZM82.34,42.34,56,68.69,45.66,58.34A8,8,0,0,0,34.34,69.66l16,16a8,8,0,0,0,11.32,0l32-32A8,8,0,0,0,82.34,42.34Zm0,64L56,132.69,45.66,122.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Zm0,64L56,196.69,45.66,186.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Z"></path>
</svg>
<span>Ayarlar</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M218.83,103.77l-80-75.48a1.14,1.14,0,0,1-.11-.11,16,16,0,0,0-21.53,0l-.11.11L37.17,103.77A16,16,0,0,0,32,115.55V208a16,16,0,0,0,16,16H96a16,16,0,0,0,16-16V160h32v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V115.55A16,16,0,0,0,218.83,103.77ZM208,208H160V160a16,16,0,0,0-16-16H112a16,16,0,0,0-16,16v48H48V115.55l.11-.1L128,40l79.9,75.43.11.1Z"></path>
</svg>
<span>Ana Sayfa</span>
</a>
</nav>
<div class="border-t border-white/20 p-4">
<div class="flex items-center gap-3 rounded px-3 py-2 text-sm mb-3">
<div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center">
<svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20" xmlns="http://www.w3.org/2000/svg">
<path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm48-88a48,48,0,1,1-48-48A48,48,0,0,1,176,128Z"></path>
</svg>
                </div>
<div class="flex-1">
<div class="font-medium"><?= htmlspecialchars($vendor['name'] ?? 'Vendor') ?></div>
<div class="text-xs text-white/70"><?= htmlspecialchars($vendor['email'] ?? 'vendor@example.com') ?></div>
            </div>
        </div>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50 text-white/80 hover:text-white" href="/auth/logout">
<svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20" xmlns="http://www.w3.org/2000/svg">
<path d="M112,216a8,8,0,0,1-8-8V48a8,8,0,0,1,16,0V208A8,8,0,0,1,112,216Zm94.24-88.24-40-40A8,8,0,0,0,152,88H64a8,8,0,0,0,0,16h80l34.24,34.24a8,8,0,0,0,11.32-11.32Z"></path>
</svg>
<span>Çıkış Yap</span>
</a>
    </div>
</aside>
<main class="ml-64 flex-1 p-8">

<!-- Flash Messages -->
<?php if (isset($_SESSION['flash'])): ?>
    <?php foreach ($_SESSION['flash'] as $type => $message): ?>
        <div class="mb-4 rounded-lg p-4 <?= $type === 'error' ? 'bg-red-100 text-red-700 border border-red-200' : ($type === 'success' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-blue-100 text-blue-700 border border-blue-200') ?>">
            <?= htmlspecialchars($message) ?>
                    </div>
    <?php endforeach; ?>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<!-- Header -->
<div class="mb-8 flex items-center justify-between">
<div>
<h1 class="text-3xl font-bold text-text-light dark:text-text-dark">Raporlar & Analitik</h1>
<p class="text-gray-500 dark:text-gray-400">Detaylı satış analizi ve performans raporları</p>
</div>
<div class="flex gap-4">
<a class="rounded border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600" href="/vendor/reports/sales?start_date=<?= $startDate ?>&end_date=<?= $endDate ?>">
<svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20" xmlns="http://www.w3.org/2000/svg">
<path d="M224,128a8,8,0,0,1-8,8H136v80a8,8,0,0,1-16,0V136H40a8,8,0,0,1,0-16h80V40a8,8,0,0,1,16,0v80h80A8,8,0,0,1,224,128Z"></path>
</svg>
<span class="ml-2">CSV İndir</span>
</a>
</div>
</div>

<!-- Date Range Filter -->
<div class="mb-8 rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<h3 class="mb-4 text-lg font-bold text-text-light dark:text-text-dark">Tarih Aralığı</h3>
<form class="flex gap-4" method="GET">
<div class="flex-1">
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Başlangıç Tarihi</label>
<input class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" name="start_date" type="date" value="<?= $startDate ?>">
</div>
<div class="flex-1">
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bitiş Tarihi</label>
<input class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" name="end_date" type="date" value="<?= $endDate ?>">
</div>
<div class="flex items-end">
<button class="rounded bg-primary px-6 py-2 text-white hover:bg-accent-dark" type="submit">
Filtrele
            </button>
        </div>
</form>
</div>

<!-- Overall Statistics -->
<div class="mb-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-5">
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toplam Sipariş</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= $overallStats['total_orders'] ?? 0 ?></p>
                </div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Satılan Ürün</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= $overallStats['total_items_sold'] ?? 0 ?></p>
                </div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toplam Gelir</p>
<p class="text-3xl font-bold text-green-600">₺<?= number_format($overallStats['total_revenue'] ?? 0, 2) ?></p>
                </div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ortalama Sipariş</p>
<p class="text-3xl font-bold text-blue-600">₺<?= number_format($overallStats['avg_order_value'] ?? 0, 2) ?></p>
                </div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Benzersiz Müşteri</p>
<p class="text-3xl font-bold text-purple-600"><?= $overallStats['unique_customers'] ?? 0 ?></p>
                </div>
            </div>

<!-- Daily Sales Chart -->
<div class="mb-8 rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<h3 class="mb-4 text-lg font-bold text-text-light dark:text-text-dark">Günlük Satış Trendi</h3>
<div class="h-64">
<canvas id="dailySalesChart" height="100"></canvas>
                    </div>
                </div>

<!-- Top Products and Categories -->
<div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
<!-- Top Selling Products -->
<div class="rounded-lg bg-card-light shadow-md dark:bg-card-dark dark:shadow-lg">
<div class="p-6">
<h3 class="mb-4 text-lg font-bold text-text-light dark:text-text-dark">En Çok Satan Ürünler</h3>
<div class="overflow-x-auto">
<table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
<thead class="bg-gray-100 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
<tr>
<th class="px-6 py-3">Ürün</th>
<th class="px-6 py-3">Satılan</th>
<th class="px-6 py-3">Gelir</th>
<th class="px-6 py-3">Sipariş</th>
</tr>
</thead>
<tbody>
                        <?php if (!empty($topProducts)): ?>
                            <?php foreach ($topProducts as $product): ?>
<tr class="border-b bg-white dark:border-gray-700 dark:bg-card-dark">
<td class="px-6 py-4">
<div class="font-medium text-text-light dark:text-text-dark"><?= htmlspecialchars($product['name']) ?></div>
<div class="text-sm text-gray-500 dark:text-gray-400">₺<?= number_format($product['price'], 2) ?></div>
                        </div>
</td>
<td class="px-6 py-4 font-medium text-text-light dark:text-text-dark"><?= $product['total_sold'] ?></td>
<td class="px-6 py-4 font-medium text-green-600">₺<?= number_format($product['total_revenue'], 2) ?></td>
<td class="px-6 py-4"><?= $product['order_count'] ?></td>
</tr>
                            <?php endforeach; ?>
                        <?php else: ?>
<tr>
<td class="px-6 py-4 text-center text-gray-500 dark:text-gray-400" colspan="4">
Bu dönemde satış bulunmuyor.
                    </td>
</tr>
                        <?php endif; ?>
</tbody>
</table>
</div>
        </div>
    </div>

<!-- Sales by Category -->
<div class="rounded-lg bg-card-light shadow-md dark:bg-card-dark dark:shadow-lg">
<div class="p-6">
<h3 class="mb-4 text-lg font-bold text-text-light dark:text-text-dark">Kategori Bazlı Satışlar</h3>
<div class="overflow-x-auto">
<table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
<thead class="bg-gray-100 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
<tr>
<th class="px-6 py-3">Kategori</th>
<th class="px-6 py-3">Sipariş</th>
<th class="px-6 py-3">Miktar</th>
<th class="px-6 py-3">Gelir</th>
</tr>
</thead>
<tbody>
                        <?php if (!empty($categoryStats)): ?>
                            <?php foreach ($categoryStats as $category): ?>
<tr class="border-b bg-white dark:border-gray-700 dark:bg-card-dark">
<td class="px-6 py-4 font-medium text-text-light dark:text-text-dark"><?= htmlspecialchars($category['category_name']) ?></td>
<td class="px-6 py-4"><?= $category['order_count'] ?></td>
<td class="px-6 py-4"><?= $category['total_quantity'] ?></td>
<td class="px-6 py-4 font-medium text-green-600">₺<?= number_format($category['total_revenue'], 2) ?></td>
</tr>
                            <?php endforeach; ?>
                        <?php else: ?>
<tr>
<td class="px-6 py-4 text-center text-gray-500 dark:text-gray-400" colspan="4">
Bu dönemde kategori satışı bulunmuyor.
                    </td>
</tr>
                        <?php endif; ?>
</tbody>
</table>
</div>
        </div>
    </div>
</div>

<!-- Customer Analysis -->
<div class="mt-8 rounded-lg bg-card-light shadow-md dark:bg-card-dark dark:shadow-lg">
<div class="p-6">
<h3 class="mb-4 text-lg font-bold text-text-light dark:text-text-dark">Müşteri Analizi</h3>
<div class="overflow-x-auto">
<table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
<thead class="bg-gray-100 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
<tr>
<th class="px-6 py-3">Müşteri</th>
<th class="px-6 py-3">E-posta</th>
<th class="px-6 py-3">Sipariş Sayısı</th>
<th class="px-6 py-3">Toplam Harcama</th>
<th class="px-6 py-3">Son Sipariş</th>
</tr>
</thead>
<tbody>
                    <?php if (!empty($customerStats)): ?>
                        <?php foreach ($customerStats as $customer): ?>
<tr class="border-b bg-white dark:border-gray-700 dark:bg-card-dark">
<td class="px-6 py-4 font-medium text-text-light dark:text-text-dark"><?= htmlspecialchars($customer['name']) ?></td>
<td class="px-6 py-4"><?= htmlspecialchars($customer['email']) ?></td>
<td class="px-6 py-4"><?= $customer['order_count'] ?></td>
<td class="px-6 py-4 font-medium text-green-600">₺<?= number_format($customer['total_spent'], 2) ?></td>
<td class="px-6 py-4"><?= date('d.m.Y', strtotime($customer['last_order_date'])) ?></td>
</tr>
                        <?php endforeach; ?>
                    <?php else: ?>
<tr>
<td class="px-6 py-4 text-center text-gray-500 dark:text-gray-400" colspan="5">
Bu dönemde müşteri verisi bulunmuyor.
                </td>
</tr>
                    <?php endif; ?>
</tbody>
</table>
</div>
        </div>
    </div>

</main>
        </div>

<script>
        // Daily Sales Chart
        const ctx = document.getElementById('dailySalesChart').getContext('2d');
        const dailySalesData = <?= json_encode($dailySales ?? []) ?>;
        
        const labels = dailySalesData.map(item => {
            const date = new Date(item.sale_date);
            return date.toLocaleDateString('tr-TR', { day: '2-digit', month: '2-digit' });
        });
        
        const revenueData = dailySalesData.map(item => parseFloat(item.daily_revenue) || 0);
        const orderData = dailySalesData.map(item => parseInt(item.order_count) || 0);
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Günlük Gelir (₺)',
                        data: revenueData,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Sipariş Sayısı',
                        data: orderData,
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        ticks: {
                            callback: function(value) {
                                return '₺' + value.toLocaleString();
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                }
            }
        });
</script>
</body>
</html>
