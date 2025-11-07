<div class="flex-grow bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <div class="max-w-5xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="mb-6 text-sm text-gray-600 dark:text-gray-400">
                <a href="/" class="hover:text-primary">Ana Sayfa</a> / 
                <a href="/adoption" class="hover:text-primary">Sahiplendirme</a> / 
                <span class="text-gray-900 dark:text-white">İlan Detayı</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Image Gallery -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                        <div class="relative w-full h-96 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                            <?php if (!empty($adoption['photo_path'])): ?>
                                <img id="main-image" src="/uploads/adoptions/<?= htmlspecialchars($adoption['photo_path']) ?>" 
                                     alt="<?= htmlspecialchars($adoption['title']) ?>" 
                                     class="w-full h-full object-cover">
                            <?php else: ?>
                                <i class="fas fa-heart text-8xl text-gray-400 dark:text-gray-500"></i>
                            <?php endif; ?>
                            <?php if (!empty($adoption['is_urgent'])): ?>
                            <div class="absolute top-4 left-4 bg-red-500 text-white px-4 py-2 rounded-full font-bold flex items-center gap-2">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Acil Sahiplendirme</span>
                            </div>
                            <?php endif; ?>
                            <div class="absolute top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-full font-bold flex items-center gap-2">
                                <i class="fas fa-heart"></i>
                                <span>Ücretsiz</span>
                            </div>
                        </div>
                        
                        <?php
                        $additionalPhotos = !empty($adoption['additional_photos']) ? json_decode($adoption['additional_photos'], true) : [];
                        if (!empty($additionalPhotos) || !empty($adoption['photo_path'])): ?>
                        <div class="p-4 flex gap-2 overflow-x-auto">
                            <?php if (!empty($adoption['photo_path'])): ?>
                            <img src="/uploads/adoptions/<?= htmlspecialchars($adoption['photo_path']) ?>" 
                                 onclick="document.getElementById('main-image').src = this.src"
                                 class="w-20 h-20 object-cover rounded-lg cursor-pointer border-2 border-green-500 opacity-75 hover:opacity-100 transition">
                            <?php endif; ?>
                            <?php foreach ($additionalPhotos as $photo): ?>
                            <img src="/uploads/adoptions/<?= htmlspecialchars($photo) ?>" 
                                 onclick="document.getElementById('main-image').src = this.src"
                                 class="w-20 h-20 object-cover rounded-lg cursor-pointer border-2 border-gray-300 hover:border-green-500 transition">
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Title and Basic Info -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                            <?= htmlspecialchars($adoption['title']) ?>
                        </h1>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            <div class="text-center p-3 bg-green-50 dark:bg-gray-700 rounded-lg">
                                <i class="fas fa-paw text-green-600 text-xl mb-2"></i>
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                    <?= ucfirst($adoption['pet_type']) ?>
                                </div>
                                <?php if (!empty($adoption['breed'])): ?>
                                <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                    <?= htmlspecialchars($adoption['breed']) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!empty($adoption['age_months'])): ?>
                            <div class="text-center p-3 bg-green-50 dark:bg-gray-700 rounded-lg">
                                <i class="fas fa-birthday-cake text-green-600 text-xl mb-2"></i>
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                    <?= $adoption['age_months'] < 12 ? $adoption['age_months'] . ' Ay' : floor($adoption['age_months'] / 12) . ' Yaş' ?>
                                </div>
                                <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">Yaş</div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="text-center p-3 bg-green-50 dark:bg-gray-700 rounded-lg">
                                <i class="fas fa-venus-mars text-green-600 text-xl mb-2"></i>
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                    <?= $adoption['gender'] === 'male' ? 'Erkek' : ($adoption['gender'] === 'female' ? 'Dişi' : 'Bilinmiyor') ?>
                                </div>
                                <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">Cinsiyet</div>
                            </div>
                            
                            <div class="text-center p-3 bg-green-50 dark:bg-gray-700 rounded-lg">
                                <i class="fas fa-map-marker-alt text-green-600 text-xl mb-2"></i>
                                <div class="text-sm font-semibold text-gray-900 dark:text-white line-clamp-1">
                                    <?= htmlspecialchars($adoption['location']) ?>
                                </div>
                                <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">Lokasyon</div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Açıklama</h2>
                            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">
                                <?= nl2br(htmlspecialchars($adoption['description'])) ?>
                            </p>
                        </div>

                        <!-- Health Info -->
                        <?php if (!empty($adoption['health_info'])): ?>
                        <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                            <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-2 flex items-center gap-2">
                                <i class="fas fa-heartbeat"></i>
                                Sağlık Bilgileri
                            </h3>
                            <p class="text-blue-800 dark:text-blue-200 whitespace-pre-wrap">
                                <?= nl2br(htmlspecialchars($adoption['health_info'])) ?>
                            </p>
                        </div>
                        <?php endif; ?>

                        <!-- Care Requirements -->
                        <?php if (!empty($adoption['care_requirements'])): ?>
                        <div class="mb-6 p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800">
                            <h3 class="text-lg font-semibold text-yellow-900 dark:text-yellow-100 mb-2 flex items-center gap-2">
                                <i class="fas fa-info-circle"></i>
                                Özel Bakım İhtiyaçları
                            </h3>
                            <p class="text-yellow-800 dark:text-yellow-200 whitespace-pre-wrap">
                                <?= nl2br(htmlspecialchars($adoption['care_requirements'])) ?>
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Contact Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 sticky top-4">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">İletişim Bilgileri</h2>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-green-600 dark:text-green-400"></i>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">İlan Sahibi</div>
                                    <div class="font-semibold text-gray-900 dark:text-white">
                                        <?= htmlspecialchars($adoption['owner_name'] ?? 'Bilinmiyor') ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                                    <i class="fas fa-phone text-green-600 dark:text-green-400"></i>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Telefon</div>
                                    <a href="tel:<?= htmlspecialchars($adoption['contact_phone']) ?>" class="font-semibold text-green-600 hover:text-green-700 dark:text-green-400">
                                        <?= htmlspecialchars($adoption['contact_phone']) ?>
                                    </a>
                                </div>
                            </div>
                            
                            <?php if (!empty($adoption['contact_email'])): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                                    <i class="fas fa-envelope text-green-600 dark:text-green-400"></i>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">E-posta</div>
                                    <a href="mailto:<?= htmlspecialchars($adoption['contact_email']) ?>" class="font-semibold text-green-600 hover:text-green-700 dark:text-green-400 text-sm break-all">
                                        <?= htmlspecialchars($adoption['contact_email']) ?>
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="space-y-3">
                            <a href="tel:<?= htmlspecialchars($adoption['contact_phone']) ?>" 
                               class="w-full bg-green-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-700 transition text-center block">
                                <i class="fas fa-phone mr-2"></i>Ara
                            </a>
                            <?php if (!empty($adoption['contact_email'])): ?>
                            <a href="mailto:<?= htmlspecialchars($adoption['contact_email']) ?>?subject=Sahiplendirme İlanı: <?= urlencode($adoption['title']) ?>" 
                               class="w-full bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 font-bold py-3 px-6 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/30 transition text-center block border border-green-200 dark:border-green-800">
                                <i class="fas fa-envelope mr-2"></i>E-posta Gönder
                            </a>
                            <?php endif; ?>
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span><i class="fas fa-eye mr-1"></i>Görüntülenme</span>
                                <span class="font-semibold"><?= $adoption['view_count'] ?? 0 ?></span>
                            </div>
                            <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400 mt-2">
                                <span><i class="fas fa-calendar mr-1"></i>Yayın Tarihi</span>
                                <span class="font-semibold"><?= date('d.m.Y', strtotime($adoption['created_at'])) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Similar Adoptions -->
                    <?php if (!empty($similar) && count($similar) > 0): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Benzer İlanlar</h2>
                        <div class="space-y-4">
                            <?php foreach (array_slice($similar, 0, 3) as $similarAdoption): ?>
                            <a href="/adoption/<?= $similarAdoption['id'] ?>" class="block group">
                                <div class="flex gap-4">
                                    <div class="w-20 h-20 bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden flex-shrink-0">
                                        <?php if (!empty($similarAdoption['photo_path'])): ?>
                                            <img src="/uploads/adoptions/<?= htmlspecialchars($similarAdoption['photo_path']) ?>" 
                                                 alt="<?= htmlspecialchars($similarAdoption['title']) ?>" 
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                        <?php else: ?>
                                            <i class="fas fa-heart text-gray-400 w-full h-full flex items-center justify-center"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-green-600 transition line-clamp-1">
                                            <?= htmlspecialchars($similarAdoption['title']) ?>
                                        </h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                            <?= ucfirst($similarAdoption['pet_type']) ?>
                                            <?php if (!empty($similarAdoption['breed'])): ?>
                                                - <?= htmlspecialchars($similarAdoption['breed']) ?>
                                            <?php endif; ?>
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                            <?= htmlspecialchars($similarAdoption['location']) ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

