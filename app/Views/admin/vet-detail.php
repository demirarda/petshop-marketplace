<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Veteriner Detayı - PetPal</title>
<link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#ec1313",
                        "background-light": "#f8f6f6",
                        "background-dark": "#221010",
                    },
                    fontFamily: {
                        "display": ["Public Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark">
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
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/admin/vets">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M230.92,212c-15.23-26.33-38.7-45.21-66.09-54.16a72,72,0,1,0-73.66,0C63.78,166.78,40.31,185.66,25.08,212a8,8,0,1,0,13.85,8c18.84-32.56,52.14-52,89.07-52s70.23,19.44,89.07,52a8,8,0,1,0,13.85-8ZM72,96a56,56,0,1,1,56,56A56.06,56.06,0,0,1,72,96Z"></path>
</svg>
<span>Veterinerler</span>
</a>
</nav>
<div class="border-t border-white/20 p-4">
<a class="flex items-center gap-3 rounded px-3 py-2 text-sm font-medium hover:bg-red-800/50" href="/auth/logout">
<svg fill="currentColor" height="24" viewBox="0 0 256 256" width="24" xmlns="http://www.w3.org/2000/svg">
<path d="M224,128a8,8,0,0,1-8,8H59.31l58.35,58.34a8,8,0,0,1-11.32,11.32l-72-72a8,8,0,0,1,0-11.32l72-72a8,8,0,0,1,11.32,11.32L59.31,120H216A8,8,0,0,1,224,128Z"></path>
</svg>
<span>Çıkış Yap</span>
</a>
</div>
</aside>
<main class="ml-64 flex-1 p-8">
<div class="mx-auto max-w-5xl">
<!-- Header -->
<div class="mb-8 flex items-center justify-between">
<div>
<h2 class="text-3xl font-bold text-text-light dark:text-text-dark">Veteriner Detayı</h2>
<p class="text-gray-500 dark:text-gray-400">Detaylı veteriner bilgileri ve onay işlemleri</p>
</div>
<a href="/admin/vets" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
<span class="material-symbols-outlined">arrow_back</span>
Geri Dön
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

<!-- Main Info Card -->
<div class="mb-6 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
<div class="border-b border-gray-200 dark:border-gray-700 p-6">
<div class="flex items-start justify-between">
<div>
<h3 class="text-2xl font-bold text-text-light dark:text-text-dark"><?= htmlspecialchars($vet->clinic_name ?? 'N/A') ?></h3>
<p class="text-gray-500 dark:text-gray-400 mt-1"><?= htmlspecialchars($vet->description ?? 'Açıklama yok') ?></p>
</div>
<span class="px-3 py-1 text-sm font-semibold rounded-full <?= $vet->status === 'approved' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : ($vet->status === 'rejected' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300') ?>">
<?= ucfirst($vet->status ?? 'pending') ?>
</span>
</div>
</div>

<div class="p-6">
<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
<div>
<dt class="text-sm font-medium text-gray-500 dark:text-gray-400">E-posta</dt>
<dd class="mt-1 text-sm text-text-light dark:text-text-dark"><?= htmlspecialchars($vet->email ?? 'N/A') ?></dd>
</div>
<div>
<dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Telefon</dt>
<dd class="mt-1 text-sm text-text-light dark:text-text-dark"><?= htmlspecialchars($vet->phone ?? 'N/A') ?></dd>
</div>
<div>
<dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Şehir</dt>
<dd class="mt-1 text-sm text-text-light dark:text-text-dark"><?= htmlspecialchars($vet->city ?? 'N/A') ?></dd>
</div>
<div>
<dt class="text-sm font-medium text-gray-500 dark:text-gray-400">İlçe</dt>
<dd class="mt-1 text-sm text-text-light dark:text-text-dark"><?= htmlspecialchars($vet->district ?? 'N/A') ?></dd>
</div>
<div>
<dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Adres</dt>
<dd class="mt-1 text-sm text-text-light dark:text-text-dark"><?= htmlspecialchars($vet->address ?? 'N/A') ?></dd>
</div>
<div>
<dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Lisans No</dt>
<dd class="mt-1 text-sm text-text-light dark:text-text-dark"><?= htmlspecialchars($vet->license_number ?? 'N/A') ?></dd>
</div>
<?php if ($user): ?>
<div>
<dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Kullanıcı</dt>
<dd class="mt-1 text-sm text-text-light dark:text-text-dark"><?= htmlspecialchars($user['name'] ?? 'N/A') ?></dd>
</div>
<div>
<dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Kullanıcı E-posta</dt>
<dd class="mt-1 text-sm text-text-light dark:text-text-dark"><?= htmlspecialchars($user['email'] ?? 'N/A') ?></dd>
</div>
<?php endif; ?>
</div>
</div>
</div>

<!-- Documents Card -->
<div class="mb-6 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
<div class="border-b border-gray-200 dark:border-gray-700 p-6">
<h3 class="text-lg font-bold text-text-light dark:text-text-dark">Belgeler</h3>
</div>
<div class="p-6">
<?php if (!empty($documents)): ?>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php foreach ($documents as $doc): ?>
            <a href="/uploads/documents/<?= htmlspecialchars($doc) ?>" target="_blank" class="flex flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-4 hover:border-primary transition-colors">
                <span class="material-symbols-outlined text-4xl text-primary">description</span>
                <span class="text-xs text-center text-gray-600 dark:text-gray-400 truncate w-full"><?= htmlspecialchars($doc) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p class="text-center text-gray-400 py-8">Henüz belge yüklenmemiş</p>
<?php endif; ?>
</div>
</div>

<!-- Actions Card -->
<?php if ($vet->status === 'pending'): ?>
<div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm p-6">
<h3 class="text-lg font-bold text-text-light dark:text-text-dark mb-4">Onay İşlemleri</h3>
<div class="flex items-center gap-4">
<form method="POST" action="/admin/vets/<?= $vet->id ?>/approve" class="inline">
<input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
<button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors" onclick="return confirm('Bu veterineri onaylamak istediğinizden emin misiniz?')">
<span class="material-symbols-outlined">check_circle</span>
Onayla
</button>
</form>
<form method="POST" action="/admin/vets/<?= $vet->id ?>/reject" class="inline">
<input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
<button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors" onclick="return confirm('Bu veterineri reddetmek istediğinizden emin misiniz?')">
<span class="material-symbols-outlined">cancel</span>
Reddet
</button>
</form>
</div>
</div>
<?php endif; ?>
</div>
</main>
</div>
</body>
</html>

