<!-- Modern Veterinary Appointments Page -->
<div class="bg-background-light dark:bg-background-dark font-display text-text-light dark:text-text-dark">
    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-text-light dark:text-text-dark">Veteriner Randevuları</h1>
                <p class="mt-4 text-lg text-text-muted-light dark:text-text-muted-dark max-w-2xl mx-auto">Evcil hayvanlarınız için en iyi veterinerleri bulun ve kolayca randevu alın.</p>
            </div>
            
            <?php if (is_array($vets) && !empty($vets)): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    <?php foreach ($vets as $vet): ?>
                        <div class="bg-card-light dark:bg-card-dark border border-border-light dark:border-border-dark rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300 flex flex-col">
                            <div class="relative">
                                <div class="w-full bg-center bg-no-repeat aspect-video bg-cover" 
                                     style="background-image: url('<?= $vet->photo_url ?? 'https://via.placeholder.com/400x225' ?>');">
                                </div>
                                <?php if ($vet->is_emergency): ?>
                                    <div class="absolute top-2 right-2 bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-red-900 dark:text-red-300">Acil Servis</div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4 flex flex-col flex-grow">
                                <a class="text-lg font-bold text-text-light dark:text-text-dark hover:text-primary dark:hover:text-primary transition-colors" href="/appointments/vet/<?= $vet->id ?>">
                                    <?= htmlspecialchars($vet->clinic_name ?? '') ?>
                                </a>
                                <p class="text-sm text-text-muted-light dark:text-text-muted-dark mt-1">
                                    <?= htmlspecialchars($vet->description ?: 'Profesyonel Veteriner Hizmetleri') ?>
                                </p>
                                
                                <div class="mt-4 space-y-2 text-sm text-text-muted-light dark:text-text-muted-dark">
                                    <?php if ($vet->address): ?>
                                        <div class="flex items-start gap-2">
                                            <span class="material-symbols-outlined text-base mt-px">location_on</span>
                                            <span><?= htmlspecialchars($vet->address) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($vet->phone): ?>
                                        <div class="flex items-start gap-2">
                                            <span class="material-symbols-outlined text-base mt-px">call</span>
                                            <span><?= htmlspecialchars($vet->phone) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Services -->
                                <?php 
                                $services = isset($vet->services) ? explode(',', $vet->services) : ['Genel Muayene', 'Aşı', 'Cerrahi'];
                                if (!empty($services[0])): 
                                ?>
                                    <div class="mt-4 flex flex-wrap gap-2">
                                        <?php foreach (array_slice($services, 0, 3) as $service): ?>
                                            <span class="text-xs font-medium bg-primary/10 text-primary px-2 py-1 rounded-full">
                                                <?= htmlspecialchars(trim($service)) ?>
                                            </span>
                                        <?php endforeach; ?>
                                        <?php if (count($services) > 3): ?>
                                            <span class="text-xs font-medium bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-2 py-1 rounded-full">
                                                +<?= count($services) - 3 ?> daha
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="mt-4 pt-4 border-t border-border-light dark:border-border-dark flex items-center justify-between">
                                    <div class="flex items-center gap-1">
                                        <?php if (isset($vet->rating) && $vet->rating > 0): ?>
                                            <span class="material-symbols-outlined text-yellow-500">star</span>
                                            <span class="text-sm font-bold text-text-light dark:text-text-dark"><?= number_format($vet->rating, 1) ?></span>
                                            <span class="text-sm text-text-muted-light dark:text-text-muted-dark">(<?= $vet->review_count ?? 0 ?>)</span>
                                        <?php else: ?>
                                            <span class="text-sm text-text-muted-light dark:text-text-muted-dark">Henüz değerlendirilmemiş</span>
                                        <?php endif; ?>
                                    </div>
                                    <button class="px-4 py-2 text-sm font-bold rounded-lg bg-primary text-white hover:bg-primary/90 transition-colors" onclick="window.location.href='/appointments/vet/<?= $vet->id ?>'">
                                        Randevu Al
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="sm:col-span-2 lg:col-span-3 xl:col-span-4 flex items-center justify-center p-12 text-center bg-card-light dark:bg-card-dark rounded-xl">
                    <div>
                        <span class="material-symbols-outlined text-6xl text-text-muted-light dark:text-text-muted-dark">
                            search_off
                        </span>
                        <h3 class="mt-4 text-xl font-semibold text-text-light dark:text-text-dark">Veteriner Bulunamadı</h3>
                        <p class="mt-2 text-sm text-text-muted-light dark:text-text-muted-dark">Şu anda randevu alabileceğiniz veteriner hekim bulunmuyor.</p>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<style>
.material-symbols-outlined {
    font-variation-settings:
    'FILL' 0,
    'wght' 400,
    'GRAD' 0,
    'opsz' 24
}
</style>
