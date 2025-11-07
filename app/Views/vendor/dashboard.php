<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Vendor Dashboard' ?> - PetShop Marketplace</title>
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
            50% { box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3); }
            100% { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        }
    </style>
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
<a class="flex items-center gap-3 rounded bg-green-800/50 px-3 py-2 text-sm font-medium" href="/vendor">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,115.55V208a16,16,0,0,1-16,16H168a16,16,0,0,1-16-16V168a8,8,0,0,0-8-8H112a8,8,0,0,0-8,8v40a16,16,0,0,1-16,16H48a16,16,0,0,1-16-16V115.55a16,16,0,0,1,5.17-11.78l80-75.48.11-.11a16,16,0,0,1,21.53,0,1.14,1.14,0,0,0,.11.11l80,75.48A16,16,0,0,1,224,115.55Z"></path>
</svg>
<span>Dashboard</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/analytics">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm48-88a48,48,0,1,1-48-48A48,48,0,0,1,176,128Z"></path>
</svg>
<span>Analitik</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/marketing">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,48H32A16,16,0,0,0,16,64V192a16,16,0,0,0,16,16H224a16,16,0,0,0,16-16V64A16,16,0,0,0,224,48ZM32,64H224V80H32ZM32,96H224v64H32Zm0,80H224v16H32Z"></path>
</svg>
<span>Pazarlama</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/social-media">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm48-88a48,48,0,1,1-48-48A48,48,0,0,1,176,128Z"></path>
</svg>
<span>Sosyal Medya</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/ai-automation">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm48-88a48,48,0,1,1-48-48A48,48,0,0,1,176,128Z"></path>
</svg>
<span>AI & Otomasyon</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/advanced-finance">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm48-88a48,48,0,1,1-48-48A48,48,0,0,1,176,128Z"></path>
</svg>
<span>Gelişmiş Finansal</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/logistics">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M208,80H176V64a16,16,0,0,0-16-16H96A16,16,0,0,0,80,64V80H48A16,16,0,0,0,32,96V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V96A16,16,0,0,0,208,80ZM96,64h64V80H96ZM208,208H48V96H208V208Zm-24-64a8,8,0,0,1-8,8H80a8,8,0,0,1,0-16h96A8,8,0,0,1,184,144Zm0,32a8,8,0,0,1-8,8H80a8,8,0,0,1,0-16h96A8,8,0,0,1,184,176Z"></path>
</svg>
<span>Lojistik</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/visual-design">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,48H32A16,16,0,0,0,16,64V192a16,16,0,0,0,16,16H224a16,16,0,0,0,16-16V64A16,16,0,0,0,224,48ZM32,64H224V80H32ZM32,96H224v64H32Zm0,80H224v16H32Z"></path>
</svg>
<span>Görsel Tasarım</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/crm">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm48-88a48,48,0,1,1-48-48A48,48,0,0,1,176,128Z"></path>
</svg>
<span>CRM</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/performance">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm48-88a48,48,0,1,1-48-48A48,48,0,0,1,176,128Z"></path>
</svg>
<span>Performans</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/security">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M208,80H172V56a44,44,0,0,0-88,0V80H48A16,16,0,0,0,32,96V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V96A16,16,0,0,0,208,80ZM96,56a28,28,0,0,1,56,0V80H96ZM208,208H48V96H208V208Zm-68-56a12,12,0,1,1-12-12A12,12,0,0,1,140,152Z"></path>
</svg>
<span>Güvenlik</span>
</a>
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/multi-platform">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,128a8,8,0,0,1-8,8H128a8,8,0,0,1,0-16h88A8,8,0,0,1,224,128ZM128,72h88a8,8,0,0,0,0-16H128a8,8,0,0,0,0,16Zm88,112H128a8,8,0,0,0,0,16h88a8,8,0,0,0,0-16ZM82.34,42.34,56,68.69,45.66,58.34A8,8,0,0,0,34.34,69.66l16,16a8,8,0,0,0,11.32,0l32-32A8,8,0,0,0,82.34,42.34Zm0,64L56,132.69,45.66,122.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Zm0,64L56,196.69,45.66,186.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Z"></path>
</svg>
<span>Çoklu Platform</span>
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
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/reports">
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
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-green-800/50" href="/vendor/notifications">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,128a8,8,0,0,1-8,8H128a8,8,0,0,1,0-16h88A8,8,0,0,1,224,128ZM128,72h88a8,8,0,0,0,0-16H128a8,8,0,0,0,0,16Zm88,112H128a8,8,0,0,0,0,16h88a8,8,0,0,0,0-16ZM82.34,42.34,56,68.69,45.66,58.34A8,8,0,0,0,34.34,69.66l16,16a8,8,0,0,0,11.32,0l32-32A8,8,0,0,0,82.34,42.34Zm0,64L56,132.69,45.66,122.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Zm0,64L56,196.69,45.66,186.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32,0l32-32a8,8,0,0,0-11.32-11.32Z"></path>
</svg>
<span>Bildirimler</span>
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
<a class="flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-bold text-white bg-red-600 hover:bg-red-700 transition-colors duration-200 shadow-md hover:shadow-lg" href="/auth/logout">
<svg fill="currentColor" height="18" viewBox="0 0 256 256" width="18" xmlns="http://www.w3.org/2000/svg">
<path d="M112,216a8,8,0,0,1-8-8V48a8,8,0,0,1,16,0V208A8,8,0,0,1,112,216Zm94.24-88.24-40-40A8,8,0,0,0,152,88H64a8,8,0,0,0,0,16h80l34.24,34.24a8,8,0,0,0,11.32-11.32Z"></path>
</svg>
<span>ÇIKIŞ YAP</span>
</a>
    </div>
