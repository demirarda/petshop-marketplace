<?php 
$currentPage = 'logistics';
$additionalHead = '';

ob_start();
?>

<div class="p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Yeni Tedarikçi Ekle</h1>
        <p class="mt-2 text-sm text-gray-600">Tedarikçi bilgilerini girin</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="/vendor/logistics/suppliers">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
            
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tedarikçi Adı</label>
                    <input type="text" name="name" required 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                           placeholder="Şirket adı">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">İletişim Kişisi</label>
                    <input type="text" name="contact_person" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                           placeholder="Ad Soyad">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">E-posta</label>
                    <input type="email" name="email" required 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                           placeholder="ornek@email.com">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Telefon</label>
                    <input type="tel" name="phone" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                           placeholder="0555 555 55 55">
                </div>
                
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Adres</label>
                    <textarea name="address" rows="3" 
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                              placeholder="Tam adres..."></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Teslimat Süresi (gün)</label>
                    <input type="number" name="lead_time" min="1" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                           placeholder="Örn: 7">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Ödeme Vadesi (gün)</label>
                    <input type="number" name="payment_terms" min="0" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                           placeholder="Örn: 30">
                </div>
            </div>
            
            <div class="mt-6 flex items-center justify-end space-x-4 pt-6 border-t">
                <a href="/vendor/logistics/suppliers" class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                    İptal
                </a>
                <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-md text-sm font-medium hover:bg-purple-700">
                    Tedarikçi Ekle
                </button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>

