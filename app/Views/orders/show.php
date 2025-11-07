<?php
\Core\View::layout('layouts/app', [
    'title' => 'Sipariş Detayı #' . ($order->order_number ?? ''),
    'site_name' => 'PetShop Marketplace',
    'site_description' => 'Sipariş detayları',
    'user' => \Core\Auth::user()
]);
?>

<div class="bg-gray-50 py-12">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li><a href="/" class="text-gray-700 hover:text-primary">Ana Sayfa</a></li>
                <li><span class="mx-2 text-gray-400">/</span></li>
                <li><a href="/orders" class="text-gray-700 hover:text-primary">Siparişlerim</a></li>
                <li><span class="mx-2 text-gray-400">/</span></li>
                <li class="text-gray-500">#<?= htmlspecialchars($order->order_number ?? '') ?></li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Sipariş #<?= htmlspecialchars($order->order_number ?? '') ?></h1>
                <p class="mt-1 text-sm text-gray-600"><?= date('d.m.Y H:i', strtotime($order->created_at ?? 'now')) ?></p>
            </div>
            <?= \Core\Helper::statusBadge($order->status ?? 'pending', 'order') ?>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Order Items -->
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900">Sipariş Kalemleri</h2>
                    
                    <div class="space-y-4">
                        <?php foreach ($order_items as $item): ?>
                            <div class="flex gap-4 border-b border-gray-200 pb-4 last:border-0">
                                <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-lg bg-gray-100">
                                    <?php if (isset($item['product'])): ?>
                                        <img src="<?= \Core\Helper::productImage($item['product']) ?>" alt="" class="h-full w-full object-cover">
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-medium text-gray-900"><?= htmlspecialchars($item['product_title'] ?? 'Ürün') ?></h3>
                                    <p class="text-sm text-gray-600">SKU: <?= htmlspecialchars($item['product_sku'] ?? 'N/A') ?></p>
                                    <p class="text-sm text-gray-600">Adet: <?= $item['quantity'] ?? 0 ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900"><?= \Core\Helper::formatPrice($item['price'] ?? 0) ?></p>
                                    <p class="text-sm text-gray-600">Toplam: <?= \Core\Helper::formatPrice($item['total'] ?? 0) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Shipping Address -->
                <?php if (isset($shipping_address)): ?>
                    <div class="rounded-lg bg-white p-6 shadow-sm">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900">Teslimat Adresi</h2>
                        <div class="text-gray-700">
                            <p class="font-medium"><?= htmlspecialchars($shipping_address->title ?? 'Adres') ?></p>
                            <p><?= htmlspecialchars($shipping_address->address ?? '') ?></p>
                            <p><?= htmlspecialchars($shipping_address->district ?? '') ?>, <?= htmlspecialchars($shipping_address->city ?? '') ?></p>
                            <p><?= htmlspecialchars($shipping_address->postal_code ?? '') ?></p>
                            <p class="mt-2">📞 <?= \Core\Helper::formatPhone($shipping_address->phone ?? '') ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">
                    <!-- Totals -->
                    <div class="rounded-lg bg-white p-6 shadow-sm">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900">Sipariş Özeti</h2>
                        
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Ara Toplam:</span>
                                <span class="font-medium"><?= \Core\Helper::formatPrice(($order->total_amount ?? 0) - ($order->shipping_amount ?? 0)) ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Kargo:</span>
                                <span class="font-medium"><?= \Core\Helper::formatPrice($order->shipping_amount ?? 0) ?></span>
                            </div>
                            <?php if (isset($order->tax_amount) && $order->tax_amount > 0): ?>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">KDV:</span>
                                    <span class="font-medium"><?= \Core\Helper::formatPrice($order->tax_amount) ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if (isset($order->discount_amount) && $order->discount_amount > 0): ?>
                                <div class="flex justify-between text-sm text-green-600">
                                    <span>İndirim:</span>
                                    <span class="font-medium">-<?= \Core\Helper::formatPrice($order->discount_amount) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="border-t border-gray-200 pt-2"></div>
                            <div class="flex justify-between">
                                <span class="font-semibold text-gray-900">Toplam:</span>
                                <span class="text-xl font-bold text-primary"><?= \Core\Helper::formatPrice($order->total_amount ?? 0) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Order Info -->
                    <div class="rounded-lg bg-white p-6 shadow-sm">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900">Sipariş Bilgileri</h2>
                        
                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="text-gray-600">Ödeme Yöntemi:</p>
                                <p class="font-medium text-gray-900">
                                    <?php
                                    $methods = ['card' => '💳 Kredi Kartı', 'eft' => '🏦 Havale/EFT', 'cod' => '📦 Kapıda Ödeme'];
                                    echo $methods[$order->payment_method ?? 'card'] ?? 'Kredi Kartı';
                                    ?>
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-600">Ödeme Durumu:</p>
                                <p><?= \Core\Helper::statusBadge($order->payment_status ?? 'pending', 'payment') ?></p>
                            </div>
                            <?php if (isset($order->notes) && !empty($order->notes)): ?>
                                <div>
                                    <p class="text-gray-600">Sipariş Notu:</p>
                                    <p class="text-gray-900"><?= htmlspecialchars($order->notes) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <?php if (isset($order->status) && $order->status === 'pending'): ?>
                        <form method="POST" action="/orders/<?= $order->id ?>/cancel">
                            <input type="hidden" name="_token" value="<?= \Core\CSRF::getToken() ?>">
                            <button type="submit" class="w-full rounded-lg border-2 border-red-600 bg-white px-4 py-3 font-semibold text-red-600 transition hover:bg-red-50">
                                Siparişi İptal Et
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

