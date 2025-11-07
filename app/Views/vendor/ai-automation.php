<?php
$title = $title ?? 'AI ve Otomasyon';
$automation = $automation ?? [];
$vendor = $vendor ?? null;
$currentPage = 'ai-automation';

// Start capturing additional head content
ob_start();
?>
<style>
    .ai-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .ai-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .ai-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .pricing-gradient {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .inventory-gradient {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    .chatbot-gradient {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    .insights-gradient {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }
</style>
<?php
$additionalHead = ob_get_clean();

// Start capturing content
ob_start();
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">AI ve Otomasyon</h1>
    <p class="text-gray-600">Yapay zeka destekli otomasyon araçlarını kullanın</p>
</div>

<!-- AI Tools Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="ai-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 rounded-full pricing-gradient flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.86.45 2.79 1.86 2.85 3.39H14.3c-.05-1.11-.64-1.87-2.22-1.87-1.5 0-2.4.68-2.4 1.64 0 .84.65 1.39 2.67 1.91s4.18 1.39 4.18 3.91c-.01 1.83-1.38 2.83-3.12 3.16z"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="font-semibold text-gray-900">Otomatik Fiyatlandırma</h3>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-4">AI ile dinamik fiyatlandırma</p>
        <div class="text-xs text-gray-500">Yakında...</div>
    </div>

    <div class="ai-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 rounded-full inventory-gradient flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20 7h-4V4c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v3H4c-1.1 0-2 .9-2 2v11c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zM10 4h4v3h-4V4zm10 16H4V9h16v11z"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="font-semibold text-gray-900">Stok Optimizasyonu</h3>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-4">Akıllı stok yönetimi</p>
        <div class="text-xs text-gray-500">Yakında...</div>
    </div>

    <div class="ai-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 rounded-full chatbot-gradient flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="font-semibold text-gray-900">AI Chatbot</h3>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-4">Otomatik müşteri desteği</p>
        <div class="text-xs text-gray-500">Yakında...</div>
    </div>

    <div class="ai-card bg-white rounded-lg shadow p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 rounded-full insights-gradient flex items-center justify-center text-white">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="font-semibold text-gray-900">AI İçgörüleri</h3>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-4">Akıllı iş analitiği</p>
        <div class="text-xs text-gray-500">Yakında...</div>
    </div>
</div>

<!-- AI Features Overview -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-6">AI Otomasyon Özellikleri</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="border rounded-lg p-4">
            <div class="flex items-start">
                <div class="w-10 h-10 rounded-full pricing-gradient flex items-center justify-center text-white mr-3">
                    💰
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Otomatik Fiyatlandırma</h4>
                    <p class="text-sm text-gray-600 mb-3">Rakip fiyatlarını analiz ederek otomatik fiyat ayarlaması yapın. Pazar koşullarına göre dinamik fiyatlandırma stratejisi uygulayın.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Rakip fiyat izleme</li>
                        <li>• Dinamik fiyat ayarlama</li>
                        <li>• Kar marjı optimizasyonu</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border rounded-lg p-4">
            <div class="flex items-start">
                <div class="w-10 h-10 rounded-full inventory-gradient flex items-center justify-center text-white mr-3">
                    📦
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">Stok Optimizasyonu</h4>
                    <p class="text-sm text-gray-600 mb-3">Satış trendlerini analiz ederek optimal stok seviyelerini belirleyin. Stok tükenmesi ve aşırı stoklama risklerini minimize edin.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Talep tahmini</li>
                        <li>• Otomatik sipariş önerileri</li>
                        <li>• Düşük stok uyarıları</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border rounded-lg p-4">
            <div class="flex items-start">
                <div class="w-10 h-10 rounded-full chatbot-gradient flex items-center justify-center text-white mr-3">
                    🤖
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">AI Chatbot</h4>
                    <p class="text-sm text-gray-600 mb-3">7/24 otomatik müşteri desteği sağlayın. Sık sorulan sorulara anında cevap verin ve müşteri memnuniyetini artırın.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• 7/24 otomatik destek</li>
                        <li>• Doğal dil işleme</li>
                        <li>• Özelleştirilebilir yanıtlar</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border rounded-lg p-4">
            <div class="flex items-start">
                <div class="w-10 h-10 rounded-full insights-gradient flex items-center justify-center text-white mr-3">
                    📊
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-2">AI İçgörüleri</h4>
                    <p class="text-sm text-gray-600 mb-3">İşletmeniz hakkında akıllı öngörüler ve öneriler alın. Satış tahminleri ve pazar analizi yapın.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Satış tahminleri</li>
                        <li>• Müşteri davranış analizi</li>
                        <li>• Pazar trend analizi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Coming Soon Notice -->
<div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg shadow-lg p-8 text-center text-white">
    <svg class="w-16 h-16 mx-auto mb-4 opacity-90" fill="currentColor" viewBox="0 0 24 24">
        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
    </svg>
    <h2 class="text-2xl font-bold mb-2">AI Otomasyon Özellikleri Yakında Geliyor!</h2>
    <p class="text-white/90">Yapay zeka destekli otomasyon araçları üzerinde çalışıyoruz. Çok yakında işletmenizi daha verimli yönetmek için güçlü AI araçlarına sahip olacaksınız.</p>
</div>

<?php
$content = ob_get_clean();
$additionalScripts = '';
include 'layout.php';
?>