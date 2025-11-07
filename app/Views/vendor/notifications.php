<?php
$title = $title ?? 'Gelişmiş Bildirim Sistemi';
$notifications = $notifications ?? [];
$vendor = $vendor ?? null;
$currentPage = 'notifications';

ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Gelişmiş Bildirim Sistemi</h1>
    <p class="text-gray-600">Bildirimlerinizi yönetin ve ayarlayın</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Toplam Bildirim</h3>
        <p class="text-2xl font-bold text-blue-600 mt-2"><?= $notifications['total'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Okunmamış</h3>
        <p class="text-2xl font-bold text-red-600 mt-2"><?= $notifications['unread'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Hatırlatıcılar</h3>
        <p class="text-2xl font-bold text-yellow-600 mt-2"><?= $notifications['reminders'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-medium text-gray-600">Uyarılar</h3>
        <p class="text-2xl font-bold text-orange-600 mt-2"><?= $notifications['alerts'] ?? 0 ?></p>
    </div>
</div>

<div class="bg-gradient-to-r from-yellow-500 to-orange-500 rounded-lg shadow-lg p-8 text-center text-white">
    <h2 class="text-2xl font-bold mb-2">Bildirim Sistemi Geliştiriliyor</h2>
    <p class="text-white/90">Push bildirimleri, e-posta ve SMS entegrasyonları yakında.</p>
        </div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>