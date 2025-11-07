<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Dashboard' ?> - PetShop Marketplace</title>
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
                primary: "#DC2626", // Red
                "background-light": "#F9FAFB", // Lighter Gray
                "background-dark": "#1F2937", // Darker Gray
                "card-light": "#FFFFFF", // White
                "card-dark": "#374151", // Gray
                "text-light": "#111827", // Dark Gray
                "text-dark": "#F9FAFB", // Light Gray
                "accent-light": "#F87171", // Light Red
                "accent-dark": "#B91C1C" // Dark Red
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
    <style>
        .live-indicator {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        .stat-card.updating {
            animation: glow 1s ease-in-out;
        }
        @keyframes glow {
            0% { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
            50% { box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.3); }
            100% { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        }
        .notification-item {
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display">
<div class="flex min-h-screen">
<aside class="fixed flex h-full w-64 flex-col bg-red-700 text-white">
<div class="border-b border-white/20 p-6 text-center">
<div class="flex items-center justify-center gap-3">
<svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path d="M36.7273 44C33.9891 44 31.6043 39.8386 30.3636 33.69C29.123 39.8386 26.7382 44 24 44C21.2618 44 18.877 39.8386 17.6364 33.69C16.3957 39.8386 14.0109 44 11.2727 44C7.25611 44 4 35.0457 4 24C4 12.9543 7.25611 4 11.2727 4C14.0109 4 16.3957 8.16144 17.6364 14.31C18.877 8.16144 21.2618 4 24 4C26.7382 4 29.123 8.16144 30.3636 14.31C31.6043 8.16144 33.9891 4 36.7273 4C40.7439 4 44 12.9543 44 24C44 35.0457 40.7439 44 36.7273 44Z" fill="currentColor"></path>
</svg>
<h1 class="text-xl font-bold">PetPal Admin</h1>
                        </div>
<div class="mt-2 flex items-center justify-center gap-2">
<span class="badge bg-danger ms-2" id="notification-badge" style="display: none;">0</span>
<span class="badge bg-success ms-1 live-indicator" id="live-indicator" style="display: none;">
    <i class="fas fa-circle"></i>
</span>
                    </div>
                </div>
<nav class="flex-grow space-y-2 p-4">
<a class="flex items-center gap-3 rounded bg-red-800/50 px-3 py-2 text-sm font-medium" href="/admin">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,115.55V208a16,16,0,0,1-16,16H168a16,16,0,0,1-16-16V168a8,8,0,0,0-8-8H112a8,8,0,0,0-8,8v40a16,16,0,0,1-16,16H48a16,16,0,0,1-16-16V115.55a16,16,0,0,1,5.17-11.78l80-75.48.11-.11a16,16,0,0,1,21.53,0,1.14,1.14,0,0,0,.11.11l80,75.48A16,16,0,0,1,224,115.55Z"></path>
</svg>
<span>Dashboard</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/admin/users">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M117.25,157.92a60,60,0,1,0-66.5,0A95.83,95.83,0,0,0,3.53,195.63a8,8,0,1,0,13.4,8.74,80,80,0,0,1,134.14,0,8,8,0,0,0,13.4-8.74A95.83,95.83,0,0,0,117.25,157.92ZM40,108a44,44,0,1,1,44,44A44.05,44.05,0,0,1,40,108Zm210.14,98.7a8,8,0,0,1-11.07-2.33A79.83,79.83,0,0,0,172,168a8,8,0,0,1,0-16,44,44,0,1,0-16.34-84.87,8,8,0,1,1-5.94-14.85,60,60,0,0,1,55.53,105.64,95.83,95.83,0,0,1,47.22,37.71A8,8,0,0,1,250.14,206.7Z"></path>
</svg>
<span>Kullanıcılar</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/admin/products">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M223.68,66.15,135.68,18a15.88,15.88,0,0,0-15.36,0l-88,48.17a16,16,0,0,0-8.32,14v95.64a16,16,0,0,0,8.32,14l88,48.17a15.88,15.88,0,0,0,15.36,0l88-48.17a16,16,0,0,0,8.32-14V80.18A16,16,0,0,0,223.68,66.15ZM128,32l80.34,44-29.77,16.3-80.35-44ZM128,120,47.66,76l33.9-18.56,80.34,44ZM40,90l80,43.78v85.79L40,175.82Zm176,85.78h0l-80,43.79V133.82l32-17.51V152a8,8,0,0,0,16,0V107.55L216,90v85.77Z"></path>
</svg>
<span>Ürünler</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/admin/orders">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M72,104a8,8,0,0,1,8-8h96a8,8,0,0,1,0,16H80A8,8,0,0,1,72,104Zm8,40h96a8,8,0,0,0,0-16H80a8,8,0,0,0,0,16ZM232,56V208a8,8,0,0,1-11.58,7.15L192,200.94l-28.42,14.21a8,8,0,0,1-7.16,0L128,200.94,99.58,215.15a8,8,0,0,1-7.16,0L64,200.94,35.58,215.15A8,8,0,0,1,24,208V56A16,16,0,0,1,40,40H216A16,16,0,0,1,232,56Zm-16,0H40V195.06l20.42-10.22a8,8,0,0,1,7.16,0L96,199.06l28.42-14.22a8,8,0,0,1,7.16,0L160,199.06l28.42-14.22a8,8,0,0,1,7.16,0L216,195.06Z"></path>
</svg>
<span>Siparişler</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/admin/vendors">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M232,96a7.89,7.89,0,0,0-.3-2.2L217.35,43.6A16.07,16.07,0,0,0,202,32H54A16.07,16.07,0,0,0,38.65,43.6L24.31,93.8A7.89,7.89,0,0,0,24,96v16a40,40,0,0,0,16,32v64a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V144a40,40,0,0,0,16-32ZM54,48H202l11.42,40H42.61Zm50,56h48v8a24,24,0,0,1-48,0Zm-16,0v8a24,24,0,0,1-48,0v-8ZM200,208H56V151.2a40.57,40.57,0,0,0,8,.8,40,40,0,0,0,32-16,40,40,0,0,0,64,0,40,40,0,0,0,32,16,40.57,40.57,0,0,0,8-.8Zm-8-72a24,24,0,0,1-24-24v-8h48v8A24,24,0,0,1,192,136Z"></path>
</svg>
<span>Satıcılar</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/admin/vets">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M230.92,212c-15.23-26.33-38.7-45.21-66.09-54.16a72,72,0,1,0-73.66,0C63.78,166.78,40.31,185.66,25.08,212a8,8,0,1,0,13.85,8c18.84-32.56,52.14-52,89.07-52s70.23,19.44,89.07,52a8,8,0,1,0,13.85-8ZM72,96a56,56,0,1,1,56,56A56.06,56.06,0,0,1,72,96Z"></path>
</svg>
<span>Veterinerler</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/admin/audit-logs">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,128a8,8,0,0,1-8,8H128a8,8,0,0,1,0-16h88A8,8,0,0,1,224,128ZM128,72h88a8,8,0,0,0,0-16H128a8,8,0,0,0,0,16Zm88,112H128a8,8,0,0,0,0,16h88a8,8,0,0,0,0-16ZM82.34,42.34,56,68.69,45.66,58.34A8,8,0,0,0,34.34,69.66l16,16a8,8,0,0,0,11.32,0l32-32A8,8,0,0,0,82.34,42.34Zm0,64L56,132.69,45.66,122.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Zm0,64L56,196.69,45.66,186.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Z"></path>
</svg>
<span>Audit Logları</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/">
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
<div class="font-medium"><?= htmlspecialchars(\Core\Auth::user()->name ?? 'Admin') ?></div>
<div class="text-xs text-white/70"><?= htmlspecialchars(\Core\Auth::user()->email ?? 'admin@petshop.com') ?></div>
            </div>
        </div>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50 text-white/80 hover:text-white" href="/auth/logout">
<svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20" xmlns="http://www.w3.org/2000/svg">
<path d="M112,216a8,8,0,0,1-8-8V48a8,8,0,0,1,16,0V208A8,8,0,0,1,112,216Zm94.24-88.24-40-40A8,8,0,0,0,152,88H64a8,8,0,0,0,0,16h80l34.24,34.24a8,8,0,0,0,11.32-11.32Z"></path>
</svg>
<span>Çıkış Yap</span>
</a>
    </div>
</aside>
<main class="ml-64 flex-1 p-8">
<!-- Live Notifications Container -->
<div id="live-notifications" class="mb-3"></div>

<!-- Flash Messages -->
<?php if (isset($_SESSION['flash'])): ?>
    <?php foreach ($_SESSION['flash'] as $type => $message): ?>
        <div class="mb-4 rounded-lg p-4 <?= $type === 'error' ? 'bg-red-100 text-red-700 border border-red-200' : ($type === 'success' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-blue-100 text-blue-700 border border-blue-200') ?>">
            <?= htmlspecialchars($message) ?>
                    </div>
    <?php endforeach; ?>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<!-- Statistics Cards -->
<div class="mb-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toplam Kullanıcı</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= $stats['total_users'] ?? 0 ?></p>
<?php $delta = $weeklyDelta['users'] ?? 0; $badgeClass = ($delta>=0? 'text-green-500' : 'text-red-500'); ?>
<p class="text-sm font-medium <?= $badgeClass ?>"><?= ($delta>=0? '+' : '') . $delta ?>%</p>
<div class="mt-2 h-8">
<canvas id="spark-users" width="100" height="32"></canvas>
                    </div>
                </div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toplam Ürün</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= $stats['total_products'] ?? 0 ?></p>
<?php $delta = $weeklyDelta['products'] ?? 0; $badgeClass = ($delta>=0? 'text-green-500' : 'text-red-500'); ?>
<p class="text-sm font-medium <?= $badgeClass ?>"><?= ($delta>=0? '+' : '') . $delta ?>%</p>
<div class="mt-2 h-8">
<canvas id="spark-products" width="100" height="32"></canvas>
                        </div>
                    </div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toplam Sipariş</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= $stats['total_orders'] ?? 0 ?></p>
<?php $delta = $weeklyDelta['orders'] ?? 0; $badgeClass = ($delta>=0? 'text-green-500' : 'text-red-500'); ?>
<p class="text-sm font-medium <?= $badgeClass ?>"><?= ($delta>=0? '+' : '') . $delta ?>%</p>
<div class="mt-2 h-8">
<canvas id="spark-orders" width="100" height="32"></canvas>
                    </div>
                </div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toplam Satıcı</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= $stats['total_vendors'] ?? 0 ?></p>
<p class="text-sm font-medium text-green-500">+3%</p>
</div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Toplam Veteriner</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= $stats['total_vets'] ?? 0 ?></p>
<p class="text-sm font-medium text-green-500">+7%</p>
</div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Kayıp Hayvan</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= $stats['total_lost_posts'] ?? 0 ?></p>
<p class="text-sm font-medium text-green-500">+2%</p>
</div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Üretim İlanı</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= $stats['total_breeding_posts'] ?? 0 ?></p>
<p class="text-sm font-medium text-green-500">+4%</p>
                    </div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<p class="text-sm font-medium text-gray-500 dark:text-gray-400">Son 7 Gün Sipariş</p>
<p class="text-3xl font-bold text-text-light dark:text-text-dark"><?= count($stats['recent_orders'] ?? []) ?></p>
<p class="text-sm font-medium text-green-500">+6%</p>
                </div>
            </div>

<!-- Bekleyen Onaylar Widget -->
<div class="mb-8">
<div class="grid grid-cols-1 gap-6 md:grid-cols-3">
<div class="flex items-center gap-4 rounded-lg bg-card-light p-4 shadow-md dark:bg-card-dark dark:shadow-lg">
<div class="h-24 w-24 flex-shrink-0 rounded-lg bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBYpUn5ROTzOZVTNq_Y2IoncBZ4Z4RJm-JmbCwIj4x3GyXZ9Nn5Fa8bOliqvW4dp3PV7YrhE9gGBJSWQ9lYVr93koXt3HAvvgox78ZDQQ3mexbSbuVt5P-jh4LvjBb4Q99VTno2VTJ_KZcngqu6nztMwYIQCMkLR8f8mw8h_JYPptMJd2VDzIFpTADWLMwXUAyOX3OEp-e6AAdOCGVolDuK63mPy76hYD3hdjdN2Xy6Pf8Q0FpSQPdH8GQ1WMoe9XruKOfnM27e8Mc");'></div>
<div class="flex-grow">
                            <p class="font-bold text-text-light dark:text-text-dark">Vendor Başvuruları</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?= count($pendingApprovals['vendors'] ?? []) ?> bekleyen</p>
                            <a href="/admin/vendors" class="mt-2 inline-block rounded bg-primary px-3 py-1 text-xs font-medium text-white hover:bg-accent-dark">Görüntüle</a>
                        </div>
                    </div>
<div class="flex items-center gap-4 rounded-lg bg-card-light p-4 shadow-md dark:bg-card-dark dark:shadow-lg">
<div class="h-24 w-24 flex-shrink-0 rounded-lg bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDl2TxOC1TcqZfK3LwYvp1nnqyYJCY-tuz6qznfAmLAvpLBWMNyXThExvzIF3SyIrpdYzuG0PJCbElRFtttRXq29KHeoTSprmqh1qgh9ZtLfBA0Uiqxo5kBpvxzN4KPIs_9oPVR8Q9pQ4Or8jydVI33QI-OFjD1uH3iMUKfY-Y0kbMNqjkVRo4eT1rGWyg51zOKFzrA9QcOYwWD-mjh6udfl_xqlgq1Dhrj2HRNY1z_ugkRsJZ6DGYbvB6c_HNHEflKxkFv8ykc6bk");'></div>
<div class="flex-grow">
                            <p class="font-bold text-text-light dark:text-text-dark">Vet Başvuruları</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?= count($pendingApprovals['vets'] ?? []) ?> bekleyen</p>
                            <a href="/admin/vets" class="mt-2 inline-block rounded bg-primary px-3 py-1 text-xs font-medium text-white hover:bg-accent-dark">Görüntüle</a>
                    </div>
                </div>
<div class="flex items-center gap-4 rounded-lg bg-card-light p-4 shadow-md dark:bg-card-dark dark:shadow-lg">
<div class="h-24 w-24 flex-shrink-0 rounded-lg bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC6nGrjBJa5-sgXB3rhhT5cSiJ7D9cVvsD7FdHLZ12noGSJ0j4Rdx_JVrPvnSlQ0m9Wz2Q88M_IDUQ6AHU5GqFq_UEYuI2CCKGdSr3ITjhKQxrG5mwu4IPUOEet1g4V7p7BHwab8Ub2n4Qgo2ZJT6A7oFTsuHgSz1hJaZ0M8yWKRD6rRf34aH9EL8uhR1DYtF2Ir6TboFVUe66fiVuevH68XBJ_rAkeTQKKCRyucblnnDpJfbaEloypF5CpcquBHJErJKAs7AT2T9M");'></div>
<div class="flex-grow">
                            <p class="font-bold text-text-light dark:text-text-dark">Review Onayları</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400"><?= count($pendingApprovals['reviews'] ?? []) ?> bekleyen</p>
                            <a href="/admin/reviews" class="mt-2 inline-block rounded bg-primary px-3 py-1 text-xs font-medium text-white hover:bg-accent-dark">Görüntüle</a>
