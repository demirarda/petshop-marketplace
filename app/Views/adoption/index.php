<div class="flex-grow bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-8">
                <div class="space-y-2">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white">Sahiplendirme İlanları</h1>
                    <p class="text-gray-600 dark:text-gray-300 max-w-2xl">
                        Sevimli dostlarımıza yeni bir yuva bulun. Platformumuzda tüm sahiplendirmeler tamamen ücretsizdir.
                    </p>
                </div>
                <?php if (\Core\Auth::check() && \Core\Auth::isCustomer()): ?>
                    <a href="/adoption/create" class="flex-shrink-0 bg-green-600 text-white font-bold py-2 px-6 rounded-lg shadow-md hover:bg-green-700 transition-all duration-200 ease-in-out self-start md:self-center">
                        <i class="fas fa-plus-circle mr-2"></i>İlan Oluştur
                    </a>
                <?php endif; ?>
            </div>

            <!-- Statistics -->
            <?php if (!empty($stats)): ?>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 text-center">
                    <div class="text-2xl font-bold text-gray-900 dark:text-white"><?= $stats['total'] ?? 0 ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Toplam İlan</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 text-center">
                    <div class="text-2xl font-bold text-blue-600"><?= $stats['dogs'] ?? 0 ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Köpek</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 text-center">
                    <div class="text-2xl font-bold text-orange-600"><?= $stats['cats'] ?? 0 ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kedi</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 text-center">
                    <div class="text-2xl font-bold text-yellow-600"><?= $stats['birds'] ?? 0 ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Kuş</div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 text-center">
                    <div class="text-2xl font-bold text-green-600"><?= $stats['total'] ?? 0 ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">Tümü Ücretsiz</div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Search and Filters -->
            <div class="bg-white dark:bg-card-dark p-6 rounded-xl shadow-sm mb-8">
                <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500">search</span>
                        <input name="search" value="<?= htmlspecialchars($filters['search'] ?? '') ?>" class="w-full pl-10 pr-4 py-2 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-green-500 focus:border-green-500" placeholder="İsim, cins ara..." type="text"/>
                    </div>
                    <select name="pet_type" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-green-500 focus:border-green-500">
                        <option value="">Hayvan Türü</option>
                        <option value="dog" <?= ($filters['pet_type'] ?? '') === 'dog' ? 'selected' : '' ?>>Köpek</option>
                        <option value="cat" <?= ($filters['pet_type'] ?? '') === 'cat' ? 'selected' : '' ?>>Kedi</option>
                        <option value="bird" <?= ($filters['pet_type'] ?? '') === 'bird' ? 'selected' : '' ?>>Kuş</option>
                        <option value="fish" <?= ($filters['pet_type'] ?? '') === 'fish' ? 'selected' : '' ?>>Balık</option>
                        <option value="other" <?= ($filters['pet_type'] ?? '') === 'other' ? 'selected' : '' ?>>Diğer</option>
                    </select>
                    <select name="location" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-green-500 focus:border-green-500">
                        <option value="">Şehir</option>
                        <option value="İstanbul" <?= ($filters['location'] ?? '') === 'İstanbul' ? 'selected' : '' ?>>İstanbul</option>
                        <option value="Ankara" <?= ($filters['location'] ?? '') === 'Ankara' ? 'selected' : '' ?>>Ankara</option>
                        <option value="İzmir" <?= ($filters['location'] ?? '') === 'İzmir' ? 'selected' : '' ?>>İzmir</option>
                        <option value="Antalya" <?= ($filters['location'] ?? '') === 'Antalya' ? 'selected' : '' ?>>Antalya</option>
                        <option value="Bursa" <?= ($filters['location'] ?? '') === 'Bursa' ? 'selected' : '' ?>>Bursa</option>
                    </select>
                    <!-- Ücret filtresi kaldırıldı - Tüm sahiplendirmeler ücretsiz -->
                    <select name="gender" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-green-500 focus:border-green-500">
                        <option value="">Cinsiyet</option>
                        <option value="male" <?= ($filters['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Erkek</option>
                        <option value="female" <?= ($filters['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Dişi</option>
                    </select>
                    <button type="submit" class="col-span-full sm:col-span-1 lg:col-span-5 bg-green-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-filter mr-2"></i>Filtrele
                    </button>
                </form>
            </div>

            <!-- Adoptions Grid -->
            <?php if (empty($adoptions)): ?>
                <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-xl shadow-sm">
                    <i class="fas fa-heart text-6xl text-gray-300 mb-4 block"></i>
                    <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">Sahiplendirme ilanı bulunamadı</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">Henüz sahiplendirme ilanı yok. İlk ilanı siz verin!</p>
                    <?php if (\Core\Auth::check() && \Core\Auth::isCustomer()): ?>
                        <a href="/adoption/create" class="inline-block bg-green-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-plus-circle mr-2"></i>İlan Oluştur
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <?php foreach ($adoptions as $adoption): ?>
                        <div class="bg-white dark:bg-card-dark rounded-xl shadow-sm overflow-hidden group hover:shadow-lg transition-shadow">
                            <div class="relative">
                                <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center overflow-hidden">
                                    <?php if (!empty($adoption['photo_path'])): ?>
                                        <img src="/uploads/adoptions/<?= htmlspecialchars($adoption['photo_path']) ?>" 
                                             alt="<?= htmlspecialchars($adoption['title']) ?>" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    <?php else: ?>
                                        <i class="fas fa-heart text-6xl text-gray-400 dark:text-gray-500"></i>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($adoption['is_urgent'])): ?>
                                <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full flex items-center gap-1">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <span>Acil</span>
                                </div>
                                <?php endif; ?>
                                <div class="absolute top-3 right-3 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                                    <i class="fas fa-heart mr-1"></i>Ücretsiz
                                </div>
                            </div>
                            <div class="p-4 space-y-3">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-1">
                                    <a href="/adoption/<?= $adoption['id'] ?>" class="hover:text-green-600 transition-colors">
                                        <?= htmlspecialchars($adoption['title']) ?>
                                    </a>
                                </h3>
                                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-paw text-green-600"></i>
                                        <span><?= ucfirst($adoption['pet_type']) ?><?= !empty($adoption['breed']) ? ' - ' . htmlspecialchars($adoption['breed']) : '' ?></span>
                                    </div>
                                    <?php if (!empty($adoption['age_months'])): ?>
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-birthday-cake text-green-600"></i>
                                        <span><?= $adoption['age_months'] < 12 ? $adoption['age_months'] . ' Ay' : floor($adoption['age_months'] / 12) . ' Yaş' ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-map-marker-alt text-green-600"></i>
                                        <span><?= htmlspecialchars($adoption['location']) ?></span>
                                    </div>
                                    <?php if (!empty($adoption['description'])): ?>
                                        <p class="text-gray-500 dark:text-gray-400 text-xs line-clamp-2 mt-2">
                                            <?= htmlspecialchars(substr($adoption['description'], 0, 100)) ?>...
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-gray-200 dark:border-gray-700">
                                    <span class="text-xs text-gray-500 dark:text-gray-500">
                                        <i class="fas fa-eye mr-1"></i><?= $adoption['view_count'] ?? 0 ?>
                                    </span>
                                    <a class="text-sm font-semibold text-green-600 hover:text-green-700 hover:underline" href="/adoption/<?= $adoption['id'] ?>">
                                        Detayları Gör <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

