<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">AI Önerileri</h1>
        <p class="text-gray-600 mt-2">Size özel ürün, veteriner ve üretim önerileri</p>
    </div>

    <!-- Recommendation Tabs -->
    <div class="mb-8">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <button onclick="showTab('products')" id="tab-products" class="tab-button py-2 px-1 border-b-2 border-blue-500 font-medium text-sm text-blue-600">
                    Ürün Önerileri
                </button>
                <button onclick="showTab('vets')" id="tab-vets" class="tab-button py-2 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Veteriner Önerileri
                </button>
                <button onclick="showTab('breeding')" id="tab-breeding" class="tab-button py-2 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Üretim Önerileri
                </button>
            </nav>
        </div>
    </div>

    <!-- Products Tab -->
    <div id="content-products" class="tab-content">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Sample Product Recommendations -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="aspect-w-16 aspect-h-9 mb-4">
                    <img src="https://via.placeholder.com/300x200?text=Premium+Dog+Food" alt="Premium Dog Food" class="w-full h-48 object-cover rounded-lg">
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Premium Köpek Maması</h3>
                <p class="text-gray-600 mb-4">Yüksek protein içerikli, sağlıklı köpek maması</p>
                <div class="flex justify-between items-center">
                    <span class="text-2xl font-bold text-green-600">₺89.99</span>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Sepete Ekle
                    </button>
                </div>
                <div class="mt-2">
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        AI Önerisi
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="aspect-w-16 aspect-h-9 mb-4">
                    <img src="https://via.placeholder.com/300x200?text=Cat+Toys" alt="Cat Toys" class="w-full h-48 object-cover rounded-lg">
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Kedi Oyun Seti</h3>
                <p class="text-gray-600 mb-4">Interaktif kedi oyuncakları seti</p>
                <div class="flex justify-between items-center">
                    <span class="text-2xl font-bold text-green-600">₺45.99</span>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Sepete Ekle
                    </button>
                </div>
                <div class="mt-2">
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        AI Önerisi
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="aspect-w-16 aspect-h-9 mb-4">
                    <img src="https://via.placeholder.com/300x200?text=Pet+Grooming" alt="Pet Grooming" class="w-full h-48 object-cover rounded-lg">
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Pet Bakım Seti</h3>
                <p class="text-gray-600 mb-4">Profesyonel evcil hayvan bakım ürünleri</p>
                <div class="flex justify-between items-center">
                    <span class="text-2xl font-bold text-green-600">₺129.99</span>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Sepete Ekle
                    </button>
                </div>
                <div class="mt-2">
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        AI Önerisi
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Vets Tab -->
    <div id="content-vets" class="tab-content hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Sample Vet Recommendations -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center mb-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user-md text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Dr. Ahmet Yılmaz</h3>
                    <p class="text-gray-600">Köpek ve Kedi Uzmanı</p>
                </div>
                <div class="space-y-2 text-sm text-gray-600 mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                        Kadıköy, İstanbul
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-star text-yellow-400 mr-2"></i>
                        4.9 (127 değerlendirme)
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-gray-400 mr-2"></i>
                        24/7 Acil Hizmet
                    </div>
                </div>
                <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                    Randevu Al
                </button>
                <div class="mt-2 text-center">
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        AI Önerisi
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center mb-4">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user-md text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Dr. Zeynep Demir</h3>
                    <p class="text-gray-600">Egzotik Hayvan Uzmanı</p>
                </div>
                <div class="space-y-2 text-sm text-gray-600 mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                        Beşiktaş, İstanbul
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-star text-yellow-400 mr-2"></i>
                        4.8 (89 değerlendirme)
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-gray-400 mr-2"></i>
                        Hafta içi 9:00-18:00
                    </div>
                </div>
                <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                    Randevu Al
                </button>
                <div class="mt-2 text-center">
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        AI Önerisi
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Breeding Tab -->
    <div id="content-breeding" class="tab-content hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Sample Breeding Recommendations -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="aspect-w-16 aspect-h-9 mb-4">
                    <img src="https://via.placeholder.com/300x200?text=Golden+Retriever" alt="Golden Retriever" class="w-full h-48 object-cover rounded-lg">
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Golden Retriever Üretimi</h3>
                <p class="text-gray-600 mb-4">Sağlıklı, belgeli Golden Retriever yavruları</p>
                <div class="space-y-2 text-sm text-gray-600 mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-calendar text-gray-400 mr-2"></i>
                        Doğum: 15 Kasım 2025
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                        Ankara, Türkiye
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-certificate text-gray-400 mr-2"></i>
                        FCI Belgeli
                    </div>
                </div>
                <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                    İletişime Geç
                </button>
                <div class="mt-2 text-center">
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        AI Önerisi
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="aspect-w-16 aspect-h-9 mb-4">
                    <img src="https://via.placeholder.com/300x200?text=Persian+Cat" alt="Persian Cat" class="w-full h-48 object-cover rounded-lg">
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Persian Kedi Üretimi</h3>
                <p class="text-gray-600 mb-4">Safkan Persian kedi yavruları</p>
                <div class="space-y-2 text-sm text-gray-600 mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-calendar text-gray-400 mr-2"></i>
                        Doğum: 22 Kasım 2025
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                        İzmir, Türkiye
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-certificate text-gray-400 mr-2"></i>
                        TICA Belgeli
                    </div>
                </div>
                <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                    İletişime Geç
                </button>
                <div class="mt-2 text-center">
                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                        AI Önerisi
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Insights -->
    <div class="mt-12 bg-blue-50 rounded-lg p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">AI Öngörüleri</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg p-4">
                <h3 class="font-semibold text-gray-900 mb-2">Size Özel Öneriler</h3>
                <p class="text-gray-600 text-sm">Geçmiş alışverişlerinize ve tercihlerinize göre özel olarak seçilmiş ürünler.</p>
            </div>
            <div class="bg-white rounded-lg p-4">
                <h3 class="font-semibold text-gray-900 mb-2">Trend Analizi</h3>
                <p class="text-gray-600 text-sm">Piyasa trendlerini analiz ederek en popüler ve kaliteli ürünleri sunuyoruz.</p>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all content
    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => content.classList.add('hidden'));
    
    // Remove active class from all tabs
    const tabs = document.querySelectorAll('.tab-button');
    tabs.forEach(tab => {
        tab.classList.remove('border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected content
    document.getElementById('content-' + tabName).classList.remove('hidden');
    
    // Add active class to selected tab
    const activeTab = document.getElementById('tab-' + tabName);
    activeTab.classList.remove('border-transparent', 'text-gray-500');
    activeTab.classList.add('border-blue-500', 'text-blue-600');
}

// Load recommendations via AJAX
document.addEventListener('DOMContentLoaded', function() {
    loadRecommendations('products');
});

function loadRecommendations(type) {
    // Mock data loading - in real app, this would be AJAX calls
    console.log('Loading ' + type + ' recommendations...');
}
</script>
