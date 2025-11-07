<!-- Corporate Homepage -->
<div class="bg-background-light font-display text-gray-800">
    <!-- Hero Section -->
    <section class="relative">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="my-16 flex min-h-[500px] flex-col items-start justify-end rounded-xl bg-cover bg-center p-8 shadow-xl md:p-12" style='background-image: linear-gradient(to top, rgba(0,0,0,0.6), rgba(0,0,0,0.1)), url("https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80");'>
                <div class="max-w-2xl text-left">
                    <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Evcil Hayvanınız İçin En İyisi
                    </h1>
                    <p class="mt-4 text-lg text-white/90">
                        Premium kalitede ürünler, uzman veteriner hizmetleri ve 
                        AI destekli önerilerle evcil hayvanınızın sağlığını koruyun.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="/products/catalog" class="rounded-lg bg-primary px-6 py-3 text-base font-bold text-white shadow-lg transition hover:brightness-110">
                            Ürünleri Keşfet
                        </a>
                        <a href="/appointments" class="rounded-lg bg-background-light px-6 py-3 text-base font-bold text-gray-800 shadow-lg transition hover:bg-gray-200">
                            Veteriner Randevusu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Brand Logos -->
    <section class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="mb-8 text-center text-3xl font-bold tracking-tight text-gray-900">Güvenilen Markalar</h2>
            <div class="flex items-center justify-center gap-8 overflow-x-auto pb-4 [-ms-scrollbar-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <?php if (!empty($trusted_brands)): ?>
                    <?php foreach ($trusted_brands as $brand): ?>
                        <div class="h-24 w-40 flex-shrink-0 rounded-lg bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors">
                            <span class="text-sm font-medium text-gray-600 text-center px-2"><?= htmlspecialchars($brand->name) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback brands if no brands in database -->
                    <div class="h-24 w-40 flex-shrink-0 rounded-lg bg-gray-100 flex items-center justify-center">
                        <span class="text-sm font-medium text-gray-600">Royal Canin</span>
                    </div>
                    <div class="h-24 w-40 flex-shrink-0 rounded-lg bg-gray-100 flex items-center justify-center">
                        <span class="text-sm font-medium text-gray-600">Hills</span>
                    </div>
                    <div class="h-24 w-40 flex-shrink-0 rounded-lg bg-gray-100 flex items-center justify-center">
                        <span class="text-sm font-medium text-gray-600">Purina</span>
                    </div>
                    <div class="h-24 w-40 flex-shrink-0 rounded-lg bg-gray-100 flex items-center justify-center">
                        <span class="text-sm font-medium text-gray-600">Whiskas</span>
                    </div>
                    <div class="h-24 w-40 flex-shrink-0 rounded-lg bg-gray-100 flex items-center justify-center">
                        <span class="text-sm font-medium text-gray-600">Pedigree</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <!-- Featured Categories -->
    <section class="bg-gray-50 py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="mb-12 text-center text-3xl font-bold tracking-tight text-gray-900">Popüler Kategoriler</h2>
            <div class="grid grid-cols-2 gap-6 sm:grid-cols-3 md:grid-cols-6">
                <?php if (!empty($categories)): ?>
                    <?php foreach (array_slice($categories, 0, 6) as $category): ?>
                        <a class="group flex flex-col items-center gap-3" href="/products/catalog?category=<?= $category->id ?>">
                            <div class="aspect-square w-full rounded-full bg-cover bg-center transition-transform group-hover:scale-105 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                                <i class="fas fa-bone text-blue-600 text-2xl"></i>
                            </div>
                            <p class="font-semibold text-gray-800"><?= htmlspecialchars($category->name ?? '') ?></p>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a class="group flex flex-col items-center gap-3" href="/products/catalog?category=dog-food">
                        <div class="aspect-square w-full rounded-full bg-cover bg-center transition-transform group-hover:scale-105 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                            <i class="fas fa-bone text-blue-600 text-2xl"></i>
                        </div>
                        <p class="font-semibold text-gray-800">Köpek Mamaları</p>
                    </a>
                    <a class="group flex flex-col items-center gap-3" href="/products/catalog?category=cat-food">
                        <div class="aspect-square w-full rounded-full bg-cover bg-center transition-transform group-hover:scale-105 bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center">
                            <i class="fas fa-fish text-purple-600 text-2xl"></i>
                        </div>
                        <p class="font-semibold text-gray-800">Kedi Mamaları</p>
                    </a>
                    <a class="group flex flex-col items-center gap-3" href="/products/catalog?category=toys">
                        <div class="aspect-square w-full rounded-full bg-cover bg-center transition-transform group-hover:scale-105 bg-gradient-to-br from-orange-100 to-orange-200 flex items-center justify-center">
                            <i class="fas fa-dog text-orange-600 text-2xl"></i>
                        </div>
                        <p class="font-semibold text-gray-800">Oyuncaklar</p>
                    </a>
                    <a class="group flex flex-col items-center gap-3" href="/products/catalog?category=grooming">
                        <div class="aspect-square w-full rounded-full bg-cover bg-center transition-transform group-hover:scale-105 bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center">
                            <i class="fas fa-cut text-green-600 text-2xl"></i>
                        </div>
                        <p class="font-semibold text-gray-800">Grooming</p>
                    </a>
                    <a class="group flex flex-col items-center gap-3" href="/products/catalog?category=health">
                        <div class="aspect-square w-full rounded-full bg-cover bg-center transition-transform group-hover:scale-105 bg-gradient-to-br from-red-100 to-red-200 flex items-center justify-center">
                            <i class="fas fa-pills text-red-600 text-2xl"></i>
                        </div>
                        <p class="font-semibold text-gray-800">Sağlık & Wellness</p>
                    </a>
                    <a class="group flex flex-col items-center gap-3" href="/products/catalog?category=accessories">
                        <div class="aspect-square w-full rounded-full bg-cover bg-center transition-transform group-hover:scale-105 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                            <i class="fas fa-plus text-gray-600 text-2xl"></i>
                        </div>
                        <p class="font-semibold text-gray-800">Aksesuarlar</p>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <!-- Featured Products -->
    <section class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="mb-12 text-center text-3xl font-bold tracking-tight text-gray-900">Öne Çıkan Ürünler</h2>
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="group flex flex-col gap-4">
                    <div class="aspect-square w-full overflow-hidden rounded-lg bg-cover bg-center bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                        <i class="fas fa-bone text-blue-600 text-4xl"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 group-hover:text-primary">Premium Köpek Maması</p>
                        <p class="text-sm text-gray-600">Yüksek kaliteli köpek beslenmesi</p>
                    </div>
                </div>
                <div class="group flex flex-col gap-4">
                    <div class="aspect-square w-full overflow-hidden rounded-lg bg-cover bg-center bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center">
                        <i class="fas fa-fish text-purple-600 text-4xl"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 group-hover:text-primary">Gurme Kedi Maması</p>
                        <p class="text-sm text-gray-600">Lezzetli ve besleyici kedi maması</p>
                    </div>
                </div>
                <div class="group flex flex-col gap-4">
                    <div class="aspect-square w-full overflow-hidden rounded-lg bg-cover bg-center bg-gradient-to-br from-orange-100 to-orange-200 flex items-center justify-center">
                        <i class="fas fa-dog text-orange-600 text-4xl"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 group-hover:text-primary">İnteraktif Köpek Oyuncağı</p>
                        <p class="text-sm text-gray-600">Aktif köpekler için eğlenceli oyuncak</p>
                    </div>
                </div>
                <div class="group flex flex-col gap-4">
                    <div class="aspect-square w-full overflow-hidden rounded-lg bg-cover bg-center bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center">
                        <i class="fas fa-cut text-green-600 text-4xl"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 group-hover:text-primary">Lüks Grooming Seti</p>
                        <p class="text-sm text-gray-600">Evcil hayvanınızı şımartacak set</p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-8">
                <a href="/products/catalog" class="rounded-lg bg-primary px-6 py-3 text-base font-bold text-white shadow-lg transition hover:brightness-110">
                    Tüm Ürünleri Keşfet
                </a>
            </div>
        </div>
    </section>
    
    <!-- Main Features Grid (2x2) -->
    <section class="bg-gray-50 py-16 sm:py-24">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <h2 class="mb-12 text-center text-3xl font-bold tracking-tight text-gray-900">Ana Hizmetlerimiz</h2>
            <div class="grid grid-cols-2 gap-6">
                <!-- Satış Platform -->
                <a href="/products" class="group flex flex-col items-center justify-center p-6 cursor-pointer hover:scale-105 transition-all duration-200 bg-white rounded-2xl shadow-lg hover:shadow-xl border-2 border-transparent hover:border-blue-500">
                    <div class="aspect-square w-24 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-4 shadow-lg group-hover:shadow-xl transition-shadow">
                        <i class="fas fa-store text-white text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition-colors">Satış Platform</h3>
                    <p class="text-sm text-gray-600 text-center mt-2">Ürünler ve hizmetler</p>
                </a>
                
                <!-- Veteriner Hizmeti -->
                <a href="/appointments" class="group flex flex-col items-center justify-center p-6 cursor-pointer hover:scale-105 transition-all duration-200 bg-white rounded-2xl shadow-lg hover:shadow-xl border-2 border-transparent hover:border-green-500">
                    <div class="aspect-square w-24 rounded-xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center mb-4 shadow-lg group-hover:shadow-xl transition-shadow">
                        <i class="fas fa-stethoscope text-white text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg group-hover:text-green-600 transition-colors">Veteriner Hizmeti</h3>
                    <p class="text-sm text-gray-600 text-center mt-2">Randevu ve sağlık</p>
                </a>
                
                <!-- Kayıp Pet -->
                <a href="/lost-pets" class="group flex flex-col items-center justify-center p-6 cursor-pointer hover:scale-105 transition-all duration-200 bg-white rounded-2xl shadow-lg hover:shadow-xl border-2 border-transparent hover:border-orange-500">
                    <div class="aspect-square w-24 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center mb-4 shadow-lg group-hover:shadow-xl transition-shadow">
                        <i class="fas fa-search text-white text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg group-hover:text-orange-600 transition-colors">Kayıp Pet</h3>
                    <p class="text-sm text-gray-600 text-center mt-2">Bulma ve buldurma</p>
                </a>
                
                <!-- Çiftleştirme -->
                <a href="/breeding" class="group flex flex-col items-center justify-center p-6 cursor-pointer hover:scale-105 transition-all duration-200 bg-white rounded-2xl shadow-lg hover:shadow-xl border-2 border-transparent hover:border-purple-500">
                    <div class="aspect-square w-24 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center mb-4 shadow-lg group-hover:shadow-xl transition-shadow">
                        <i class="fas fa-heart text-white text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg group-hover:text-purple-600 transition-colors">Çiftleştirme</h3>
                    <p class="text-sm text-gray-600 text-center mt-2">Kayıtlı üretim</p>
                </a>
            </div>
            
            <!-- A1 Special Feature -->
            <div class="mt-8 flex justify-center">
                <a href="/ai" class="group flex flex-col items-center justify-center p-6 cursor-pointer hover:scale-105 transition-all duration-200 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl shadow-lg hover:shadow-xl w-full max-w-md">
                    <div class="aspect-square w-24 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center mb-4 shadow-lg group-hover:shadow-xl transition-shadow">
                        <span class="text-white text-4xl font-bold">A1</span>
                    </div>
                    <h3 class="font-bold text-white text-xl">AI Asistan</h3>
                    <p class="text-sm text-white/90 text-center mt-2">Akıllı destek ve öneriler</p>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Additional Services Section -->
    <section class="py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="mb-12 text-center text-3xl font-bold tracking-tight text-gray-900">Diğer Hizmetlerimiz</h2>
            <div class="grid grid-cols-2 gap-6 sm:grid-cols-4">
                <a href="/products/catalog" class="group flex flex-col items-center gap-3 p-4 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-red-100 to-red-200 flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-red-600 text-2xl"></i>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm text-center">Alışveriş</p>
                </a>
                <a href="/profile/pets" class="group flex flex-col items-center gap-3 p-4 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-yellow-100 to-yellow-200 flex items-center justify-center">
                        <i class="fas fa-paw text-yellow-600 text-2xl"></i>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm text-center">Petlerim</p>
                </a>
                <a href="/orders" class="group flex flex-col items-center gap-3 p-4 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center">
                        <i class="fas fa-box text-indigo-600 text-2xl"></i>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm text-center">Siparişlerim</p>
                </a>
                <a href="/profile" class="group flex flex-col items-center gap-3 p-4 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <i class="fas fa-user text-gray-600 text-2xl"></i>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm text-center">Profil</p>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Newsletter Section -->
    <section class="py-16 sm:py-24">
        <div class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Bültenimize Katılın</h2>
            <p class="mt-4 text-lg text-gray-600">Özel indirimler, pet bakım ipuçları ve daha fazlası için kayıt olun.</p>
            <form class="mt-8 sm:flex sm:justify-center">
                <label class="sr-only" for="email-address">E-posta adresi</label>
                <input autocomplete="email" class="w-full rounded-lg border-gray-300 bg-white px-5 py-3 placeholder-gray-500 shadow-sm focus:border-primary focus:ring-primary sm:max-w-xs" id="email-address" name="email" placeholder="E-posta adresinizi girin" required="" type="email"/>
                <div class="mt-3 rounded-lg shadow sm:ml-3 sm:mt-0 sm:flex-shrink-0">
                    <button class="flex w-full items-center justify-center rounded-lg bg-primary px-5 py-3 text-base font-medium text-white transition hover:brightness-110" type="submit">
                        Abone Ol
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>