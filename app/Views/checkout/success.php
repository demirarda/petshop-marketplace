<?php
\Core\View::layout('layouts/app', [
    'title' => 'Sipariş Tamamlandı - PetShop Marketplace',
    'site_name' => 'PetShop Marketplace',
    'site_description' => 'Siparişiniz başarıyla alındı',
    'user' => \Core\Auth::user()
]);
?>

<div class="bg-gray-50 py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-lg bg-white p-8 shadow-lg text-center">
            <!-- Success Icon -->
            <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-green-100">
                <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <!-- Success Message -->
            <h1 class="mb-2 text-3xl font-bold text-gray-900">Siparişiniz Alındı!</h1>
            <p class="mb-6 text-gray-600">Teşekkür ederiz. Siparişiniz başarıyla oluşturuldu.</p>

            <!-- Order Details -->
            <div class="mb-6 rounded-lg bg-gray-50 p-6">
                <div class="grid grid-cols-2 gap-4 text-left">
                    <div>
                        <p class="text-sm text-gray-600">Sipariş Numarası:</p>
                        <p class="font-semibold text-gray-900"><?= htmlspecialchars($order->order_number ?? 'N/A') ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Sipariş Tarihi:</p>
                        <p class="font-semibold text-gray-900"><?= date('d.m.Y H:i', strtotime($order->created_at ?? 'now')) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Ödeme Yöntemi:</p>
                        <p class="font-semibold text-gray-900">
                            <?php
                            $methods = [
                                'card' => 'Kredi Kartı',
                                'eft' => 'Havale/EFT',
                                'cod' => 'Kapıda Ödeme'
                            ];
                            echo $methods[$order->payment_method ?? 'card'] ?? 'Kredi Kartı';
                            ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Toplam Tutar:</p>
                        <p class="text-lg font-bold text-primary"><?= number_format($order->total_amount ?? 0, 2) ?> ₺</p>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="mb-6 rounded-lg bg-blue-50 p-4 text-left">
                <p class="text-sm text-blue-800">
                    <strong>📧 E-posta Gönderildi:</strong><br>
                    Sipariş detaylarınız e-posta adresinize gönderildi. Siparişinizi "Siparişlerim" sayfasından takip edebilirsiniz.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a 
                    href="/orders/<?= $order->id ?? '' ?>" 
                    class="rounded-lg border-2 border-primary bg-primary px-6 py-3 font-semibold text-white transition hover:bg-primary/90"
                >
                    Sipariş Detayları
                </a>
                <a 
                    href="/orders" 
                    class="rounded-lg border-2 border-gray-300 bg-white px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-50"
                >
                    Siparişlerim
                </a>
                <a 
                    href="/products" 
                    class="rounded-lg border-2 border-gray-300 bg-white px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-50"
                >
                    Alışverişe Devam
                </a>
            </div>

            <!-- Additional Info -->
            <div class="mt-8 border-t border-gray-200 pt-6">
                <p class="text-sm text-gray-600">
                    Sorularınız için: 
                    <a href="mailto:destek@petshop.com" class="text-primary hover:underline">destek@petshop.com</a> | 
                    <a href="tel:+905551234567" class="text-primary hover:underline">0555 123 45 67</a>
                </p>
            </div>
        </div>
    </div>
</div>