</aside>
<main class="ml-64 flex-1 p-8">

<!-- Flash Messages -->
<?php if (isset($_SESSION['flash'])): ?>
    <?php foreach ($_SESSION['flash'] as $type => $message): ?>
        <div class="mb-4 rounded-lg p-4 <?= $type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endforeach; ?>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<!-- Welcome Section -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Hoşgeldin, <?= htmlspecialchars($vendor['name'] ?? 'Vendor') ?>!</h1>
    <p class="text-gray-600">Vendor dashboard'unuza hoşgeldiniz. İşte bugünkü özetiniz:</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Sales -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Satış</p>
                <p class="text-2xl font-bold text-gray-900">₺<?= number_format($stats['total_sales'] ?? 0, 2) ?></p>
                <p class="text-xs text-green-600">Bu ay</p>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Sipariş</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['total_orders'] ?? 0) ?></p>
                <p class="text-xs text-blue-600">Bu ay</p>
            </div>
        </div>
    </div>

    <!-- Total Products -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Toplam Ürün</p>
                <p class="text-2xl font-bold text-gray-900"><?= number_format($stats['total_products'] ?? 0) ?></p>
                <p class="text-xs text-purple-600">Aktif</p>
            </div>
        </div>
    </div>

    <!-- Commission Earned -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Komisyon</p>
                <p class="text-2xl font-bold text-gray-900">₺<?= number_format($stats['commission_earned'] ?? 0, 2) ?></p>
                <p class="text-xs text-yellow-600">Bu ay</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Sales Chart -->
    <div class="bg-white rounded-lg shadow p-4">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Satış Trendi</h3>
        <div class="relative h-48">
            <canvas id="salesChart" width="400" height="150"></canvas>
        </div>
    </div>

    <!-- Orders Chart -->
    <div class="bg-white rounded-lg shadow p-4">
        <h3 class="text-base font-semibold text-gray-900 mb-3">Sipariş Trendi</h3>
        <div class="relative h-48">
            <canvas id="ordersChart" width="400" height="150"></canvas>
        </div>
    </div>
</div>

<!-- Recent Orders and Low Stock -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Son Siparişler</h3>
        </div>
        <div class="p-6">
            <?php if (!empty($recentOrders)): ?>
                <div class="space-y-4">
                    <?php foreach ($recentOrders as $order): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Sipariş #<?= $order['id'] ?></p>
                                <p class="text-sm text-gray-600"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-900">₺<?= number_format($order['total'], 2) ?></p>
                                <span class="px-2 py-1 text-xs rounded-full <?= $order['status'] === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-8">Henüz sipariş bulunmuyor.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Low Stock Products -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Düşük Stoklu Ürünler</h3>
        </div>
        <div class="p-6">
            <?php if (!empty($lowStockProducts)): ?>
                <div class="space-y-4">
                    <?php foreach ($lowStockProducts as $product): ?>
                        <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900"><?= htmlspecialchars($product['title']) ?></p>
                                <p class="text-sm text-gray-600">SKU: <?= htmlspecialchars($product['sku']) ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-red-600"><?= $product['stock'] ?> adet</p>
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                    Düşük Stok
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-500 text-center py-8">Tüm ürünleriniz yeterli stokta.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</main>
</div>

<script>
// Sales Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode($chartData['labels'] ?? ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran']) ?>,
        datasets: [{
            label: 'Satış (₺)',
            data: <?= json_encode($chartData['sales'] ?? [12000, 15000, 18000, 16000, 20000, 22000]) ?>,
            borderColor: 'rgb(16, 185, 129)',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            tension: 0.4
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
            x: {
                ticks: {
                    maxTicksLimit: 6
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    maxTicksLimit: 5,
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
        labels: <?= json_encode($chartData['labels'] ?? ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran']) ?>,
        datasets: [{
            label: 'Sipariş Sayısı',
            data: <?= json_encode($chartData['orders'] ?? [45, 52, 48, 61, 55, 67]) ?>,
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
            x: {
                ticks: {
                    maxTicksLimit: 6
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    maxTicksLimit: 5
                }
            }
        }
    }
});
</script>
</body>
</html>