<?php
$title = $title ?? 'Müşteri İlişkileri Yönetimi';
$crm = $crm ?? [];
$vendor = $vendor ?? null;
$currentPage = 'crm';

ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">CRM - Müşteri İlişkileri Yönetimi</h1>
    <p class="text-gray-600">Müşterilerinizle olan ilişkilerinizi güçlendirin</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Toplam Müşteri</h3>
        <p class="text-2xl font-bold text-blue-600 mt-2"><?= $crm['total_customers'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Destek Talepleri</h3>
        <p class="text-2xl font-bold text-green-600 mt-2"><?= $crm['total_tickets'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Müşteri Memnuniyeti</h3>
        <p class="text-2xl font-bold text-purple-600 mt-2"><?= number_format($crm['satisfaction_score'] ?? 0, 1) ?>%</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Yanıt Süresi</h3>
        <p class="text-2xl font-bold text-orange-600 mt-2"><?= $crm['avg_response_time'] ?? 0 ?>dk</p>
    </div>
</div>

<!-- CRM Features -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Destek Talepleri</h3>
            <div class="p-2 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Müşteri destek taleplerini yönetin</p>
        <a href="/vendor/crm/tickets" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
            Talepleri Görüntüle
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Müşteriler</h3>
            <div class="p-2 bg-green-100 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Müşteri listesi ve profilleri</p>
        <a href="/vendor/crm/customers" class="inline-flex items-center text-green-600 hover:text-green-700 font-medium">
            Müşterileri Gör
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Geri Bildirimler</h3>
            <div class="p-2 bg-purple-100 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
        </div>
        <p class="text-gray-600 mb-4">Müşteri değerlendirmeleri</p>
        <a href="/vendor/crm/feedback" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium">
            Geri Bildirimleri Gör
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Son Destek Talepleri</h3>
            <a href="/vendor/crm/tickets" class="text-sm text-blue-600 hover:text-blue-700">Tümü →</a>
        </div>
        <div class="space-y-3">
            <?php if (!empty($recentTickets ?? [])): ?>
                <?php foreach (array_slice($recentTickets, 0, 5) as $ticket): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                        <div>
                            <p class="font-medium text-gray-900">#<?= $ticket['id'] ?> - <?= $ticket['subject'] ?? 'N/A' ?></p>
                            <p class="text-sm text-gray-500"><?= $ticket['customer_name'] ?? 'Anonim' ?></p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded-full <?= ($ticket['status'] ?? 'open') == 'open' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' ?>">
                            <?= ucfirst($ticket['status'] ?? 'open') ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-8 text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p>Destek talebi bulunmuyor</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Son Geri Bildirimler</h3>
            <a href="/vendor/crm/feedback" class="text-sm text-purple-600 hover:text-purple-700">Tümü →</a>
        </div>
        <div class="space-y-3">
            <?php if (!empty($recentFeedback ?? [])): ?>
                <?php foreach (array_slice($recentFeedback, 0, 5) as $feedback): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex-1">
                            <div class="flex items-center mb-1">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <svg class="w-4 h-4 <?= $i < ($feedback['rating'] ?? 0) ? 'text-yellow-400' : 'text-gray-300' ?>" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                <?php endfor; ?>
                            </div>
                            <p class="text-sm text-gray-600"><?= $feedback['comment'] ?? 'Yorum yok' ?></p>
                            <p class="text-xs text-gray-500 mt-1"><?= $feedback['customer_name'] ?? 'Anonim' ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-8 text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <p>Geri bildirim bulunmuyor</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Hızlı İşlemler</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <button onclick="createTicket()" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
            <svg class="w-8 h-8 text-blue-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <p class="text-sm font-medium text-gray-900">Yeni Talep</p>
        </button>

        <button onclick="viewCustomers()" class="p-4 border-2 border-gray-200 rounded-lg hover:border-green-500 hover:bg-green-50 transition-colors">
            <svg class="w-8 h-8 text-green-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <p class="text-sm font-medium text-gray-900">Müşteri Listesi</p>
        </button>

        <a href="/vendor/crm/bulk-message" class="p-4 border-2 border-gray-200 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors block">
            <svg class="w-8 h-8 text-purple-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <p class="text-sm font-medium text-gray-900">Toplu Mesaj</p>
        </a>

        <button onclick="viewAnalytics()" class="p-4 border-2 border-gray-200 rounded-lg hover:border-orange-500 hover:bg-orange-50 transition-colors">
            <svg class="w-8 h-8 text-orange-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <p class="text-sm font-medium text-gray-900">CRM Analitik</p>
        </button>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
function createTicket() {
    window.location.href = '/vendor/crm/tickets/create';
}

function viewCustomers() {
    window.location.href = '/vendor/crm/customers';
}

function sendBulkMessage() {
    alert('Toplu Mesaj Gönderimi\n\n' +
          'Bu özellik ile:\n' +
          '• Tüm müşterilerinize e-posta gönderebilirsiniz\n' +
          '• Segmentlere göre hedefleyebilirsiniz\n' +
          '• Şablonlar kullanabilirsiniz\n' +
          '• Gönderim zamanlaması yapabilirsiniz');
}

function viewAnalytics() {
    window.location.href = '/vendor/crm/analytics';
}
</script>
<?php
$additionalScripts = ob_get_clean();
include 'layout.php';
?>