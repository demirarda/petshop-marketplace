<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Vendor Management - PetPal</title>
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
                        "content-light": "#fdfcfc",
                        "content-dark": "#2d1616",
                        "text-light": "#181111",
                        "text-dark": "#f8f6f6",
                        "muted-light": "#896161",
                        "muted-dark": "#a18a8a",
                        "border-light": "#e6dbdb",
                        "border-dark": "#472d2d",
                        "success-light": "#d1fae5",
                        "success-dark": "#10b981",
                        "success-text-light": "#065f46",
                        "success-text-dark": "#d1fae5",
                        "danger-light": "#fee2e2",
                        "danger-dark": "#ef4444",
                        "danger-text-light": "#991b1b",
                        "danger-text-dark": "#fee2e2",
                        "warning-light": "#fef3c7",
                        "warning-dark": "#f59e0b",
                        "warning-text-light": "#92400e",
                        "warning-text-dark": "#fef3c7",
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
<a class="flex items-center gap-3 rounded bg-red-800/50 px-3 py-2 text-sm font-medium" href="/admin/vendors">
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
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
<div class="flex flex-col sm:flex-row justify-between items-start gap-4 mb-8">
<a class="inline-flex items-center gap-2 px-4 py-2 bg-primary/20 dark:bg-primary/30 text-primary font-semibold rounded-lg hover:bg-primary/30 dark:hover:bg-primary/40 transition-colors" href="/admin">
<span class="material-symbols-outlined">arrow_back</span>
Return to Dashboard
</a>
</div>

<?php if (isset($_SESSION['flash'])): ?>
    <?php foreach ($_SESSION['flash'] as $type => $message): ?>
        <div class="mb-4 rounded-lg p-4 <?= $type === 'error' ? 'bg-danger-light text-danger-text-light border border-danger-dark/20' : ($type === 'success' ? 'bg-success-light text-success-text-light border border-success-dark/20' : 'bg-warning-light text-warning-text-light border border-warning-dark/20') ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endforeach; ?>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="overflow-hidden rounded-lg border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark shadow-sm">
