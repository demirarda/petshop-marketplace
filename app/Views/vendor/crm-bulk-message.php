<?php 
$currentPage = 'crm';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Toplu Mesaj Gönderimi</h1>
        <p class="mt-2 text-sm text-gray-600">Müşteri segmentlerine toplu e-posta gönderin</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel - Templates -->
        <div>
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Hazır Şablonlar</h3>
                <div class="space-y-2">
                    <?php foreach ($templates as $template): ?>
                        <button onclick="loadTemplate(<?= $template['id'] ?>, '<?= htmlspecialchars($template['subject'] ?? '', ENT_QUOTES) ?>', `<?= htmlspecialchars($template['content'] ?? '', ENT_QUOTES) ?>`)" 
                                class="w-full text-left p-3 border rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors">
                            <div class="font-medium text-gray-900"><?= $template['name'] ?></div>
                            <div class="text-sm text-gray-500 truncate"><?= $template['subject'] ?? '' ?></div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Customer Segments -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Müşteri Segmentleri</h3>
                <div class="space-y-2">
                    <?php foreach ($segments as $segment): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-900"><?= $segment['name'] ?></span>
                            <span class="text-sm text-gray-500"><?= $segment['count'] ?? 0 ?> kişi</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Right Panel - Message Composer -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Mesaj Oluştur</h3>
                
                <form method="POST" action="/vendor/crm/bulk-message">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                    
                    <div class="space-y-6">
                        <!-- Recipient Segment -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alıcı Grubu</label>
                            <select name="segment" id="segmentSelect" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                                <option value="all">Tüm Müşteriler</option>
                                <option value="active">Aktif Müşteriler</option>
                                <option value="vip">VIP Müşteriler</option>
                                <option value="new">Yeni Müşteriler (Son 30 gün)</option>
                                <option value="inactive">Pasif Müşteriler</option>
                            </select>
                            <p class="mt-1 text-sm text-gray-500">
                                Seçili segment: <span id="recipientCount" class="font-medium">0</span> alıcı
                            </p>
                        </div>

                        <!-- Email Subject -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">E-posta Konusu</label>
                            <input type="text" name="subject" id="emailSubject" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500"
                                   placeholder="Mesaj konusu...">
                        </div>

                        <!-- Email Message -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mesaj İçeriği</label>
                            <textarea name="message" id="emailMessage" rows="10" required
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500"
                                      placeholder="Mesaj içeriğinizi buraya yazın...

Değişkenler:
{customer_name} - Müşteri adı
{order_count} - Sipariş sayısı
{total_spent} - Toplam harcama"></textarea>
                            <p class="mt-2 text-sm text-gray-500">
                                💡 İpucu: Dinamik içerik için {customer_name} gibi değişkenler kullanabilirsiniz
                            </p>
                        </div>

                        <!-- Send Options -->
                        <div class="border-t pt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Gönderim Seçeneği</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="send_type" value="immediate" checked class="text-purple-600 focus:ring-purple-500">
                                    <span class="ml-2 text-sm text-gray-700">Hemen Gönder</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="send_type" value="schedule" onclick="document.getElementById('scheduleOptions').classList.remove('hidden')" class="text-purple-600 focus:ring-purple-500">
                                    <span class="ml-2 text-sm text-gray-700">Zamanla</span>
                                </label>
                            </div>
                            
                            <div id="scheduleOptions" class="hidden mt-4 p-4 bg-gray-50 rounded-lg">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gönderim Tarihi ve Saati</label>
                                <input type="datetime-local" name="schedule_date" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            </div>
                        </div>

                        <!-- Preview & Send -->
                        <div class="flex items-center justify-between pt-4 border-t">
                            <button type="button" onclick="previewMessage()" class="px-6 py-2 border border-purple-600 text-purple-600 rounded-lg hover:bg-purple-50 font-medium">
                                Önizleme
                            </button>
                            <div class="flex items-center space-x-3">
                                <a href="/vendor/crm" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium text-gray-700">
                                    İptal
                                </a>
                                <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
                                    Mesajı Gönder
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Sending History -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Gönderim Geçmişi</h3>
                <div class="text-center py-8 text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <p>Henüz toplu mesaj gönderilmemiş</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

ob_start();
?>
<script>
function loadTemplate(id, subject, content) {
    document.getElementById('emailSubject').value = subject;
    document.getElementById('emailMessage').value = content;
}

function previewMessage() {
    const subject = document.getElementById('emailSubject').value;
    const message = document.getElementById('emailMessage').value;
    const segment = document.getElementById('segmentSelect').options[document.getElementById('segmentSelect').selectedIndex].text;
    
    const sampleMessage = message.replace('{customer_name}', 'Ahmet Yılmaz')
                                .replace('{order_count}', '5')
                                .replace('{total_spent}', '₺1,250.00');
    
    alert(`📧 MESAJ ÖNİZLEMESİ\n\n` +
          `Alıcılar: ${segment}\n` +
          `━━━━━━━━━━━━━━━━━━━━\n` +
          `Konu: ${subject}\n\n` +
          `${sampleMessage}`);
}

// Update recipient count when segment changes
document.getElementById('segmentSelect')?.addEventListener('change', function() {
    const segmentCounts = {
        'all': '<?= array_sum(array_column($segments, 'count')) ?>',
        'active': '<?= $segments[1]['count'] ?? 0 ?>',
        'vip': '<?= $segments[2]['count'] ?? 0 ?>',
        'new': '<?= $segments[3]['count'] ?? 0 ?>',
        'inactive': '0'
    };
    
    document.getElementById('recipientCount').textContent = segmentCounts[this.value] || '0';
});
</script>
<?php
$additionalScripts = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

