<?php 
$additionalHead = '';
$currentPage = 'marketing';

ob_start();
?>

<div class="p-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">E-posta Kampanyaları</h1>
            <p class="mt-2 text-sm text-gray-600">E-posta kampanyalarınızı oluşturun ve yönetin</p>
        </div>
        <a href="/vendor/marketing/email-campaigns/create" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium">
            + Yeni Kampanya Oluştur
        </a>
    </div>

    <?php if (!empty($campaigns)): ?>
        <div class="grid grid-cols-1 gap-6">
            <?php foreach ($campaigns as $campaign): ?>
                <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900"><?= htmlspecialchars($campaign['name'] ?? 'Başlıksız') ?></h3>
                            <p class="text-sm text-gray-600 mt-1"><?= htmlspecialchars($campaign['subject'] ?? '') ?></p>
                            <div class="mt-4 flex items-center space-x-4 text-sm">
                                <span class="flex items-center text-gray-500">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <?= isset($campaign['created_at']) ? date('d.m.Y', strtotime($campaign['created_at'])) : 'N/A' ?>
                                </span>
                                <?php
                                $statusColors = [
                                    'draft' => 'bg-gray-100 text-gray-800',
                                    'sent' => 'bg-green-100 text-green-800',
                                    'scheduled' => 'bg-blue-100 text-blue-800'
                                ];
                                $statusLabels = [
                                    'draft' => 'Taslak',
                                    'sent' => 'Gönderildi',
                                    'scheduled' => 'Zamanlandı'
                                ];
                                $status = $campaign['status'] ?? 'draft';
                                ?>
                                <span class="px-2 py-1 rounded-full text-xs font-medium <?= $statusColors[$status] ?? 'bg-gray-100 text-gray-800' ?>">
                                    <?= $statusLabels[$status] ?? ucfirst($status) ?>
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 ml-4">
                            <a href="/vendor/marketing/email-campaigns/<?= $campaign['id'] ?>/edit" class="px-4 py-2 text-sm font-medium text-purple-600 hover:text-purple-700 border border-purple-600 rounded-lg hover:bg-purple-50">
                                Düzenle
                            </a>
                            <button onclick="deleteCampaign(<?= $campaign['id'] ?>)" class="px-4 py-2 text-sm font-medium text-red-600 hover:text-red-700 border border-red-600 rounded-lg hover:bg-red-50">
                                Sil
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Kampanya bulunmuyor</h3>
            <p class="mt-1 text-sm text-gray-500">İlk e-posta kampanyanızı oluşturarak başlayın</p>
            <div class="mt-6">
                <a href="/vendor/marketing/email-campaigns/create" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
                    Yeni Kampanya Oluştur
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteCampaign(id) {
    if (confirm('Bu kampanyayı silmek istediğinizden emin misiniz?')) {
        fetch(`/vendor/marketing/email-campaigns/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?? '' ?>'
            }
        })
        .then(() => location.reload())
        .catch(error => {
            console.error('Error:', error);
            alert('Bir hata oluştu.');
        });
    }
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

