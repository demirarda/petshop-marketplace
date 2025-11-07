<?php
// Controller'dan gelen $user değişkenini kullan
// Controller zaten $user'ı View::share() ile paylaşıyor
// Eğer yoksa Auth'dan al
if (!isset($user) || !$user) {
    $user = \Core\Auth::user();
}
?>

<div class="bg-gray-50 py-12">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Profili Düzenle</h1>
            <p class="mt-2 text-sm text-gray-600">Kişisel bilgilerinizi güncelleyin</p>
        </div>

        <!-- Flash Messages -->
        <?php if (isset($_SESSION['flash']['success'])): ?>
            <div class="mb-6 rounded-lg bg-green-50 p-4 text-green-800">
                <?= htmlspecialchars($_SESSION['flash']['success']); unset($_SESSION['flash']['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['flash']['error'])): ?>
            <div class="mb-6 rounded-lg bg-red-50 p-4 text-red-800">
                <?= htmlspecialchars($_SESSION['flash']['error']); unset($_SESSION['flash']['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Validation Errors -->
        <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
            <div class="mb-6 rounded-lg bg-red-50 p-4">
                <ul class="list-disc list-inside space-y-1 text-red-800">
                    <?php foreach ($_SESSION['errors'] as $field => $errors): ?>
                        <?php if (is_array($errors)): ?>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><?= htmlspecialchars($errors) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
                <?php unset($_SESSION['errors']); ?>
            </div>
        <?php endif; ?>

        <!-- Profile Form -->
        <form method="POST" action="/profile/update" class="space-y-6">
            <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">

            <!-- Personal Information -->
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Kişisel Bilgiler</h2>
                
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="name">Ad Soyad *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="<?= htmlspecialchars($_SESSION['old_input']['name'] ?? ($user->name ?? '')) ?>" 
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                            required
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="email">E-posta *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="<?= htmlspecialchars($_SESSION['old_input']['email'] ?? ($user->email ?? '')) ?>" 
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                            required
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="phone">Telefon *</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            value="<?= htmlspecialchars($_SESSION['old_input']['phone'] ?? ($user->phone ?? '')) ?>" 
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                            placeholder="05XXXXXXXXX"
                            required
                        >
                    </div>
                </div>
            </div>

            <!-- Change Password -->
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">Şifre Değiştir</h2>
                <p class="mb-4 text-sm text-gray-600">Şifrenizi değiştirmek istemiyorsanız bu alanları boş bırakın.</p>
                
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700" for="current_password">Mevcut Şifre</label>
                        <input 
                            type="password" 
                            id="current_password" 
                            name="current_password" 
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="new_password">Yeni Şifre</label>
                        <input 
                            type="password" 
                            id="new_password" 
                            name="new_password" 
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                            minlength="6"
                        >
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="new_password_confirmation">Yeni Şifre (Tekrar)</label>
                        <input 
                            type="password" 
                            id="new_password_confirmation" 
                            name="new_password_confirmation" 
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                            minlength="6"
                        >
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3">
                <a href="/profile" class="rounded-lg border border-gray-300 bg-white px-6 py-3 font-medium text-gray-700 transition hover:bg-gray-50">
                    İptal
                </a>
                <button type="submit" class="rounded-lg bg-primary px-6 py-3 font-medium text-white transition hover:bg-primary/90">
                    Değişiklikleri Kaydet
                </button>
            </div>
        </form>
    </div>
</div>

