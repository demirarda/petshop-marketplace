<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Yeni Ürün Ekle' ?> - PetShop Marketplace</title>
    <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect"/>
    <link as="style" href="https://fonts.googleapis.com/css2?display=swap&amp;family=Public+Sans:wght@400;500;700;900" onload="this.rel='stylesheet'" rel="stylesheet"/>
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
<a class="flex items-center gap-3 rounded bg-green-800/50 px-3 py-2 text-sm font-medium" href="/vendor/products">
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
<div class="mb-8">
<h1 class="text-3xl font-bold text-text-light dark:text-text-dark">Yeni Ürün Ekle</h1>
<p class="text-gray-500 dark:text-gray-400">Mağazanıza yeni ürün ekleyin</p>
</div>

<!-- Product Form -->
<div class="rounded-lg bg-card-light p-6 shadow-md dark:bg-card-dark dark:shadow-lg">
<form action="/vendor/products" method="POST" enctype="multipart/form-data">
<input name="_token" type="hidden" value="<?= \Core\CSRF::getToken() ?>">
<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
<div class="md:col-span-2">
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="title">Ürün Adı *</label>
<input class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" id="title" name="title" placeholder="Ürün adını girin" required type="text">
</div>
<div class="md:col-span-2">
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="description">Açıklama *</label>
<textarea class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" id="description" name="description" placeholder="Ürün açıklamasını girin" required rows="4"></textarea>
</div>
<div>
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="price">Fiyat (₺) *</label>
<input class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" id="price" name="price" placeholder="0.00" required step="0.01" type="number">
</div>
<div>
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="stock">Stok Miktarı *</label>
<input class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" id="stock" name="stock" placeholder="0" required min="0" type="number">
</div>
<div>
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="category_id">Kategori *</label>
<select class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" id="category_id" name="category_id" required>
<option value="">Kategori Seçin</option>
                    <?php foreach ($categories as $category): ?>
<option value="<?= $category['id'] ?>" style="<?= strpos($category['name'], '└') !== false ? 'padding-left: 20px;' : 'font-weight: 600;' ?>">
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
</select>
<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
    Ana kategori veya alt kategori seçebilirsiniz. Alt kategoriler "└─" işareti ile gösterilir.
</p>
</div>
<div>
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="brand_id">Marka</label>
<div class="space-y-3">
    <!-- Mevcut Marka Seçimi -->
    <div class="flex gap-2">
        <select class="flex-1 rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" id="brand_id" name="brand_id" onchange="handleBrandSelection()">
            <option value="">Marka Seçin (Opsiyonel)</option>
                            <?php if (!empty($brands)): ?>
                                <?php foreach ($brands as $brand): ?>
            <option value="<?= $brand['id'] ?>"><?= htmlspecialchars($brand['name']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
            <option value="new">+ Yeni Marka Ekle</option>
        </select>
    </div>
    
    <!-- Yeni Marka Girişi -->
    <div id="newBrandSection" class="hidden space-y-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
        <div>
            <label for="new_brand_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Yeni Marka Adı *</label>
            <input type="text" 
                   id="new_brand_name" 
                   name="new_brand_name"
                   class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-gray-900 dark:text-white"
                   placeholder="Marka adını girin">
        </div>
        
        <div>
            <label for="new_brand_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Marka Açıklaması</label>
            <textarea id="new_brand_description" 
                      name="new_brand_description"
                      rows="2"
                      class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-gray-900 dark:text-white"
                      placeholder="Marka hakkında kısa açıklama (opsiyonel)"></textarea>
        </div>
        
        <div class="flex gap-2">
            <button type="button" onclick="saveNewBrand()" class="px-4 py-2 bg-primary text-white rounded hover:bg-primary/90 transition-colors">
                <i class="fas fa-save mr-1"></i>
                Markayı Kaydet
            </button>
            <button type="button" onclick="cancelNewBrand()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition-colors">
                <i class="fas fa-times mr-1"></i>
                İptal
            </button>
        </div>
    </div>
</div>
<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
    Mevcut marka seçin veya "Yeni Marka Ekle" seçeneğini seçerek yeni marka ekleyin.
</p>
</div>
<div class="md:col-span-2">
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="images">Ürün Görselleri</label>
<div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-primary dark:border-gray-600">
<div class="space-y-1 text-center">
<svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
<path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
</svg>
<div class="flex text-sm text-gray-600">
<label for="images" class="relative cursor-pointer rounded-md font-medium text-primary hover:text-primary/80 focus-within:outline-none">
<span>Dosya seçin</span>
<input id="images" name="images[]" type="file" class="sr-only" accept="image/*" multiple>
</label>
<p class="pl-1">veya sürükleyin</p>
</div>
<p class="text-xs text-gray-500">PNG, JPG, WEBP (Max 5MB)</p>
</div>
</div>
<div id="preview-container" class="mt-4 grid grid-cols-3 gap-4 hidden">
<!-- Image previews will appear here -->
</div>
</div>
<div>
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2" for="status">Durum</label>
<select class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white" id="status" name="status">
<option value="active">Aktif</option>
<option value="inactive">Pasif</option>
</select>
</div>
</div>
<div class="mt-6 flex justify-end space-x-4">
<a class="rounded border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600" href="/vendor/products">
İptal
            </a>
<button class="rounded bg-primary px-4 py-2 text-white hover:bg-accent-dark" type="submit">
Ürün Ekle
            </button>
        </div>
</form>
</div>

</main>
        </div>

<script>
// Image preview functionality
document.getElementById('images').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('preview-container');
    previewContainer.innerHTML = '';
    
    if (e.target.files.length > 0) {
        previewContainer.classList.remove('hidden');
        
        Array.from(e.target.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative';
                div.innerHTML = `
                    <img src="${e.target.result}" class="h-24 w-full object-cover rounded-lg">
                    <button type="button" onclick="removeImage(${index})" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                `;
                previewContainer.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    } else {
        previewContainer.classList.add('hidden');
    }
});

