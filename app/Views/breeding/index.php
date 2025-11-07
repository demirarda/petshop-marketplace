<!-- Modern Breeding Advertisements Page -->
<div class="font-display bg-background-light dark:bg-background-dark text-black dark:text-white">
    <div class="flex flex-col min-h-screen">
        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Filters Sidebar -->
                <aside class="w-full lg:w-1/4">
                    <div class="p-6 bg-white dark:bg-background-dark rounded-xl shadow-sm border border-primary/10">
                        <h2 class="text-xl font-bold mb-4">Filtreler</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-black/60 dark:text-white/60" for="pet-type">Pet Türü</label>
                                <select class="form-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-primary/20 dark:border-primary/30 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg bg-background-light dark:bg-background-dark" id="pet-type" name="pet-type">
                                    <option>Tümü</option>
                                    <option>Köpek</option>
                                    <option>Kedi</option>
                                    <option>Kuş</option>
                                    <option>Tavşan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-black/60 dark:text-white/60" for="gender">Cinsiyet</label>
                                <select class="form-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-primary/20 dark:border-primary/30 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg bg-background-light dark:bg-background-dark" id="gender" name="gender">
                                    <option>Herhangi</option>
                                    <option>Erkek</option>
                                    <option>Dişi</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-black/60 dark:text-white/60" for="location">Lokasyon</label>
                                <select class="form-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-primary/20 dark:border-primary/30 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg bg-background-light dark:bg-background-dark" id="location" name="location">
                                    <option>Tümü</option>
                                    <option>İstanbul</option>
                                    <option>Ankara</option>
                                    <option>İzmir</option>
                                    <option>Antalya</option>
                                    <option>Bursa</option>
                                    <option>Adana</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-black/60 dark:text-white/60" for="price">Fiyat</label>
                                <select class="form-select mt-1 block w-full pl-3 pr-10 py-2 text-base border-primary/20 dark:border-primary/30 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg bg-background-light dark:bg-background-dark" id="price" name="price">
                                    <option>Tümü</option>
                                    <option>Ücretsiz</option>
                                    <option>Ücretli</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Main Content -->
                <div class="w-full lg:w-3/4">
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
                        <div class="mb-4 sm:mb-0">
                            <h1 class="text-3xl font-extrabold tracking-tight">Çiftleştirme İlanları</h1>
                            <p class="mt-1 text-black/60 dark:text-white/60">Evcil hayvanınız için mükemmel eşi bulun. Diğer sahiplerle bağlantı kurun.</p>
                        </div>
                        
                        <?php if (\Core\Auth::check()): ?>
                            <a href="/breeding/create" class="md:hidden flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-full text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                Yeni İlan
                            </a>
                        <?php else: ?>
                            <a href="/auth/login" class="md:hidden flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-full text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                Giriş Yap
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($breedingPosts)): ?>
                        <!-- Breeding Posts Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                            <?php foreach ($breedingPosts as $post): ?>
                                <div class="bg-white dark:bg-background-dark rounded-xl overflow-hidden shadow-sm border border-primary/10 hover:shadow-lg transition-shadow duration-300">
                                    <!-- Pet Image -->
                                    <div class="relative">
                                        <?php if (!empty($post['photo_path'])): ?>
                                            <img alt="<?= htmlspecialchars($post['title']) ?>" class="h-56 w-full object-cover" src="<?= htmlspecialchars($post['photo_path']) ?>">
                                        <?php else: ?>
                                            <div class="h-56 w-full bg-gray-200 dark:bg-gray-800 flex items-center justify-center">
                                                <span class="material-symbols-outlined text-6xl text-gray-400 dark:text-gray-600">pets</span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Status Badge -->
                                        <div class="absolute top-2 left-2">
                                            <?php 
                                            $statusColor = $post['status'] === 'active' ? 'bg-green-500' : 
                                                         ($post['status'] === 'sold' ? 'bg-yellow-500' : 'bg-gray-500');
                                            $statusText = $post['status'] === 'active' ? 'Aktif' : 
                                                        ($post['status'] === 'sold' ? 'Satıldı' : 'Pasif');
                                            ?>
                                            <div class="<?= $statusColor ?> text-white text-xs font-bold px-2 py-1 rounded-full">
                                                <?= $statusText ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Content -->
                                    <div class="p-4">
                                        <h3 class="text-lg font-bold"><?= htmlspecialchars($post['title']) ?></h3>
                                        
                                        <!-- Pet Details -->
                                        <p class="text-sm text-black/60 dark:text-white/60 mt-1">
                                            <?= $post['gender'] === 'male' ? 'Erkek' : 'Dişi' ?>, 
                                            <?= isset($post['age_months']) ? round($post['age_months'] / 12, 1) . ' yaş' : 'Yaş belirtilmemiş' ?>, 
                                            <?= htmlspecialchars($post['location'] ?? 'Lokasyon belirtilmemiş') ?>
                                        </p>
                                        
                                        <!-- Price -->
                                        <p class="text-sm font-semibold <?= $post['is_free'] ? 'text-primary' : 'text-black dark:text-white' ?> mt-2">
                                            <?php if ($post['is_free']): ?>
                                                Ücretsiz
                                            <?php elseif (!empty($post['price'])): ?>
                                                ₺<?= number_format($post['price'], 0, ',', '.') ?>
                                            <?php else: ?>
                                                Fiyat belirtilmemiş
                                            <?php endif; ?>
                                        </p>
                                        
                                        <!-- Description -->
                                        <?php if (!empty($post['description'])): ?>
                                            <p class="text-sm text-black/70 dark:text-white/70 mt-2 h-10 overflow-hidden">
                                                <?= htmlspecialchars(substr($post['description'], 0, 80)) ?>
                                                <?= strlen($post['description']) > 80 ? '...' : '' ?>
                                            </p>
                                        <?php endif; ?>
                                        
                                        <!-- Actions -->
                                        <div class="flex justify-between items-center mt-4">
                                            <a class="text-sm font-medium text-primary hover:underline" href="/breeding/<?= $post['id'] ?>">
                                                Detayları Gör
                                            </a>
                                            <span class="text-xs text-black/50 dark:text-white/50">
                                                <?= date('d.m.Y', strtotime($post['created_at'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
                        <div class="flex justify-center mt-8">
                            <nav aria-label="Pagination" class="flex items-center space-x-2">
                                <a class="relative inline-flex items-center px-2 py-2 rounded-lg border border-primary/20 bg-background-light dark:bg-background-dark text-sm font-medium text-black/60 dark:text-white/60 hover:bg-primary/10" href="#">
                                    <span class="material-symbols-outlined">chevron_left</span>
                                </a>
                                <a aria-current="page" class="relative z-10 inline-flex items-center justify-center size-10 text-sm font-bold text-white bg-primary rounded-full" href="#">1</a>
                                <a class="relative inline-flex items-center justify-center size-10 text-sm font-medium text-black/60 dark:text-white/60 hover:bg-primary/10 rounded-full" href="#">2</a>
                                <a class="relative inline-flex items-center justify-center size-10 text-sm font-medium text-black/60 dark:text-white/60 hover:bg-primary/10 rounded-full" href="#">3</a>
                                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-black/60 dark:text-white/60">...</span>
                                <a class="relative inline-flex items-center justify-center size-10 text-sm font-medium text-black/60 dark:text-white/60 hover:bg-primary/10 rounded-full" href="#">8</a>
                                <a class="relative inline-flex items-center px-2 py-2 rounded-lg border border-primary/20 bg-background-light dark:bg-background-dark text-sm font-medium text-black/60 dark:text-white/60 hover:bg-primary/10" href="#">
                                    <span class="material-symbols-outlined">chevron_right</span>
                                </a>
                            </nav>
                        </div>
                    <?php else: ?>
                        <!-- Empty State -->
                        <div class="text-center py-12">
                            <span class="material-symbols-outlined text-6xl text-gray-400 dark:text-gray-600 mb-4">pets</span>
                            <h2 class="text-2xl font-bold text-black dark:text-white mb-2">Henüz Çiftleştirme İlanı Yok</h2>
                            <p class="text-black/60 dark:text-white/60 mb-6">İlk çiftleştirme ilanını siz oluşturun!</p>
                            <?php if (\Core\Auth::check()): ?>
                                <a href="/breeding/create" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-full text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                    İlan Oluştur
                                </a>
                            <?php else: ?>
                                <a href="/auth/login" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-full text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                    Giriş Yap
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
.form-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23f20d0d' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}
.dark .form-select {
     background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23f8f5f5' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
}
</style>
