<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Çalışma Saatleri' ?> - PetShop Marketplace</title>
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
            
            <a class="flex items-center gap-3 rounded px-3 py-2.5 text-sm font-medium hover:bg-blue-800/50" href="/vet/appointments">
                <svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20">
                    <path d="M208,32H184V24a8,8,0,0,0-16,0v8H88V24a8,8,0,0,0-16,0v8H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32Z"></path>
                </svg>
                <span>Randevular</span>
            </a>
            
            <a class="flex items-center gap-3 rounded bg-blue-800/50 px-3 py-2.5 text-sm font-medium" href="/vet/schedule">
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
        <div class="mx-auto max-w-4xl">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Çalışma Saatleri</h2>
                <p class="mt-1 text-sm text-gray-600">Haftalık çalışma programınızı ayarlayın</p>
            </div>

            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="mb-6 rounded-lg bg-green-50 p-4 text-green-800">
                    <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>

            <!-- Schedule Form -->
            <form method="POST" action="/vet/schedule" class="space-y-4">
                <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">
                
                <?php
                $days = [
                    'monday' => 'Pazartesi',
                    'tuesday' => 'Salı',
                    'wednesday' => 'Çarşamba',
                    'thursday' => 'Perşembe',
                    'friday' => 'Cuma',
                    'saturday' => 'Cumartesi',
                    'sunday' => 'Pazar'
                ];
                
                foreach ($days as $dayKey => $dayLabel):
                    $dayData = $workingHours[$dayKey] ?? ['closed' => false, 'start' => '09:00', 'end' => '18:00'];
                ?>
                    <div class="rounded-xl bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <input class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500" id="<?= $dayKey ?>_closed" name="<?= $dayKey ?>_closed" type="checkbox" <?= ($dayData['closed'] ?? false) ? 'checked' : '' ?> onchange="toggleDay('<?= $dayKey ?>')">
                                <label class="text-lg font-bold text-gray-900" for="<?= $dayKey ?>_closed"><?= $dayLabel ?></label>
                            </div>
                            
                            <div class="flex items-center gap-4" id="<?= $dayKey ?>_times">
                                <div>
                                    <label class="block text-xs text-gray-500" for="<?= $dayKey ?>_start">Başlangıç</label>
                                    <input class="mt-1 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="<?= $dayKey ?>_start" name="<?= $dayKey ?>_start" type="time" value="<?= $dayData['start'] ?? '09:00' ?>" <?= ($dayData['closed'] ?? false) ? 'disabled' : '' ?>>
                                </div>
                                
                                <span class="text-gray-400">-</span>
                                
                                <div>
                                    <label class="block text-xs text-gray-500" for="<?= $dayKey ?>_end">Bitiş</label>
                                    <input class="mt-1 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="<?= $dayKey ?>_end" name="<?= $dayKey ?>_end" type="time" value="<?= $dayData['end'] ?? '18:00' ?>" <?= ($dayData['closed'] ?? false) ? 'disabled' : '' ?>>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Actions -->
                <div class="flex justify-end gap-3">
                    <a class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="/vet/dashboard">İptal</a>
                    <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" type="submit">Kaydet</button>
                </div>
            </form>
        </div>
    </main>
</div>

<script>
function toggleDay(day) {
    const checkbox = document.getElementById(day + '_closed');
    const startInput = document.getElementById(day + '_start');
    const endInput = document.getElementById(day + '_end');
    
    if (checkbox.checked) {
        startInput.disabled = true;
        endInput.disabled = true;
        startInput.style.opacity = '0.5';
        endInput.style.opacity = '0.5';
    } else {
        startInput.disabled = false;
        endInput.disabled = false;
        startInput.style.opacity = '1';
        endInput.style.opacity = '1';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    days.forEach(day => {
        const checkbox = document.getElementById(day + '_closed');
        if (checkbox && checkbox.checked) {
            toggleDay(day);
        }
    });
});
</script>
</body>
</html>

