<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">NFT Sertifikaları</h1>
            <p class="text-gray-600 mt-2">Evcil hayvanlarınız için blockchain tabanlı dijital sertifikalar</p>
        </div>

        <!-- NFT Mint Form -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Yeni NFT Sertifikası Oluştur</h2>
            <form id="mintNftForm" class="space-y-4">
                <?= \Core\CSRF::field() ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="pet_name" class="block text-sm font-medium text-gray-700">Pet Adı</label>
                        <input type="text" id="pet_name" name="pet_name" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="pet_type" class="block text-sm font-medium text-gray-700">Pet Türü</label>
                        <select id="pet_type" name="pet_type" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Seçiniz</option>
                            <option value="dog">Köpek</option>
                            <option value="cat">Kedi</option>
                            <option value="bird">Kuş</option>
                            <option value="fish">Balık</option>
                            <option value="other">Diğer</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="pet_breed" class="block text-sm font-medium text-gray-700">Irk/Cins</label>
                        <input type="text" id="pet_breed" name="pet_breed"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="image_url" class="block text-sm font-medium text-gray-700">Fotoğraf URL</label>
                        <input type="url" id="image_url" name="image_url"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                               placeholder="https://example.com/pet-photo.jpg">
                    </div>
                </div>
                <div>
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        NFT Sertifikası Oluştur
                    </button>
                </div>
            </form>
        </div>

        <!-- NFTs Grid -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">NFT Koleksiyonum</h2>
            <div id="nftsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Sample NFTs -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="https://via.placeholder.com/400x300?text=Golden+Retriever+NFT" 
                             alt="Golden Retriever NFT" class="w-full h-48 object-cover">
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900">Buddy - Golden Retriever</h3>
                        <p class="text-gray-600 text-sm mb-2">#NFT001</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Sahip: User123</span>
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                Aktif
                            </span>
                        </div>
                        <div class="mt-3 flex space-x-2">
                            <button class="flex-1 bg-blue-600 text-white py-2 px-3 rounded-md text-sm hover:bg-blue-700">
                                Transfer Et
                            </button>
                            <button class="flex-1 bg-gray-600 text-white py-2 px-3 rounded-md text-sm hover:bg-gray-700">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="https://via.placeholder.com/400x300?text=Persian+Cat+NFT" 
                             alt="Persian Cat NFT" class="w-full h-48 object-cover">
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900">Luna - Persian Cat</h3>
                        <p class="text-gray-600 text-sm mb-2">#NFT002</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Sahip: User123</span>
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                Aktif
                            </span>
                        </div>
                        <div class="mt-3 flex space-x-2">
                            <button class="flex-1 bg-blue-600 text-white py-2 px-3 rounded-md text-sm hover:bg-blue-700">
                                Transfer Et
                            </button>
                            <button class="flex-1 bg-gray-600 text-white py-2 px-3 rounded-md text-sm hover:bg-gray-700">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="https://via.placeholder.com/400x300?text=Budgie+NFT" 
                             alt="Budgie NFT" class="w-full h-48 object-cover">
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900">Charlie - Budgie</h3>
                        <p class="text-gray-600 text-sm mb-2">#NFT003</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Sahip: User123</span>
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                Aktif
                            </span>
                        </div>
                        <div class="mt-3 flex space-x-2">
                            <button class="flex-1 bg-blue-600 text-white py-2 px-3 rounded-md text-sm hover:bg-blue-700">
                                Transfer Et
                            </button>
                            <button class="flex-1 bg-gray-600 text-white py-2 px-3 rounded-md text-sm hover:bg-gray-700">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blockchain Info -->
        <div class="bg-blue-50 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Blockchain Özellikleri</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">🔒 Güvenlik</h3>
                    <p class="text-gray-600 text-sm">NFT'ler blockchain üzerinde güvenle saklanır ve değiştirilemez.</p>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">🎯 Doğruluk</h3>
                    <p class="text-gray-600 text-sm">Her sertifika benzersizdir ve sahiplik kanıtı sağlar.</p>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">🔄 Transfer</h3>
                    <p class="text-gray-600 text-sm">NFT'ler güvenli bir şekilde başkalarına transfer edilebilir.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('mintNftForm');
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        
        try {
            const response = await fetch('/blockchain/mint-nft', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('NFT başarıyla oluşturuldu!');
                form.reset();
                // Refresh NFTs list
                loadUserNfts();
            } else {
                alert('Hata: ' + result.error);
            }
        } catch (error) {
            alert('Bir hata oluştu: ' + error.message);
        }
    });
});

function loadUserNfts() {
    // Mock function - in real app, this would load actual NFTs
    console.log('Loading user NFTs...');
}

function transferNft(nftId) {
    const toAddress = prompt('Alıcı adresi:');
    if (toAddress) {
        // Mock transfer - in real app, this would call API
        console.log('Transferring NFT', nftId, 'to', toAddress);
        alert('Transfer işlemi başlatıldı!');
    }
}

function showNftDetails(nftId) {
    // Mock function - in real app, this would show NFT details
    console.log('Showing NFT details for', nftId);
    alert('NFT detayları gösteriliyor...');
}
</script>