</div>
                    </div>
                </div>
            </div>

<!-- Sipariş Yönetimi -->
<div class="mb-8">
<div class="overflow-x-auto rounded-lg bg-card-light shadow-md dark:bg-card-dark dark:shadow-lg">
<table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
<thead class="bg-gray-100 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
<tr>
<th class="px-6 py-3" scope="col">Sipariş ID</th>
<th class="px-6 py-3" scope="col">Kullanıcı ID</th>
<th class="px-6 py-3" scope="col">Tutar</th>
<th class="px-6 py-3" scope="col">Durum</th>
<th class="px-6 py-3" scope="col">Tarih</th>
<th class="px-6 py-3" scope="col">İşlemler</th>
</tr>
</thead>
<tbody>
<?php if (!empty($ordersList)): ?>
    <?php foreach ($ordersList as $order): ?>
        <tr class="border-b bg-white dark:border-gray-700 dark:bg-card-dark">
            <td class="px-6 py-4 font-medium text-text-light dark:text-text-dark">#<?= htmlspecialchars($order['id'] ?? 'N/A') ?></td>
            <td class="px-6 py-4"><?= htmlspecialchars($order['user_id'] ?? 'N/A') ?></td>
            <td class="px-6 py-4"><?= htmlspecialchars($order['total_amount'] ?? $order['total'] ?? 'N/A') ?> ₺</td>
            <td class="px-6 py-4">
                <span class="rounded-full px-2 py-1 text-xs font-medium <?= ($order['status'] ?? '') === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : (($order['status'] ?? '') === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300') ?>">
                    <?= htmlspecialchars($order['status'] ?? 'N/A') ?>
                </span>
            </td>
            <td class="px-6 py-4"><?= date('d.m.Y H:i', strtotime($order['created_at'] ?? '')) ?></td>
            <td class="px-6 py-4">
                <a href="/admin/orders/<?= $order['id'] ?>" class="rounded bg-primary px-3 py-1 text-xs font-medium text-white hover:bg-accent-dark">
                    Detay
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr class="bg-white dark:bg-card-dark">
        <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
            Sipariş bulunamadı
        </td>
    </tr>
