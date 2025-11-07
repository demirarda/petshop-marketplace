<?php
\Core\View::layout('layouts/app', [
    'title' => 'Ayarlar - PetShop Marketplace',
    'site_name' => 'PetShop Marketplace',
    'site_description' => 'Hesap ayarları',
    'user' => \Core\Auth::user()
]);
?>

<div class="bg-gray-50 py-12">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Ayarlar</h1>
            <p class="mt-2 text-sm text-gray-600">Hesap ve uygulama ayarlarınızı yönetin</p>
        </div>

        <!-- Flash Messages -->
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

        <!-- Account Information -->
        <div class="mb-6 rounded-lg bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Hesap Bilgileri</h2>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Ad Soyad</label>
                    <p class="mt-1 text-gray-900"><?= htmlspecialchars($user->name ?? '') ?></p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">E-posta</label>
                    <p class="mt-1 text-gray-900"><?= htmlspecialchars($user->email ?? '') ?></p>
                </div>
                
                <?php if ($user->phone): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Telefon</label>
                    <p class="mt-1 text-gray-900"><?= htmlspecialchars($user->phone) ?></p>
                </div>
                <?php endif; ?>
            </div>

            <div class="mt-6">
                <a href="/profile/edit" class="inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                    Profili Düzenle
                </a>
            </div>
        </div>

        <!-- Notifications -->
        <div class="mb-6 rounded-lg bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Bildirimler</h2>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <label class="block text-sm font-medium text-gray-900">E-posta Bildirimleri</label>
                        <p class="mt-1 text-sm text-gray-500">Yeni siparişler, randevular ve önemli güncellemeler hakkında e-posta alın</p>
                    </div>
                    <input 
                        type="checkbox" 
                        <?= ($user->email_notifications ?? 1) ? 'checked' : '' ?>
                        class="h-5 w-5 rounded border-gray-300 text-green-600 focus:ring-green-500"
                        disabled
                    >
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <label class="block text-sm font-medium text-gray-900">SMS Bildirimleri</label>
                        <p class="mt-1 text-sm text-gray-500">Önemli bildirimler için SMS alın</p>
                    </div>
                    <input 
                        type="checkbox" 
                        <?= ($user->sms_notifications ?? 0) ? 'checked' : '' ?>
                        class="h-5 w-5 rounded border-gray-300 text-green-600 focus:ring-green-500"
                        disabled
                    >
                </div>
            </div>
        </div>

        <!-- Security -->
        <div class="mb-6 rounded-lg bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Güvenlik</h2>
            
            <div class="space-y-4">
                <a href="/profile/edit" class="flex items-center justify-between rounded-lg border border-gray-200 p-4 hover:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🔒</span>
                        <div>
                            <p class="font-medium text-gray-900">Şifre Değiştir</p>
                            <p class="text-sm text-gray-500">Hesap güvenliğiniz için şifrenizi düzenli olarak güncelleyin</p>
                        </div>
                    </div>
                    <span class="text-gray-400">→</span>
                </a>

                <a href="/profile/2fa" class="flex items-center justify-between rounded-lg border border-gray-200 p-4 hover:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🔐</span>
                        <div>
                            <p class="font-medium text-gray-900">İki Faktörlü Kimlik Doğrulama (2FA)</p>
                            <p class="text-sm text-gray-500">
                                <?php 
                                $twoFactorEnabled = \Core\TwoFactorAuth::isEnabled($user);
                                echo $twoFactorEnabled ? 'Aktif' : 'Pasif';
                                ?>
                            </p>
                        </div>
                    </div>
                    <span class="text-gray-400">→</span>
                </a>
            </div>
        </div>

        <!-- Privacy -->
        <div class="mb-6 rounded-lg bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Gizlilik</h2>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between rounded-lg border border-gray-200 p-4">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">👁️</span>
                        <div>
                            <p class="font-medium text-gray-900">Gizlilik Ayarları</p>
                            <p class="text-sm text-gray-500">Profil görünürlüğü ve veri paylaşımı</p>
                        </div>
                    </div>
                    <span class="text-gray-400">→</span>
                </div>
            </div>
        </div>

        <!-- Account Actions -->
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Hesap İşlemleri</h2>
            
            <div class="space-y-4">
                <button 
                    onclick="if(confirm('Hesabınızı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.')) { alert('Hesap silme özelliği yakında eklenecek.'); }"
                    class="flex w-full items-center justify-between rounded-lg border border-red-300 bg-red-50 p-4 text-red-700 hover:bg-red-100"
                >
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🗑️</span>
                        <div>
                            <p class="font-medium">Hesabı Sil</p>
                            <p class="text-sm">Hesabınızı ve tüm verilerinizi kalıcı olarak silin</p>
                        </div>
                    </div>
                    <span>→</span>
                </button>
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-6">
            <a href="/profile" class="inline-flex items-center text-gray-600 hover:text-gray-900">
                <span>←</span>
                <span class="ml-2">Profili Geri Dön</span>
            </a>
        </div>
    </div>
</div>

