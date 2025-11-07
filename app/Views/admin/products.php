<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Ürün Yönetimi' ?> - Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              primary: "#ec1313",
              "background-light": "#f8f6f6",
              "background-dark": "#221010",
            },
            fontFamily: {
              display: ["Public Sans"],
            },
            borderRadius: {
              DEFAULT: "0.25rem",
              lg: "0.5rem",
              xl: "0.75rem",
              full: "9999px",
            },
          },
        },
      };
    </script>
    <style>
      .material-symbols-outlined {
        font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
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
</div>
<nav class="flex-grow space-y-2 p-4">
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/admin">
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
<a class="flex items-center gap-3 rounded bg-red-800/50 px-3 py-2 text-sm font-medium" href="/admin/products">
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
<div class="flex flex-col gap-8">
<div class="flex flex-wrap items-center justify-between gap-4">
<a href="/admin" class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg bg-white dark:bg-stone-800 border border-stone-200 dark:border-stone-700 hover:bg-stone-50 dark:hover:bg-stone-700">
<span class="material-symbols-outlined text-base">arrow_back</span>
<span>Back to Dashboard</span>
</a>
</div>

<?php if (isset($_SESSION['flash'])): ?>
    <?php foreach ($_SESSION['flash'] as $type => $message): ?>
        <div class="mb-4 rounded-lg p-4 <?= $type === 'error' ? 'bg-red-100 text-red-700 border border-red-200' : ($type === 'success' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-blue-100 text-blue-700 border border-blue-200') ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endforeach; ?>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<!-- Bulk Actions Bar -->
<div class="bg-primary/10 dark:bg-primary/20 p-4 rounded-lg flex items-center justify-between gap-4 hidden" id="bulkActionsBar">
<span class="text-sm font-medium text-primary">
<span class="material-symbols-outlined text-base mr-1">check_circle</span>
<span id="selectedCount">0</span> öğe seçildi
</span>
<div class="flex items-center gap-2">
<button type="button" class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium rounded-md bg-white dark:bg-stone-800 hover:bg-stone-50 dark:hover:bg-stone-700 border border-stone-200 dark:border-stone-700" onclick="bulkAction('activate')">
<span class="material-symbols-outlined text-base">check_circle</span>
<span>Aktifleştir</span>
</button>
<button type="button" class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium rounded-md bg-white dark:bg-stone-800 hover:bg-stone-50 dark:hover:bg-stone-700 border border-stone-200 dark:border-stone-700" onclick="bulkAction('deactivate')">
<span class="material-symbols-outlined text-base">cancel</span>
<span>Pasifleştir</span>
</button>
<button type="button" class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium rounded-md bg-white dark:bg-stone-800 hover:bg-stone-50 dark:hover:bg-stone-700 border border-stone-200 dark:border-stone-700" onclick="bulkAction('feature')">
<span class="material-symbols-outlined text-base">star</span>
<span>Öne Çıkar</span>
</button>
<button type="button" class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium rounded-md bg-white dark:bg-stone-800 hover:bg-stone-50 dark:hover:bg-stone-700 border border-stone-200 dark:border-stone-700" onclick="bulkAction('unfeature')">
<span class="material-symbols-outlined text-base">star_border</span>
<span>Öne Çıkarmayı Kaldır</span>
</button>
<button type="button" class="flex items-center gap-2 px-3 py-1.5 text-sm font-medium rounded-md text-white bg-primary hover:bg-primary/90" onclick="bulkAction('delete')">
<span class="material-symbols-outlined text-base">delete</span>
<span>Sil</span>
</button>
</div>
<button type="button" class="text-stone-400 hover:text-stone-600 dark:hover:text-stone-300" onclick="clearSelection()">
<span class="material-symbols-outlined text-base">close</span>
</button>
</div>

<div class="bg-white dark:bg-stone-800 rounded-lg shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="min-w-full divide-y divide-stone-200 dark:divide-stone-700">
<thead class="bg-stone-50 dark:bg-stone-700">
<tr>
<th class="px-6 py-3 text-left text-xs font-medium text-stone-500 dark:text-stone-300 uppercase tracking-wider">
<input type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary" onchange="toggleSelectAll(this)">
</th>
<th class="px-6 py-3 text-left text-xs font-medium text-stone-500 dark:text-stone-300 uppercase tracking-wider">ID</th>
<th class="px-6 py-3 text-left text-xs font-medium text-stone-500 dark:text-stone-300 uppercase tracking-wider">Ürün</th>
<th class="px-6 py-3 text-left text-xs font-medium text-stone-500 dark:text-stone-300 uppercase tracking-wider">Fiyat</th>
<th class="px-6 py-3 text-left text-xs font-medium text-stone-500 dark:text-stone-300 uppercase tracking-wider">Stok</th>
<th class="px-6 py-3 text-left text-xs font-medium text-stone-500 dark:text-stone-300 uppercase tracking-wider">Durum</th>
<th class="px-6 py-3 text-left text-xs font-medium text-stone-500 dark:text-stone-300 uppercase tracking-wider">Öne Çıkan</th>
<th class="px-6 py-3 text-left text-xs font-medium text-stone-500 dark:text-stone-300 uppercase tracking-wider">Tarih</th>
<th class="px-6 py-3 text-left text-xs font-medium text-stone-500 dark:text-stone-300 uppercase tracking-wider">İşlemler</th>
</tr>
</thead>
<tbody class="bg-white dark:bg-stone-800 divide-y divide-stone-200 dark:divide-stone-700">
<?php if (!empty($products)): ?>
    <?php foreach ($products as $product): ?>
        <?php
            $id = is_array($product) ? ($product['id'] ?? '') : ($product->id ?? '');
            $name = is_array($product) ? ($product['name'] ?? '') : ($product->name ?? '');
            $price = is_array($product) ? ($product['price'] ?? '') : ($product->price ?? '');
            $stock = is_array($product) ? ($product['stock'] ?? '') : ($product->stock ?? '');
            $status = is_array($product) ? ($product['status'] ?? 'active') : ($product->status ?? 'active');
            $featured = is_array($product) ? ($product['featured'] ?? 0) : ($product->featured ?? 0);
            $createdAt = is_array($product) ? ($product['created_at'] ?? '') : ($product->created_at ?? '');
        ?>
        <tr class="hover:bg-stone-50 dark:hover:bg-stone-700">
        <td class="px-6 py-4 whitespace-nowrap">
        <input type="checkbox" class="product-checkbox rounded border-stone-300 text-primary focus:ring-primary" value="<?= htmlspecialchars((string)$id) ?>" onchange="updateSelection()">
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-stone-900 dark:text-stone-100"><?= htmlspecialchars((string)$id) ?></td>
        <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center">
        <div class="h-10 w-10 flex-shrink-0">
        <img class="h-10 w-10 rounded-lg object-cover" src="<?= is_array($product) ? ($product['image_url'] ?? '/public/uploads/products/default.jpg') : ($product->image_url ?? '/public/uploads/products/default.jpg') ?>" alt="<?= htmlspecialchars((string)$name) ?>">
        </div>
        <div class="ml-4">
        <div class="text-sm font-medium text-stone-900 dark:text-stone-100"><?= htmlspecialchars((string)$name) ?></div>
        </div>
        </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-500 dark:text-stone-400">₺<?= number_format((float)$price, 2) ?></td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-500 dark:text-stone-400"><?= htmlspecialchars((string)$stock) ?></td>
        <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $status === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' ?>">
            <?= $status === 'active' ? 'Aktif' : 'Pasif' ?>
        </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $featured ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300' ?>">
            <?= $featured ? 'Evet' : 'Hayır' ?>
        </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-500 dark:text-stone-400"><?= $createdAt ? date('d.m.Y', strtotime($createdAt)) : '-' ?></td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
        <div class="flex items-center gap-2">
        <button class="text-primary hover:text-primary/80" onclick="toggleProductStatus(<?= htmlspecialchars((string)$id) ?>, '<?= $status === 'active' ? 'inactive' : 'active' ?>')">
        <span class="material-symbols-outlined text-base"><?= $status === 'active' ? 'block' : 'check_circle' ?></span>
        </button>
        <button class="text-yellow-600 hover:text-yellow-800" onclick="toggleProductFeatured(<?= htmlspecialchars((string)$id) ?>, <?= $featured ? 0 : 1 ?>)">
        <span class="material-symbols-outlined text-base"><?= $featured ? 'star_border' : 'star' ?></span>
        </button>
        <button class="text-stone-400 hover:text-stone-600 dark:hover:text-stone-300" onclick="editProduct(<?= htmlspecialchars((string)$id) ?>)">
        <span class="material-symbols-outlined text-base">edit</span>
        </button>
        <button class="text-red-600 hover:text-red-800" onclick="deleteProduct(<?= htmlspecialchars((string)$id) ?>)">
        <span class="material-symbols-outlined text-base">delete</span>
        </button>
        </div>
        </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="9" class="text-center text-stone-500 dark:text-stone-400 py-8">
            <span class="material-symbols-outlined text-4xl mb-2">inventory_2</span>
            <div>Ürün bulunamadı</div>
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
function toggleSelectAll(checkbox) {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
    updateSelection();
}

function updateSelection() {
    const checkboxes = document.querySelectorAll('.product-checkbox:checked');
    const count = checkboxes.length;
    const bulkBar = document.getElementById('bulkActionsBar');
    const countSpan = document.getElementById('selectedCount');
    
    countSpan.textContent = count;
    
    if (count > 0) {
        bulkBar.classList.remove('hidden');
    } else {
        bulkBar.classList.add('hidden');
    }
}

function clearSelection() {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const selectAllCheckbox = document.querySelector('input[type="checkbox"]');
    
    checkboxes.forEach(cb => cb.checked = false);
    selectAllCheckbox.checked = false;
    updateSelection();
}

function bulkAction(action) {
    const checkboxes = document.querySelectorAll('.product-checkbox:checked');
    const productIds = Array.from(checkboxes).map(cb => cb.value);
    
    if (productIds.length === 0) {
        alert('Lütfen en az bir ürün seçin.');
        return;
    }
    
    if (action === 'delete' && !confirm('Seçili ürünleri silmek istediğinizden emin misiniz?')) {
        return;
    }
    
    // Form oluştur ve gönder
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/products/bulk';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = action;
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = 'csrf_token';
    csrfInput.value = '<?= \Core\CSRF::getToken() ?>';
    
    productIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'product_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    form.appendChild(actionInput);
    form.appendChild(csrfInput);
    document.body.appendChild(form);
    form.submit();
}

function toggleProductStatus(productId, newStatus) {
    if (!confirm('Ürün durumunu değiştirmek istediğinizden emin misiniz?')) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/products/${productId}/status`;
    
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = newStatus;
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = 'csrf_token';
    csrfInput.value = '<?= \Core\CSRF::getToken() ?>';
    
    form.appendChild(statusInput);
    form.appendChild(csrfInput);
    document.body.appendChild(form);
    form.submit();
}

function toggleProductFeatured(productId, featured) {
    if (!confirm('Ürün öne çıkarma durumunu değiştirmek istediğinizden emin misiniz?')) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/products/${productId}/featured`;
    
    const featuredInput = document.createElement('input');
    featuredInput.type = 'hidden';
    featuredInput.name = 'featured';
    featuredInput.value = featured;
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = 'csrf_token';
    csrfInput.value = '<?= \Core\CSRF::getToken() ?>';
    
    form.appendChild(featuredInput);
    form.appendChild(csrfInput);
    document.body.appendChild(form);
    form.submit();
}

function editProduct(productId) {
    window.location.href = `/admin/products/${productId}/edit`;
}

function deleteProduct(productId) {
    if (!confirm('Bu ürünü silmek istediğinizden emin misiniz?')) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/products/${productId}/delete`;
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = 'csrf_token';
    csrfInput.value = '<?= \Core\CSRF::getToken() ?>';
    
    form.appendChild(csrfInput);
    document.body.appendChild(form);
    form.submit();
}
</script>
</body>
</html>