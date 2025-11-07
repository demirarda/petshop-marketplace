<!-- Products Landing Page -->
<div class="bg-background-light font-display text-gray-800">
    <!-- Hero Banner -->
    <section class="relative bg-gradient-to-r from-red-500 to-red-600 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center text-white">
                <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                    🛍️ Ürünler & Fırsatlar
                </h1>
                <p class="mt-4 text-xl">
                    En iyi evcil hayvan ürünleri, özel indirimler ve kampanyalar
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="/products/catalog" class="rounded-lg bg-white px-8 py-3 text-lg font-bold text-red-600 shadow-lg transition hover:bg-gray-100">
                        Tüm Ürünleri Gör
                    </a>
                    <a href="#indirimler" class="rounded-lg border-2 border-white px-8 py-3 text-lg font-bold text-white transition hover:bg-white hover:text-red-600">
                        İndirimleri Keşfet
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Discount Banners -->
    <section id="indirimler" class="py-12 bg-gray-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="mb-8 text-center text-3xl font-bold tracking-tight text-gray-900">
                🔥 Özel İndirimler
            </h2>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Banner 1 -->
                <div class="group relative overflow-hidden rounded-xl bg-gradient-to-r from-red-500 to-pink-500 p-8 text-white shadow-xl transition-transform hover:scale-105">
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold">%30 İndirim</h3>
                        <p class="mt-2 text-lg">Köpek Mamalarında</p>
                        <p class="mt-4 text-sm opacity-90">Premium kalitede köpek maması seçenekleri</p>
                        <a href="/products/catalog?category=dog-food" class="mt-4 inline-block rounded-lg bg-white px-6 py-2 text-sm font-bold text-red-600 transition hover:bg-gray-100">
                            Hemen Al
                        </a>
                    </div>
                    <div class="absolute -right-4 -top-4 text-8xl opacity-20">
                        🐕
                    </div>
                </div>

                <!-- Banner 2 -->
                <div class="group relative overflow-hidden rounded-xl bg-gradient-to-r from-blue-500 to-purple-500 p-8 text-white shadow-xl transition-transform hover:scale-105">
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold">%25 İndirim</h3>
                        <p class="mt-2 text-lg">Kedi Mamalarında</p>
                        <p class="mt-4 text-sm opacity-90">Lezzetli ve besleyici kedi maması</p>
                        <a href="/products/catalog?category=cat-food" class="mt-4 inline-block rounded-lg bg-white px-6 py-2 text-sm font-bold text-blue-600 transition hover:bg-gray-100">
                            Hemen Al
                        </a>
                    </div>
                    <div class="absolute -right-4 -top-4 text-8xl opacity-20">
                        🐱
                    </div>
                </div>

                <!-- Banner 3 -->
                <div class="group relative overflow-hidden rounded-xl bg-gradient-to-r from-green-500 to-teal-500 p-8 text-white shadow-xl transition-transform hover:scale-105">
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold">%20 İndirim</h3>
                        <p class="mt-2 text-lg">Oyuncaklarda</p>
                        <p class="mt-4 text-sm opacity-90">Evcil hayvanınız için eğlenceli oyuncaklar</p>
                        <a href="/products/catalog?category=toys" class="mt-4 inline-block rounded-lg bg-white px-6 py-2 text-sm font-bold text-green-600 transition hover:bg-gray-100">
                            Hemen Al
                        </a>
                    </div>
                    <div class="absolute -right-4 -top-4 text-8xl opacity-20">
                        🎾
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Most Visited Products -->
    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">
                    ⭐ En Çok Ziyaret Edilen Ürünler
                </h2>
                <a href="/products/catalog" class="text-primary hover:text-red-600 font-medium">
                    Tümünü Gör →
                </a>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <?php if (!empty($popular_products)): ?>
                    <?php foreach ($popular_products as $product): ?>
                        <?php 
                        $productImage = !empty($product->images) ? $product->images[0] : null;
                        ?>
                        <div class="group rounded-lg bg-white shadow-md transition-shadow hover:shadow-xl">
                            <div class="aspect-square overflow-hidden rounded-t-lg bg-gray-100">
                                <?php if ($productImage): ?>
                                    <img src="<?= htmlspecialchars($productImage->getUrl()) ?>" 
                                         alt="<?= htmlspecialchars($product->title ?? '') ?>" 
                                         class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <?php else: ?>
                                    <div class="flex h-full w-full items-center justify-center">
                                        <i class="fas fa-image text-gray-400 text-4xl"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 group-hover:text-primary line-clamp-2">
                                    <?= htmlspecialchars($product->title ?? '') ?>
                                </h3>
                                <p class="mt-1 text-sm text-gray-600 line-clamp-2">
                                    <?= htmlspecialchars($product->description ?? '') ?>
                                </p>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <?php if ($product->discount_percentage > 0): ?>
                                            <span class="text-lg font-bold text-primary">
                                                ₺<?= number_format($product->price * (1 - $product->discount_percentage / 100), 2) ?>
                                            </span>
                                            <span class="ml-2 text-sm text-gray-500 line-through">
                                                ₺<?= number_format($product->price, 2) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-lg font-bold text-primary">
                                                ₺<?= number_format($product->price, 2) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                        Popüler
                                    </span>
                                </div>
                                <a href="/products/show/<?= $product->id ?>" class="mt-3 block w-full rounded-lg bg-primary px-4 py-2 text-center text-sm font-medium text-white transition hover:bg-red-600">
                                    Detayları Gör
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-star text-gray-400 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Henüz popüler ürün yok</h3>
                        <p class="text-gray-600">En çok ziyaret edilen ürünler burada görünecek.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Trending Products -->
    <section class="py-16 bg-gray-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">
                    🔥 Trend Ürünler
                </h2>
                <a href="/products/catalog?sort=trending" class="text-primary hover:text-red-600 font-medium">
                    Tümünü Gör →
                </a>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php if (!empty($trending_products)): ?>
                    <?php foreach ($trending_products as $product): ?>
                        <?php 
                        $productImage = !empty($product->images) ? $product->images[0] : null;
                        ?>
                        <div class="group rounded-lg bg-white shadow-md transition-shadow hover:shadow-xl">
                            <div class="aspect-square overflow-hidden rounded-t-lg bg-gray-100">
                                <?php if ($productImage): ?>
                                    <img src="<?= htmlspecialchars($productImage->getUrl()) ?>" 
                                         alt="<?= htmlspecialchars($product->title ?? '') ?>" 
                                         class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <?php else: ?>
                                    <div class="flex h-full w-full items-center justify-center">
                                        <i class="fas fa-image text-gray-400 text-4xl"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 group-hover:text-primary line-clamp-2">
                                    <?= htmlspecialchars($product->title ?? '') ?>
                                </h3>
                                <p class="mt-1 text-sm text-gray-600 line-clamp-2">
                                    <?= htmlspecialchars($product->description ?? '') ?>
                                </p>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <?php if ($product->discount_percentage > 0): ?>
                                            <span class="text-lg font-bold text-primary">
                                                ₺<?= number_format($product->price * (1 - $product->discount_percentage / 100), 2) ?>
                                            </span>
                                            <span class="ml-2 text-sm text-gray-500 line-through">
                                                ₺<?= number_format($product->price, 2) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-lg font-bold text-primary">
                                                ₺<?= number_format($product->price, 2) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800">
                                        Trend
                                    </span>
                                </div>
                                <a href="/products/show/<?= $product->id ?>" class="mt-3 block w-full rounded-lg bg-primary px-4 py-2 text-center text-sm font-medium text-white transition hover:bg-red-600">
                                    Detayları Gör
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-fire text-gray-400 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Henüz trend ürün yok</h3>
                        <p class="text-gray-600">En çok aranan ürünler burada görünecek.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Recently Viewed Products (Simulated) -->
    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">
                    👀 Son Gezdiklerim
                </h2>
                <a href="/products/catalog?sort=recent" class="text-primary hover:text-red-600 font-medium">
                    Tümünü Gör →
                </a>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <?php if (!empty($popular_products)): ?>
                    <?php foreach (array_slice($popular_products, 0, 4) as $product): ?>
                        <?php 
                        $productImage = !empty($product->images) ? $product->images[0] : null;
                        ?>
                        <div class="group rounded-lg bg-white shadow-md transition-shadow hover:shadow-xl">
                            <div class="aspect-square overflow-hidden rounded-t-lg bg-gray-100">
                                <?php if ($productImage): ?>
                                    <img src="<?= htmlspecialchars($productImage->getUrl()) ?>" 
                                         alt="<?= htmlspecialchars($product->title ?? '') ?>" 
                                         class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <?php else: ?>
                                    <div class="flex h-full w-full items-center justify-center">
                                        <i class="fas fa-image text-gray-400 text-4xl"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 group-hover:text-primary line-clamp-2">
                                    <?= htmlspecialchars($product->title ?? '') ?>
                                </h3>
                                <p class="mt-1 text-sm text-gray-600 line-clamp-2">
                                    <?= htmlspecialchars($product->description ?? '') ?>
                                </p>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <?php if ($product->discount_percentage > 0): ?>
                                            <span class="text-lg font-bold text-primary">
                                                ₺<?= number_format($product->price * (1 - $product->discount_percentage / 100), 2) ?>
                                            </span>
                                            <span class="ml-2 text-sm text-gray-500 line-through">
                                                ₺<?= number_format($product->price, 2) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-lg font-bold text-primary">
                                                ₺<?= number_format($product->price, 2) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-800">
                                        Son Görülen
                                    </span>
                                </div>
                                <a href="/products/show/<?= $product->id ?>" class="mt-3 block w-full rounded-lg bg-primary px-4 py-2 text-center text-sm font-medium text-white transition hover:bg-red-600">
                                    Tekrar Gör
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-clock text-gray-400 text-6xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Henüz ürün gezmediniz</h3>
                        <p class="text-gray-600">Baktığınız ürünler burada görünecek.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Quick Categories -->
    <section class="py-16 bg-gray-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="mb-8 text-center text-3xl font-bold tracking-tight text-gray-900">
                ⚡ Hızlı Kategori Erişimi
            </h2>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-8">
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <a class="group flex flex-col items-center gap-3 rounded-lg bg-white p-4 shadow-md transition-transform hover:scale-105 hover:shadow-lg" href="/products/catalog?category=<?= $category->id ?>">
                            <div class="aspect-square w-full rounded-full bg-gradient-to-br from-primary/20 to-primary/10 flex items-center justify-center">
                                <i class="fas fa-paw text-primary text-2xl"></i>
                            </div>
                            <p class="text-center font-medium text-gray-800 text-sm">
                                <?= htmlspecialchars($category->name ?? '') ?>
                            </p>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback categories -->
                    <a class="group flex flex-col items-center gap-3 rounded-lg bg-white p-4 shadow-md transition-transform hover:scale-105 hover:shadow-lg" href="/products/catalog?category=dog-food">
                        <div class="aspect-square w-full rounded-full bg-gradient-to-br from-blue-500/20 to-blue-500/10 flex items-center justify-center">
                            <i class="fas fa-bone text-blue-500 text-2xl"></i>
                        </div>
                        <p class="text-center font-medium text-gray-800 text-sm">Köpek Mamaları</p>
                    </a>
                    <a class="group flex flex-col items-center gap-3 rounded-lg bg-white p-4 shadow-md transition-transform hover:scale-105 hover:shadow-lg" href="/products/catalog?category=cat-food">
                        <div class="aspect-square w-full rounded-full bg-gradient-to-br from-purple-500/20 to-purple-500/10 flex items-center justify-center">
                            <i class="fas fa-fish text-purple-500 text-2xl"></i>
                        </div>
                        <p class="text-center font-medium text-gray-800 text-sm">Kedi Mamaları</p>
                    </a>
                    <a class="group flex flex-col items-center gap-3 rounded-lg bg-white p-4 shadow-md transition-transform hover:scale-105 hover:shadow-lg" href="/products/catalog?category=toys">
                        <div class="aspect-square w-full rounded-full bg-gradient-to-br from-orange-500/20 to-orange-500/10 flex items-center justify-center">
                            <i class="fas fa-dog text-orange-500 text-2xl"></i>
                        </div>
                        <p class="text-center font-medium text-gray-800 text-sm">Oyuncaklar</p>
                    </a>
                    <a class="group flex flex-col items-center gap-3 rounded-lg bg-white p-4 shadow-md transition-transform hover:scale-105 hover:shadow-lg" href="/products/catalog?category=grooming">
                        <div class="aspect-square w-full rounded-full bg-gradient-to-br from-green-500/20 to-green-500/10 flex items-center justify-center">
                            <i class="fas fa-cut text-green-500 text-2xl"></i>
                        </div>
                        <p class="text-center font-medium text-gray-800 text-sm">Grooming</p>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-16">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                🎯 Aradığınız Ürünü Bulamadınız mı?
            </h2>
            <p class="mt-4 text-xl text-gray-600">
                Geniş ürün kataloğumuzda aradığınız her şeyi bulabilirsiniz.
            </p>
            <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:justify-center">
                <a href="/products/catalog" class="rounded-lg bg-primary px-8 py-4 text-lg font-bold text-white shadow-lg transition hover:brightness-110">
                    Tüm Ürünleri Keşfet
                </a>
                <a href="/ai/chatbot" class="rounded-lg border-2 border-primary px-8 py-4 text-lg font-bold text-primary transition hover:bg-primary hover:text-white">
                    AI Asistan ile Ara
                </a>
            </div>
        </div>
    </section>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
