<main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                <a class="hover:text-primary" href="/lost-pets">Kayıp Hayvanlar</a>
                <span class="mx-1">/</span>
                <span class="font-medium text-gray-800 dark:text-gray-200"><?= $lostPet['status'] === 'found' ? 'Bulundu' : 'Kayıp' ?></span>
            </div>
            <div class="mt-4">
                <div class="relative aspect-[4/3] w-full overflow-hidden rounded-xl bg-background-dark/5 dark:bg-background-light/5">
                    <?php if (!empty($lostPet['photo_url'])): ?>
                        <img src="<?= htmlspecialchars($lostPet['photo_url']) ?>" 
                             alt="<?= htmlspecialchars($lostPet['title']) ?>" 
                             class="h-full w-full object-cover">
                    <?php else: ?>
                        <div class="h-full w-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                            <span class="material-symbols-outlined text-6xl text-gray-400 dark:text-gray-500">pets</span>
                        </div>
                    <?php endif; ?>
                    <span class="absolute left-4 top-4 rounded-full <?= $lostPet['status'] === 'found' ? 'bg-gray-500/20' : 'bg-primary/20' ?> px-3 py-1 text-xs font-bold uppercase tracking-wider <?= $lostPet['status'] === 'found' ? 'text-gray-700' : 'text-primary' ?> dark:<?= $lostPet['status'] === 'found' ? 'bg-gray-500/30' : 'bg-primary/30' ?>">
                        <?= $lostPet['status'] === 'found' ? 'Bulundu' : 'Kayıp' ?>
                    </span>
                </div>
            </div>
            <div class="mt-6">
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl"><?= htmlspecialchars($lostPet['title'] ?? 'Bilinmiyor') ?></h1>
                <div class="mt-6 border-t border-background-dark/10 dark:border-background-light/10">
                    <dl class="divide-y divide-background-dark/10 dark:divide-background-light/10">
                        <div class="grid grid-cols-3 gap-4 px-0 py-5">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Hayvan Türü</dt>
                            <dd class="col-span-2 text-sm text-gray-900 dark:text-gray-100"><?= ucfirst($lostPet['pet_type']) ?></dd>
                        </div>
                        <?php if (!empty($lostPet['breed'])): ?>
                        <div class="grid grid-cols-3 gap-4 px-0 py-5">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Cins</dt>
                            <dd class="col-span-2 text-sm text-gray-900 dark:text-gray-100"><?= htmlspecialchars($lostPet['breed']) ?></dd>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($lostPet['color'])): ?>
                        <div class="grid grid-cols-3 gap-4 px-0 py-5">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Renk</dt>
                            <dd class="col-span-2 text-sm text-gray-900 dark:text-gray-100"><?= htmlspecialchars($lostPet['color']) ?></dd>
                        </div>
                        <?php endif; ?>
                        <div class="grid grid-cols-3 gap-4 px-0 py-5">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Son Görülen Adres</dt>
                            <dd class="col-span-2 text-sm text-gray-900 dark:text-gray-100"><?= htmlspecialchars($lostPet['last_seen_address']) ?></dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 px-0 py-5">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Son Görülen Tarih</dt>
                            <dd class="col-span-2 text-sm text-gray-900 dark:text-gray-100"><?= date('d.m.Y', strtotime($lostPet['last_seen_at'])) ?></dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4 px-0 py-5">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">İlan Tarihi</dt>
                            <dd class="col-span-2 text-sm text-gray-900 dark:text-gray-100"><?= date('d.m.Y H:i', strtotime($lostPet['created_at'])) ?></dd>
                        </div>
                    </dl>
                </div>
                <?php if (!empty($lostPet['description'])): ?>
                <div class="mt-8">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Açıklama</h2>
                    <p class="mt-4 text-base leading-relaxed text-gray-700 dark:text-gray-300">
                        <?= nl2br(htmlspecialchars($lostPet['description'])) ?>
                    </p>
                </div>
                <?php endif; ?>
                <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                    <a href="tel:<?= htmlspecialchars($lostPet['contact_phone']) ?>" class="flex h-12 flex-1 items-center justify-center gap-2 rounded-lg bg-primary px-6 text-base font-bold text-white shadow-sm transition-transform hover:scale-105">
                        <span class="material-symbols-outlined">call</span>
                        Sahibi İle İletişime Geç
                    </a>
                    <button onclick="sharePost()" class="flex h-12 flex-1 items-center justify-center gap-2 rounded-lg bg-primary/10 text-primary transition-colors hover:bg-primary/20 dark:bg-primary/20 dark:hover:bg-primary/30">
                        <span class="material-symbols-outlined">share</span>
                        İlanı Paylaş
                    </button>
                </div>
            </div>
        </div>
        <aside class="space-y-8 lg:col-span-1">
            <div class="rounded-xl border border-background-dark/10 bg-white p-6 dark:border-background-light/10 dark:bg-background-dark">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Sahip Bilgileri</h2>
                <div class="mt-4 flex items-center gap-4">
                    <div class="h-14 w-14 flex-shrink-0 rounded-full bg-primary/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary">person</span>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white"><?= htmlspecialchars($lostPet['owner_name'] ?? 'Bilinmiyor') ?></p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Sahip</p>
                    </div>
                </div>
                <ul class="mt-4 space-y-4 border-t border-background-dark/10 pt-4 dark:border-background-light/10">
                    <li class="flex items-center gap-4">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
                            <span class="material-symbols-outlined">phone</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($lostPet['contact_phone'] ?? 'Bilinmiyor') ?></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Telefon</p>
                        </div>
                    </li>
                    <?php if (!empty($lostPet['contact_email'])): ?>
                    <li class="flex items-center gap-4">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
                            <span class="material-symbols-outlined">email</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($lostPet['contact_email']) ?></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">E-posta</p>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="rounded-xl border border-background-dark/10 bg-white p-6 dark:border-background-light/10 dark:bg-background-dark">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Güvenlik İpuçları</h2>
                <p class="mt-4 text-sm leading-relaxed text-gray-700 dark:text-gray-300">
                    Kayıp bir hayvan bulduğunuzda dikkatli bir şekilde yaklaşın ve sakin bir şekilde konuşun. Kimlik etiketlerini kontrol edin ve mümkünse sahibi ile iletişime geçin. Eğer etiket yoksa, mikroçip kontrolü için hayvanı yerel bir veterinere veya barınağa götürün. Hayvanı güvenli, kapalı bir alanda tutun ve yiyecek ve su sağlayın. Sosyal medyada ve yerel kayıp hayvan gruplarında hayvan hakkında fotoğraf ve bilgi paylaşın. Bulunan hayvanı bildirmek için yerel barınakları ve hayvan kontrol birimleri ile iletişime geçin. Unutmayın, kayıp bir hayvanı sahibi ile yeniden birleştirmek herkes için en iyi sonuçtur.
                </p>
            </div>
        </aside>
    </div>
</main>

<script>
function sharePost() {
    if (navigator.share) {
        navigator.share({
            title: '<?= htmlspecialchars($lostPet['title']) ?> - Kayıp Hayvan',
            text: '<?= htmlspecialchars(substr($lostPet['description'], 0, 100)) ?>...',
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
