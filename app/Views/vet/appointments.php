<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Randevular' ?> - PetShop Marketplace</title>
    <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect"/>
    <link as="style" href="https://fonts.googleapis.com/css2?display=swap&amp;family=Public+Sans:wght@400;500;700;900" onload="this.rel='stylesheet'" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
</head>
<body class="bg-gray-50 font-['Public_Sans']">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="fixed flex h-full w-64 flex-col bg-blue-700 text-white">
        <div class="border-b border-white/20 p-6">
            <div class="flex items-center gap-3">
                <svg class="h-8 w-8 text-white" fill="currentColor" viewBox="0 0 256 256">
                    <path d="M224,152a56,56,0,1,1-56-56A56.06,56.06,0,0,1,224,152ZM88,96a56,56,0,1,0-56,56A56.06,56.06,0,0,0,88,96Zm0,112a56,56,0,1,0,56,56A56.06,56.06,0,0,0,88,208Z"/>
                </svg>
                <div>
                    <h1 class="text-lg font-bold">Veteriner Paneli</h1>
                    <p class="text-xs text-white/80"><?= htmlspecialchars($vet->clinic_name ?? 'Klinik') ?></p>
                </div>
            </div>
        </div>
        
        <nav class="flex-grow space-y-1 p-4">
            <a class="flex items-center gap-3 rounded px-3 py-2.5 text-sm font-medium hover:bg-blue-800/50" href="/vet/dashboard">
                <svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20">
                    <path d="M224,115.55V208a16,16,0,0,1-16,16H168a16,16,0,0,1-16-16V168a8,8,0,0,0-8-8H112a8,8,0,0,0-8,8v40a16,16,0,0,1-16,16H48a16,16,0,0,1-16-16V115.55a16,16,0,0,1,5.17-11.78l80-75.48.11-.11a16,16,0,0,1,21.53,0,1.14,1.14,0,0,0,.11.11l80,75.48A16,16,0,0,1,224,115.55Z"></path>
                </svg>
                <span>Dashboard</span>
            </a>
            
            <a class="flex items-center gap-3 rounded bg-blue-800/50 px-3 py-2.5 text-sm font-medium" href="/vet/appointments">
                <svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20">
                    <path d="M208,32H184V24a8,8,0,0,0-16,0v8H88V24a8,8,0,0,0-16,0v8H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32Z"></path>
                </svg>
                <span>Randevular</span>
            </a>
            
            <a class="flex items-center gap-3 rounded px-3 py-2.5 text-sm font-medium hover:bg-blue-800/50" href="/vet/schedule">
                <svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20">
                    <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Z"></path>
                </svg>
                <span>Çalışma Saatleri</span>
            </a>
            
            <a class="flex items-center gap-3 rounded px-3 py-2.5 text-sm font-medium hover:bg-blue-800/50" href="/vet/profile">
                <svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20">
                    <path d="M230.92,212c-15.23-26.33-38.7-45.21-66.09-54.16a72,72,0,1,0-73.66,0C63.78,166.78,40.31,185.66,25.08,212a8,8,0,1,0,13.85,8c18.84-32.56,52.14-52,89.07-52s70.23,19.44,89.07,52a8,8,0,1,0,13.85-8Z"></path>
                </svg>
                <span>Profil</span>
            </a>
        </nav>
        
        <div class="border-t border-white/20 p-4">
            <a class="flex w-full items-center justify-center gap-2 rounded bg-white/10 px-3 py-2 text-sm font-medium hover:bg-white/20" href="/auth/logout">
                <svg fill="currentColor" height="16" viewBox="0 0 256 256" width="16">
                    <path d="M120,216a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V40a8,8,0,0,1,8-8h64a8,8,0,0,1,0,16H56V208h56A8,8,0,0,1,120,216Z"></path>
                </svg>
                Çıkış Yap
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="ml-64 flex-1 p-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Randevular</h2>
            <p class="mt-1 text-sm text-gray-600">Randevularınızı görüntüleyin ve yönetin</p>
        </div>

        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="mb-6 rounded-lg bg-green-50 p-4 text-green-800">
                <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="mb-6 rounded-xl bg-white p-4 shadow-sm">
            <form method="GET" action="/vet/appointments" class="flex flex-wrap gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="status">Durum</label>
                    <select class="mt-1 block rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="status" name="status" onchange="this.form.submit()">
                        <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Tümü</option>
                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Bekleyen</option>
                        <option value="confirmed" <?= $status === 'confirmed' ? 'selected' : '' ?>>Onaylanan</option>
                        <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Tamamlanan</option>
                        <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>İptal Edilen</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="date">Tarih</label>
                    <input class="mt-1 block rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="date" name="date" type="date" value="<?= htmlspecialchars($date ?? '') ?>" onchange="this.form.submit()">
                </div>
                
                <?php if ($status !== 'all' || $date): ?>
                    <div class="flex items-end">
                        <a class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="/vet/appointments">Temizle</a>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <!-- Appointments List -->
        <div class="rounded-xl bg-white shadow-sm">
            <?php if (empty($appointments)): ?>
                <div class="py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">Randevu bulunmuyor</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Hasta</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Tarih & Saat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">İletişim</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <?php foreach ($appointments as $appointment): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100">
                                                <span class="text-sm font-bold text-blue-600"><?= strtoupper(substr($appointment['user_name'], 0, 2)) ?></span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($appointment['user_name']) ?></div>
                                                <?php if (!empty($appointment['notes'])): ?>
                                                    <div class="text-sm text-gray-500"><?= htmlspecialchars(substr($appointment['notes'], 0, 50)) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm text-gray-900"><?= date('d.m.Y', strtotime($appointment['start_time'])) ?></div>
                                        <div class="text-sm text-gray-500"><?= date('H:i', strtotime($appointment['start_time'])) ?></div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm text-gray-900"><?= htmlspecialchars($appointment['user_phone']) ?></div>
                                        <div class="text-sm text-gray-500"><?= htmlspecialchars($appointment['user_email']) ?></div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <?php
                                        $statusColors = [
                                            'pending' => 'yellow',
                                            'confirmed' => 'green',
                                            'completed' => 'blue',
                                            'cancelled' => 'red'
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Bekliyor',
                                            'confirmed' => 'Onaylandı',
                                            'completed' => 'Tamamlandı',
                                            'cancelled' => 'İptal'
                                        ];
                                        $color = $statusColors[$appointment['status']] ?? 'gray';
                                        $label = $statusLabels[$appointment['status']] ?? $appointment['status'];
                                        ?>
                                        <span class="inline-flex rounded-full bg-<?= $color ?>-100 px-2 py-1 text-xs font-semibold leading-5 text-<?= $color ?>-800">
                                            <?= $label ?>
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <?php if ($appointment['status'] === 'pending'): ?>
                                            <form method="POST" action="/vet/appointments/<?= $appointment['id'] ?>/status" class="flex gap-2">
                                                <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">
                                                <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">
                                                <button type="submit" name="status" value="confirmed" class="text-green-600 hover:text-green-900">Onayla</button>
                                                <button type="submit" name="status" value="cancelled" class="text-red-600 hover:text-red-900">İptal</button>
                                            </form>
                                        <?php elseif ($appointment['status'] === 'confirmed'): ?>
                                            <form method="POST" action="/vet/appointments/<?= $appointment['id'] ?>/status" class="inline">
                                                <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">
                                                <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">
                                                <button type="submit" name="status" value="completed" class="text-blue-600 hover:text-blue-900">Tamamla</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>