function removeImage(index) {
    const input = document.getElementById('images');
    const dt = new DataTransfer();
    const files = input.files;
    
    for (let i = 0; i < files.length; i++) {
        if (i !== index) {
            dt.items.add(files[i]);
        }
    }
    
    input.files = dt.files;
    input.dispatchEvent(new Event('change'));
}

// Brand Selection Functions
function handleBrandSelection() {
    const select = document.getElementById('brand_id');
    const newBrandSection = document.getElementById('newBrandSection');
    
    if (select.value === 'new') {
        newBrandSection.classList.remove('hidden');
    } else {
        newBrandSection.classList.add('hidden');
    }
}

function saveNewBrand() {
    const name = document.getElementById('new_brand_name').value.trim();
    const description = document.getElementById('new_brand_description').value.trim();
    
    if (!name) {
        alert('Marka adı zorunludur!');
        return;
    }
    
    // Save via AJAX
    fetch('/vendor/brands', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: `name=${encodeURIComponent(name)}&description=${encodeURIComponent(description)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Add new brand to dropdown
            const select = document.getElementById('brand_id');
            const option = new Option(name, data.brand_id, true, true);
            select.add(option);
            
            // Reset form and hide section
            cancelNewBrand();
            
            alert('Marka başarıyla eklendi!');
        } else {
            alert(data.message || 'Marka eklenirken bir hata oluştu.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu.');
    });
}

function cancelNewBrand() {
    document.getElementById('newBrandSection').classList.add('hidden');
    document.getElementById('new_brand_name').value = '';
    document.getElementById('new_brand_description').value = '';
    document.getElementById('brand_id').value = '';
}

// Brand Modal Functions (Legacy - keeping for compatibility)
function openBrandModal() {
    document.getElementById('brandModal').classList.remove('hidden');
}

function closeBrandModal() {
    document.getElementById('brandModal').classList.add('hidden');
    document.getElementById('brandForm').reset();
}

function saveBrand() {
    const name = document.getElementById('brand_name').value.trim();
    const description = document.getElementById('brand_description').value.trim();
    
    if (!name) {
        alert('Marka adı zorunludur!');
        return;
    }
    
    // Save via AJAX
    fetch('/vendor/brands', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'csrf_token=<?= \Core\CSRF::getToken() ?>&name=' + encodeURIComponent(name) + '&description=' + encodeURIComponent(description)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Add new brand to dropdown
            const select = document.getElementById('brand_id');
            const option = new Option(name, data.brand_id, true, true);
            select.add(option);
            
            closeBrandModal();
            
            // Show success message
            const successDiv = document.createElement('div');
            successDiv.className = 'mb-4 p-4 rounded-lg bg-green-100 text-green-800';
            successDiv.textContent = 'Marka başarıyla eklendi!';
            document.querySelector('main').insertBefore(successDiv, document.querySelector('form'));
            setTimeout(() => successDiv.remove(), 3000);
        } else {
            alert(data.message || 'Hata oluştu!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Marka eklenirken hata oluştu!');
    });
}
</script>

<!-- Brand Modal -->
<div id="brandModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Yeni Marka Ekle</h3>
            <button onclick="closeBrandModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="brandForm" class="space-y-4" onsubmit="event.preventDefault(); saveBrand();">
            <div>
                <label for="brand_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Marka Adı *</label>
                <input type="text" 
                       id="brand_name" 
                       required
                       class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-gray-900 dark:text-white"
                       placeholder="Örn: My Pet Brand">
            </div>
            
            <div>
                <label for="brand_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Açıklama</label>
                <textarea id="brand_description" 
                          rows="3"
                          class="w-full rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-gray-900 dark:text-white"
                          placeholder="Marka hakkında kısa açıklama"></textarea>
            </div>
            
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    <i class="fas fa-save mr-2"></i>
                    Kaydet
                </button>
                <button type="button" onclick="closeBrandModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                    İptal
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
