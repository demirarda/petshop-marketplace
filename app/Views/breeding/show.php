<!-- Modern Breeding Detail Page -->
<div class="bg-background-light dark:bg-background-dark font-display text-slate-800 dark:text-slate-200">
    <div class="flex flex-col min-h-screen">
        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb" class="text-sm mb-4">
                        <ol class="flex items-center space-x-2">
                            <li><a class="text-slate-500 dark:text-slate-400 hover:text-primary" href="/breeding">Çiftleştirme İlanları</a></li>
                            <li><span class="material-symbols-outlined text-sm text-slate-400">chevron_right</span></li>
                            <li><span class="font-medium text-slate-700 dark:text-slate-300"><?= htmlspecialchars($breedingPost['title'] ?? 'Bilinmiyor') ?></span></li>
                        </ol>
                    </nav>

                    <!-- Pet Card -->
                    <div class="bg-background-light dark:bg-background-dark rounded-xl shadow-lg overflow-hidden">
                        <!-- Pet Image -->
                        <div class="aspect-w-16 aspect-h-9">
                            <?php if (!empty($breedingPost['photo_path'])): ?>
                                <div class="w-full h-full bg-center bg-no-repeat bg-cover" style='background-image: url("<?= htmlspecialchars($breedingPost['photo_path']) ?>");'></div>
                            <?php else: ?>
                                <div class="w-full h-full bg-gray-200 dark:bg-gray-800 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-6xl text-gray-400 dark:text-gray-600">pets</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h1 class="text-3xl font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($breedingPost['title'] ?? 'Bilinmiyor') ?></h1>
                                
                                <!-- Status Badge -->
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $breedingPost['status'] === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : ($breedingPost['status'] === 'sold' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200') ?>">
                                    <?= $breedingPost['status'] === 'active' ? 'Müsait' : ($breedingPost['status'] === 'sold' ? 'Satıldı' : 'Pasif') ?>
                                </span>
                            </div>

                            <!-- Price -->
                            <div class="mb-6">
                                <p class="text-4xl font-bold text-primary">
                                    <?php if ($breedingPost['is_free']): ?>
                                        Ücretsiz
                                    <?php elseif (!empty($breedingPost['price'])): ?>
                                        ₺<?= number_format($breedingPost['price'], 0, ',', '.') ?>
                                    <?php else: ?>
                                        Fiyat Belirtilmemiş
                                    <?php endif; ?>
                                </p>
                            </div>

                            <!-- Pet Details Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 border-t border-slate-200 dark:border-slate-800 pt-6">
                                <div class="flex justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Tür</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200"><?= ucfirst($breedingPost['pet_type'] ?? 'Bilinmiyor') ?></span>
                                </div>
                                
                                <?php if (!empty($breedingPost['breed'])): ?>
                                <div class="flex justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Cins</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200"><?= htmlspecialchars($breedingPost['breed']) ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <div class="flex justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Cinsiyet</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200"><?= $breedingPost['gender'] === 'male' ? 'Erkek' : 'Dişi' ?></span>
                                </div>
                                
                                <?php if (!empty($breedingPost['age_months'])): ?>
                                <div class="flex justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Yaş</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200"><?= round($breedingPost['age_months'] / 12, 1) ?> yaş</span>
                                </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($breedingPost['weight'])): ?>
                                <div class="flex justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Kilo</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200"><?= $breedingPost['weight'] ?> kg</span>
                                </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($breedingPost['color'])): ?>
                                <div class="flex justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Renk</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200"><?= htmlspecialchars($breedingPost['color']) ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <div class="flex justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Lokasyon</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200"><?= htmlspecialchars($breedingPost['location'] ?? 'Belirtilmemiş') ?></span>
                                </div>
                                
                                <div class="flex justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">İlan Tarihi</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200"><?= date('d.m.Y', strtotime($breedingPost['created_at'] ?? 'now')) ?></span>
                                </div>
                            </div>

                            <!-- Description -->
                            <?php if (!empty($breedingPost['description'])): ?>
                            <div class="mt-8 border-t border-slate-200 dark:border-slate-800 pt-6">
                                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Açıklama</h2>
                                <p class="text-slate-600 dark:text-slate-300 leading-relaxed">
                                    <?= nl2br(htmlspecialchars($breedingPost['description'])) ?>
                                </p>
                            </div>
                            <?php endif; ?>

                            <!-- Actions -->
                            <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800 flex items-center gap-4">
                                <?php if (!empty($breedingPost['contact_phone']) || !empty($breedingPost['contact_email'])): ?>
                                <a href="<?= !empty($breedingPost['contact_phone']) ? 'tel:' . htmlspecialchars($breedingPost['contact_phone']) : 'mailto:' . htmlspecialchars($breedingPost['contact_email']) ?>" 
                                   class="flex-1 text-center py-3 px-6 bg-primary text-white font-bold rounded-lg hover:bg-primary/90 transition-colors">
                                    İlan Sahibiyle İletişime Geç
                                </a>
                                <?php endif; ?>
                                
                                <button onclick="sharePost()" 
                                        class="flex items-center gap-2 py-3 px-6 bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-bold rounded-lg hover:bg-slate-300 dark:hover:bg-slate-700 transition-colors">
                                    <span class="material-symbols-outlined">share</span>
                                    Paylaş
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="space-y-8">
                    <!-- Owner Information -->
                    <div class="bg-background-light dark:bg-background-dark p-6 rounded-xl shadow-lg">
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4">İlan Sahibi Bilgileri</h2>
                        <div class="flex items-center gap-4">
                            <div class="h-16 w-16 bg-gray-200 dark:bg-gray-800 rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-2xl text-gray-400 dark:text-gray-600">person</span>
                            </div>
                            <div>
                                <p class="font-bold text-lg text-slate-800 dark:text-slate-100"><?= htmlspecialchars($breedingPost['owner_name'] ?? 'Bilinmiyor') ?></p>
                                <p class="text-sm text-slate-500 dark:text-slate-400">Üye <?= date('Y', strtotime($breedingPost['created_at'] ?? 'now')) ?></p>
                            </div>
                        </div>
                        
                        <?php if (!empty($breedingPost['contact_phone'])): ?>
                        <div class="mt-4">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Telefon</p>
                            <p class="font-medium text-slate-800 dark:text-slate-200"><?= htmlspecialchars($breedingPost['contact_phone']) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($breedingPost['contact_email'])): ?>
                        <div class="mt-4">
                            <p class="text-sm text-slate-500 dark:text-slate-400">E-posta</p>
                            <p class="font-medium text-slate-800 dark:text-slate-200"><?= htmlspecialchars($breedingPost['contact_email']) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Safety Tips -->
                    <div class="bg-background-light dark:bg-background-dark p-6 rounded-xl shadow-lg">
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-amber-500">health_and_safety</span>
                            Güvenlik İpuçları
                        </h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                            Evcil hayvan için asla online para göndermeyin. Karar vermeden önce evcil hayvanı ve sahibini kişisel olarak görün. Bir şey şüpheli görünüyorsa, içgüdülerinize güvenin ve uzaklaşın. Şüpheli aktiviteleri PetConnect'e bildirin.
                        </p>
                    </div>
                </aside>
            </div>
        </main>
    </div>
</div>

<script>
function sharePost() {
    if (navigator.share) {
        navigator.share({
            title: '<?= htmlspecialchars($breedingPost['title'] ?? 'Bilinmiyor') ?> - Çiftleştirme İlanı',
            text: '<?= htmlspecialchars(substr($breedingPost['description'] ?? '', 0, 100)) ?>...',
            url: window.location.href
        });
    } else {
        // Fallback for browsers that don't support Web Share API
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            alert('Link kopyalandı!');
        });
    }
}
</script>
