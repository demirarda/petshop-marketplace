<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Profil Ayarları' ?> - PetShop Marketplace</title>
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
            
            <a class="flex items-center gap-3 rounded px-3 py-2.5 text-sm font-medium hover:bg-blue-800/50" href="/vet/schedule">
                <svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20">
                    <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Z"></path>
                </svg>
                <span>Çalışma Saatleri</span>
            </a>
            
            <a class="flex items-center gap-3 rounded bg-blue-800/50 px-3 py-2.5 text-sm font-medium" href="/vet/profile">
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
                <h2 class="text-3xl font-bold text-gray-900">Profil Ayarları</h2>
                <p class="mt-1 text-sm text-gray-600">Klinik bilgilerinizi ve ayarlarınızı yönetin</p>
            </div>

            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="mb-6 rounded-lg bg-green-50 p-4 text-green-800">
                    <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="mb-6 rounded-lg bg-red-50 p-4 text-red-800">
                    <?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?>
                </div>
            <?php endif; ?>

            <!-- Profile Form -->
            <form method="POST" action="/vet/profile" class="space-y-6">
                <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">
                
                <!-- Basic Information -->
                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-bold text-gray-900">Temel Bilgiler</h3>
                    
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="clinic_name">Klinik Adı *</label>
                            <input class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="clinic_name" name="clinic_name" required type="text" value="<?= htmlspecialchars($vet->clinic_name ?? '') ?>">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="license_number">Lisans Numarası</label>
                            <input class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="license_number" name="license_number" type="text" value="<?= htmlspecialchars($vet->license_number ?? '') ?>">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="phone">Telefon *</label>
                            <input class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="phone" name="phone" required type="tel" value="<?= htmlspecialchars($vet->phone ?? '') ?>">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="email">E-posta *</label>
                            <input class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="email" name="email" required type="email" value="<?= htmlspecialchars($vet->email ?? '') ?>">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="city">Şehir *</label>
                            <input class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="city" name="city" required type="text" value="<?= htmlspecialchars($vet->city ?? '') ?>">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="district">İlçe</label>
                            <input class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="district" name="district" type="text" value="<?= htmlspecialchars($vet->district ?? '') ?>">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700" for="address">Adres *</label>
                            <textarea class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="address" name="address" required rows="3"><?= htmlspecialchars($vet->address ?? '') ?></textarea>
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700" for="description">Açıklama</label>
                            <textarea class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="description" name="description" rows="4"><?= htmlspecialchars($vet->description ?? '') ?></textarea>
                            <p class="mt-1 text-xs text-gray-500">Kliniğiniz hakkında kısa bir açıklama yazın</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="experience_years">Deneyim (Yıl)</label>
                            <input class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="experience_years" name="experience_years" type="number" value="<?= htmlspecialchars($vet->experience_years ?? '') ?>">
                        </div>
                        
                        <div class="flex items-center">
                            <input class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" id="is_emergency" name="is_emergency" type="checkbox" <?= ($vet->is_emergency ?? 0) ? 'checked' : '' ?>>
                            <label class="ml-2 block text-sm text-gray-900" for="is_emergency">Acil Servis Mevcut</label>
                        </div>
                    </div>
                </div>

                <!-- Services -->
                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-bold text-gray-900">Hizmetler</h3>
                    <?php 
                    $availableServices = ['Genel Muayene', 'Aşılama', 'Cerrahi', 'Diş Tedavisi', 'Laboratuvar', 'Röntgen', 'Ultrason', 'Acil Müdahale'];
                    $selectedServices = $vet->services ? json_decode($vet->services, true) : [];
                    ?>
                    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                        <?php foreach ($availableServices as $service): ?>
                            <label class="flex items-center">
                                <input class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" name="services[]" type="checkbox" value="<?= $service ?>" <?= in_array($service, $selectedServices) ? 'checked' : '' ?>>
                                <span class="ml-2 text-sm text-gray-700"><?= $service ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">
                    <a class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50" href="/vet/dashboard">İptal</a>
                    <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" type="submit">Kaydet</button>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>