<div class="overflow-x-auto">
<table class="min-w-full divide-y divide-border-light dark:divide-border-dark">
<thead class="bg-background-light dark:bg-background-dark">
<tr>
<th class="px-6 py-3 text-left text-xs font-medium text-muted-light dark:text-muted-dark uppercase tracking-wider">ID</th>
<th class="px-6 py-3 text-left text-xs font-medium text-muted-light dark:text-muted-dark uppercase tracking-wider">Shop Name</th>
<th class="px-6 py-3 text-left text-xs font-medium text-muted-light dark:text-muted-dark uppercase tracking-wider">User</th>
<th class="px-6 py-3 text-left text-xs font-medium text-muted-light dark:text-muted-dark uppercase tracking-wider">Email</th>
<th class="px-6 py-3 text-left text-xs font-medium text-muted-light dark:text-muted-dark uppercase tracking-wider">Phone</th>
<th class="px-6 py-3 text-left text-xs font-medium text-muted-light dark:text-muted-dark uppercase tracking-wider">Documents</th>
<th class="px-6 py-3 text-left text-xs font-medium text-muted-light dark:text-muted-dark uppercase tracking-wider">Status</th>
<th class="px-6 py-3 text-left text-xs font-medium text-muted-light dark:text-muted-dark uppercase tracking-wider">Applied Date</th>
<th class="px-6 py-3 text-left text-xs font-medium text-muted-light dark:text-muted-dark uppercase tracking-wider">Actions</th>
</tr>
</thead>
<tbody class="bg-content-light dark:bg-content-dark divide-y divide-border-light dark:divide-border-dark">
<?php if (!empty($vendors)): ?>
    <?php foreach ($vendors as $vendor): ?>
        <?php
            $id = is_array($vendor) ? ($vendor['id'] ?? '') : ($vendor->id ?? '');
            $companyName = is_array($vendor) ? ($vendor['shop_name'] ?? '') : ($vendor->shop_name ?? '');
            $email = '';
            $phone = '';
            // Get user info from user_id
            $userId = is_array($vendor) ? ($vendor['user_id'] ?? null) : ($vendor->user_id ?? null);
            if (!empty($userId)) {
                $db = \Core\Database::getInstance();
                $user = $db->fetch("SELECT name, email, phone FROM users WHERE id = ?", [$userId]);
                if ($user) {
                    $contactPerson = $user['name'] ?? '';
                    $email = $user['email'] ?? '';
                    $phone = $user['phone'] ?? '';
                } else {
                    $contactPerson = '';
                }
            } else {
                $contactPerson = '';
            }
            $documents = is_array($vendor) ? ($vendor['documents'] ?? '') : ($vendor->documents ?? '');
            $status = is_array($vendor) ? ($vendor['status'] ?? 'pending') : ($vendor->status ?? 'pending');
            $appliedAt = is_array($vendor) ? ($vendor['created_at'] ?? '') : ($vendor->created_at ?? '');
            
            // Parse documents JSON
            $docList = [];
            if (!empty($documents)) {
                $docList = json_decode($documents, true);
                if (!is_array($docList)) {
                    $docList = [];
                }
            }
        ?>
        <tr class="hover:bg-background-light/50 dark:hover:bg-background-dark/50">
        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-text-light dark:text-text-dark sm:pl-6"><?= htmlspecialchars((string)$id) ?></td>
        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-text-light dark:text-text-dark sm:pl-6"><?= htmlspecialchars((string)$companyName) ?></td>
        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-muted-light dark:text-muted-dark sm:pl-6"><?= htmlspecialchars((string)$contactPerson) ?></td>
        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-muted-light dark:text-muted-dark sm:pl-6"><?= htmlspecialchars((string)$email) ?></td>
        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-muted-light dark:text-muted-dark sm:pl-6"><?= htmlspecialchars((string)$phone) ?></td>
        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-muted-light dark:text-muted-dark sm:pl-6">
            <?php if (!empty($docList)): ?>
                <div class="flex gap-2">
                    <?php foreach ($docList as $doc): ?>
                        <a href="/uploads/documents/<?= htmlspecialchars($doc) ?>" target="_blank" class="text-primary hover:underline" title="Belgeyi İndir">
                            <span class="material-symbols-outlined text-base">description</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <span class="text-gray-400">-</span>
            <?php endif; ?>
        </td>
        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-6">
        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $status === 'approved' ? 'bg-success-light dark:bg-success-dark/30 text-success-text-light dark:text-success-text-dark' : ($status === 'rejected' ? 'bg-danger-light dark:bg-danger-dark/30 text-danger-text-light dark:text-danger-text-dark' : 'bg-warning-light dark:bg-warning-dark/30 text-warning-text-light dark:text-warning-text-dark') ?>">
            <?= ucfirst($status) ?>
        </span>
        </td>
        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-muted-light dark:text-muted-dark sm:pl-6"><?= $appliedAt ? date('d.m.Y', strtotime($appliedAt)) : '-' ?></td>
        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium sm:pl-6">
        <div class="flex items-center gap-2">
        <?php if ($status === 'pending'): ?>
            <form method="POST" action="/admin/vendors/<?= htmlspecialchars((string)$id) ?>/approve" class="inline">
                <input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
                <button type="submit" class="text-success-dark hover:text-success-dark/80" onclick="return confirm('Bu satıcıyı onaylamak istediğinizden emin misiniz?')">
                    <span class="material-symbols-outlined text-base">check_circle</span>
                </button>
            </form>
            <form method="POST" action="/admin/vendors/<?= htmlspecialchars((string)$id) ?>/reject" class="inline">
                <input type="hidden" name="csrf_token" value="<?= \Core\CSRF::getToken() ?>">
                <button type="submit" class="text-danger-dark hover:text-danger-dark/80" onclick="return confirm('Bu satıcıyı reddetmek istediğinizden emin misiniz?')">
                    <span class="material-symbols-outlined text-base">cancel</span>
                </button>
            </form>
        <?php endif; ?>
        <button class="text-muted-light hover:text-text-light dark:hover:text-text-dark" onclick="viewVendor(<?= htmlspecialchars((string)$id) ?>)">
            <span class="material-symbols-outlined text-base">visibility</span>
        </button>
        </div>
        </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="9" class="text-center text-muted-light dark:text-muted-dark py-8">
            <span class="material-symbols-outlined text-4xl mb-2">storefront</span>
            <div>No vendors found</div>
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
function viewVendor(vendorId) {
    window.location.href = `/admin/vendors/${vendorId}`;
}
</script>
</body>
</html>