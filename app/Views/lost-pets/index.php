<div class="flex-grow bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-8">
                <div class="space-y-2">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white">Kayıp Hayvanlar</h1>
                    <p class="text-gray-600 dark:text-gray-300 max-w-2xl">
                        Kayıp hayvanlarınızı bulmak için ilan verin veya mevcut ilanları inceleyin. Ailelerine kavuşmalarına yardımcı olun.
                    </p>
                </div>
                <?php if (\Core\Auth::check()): ?>
                    <a href="/lost-pets/create" class="flex-shrink-0 bg-primary text-white font-bold py-2 px-6 rounded-lg shadow-md hover:bg-primary/90 transition-all duration-200 ease-in-out self-start md:self-center">
                        Yeni İlan Oluştur
                    </a>
                <?php else: ?>
                    <a href="/auth/login" class="flex-shrink-0 bg-primary text-white font-bold py-2 px-6 rounded-lg shadow-md hover:bg-primary/90 transition-all duration-200 ease-in-out self-start md:self-center">
                        İlan Vermek İçin Giriş Yapın
                    </a>
                <?php endif; ?>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white dark:bg-card-dark p-6 rounded-xl shadow-sm mb-8">
                <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500">search</span>
                        <input name="search" class="w-full pl-10 pr-4 py-2 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-primary focus:border-primary" placeholder="İsim, cins ara..." type="text"/>
                    </div>
                    <select name="pet_type" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-primary focus:border-primary">
                        <option value="">Hayvan Türü</option>
                        <option value="dog">Köpek</option>
                        <option value="cat">Kedi</option>
                        <option value="bird">Kuş</option>
                        <option value="other">Diğer</option>
                    </select>
                    <select name="city" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-primary focus:border-primary">
                        <option value="">Şehir</option>
                        <option value="istanbul">İstanbul</option>
                        <option value="ankara">Ankara</option>
                        <option value="izmir">İzmir</option>
                    </select>
                    <select name="status" class="w-full bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-primary focus:border-primary">
                        <option value="">Durum</option>
                        <option value="open">Kayıp</option>
                        <option value="found">Bulundu</option>
                    </select>
                </form>
            </div>

            <!-- Lost Pets Grid -->
            <?php if (empty($lostPets)): ?>
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-6xl text-gray-300 mb-4 block">search</span>
                    <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">Kayıp hayvan ilanı bulunamadı</h3>
                    <p class="text-gray-500 dark:text-gray-400">Henüz kayıp hayvan ilanı yok. İlk ilanı siz verin!</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($lostPets as $lostPet): ?>
                        <div class="bg-white dark:bg-card-dark rounded-xl shadow-sm overflow-hidden group">
                            <div class="relative">
                                <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center overflow-hidden">
                                    <?php if (!empty($lostPet['photo_url'])): ?>
                                        <img src="<?= htmlspecialchars($lostPet['photo_url']) ?>" 
                                             alt="<?= htmlspecialchars($lostPet['title']) ?>" 
                                             class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <span class="material-symbols-outlined text-6xl text-gray-400 dark:text-gray-500">pets</span>
                                    <?php endif; ?>
                                </div>
                                <div class="absolute top-3 left-3 <?= $lostPet['status'] === 'found' ? 'bg-gray-500/80' : 'bg-red-500/80' ?> text-white text-xs font-bold px-2 py-1 rounded-full">
                                    <?= $lostPet['status'] === 'found' ? 'Bulundu' : 'Kayıp' ?>
                                </div>
                            </div>
                            <div class="p-4 space-y-3">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                                    <a href="/lost-pets/<?= $lostPet['id'] ?>" class="hover:text-primary transition-colors">
                                        <?= htmlspecialchars($lostPet['title']) ?>
                                    </a>
                                </h3>
                                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                                    <p><span class="font-semibold">Tür:</span> <?= ucfirst($lostPet['pet_type']) ?><?= !empty($lostPet['breed']) ? ', ' . htmlspecialchars($lostPet['breed']) : '' ?></p>
                                    <p><span class="font-semibold">Son Görülen:</span> <?= htmlspecialchars($lostPet['last_seen_address']) ?>, <?= date('d.m.Y', strtotime($lostPet['last_seen_at'])) ?></p>
                                    <?php if (!empty($lostPet['description'])): ?>
                                        <p class="truncate"><?= htmlspecialchars(substr($lostPet['description'], 0, 80)) ?>...</p>
                                    <?php endif; ?>
                                    <p class="text-xs text-gray-500 dark:text-gray-500">Sahip: <?= htmlspecialchars($lostPet['owner_name']) ?></p>
                                </div>
                                <a class="inline-block mt-2 text-sm font-semibold text-primary hover:underline" href="/lost-pets/<?= $lostPet['id'] ?>">Detayları Gör</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
