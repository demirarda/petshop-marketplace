<?php
\Core\View::layout('layouts/app', [
    'title' => 'Ödeme - PetShop Marketplace',
    'site_name' => 'PetShop Marketplace',
    'site_description' => 'Güvenli ödeme sayfası',
    'user' => \Core\Auth::user()
]);
?>

<div class="bg-gray-50 py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Ödeme</h1>
                <p class="mt-2 text-sm text-gray-600">Siparişinizi tamamlamak için bilgilerinizi girin</p>
            </div>

            <!-- Flash Messages -->
            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="mb-6 rounded-lg bg-red-50 p-4 text-red-800">
                    <?= htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Checkout Form -->
                <div class="lg:col-span-2">
                    <form method="POST" action="/checkout" class="space-y-6">
                        <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">

                        <!-- Delivery Address -->
                        <div class="rounded-lg bg-white p-6 shadow-sm">
                            <h2 class="mb-4 text-lg font-semibold text-gray-900">Teslimat Adresi</h2>
                            
                            <?php if (!empty($addresses)): ?>
                                <div class="space-y-3">
                                    <?php foreach ($addresses as $address): ?>
                                        <label class="flex cursor-pointer items-start gap-4 rounded-lg border border-gray-200 p-4 hover:border-primary">
                                            <input 
                                                type="radio" 
                                                name="shipping_address_id" 
                                                value="<?= $address->id ?>" 
                                                class="mt-1"
                                                <?= ($default_address && $default_address->id === $address->id) ? 'checked' : '' ?>
                                                required
                                            >
                                            <div class="flex-1">
                                                <p class="font-medium text-gray-900"><?= htmlspecialchars($address->title ?? 'Adres') ?></p>
                                                <p class="text-sm text-gray-600">
                                                    <?= htmlspecialchars($address->address) ?><br>
                                                    <?= htmlspecialchars($address->district) ?>, <?= htmlspecialchars($address->city) ?><br>
                                                    <?= htmlspecialchars($address->phone) ?>
                                                </p>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                
                                <a href="/profile/addresses" class="mt-4 inline-block text-sm text-primary hover:underline">+ Yeni Adres Ekle</a>
                            <?php else: ?>
                                <p class="text-gray-600">Henüz kayıtlı adresiniz yok.</p>
                                <a href="/profile/addresses" class="mt-4 inline-block rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white hover:bg-primary/90">Adres Ekle</a>
                            <?php endif; ?>
                        </div>

                        <!-- Payment Method -->
                        <div class="rounded-lg bg-white p-6 shadow-sm">
                            <h2 class="mb-4 text-lg font-semibold text-gray-900">Ödeme Yöntemi</h2>
                            
                            <div class="space-y-3">
                                <label class="flex cursor-pointer items-center gap-4 rounded-lg border border-gray-200 p-4 hover:border-primary">
                                    <input type="radio" name="payment_method" value="card" class="text-primary" checked required>
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900">💳 Kredi/Banka Kartı</p>
                                        <p class="text-sm text-gray-600">Güvenli ödeme ile hemen öde</p>
                                    </div>
                                </label>
                                
                                <label class="flex cursor-pointer items-center gap-4 rounded-lg border border-gray-200 p-4 hover:border-primary">
                                    <input type="radio" name="payment_method" value="eft" class="text-primary" required>
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900">🏦 Havale/EFT</p>
                                        <p class="text-sm text-gray-600">Banka havalesi ile ödeme</p>
                                    </div>
                                </label>
                                
                                <label class="flex cursor-pointer items-center gap-4 rounded-lg border border-gray-200 p-4 hover:border-primary">
                                    <input type="radio" name="payment_method" value="cod" class="text-primary" required>
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900">📦 Kapıda Ödeme</p>
                                        <p class="text-sm text-gray-600">Teslimat sırasında nakit ödeme</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Order Notes -->
                        <div class="rounded-lg bg-white p-6 shadow-sm">
                            <h2 class="mb-4 text-lg font-semibold text-gray-900">Sipariş Notu (Opsiyonel)</h2>
                            <textarea 
                                name="notes" 
                                rows="3" 
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                                placeholder="Özel talepleriniz varsa buraya yazabilirsiniz..."
                            ></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="w-full rounded-lg bg-primary px-6 py-4 text-lg font-bold text-white shadow-lg transition hover:bg-primary/90"
                        >
                            Siparişi Tamamla
                        </button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 rounded-lg bg-white p-6 shadow-sm">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900">Sipariş Özeti</h2>
                        
                        <div class="space-y-3">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="flex gap-3">
                                    <div class="h-16 w-16 flex-shrink-0 rounded-lg bg-gray-100"></div>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($item['product']->title) ?></p>
                                        <p class="text-sm text-gray-600"><?= $item['quantity'] ?> adet</p>
                                    </div>
                                    <p class="text-sm font-semibold text-gray-900"><?= number_format($item['total'], 2) ?> ₺</p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="my-4 border-t border-gray-200"></div>

                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Ara Toplam:</span>
                                <span class="font-medium text-gray-900"><?= number_format($total, 2) ?> ₺</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Kargo:</span>
                                <span class="font-medium text-gray-900">
                                    <?= $shipping_amount > 0 ? number_format($shipping_amount, 2) . ' ₺' : 'Ücretsiz' ?>
                                </span>
                            </div>
                            <div class="my-2 border-t border-gray-200"></div>
                            <div class="flex justify-between">
                                <span class="text-lg font-semibold text-gray-900">Toplam:</span>
                                <span class="text-lg font-bold text-primary"><?= number_format($grand_total, 2) ?> ₺</span>
                            </div>
                        </div>

                        <div class="mt-4 rounded-lg bg-green-50 p-3">
                            <p class="text-xs text-green-800">🔒 Güvenli ödeme SSL sertifikası ile korunmaktadır</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