<?php endif; ?>
</tbody>
</table>
            </div>
        </div>

        <!-- Charts and Activities -->
<div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg lg:col-span-2">
<h3 class="mb-4 text-lg font-bold text-text-light dark:text-text-dark">Son 30 Gün Aktivite Grafiği</h3>
<div class="h-64">
<canvas id="activityChart" height="100"></canvas>
                    </div>
                </div>
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<h3 class="mb-4 text-lg font-bold text-text-light dark:text-text-dark">Son Aktiviteler</h3>
<ul class="space-y-4">
                    <?php if (!empty($recentActivities)): ?>
                        <?php foreach ($recentActivities as $activity): ?>
        <li class="border-l-4 border-primary pl-4">
            <p class="font-medium text-text-light dark:text-text-dark"><?= htmlspecialchars($activity['message']) ?></p>
            <p class="text-sm text-gray-500 dark:text-gray-400"><?= date('d.m.Y H:i', strtotime($activity['time'])) ?></p>
        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
    <li class="text-center text-gray-500 dark:text-gray-400 py-4">
        Henüz aktivite bulunmuyor
    </li>
                    <?php endif; ?>
</ul>
                </div>
            </div>
</main>
        </div>

<script>
        // Activity Chart
        const ctx = document.getElementById('activityChart').getContext('2d');
        const chartData = <?= json_encode($chartData ?? []) ?>;
        const sparklines = <?= json_encode($sparklines ?? []) ?>;
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels || [],
                datasets: [
                    {
                        label: 'Kullanıcılar',
                        data: chartData.users || [],
                        borderColor: '#DC2626',
                        backgroundColor: 'rgba(220, 38, 38, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: 'Siparişler',
                        data: chartData.orders || [],
                        borderColor: '#B91C1C',
                        backgroundColor: 'rgba(185, 28, 28, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: 'Ürünler',
                        data: chartData.products || [],
                        borderColor: '#F87171',
                        backgroundColor: 'rgba(248, 113, 113, 0.1)',
                        tension: 0.4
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
                        beginAtZero: true
                    }
                }
            }
        });

        function renderSparkline(canvasId, data, color) {
            const el = document.getElementById(canvasId);
            if (!el || !Array.isArray(data)) return;
            new Chart(el.getContext('2d'), {
                type: 'line',
                data: {
                    labels: data.map((_, i) => i + 1),
                    datasets: [{
                        data: data,
                        borderColor: color,
                        backgroundColor: 'rgba(0,0,0,0)',
                        tension: 0.4,
                        pointRadius: 0,
                        borderWidth: 1.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false }, 
                        tooltip: { enabled: false } 
                    },
                    scales: { 
                        x: { display: false }, 
                        y: { display: false } 
                    },
                    elements: {
                        point: {
                            radius: 0
                        }
                    }
                }
            });
        }

        renderSparkline('spark-users', sparklines.users || [], '#DC2626');
        renderSparkline('spark-orders', sparklines.orders || [], '#B91C1C');
        renderSparkline('spark-products', sparklines.products || [], '#F87171');

        // Live Updates System
        let liveUpdateInterval;
        let chartInstance;
        let sparklineInstances = {};

        // Initialize live updates
        function initLiveUpdates() {
            // Update every 30 seconds
            liveUpdateInterval = setInterval(updateLiveData, 30000);
            
            // Initial update
            updateLiveData();
            
            // Update notifications every 10 seconds
            setInterval(updateNotifications, 10000);
        }

        // Update live data
        async function updateLiveData() {
            try {
                const response = await fetch('/admin/live/metrics');
                if (!response.ok) throw new Error('Failed to fetch live data');
                
                const data = await response.json();
                if (data.success) {
                    updateMetrics(data.metrics);
                    updateRecentActivities(data.recent_activities);
                    updateChart(data.chart_data);
                }
            } catch (error) {
                console.error('Live update error:', error);
            }
        }

        // Update metrics cards
        function updateMetrics(metrics) {
            // Add updating animation to stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.classList.add('updating');
                setTimeout(() => card.classList.remove('updating'), 1000);
            });
            
            // Update total numbers with animation
            animateNumberUpdate('total-users', metrics.total_users);
            animateNumberUpdate('total-products', metrics.total_products);
            animateNumberUpdate('total-orders', metrics.total_orders);
            animateNumberUpdate('total-vendors', metrics.total_vendors);
            animateNumberUpdate('total-vets', metrics.total_vets);
            animateNumberUpdate('total-lost-posts', metrics.total_lost_posts);
            animateNumberUpdate('total-breeding-posts', metrics.total_breeding_posts);
            
            // Add update indicator
            showUpdateIndicator();
        }

        // Animate number updates
        function animateNumberUpdate(elementId, newValue) {
            const element = document.getElementById(elementId);
            if (!element) return;
            
            const currentValue = parseInt(element.textContent) || 0;
            const difference = newValue - currentValue;
            
            if (difference === 0) return;
            
            // Add visual feedback for increases/decreases
            element.style.color = difference > 0 ? '#10b981' : '#ef4444';
            setTimeout(() => {
                element.style.color = '';
            }, 2000);
            
            element.textContent = newValue;
        }

        // Update recent activities
        function updateRecentActivities(activities) {
            const container = document.querySelector('.space-y-4');
            if (!container) return;
            
            container.innerHTML = '';
            
            if (activities.length === 0) {
                container.innerHTML = '<li class="text-center text-gray-500 dark:text-gray-400 py-4">Son 1 saatte aktivite yok</li>';
                return;
            }
            
            activities.forEach(activity => {
                const activityElement = document.createElement('li');
                activityElement.className = 'border-l-4 border-primary pl-4';
                activityElement.innerHTML = `
                    <p class="font-medium text-text-light dark:text-text-dark">${activity.title}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">${formatTimeAgo(activity.created_at)}</p>
                `;
                container.appendChild(activityElement);
            });
        }

        // Update chart
        function updateChart(chartData) {
            if (!chartInstance) return;
            
            chartInstance.data.labels = chartData.labels;
            chartInstance.data.datasets = chartData.datasets;
            chartInstance.update('none'); // Update without animation for live data
        }

        // Update notifications
        async function updateNotifications() {
            try {
                const response = await fetch('/admin/live/notifications');
                if (!response.ok) throw new Error('Failed to fetch notifications');
                
                const data = await response.json();
                if (data.success) {
                    updateNotificationBadge(data.count);
                    showNotifications(data.notifications);
                }
            } catch (error) {
                console.error('Notification update error:', error);
            }
        }

        // Update notification badge
        function updateNotificationBadge(count) {
            const badge = document.getElementById('notification-badge');
            if (badge) {
                if (count > 0) {
                    badge.textContent = count;
                    badge.style.display = 'inline';
                } else {
                    badge.style.display = 'none';
                }
            }
        }

        // Show notifications
        function showNotifications(notifications) {
            const container = document.getElementById('live-notifications');
            if (!container) return;
            
            // Only update if there are new notifications
            const currentCount = container.children.length;
            if (currentCount === notifications.length) return;
            
            container.innerHTML = '';
            
            notifications.forEach((notification, index) => {
                const notificationElement = document.createElement('div');
                notificationElement.className = `mb-2 rounded-lg p-4 notification-item ${notification.type === 'error' ? 'bg-red-100 text-red-700 border border-red-200' : (notification.type === 'success' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-blue-100 text-blue-700 border border-blue-200')}`;
                notificationElement.style.animationDelay = `${index * 0.1}s`;
                notificationElement.innerHTML = `
                    <strong>${notification.title}</strong><br>
                    <small>${notification.message}</small>
                `;
                container.appendChild(notificationElement);
            });
        }

        // Show update indicator
        function showUpdateIndicator() {
            const indicator = document.getElementById('live-indicator');
            if (indicator) {
                indicator.style.display = 'inline';
                setTimeout(() => {
                    indicator.style.display = 'none';
                }, 2000);
            }
        }

        // Format time ago
        function formatTimeAgo(dateString) {
            const now = new Date();
            const date = new Date(dateString);
            const diffInSeconds = Math.floor((now - date) / 1000);
            
            if (diffInSeconds < 60) return 'Az önce';
            if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} dakika önce`;
            if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} saat önce`;
            return `${Math.floor(diffInSeconds / 86400)} gün önce`;
        }

        // Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
            initLiveUpdates();
            
            // Store chart instance for live updates
            chartInstance = Chart.getChart('activityChart');
        });

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            if (liveUpdateInterval) {
                clearInterval(liveUpdateInterval);
            }
});
</script>
</body>
</html>