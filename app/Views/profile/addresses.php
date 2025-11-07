<?php
\Core\View::layout('layouts/app', [
    'title' => 'Adreslerim - PetShop Marketplace',
    'site_name' => 'PetShop Marketplace',
    'site_description' => 'Teslimat adresleri',
    'user' => \Core\Auth::user()
]);
?>

<div class="bg-gray-50 py-12">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Adreslerim</h1>
                <p class="mt-2 text-sm text-gray-600">Teslimat adreslerinizi yönetin</p>
            </div>
            <button onclick="document.getElementById('add-address-modal').classList.remove('hidden')" class="rounded-lg bg-primary px-4 py-2 font-medium text-white transition hover:bg-primary/90">
                + Yeni Adres Ekle
            </button>
        </div>

        <!-- Flash Messages -->
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="mb-6 rounded-lg bg-green-50 p-4 text-green-800">
                <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
            </div>
        <?php endif; ?>

        <!-- Addresses Grid -->
        <?php if (!empty($addresses)): ?>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <?php foreach ($addresses as $address): ?>
                    <div class="rounded-lg bg-white p-6 shadow-sm <?= ($address->is_default ?? 0) ? 'border-2 border-primary' : '' ?>">
                        <div class="mb-4 flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($address->title ?? 'Adres') ?></h3>
                                <?php if ($address->is_default ?? 0): ?>
                                    <span class="mt-1 inline-flex rounded-full bg-primary/10 px-2 py-1 text-xs font-medium text-primary">Varsayılan</span>
                                <?php endif; ?>
                            </div>
                            <form method="POST" action="/profile/addresses/<?= $address->id ?>" class="inline" onsubmit="return confirm('Bu adresi silmek istediğinizden emin misiniz?');">
                                <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                        
                        <div class="text-sm text-gray-700">
                            <p><?= htmlspecialchars($address->address ?? '') ?></p>
                            <p><?= htmlspecialchars($address->district ?? '') ?>, <?= htmlspecialchars($address->city ?? '') ?></p>
                            <?php if (isset($address->postal_code) && !empty($address->postal_code)): ?>
                                <p>Posta Kodu: <?= htmlspecialchars($address->postal_code) ?></p>
                            <?php endif; ?>
                            <p class="mt-2">📞 <?= \Core\Helper::formatPhone($address->phone ?? '') ?></p>
                        </div>
                        
                        <?php if (!($address->is_default ?? 0)): ?>
                            <form method="POST" action="/profile/addresses/<?= $address->id ?>/set-default" class="mt-4">
                                <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">
                                <button type="submit" class="text-sm text-primary hover:underline">Varsayılan Yap</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="rounded-lg bg-white p-12 text-center shadow-sm">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <p class="mt-2 text-gray-500">Henüz kayıtlı adresiniz yok</p>
                <button onclick="document.getElementById('add-address-modal').classList.remove('hidden')" class="mt-4 rounded-lg bg-primary px-4 py-2 font-medium text-white transition hover:bg-primary/90">
                    İlk Adresinizi Ekleyin
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Address Modal -->
<div id="add-address-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="mx-4 w-full max-w-2xl rounded-lg bg-white p-6 shadow-xl" onclick="event.stopPropagation()">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">Yeni Adres Ekle</h2>
            <button onclick="document.getElementById('add-address-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form method="POST" action="/profile/addresses" class="space-y-4">
            <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">
            
            <div>
                <label class="block text-sm font-medium text-gray-700" for="title">Adres Başlığı *</label>
                <input type="text" id="title" name="title" placeholder="Ev, İş, vb." class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="city">Şehir *</label>
                    <input type="text" id="city" name="city" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="district">İlçe</label>
                    <input type="text" id="district" name="district" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700" for="address">Adres *</label>
                <textarea id="address" name="address" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required></textarea>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="postal_code">Posta Kodu</label>
                    <input type="text" id="postal_code" name="postal_code" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="phone">Telefon *</label>
                    <input type="tel" id="phone" name="phone" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                </div>
            </div>
            
            <div class="flex items-center">
                <input type="checkbox" id="is_default" name="is_default" class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary">
                <label class="ml-2 block text-sm text-gray-900" for="is_default">Varsayılan adres olarak ayarla</label>
            </div>
            
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('add-address-modal').classList.add('hidden')" class="rounded-lg border border-gray-300 bg-white px-4 py-2 font-medium text-gray-700 transition hover:bg-gray-50">
                    İptal
                </button>
                <button type="submit" class="rounded-lg bg-primary px-4 py-2 font-medium text-white transition hover:bg-primary/90">
                    Adresi Kaydet
                </button>
            </div>
        </form>
    </div>
</div>

