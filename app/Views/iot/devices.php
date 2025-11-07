<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">IoT Cihazlar</h1>
            <p class="text-gray-600 mt-2">Akıllı evcil hayvan cihazlarınızı yönetin ve izleyin</p>
        </div>

        <!-- Add Device Form -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Yeni Cihaz Ekle</h2>
            <form id="addDeviceForm" class="space-y-4">
                <?= \Core\CSRF::field() ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="device_name" class="block text-sm font-medium text-gray-700">Cihaz Adı</label>
                        <input type="text" id="device_name" name="device_name" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="device_type" class="block text-sm font-medium text-gray-700">Cihaz Türü</label>
                        <select id="device_type" name="device_type" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Seçiniz</option>
                            <option value="smart_feeder">Akıllı Mama Kabı</option>
                            <option value="health_monitor">Sağlık Monitörü</option>
                            <option value="gps_tracker">GPS Takip Cihazı</option>
                            <option value="camera">Güvenlik Kamerası</option>
                            <option value="water_fountain">Su Çeşmesi</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="device_serial" class="block text-sm font-medium text-gray-700">Seri Numarası</label>
                    <input type="text" id="device_serial" name="device_serial"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Cihaz Ekle
                    </button>
                </div>
            </form>
        </div>

        <!-- Devices Grid -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Bağlı Cihazlar</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Smart Feeder -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 text-xl">🍽️</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Akıllı Mama Kabı</h3>
                                <p class="text-gray-600 text-sm">SmartFeeder Pro</p>
                            </div>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                            Aktif
                        </span>
                    </div>
                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex justify-between">
                            <span>Mama Seviyesi:</span>
                            <span class="font-semibold">75%</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Son Besleme:</span>
                            <span class="font-semibold">2 saat önce</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pil Durumu:</span>
                            <span class="font-semibold text-green-600">85%</span>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button class="flex-1 bg-blue-600 text-white py-2 px-3 rounded-md text-sm hover:bg-blue-700">
                            Ayarlar
                        </button>
                        <button class="flex-1 bg-gray-600 text-white py-2 px-3 rounded-md text-sm hover:bg-gray-700">
                            Detaylar
                        </button>
                    </div>
                </div>

                <!-- Health Monitor -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <span class="text-green-600 text-xl">❤️</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Sağlık Monitörü</h3>
                                <p class="text-gray-600 text-sm">HealthTracker Max</p>
                            </div>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                            Aktif
                        </span>
                    </div>
                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex justify-between">
                            <span>Kalp Atışı:</span>
                            <span class="font-semibold text-green-600">120 bpm</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Aktivite:</span>
                            <span class="font-semibold">Normal</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pil Durumu:</span>
                            <span class="font-semibold text-yellow-600">45%</span>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button class="flex-1 bg-blue-600 text-white py-2 px-3 rounded-md text-sm hover:bg-blue-700">
                            Ayarlar
                        </button>
                        <button class="flex-1 bg-gray-600 text-white py-2 px-3 rounded-md text-sm hover:bg-gray-700">
                            Detaylar
                        </button>
                    </div>
                </div>

                <!-- GPS Tracker -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <span class="text-purple-600 text-xl">📍</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">GPS Takip Cihazı</h3>
                                <p class="text-gray-600 text-sm">PetTracker Plus</p>
                            </div>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                            Aktif
                        </span>
                    </div>
                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex justify-between">
                            <span>Konum:</span>
                            <span class="font-semibold">Evde</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Mesafe:</span>
                            <span class="font-semibold">0 m</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pil Durumu:</span>
                            <span class="font-semibold text-red-600">15%</span>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button class="flex-1 bg-blue-600 text-white py-2 px-3 rounded-md text-sm hover:bg-blue-700">
                            Harita
                        </button>
                        <button class="flex-1 bg-gray-600 text-white py-2 px-3 rounded-md text-sm hover:bg-gray-700">
                            Detaylar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- IoT Features -->
        <div class="bg-blue-50 rounded-lg p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">IoT Özellikleri</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">🤖 Otomatik Besleme</h3>
                    <p class="text-gray-600 text-sm">Programlanabilir mama verme sistemi</p>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">📊 Sağlık İzleme</h3>
                    <p class="text-gray-600 text-sm">Gerçek zamanlı sağlık verileri</p>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">📍 Konum Takibi</h3>
                    <p class="text-gray-600 text-sm">GPS ile güvenli takip sistemi</p>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">📱 Mobil Bildirimler</h3>
                    <p class="text-gray-600 text-sm">Anlık bildirimler ve uyarılar</p>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">📈 Veri Analizi</h3>
                    <p class="text-gray-600 text-sm">Detaylı raporlar ve istatistikler</p>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">🔒 Güvenlik</h3>
                    <p class="text-gray-600 text-sm">Şifreli veri iletimi</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('addDeviceForm');
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        
        try {
            const response = await fetch('/iot/connect-device', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Cihaz başarıyla eklendi!');
                form.reset();
                // Refresh devices list
                loadDevices();
            } else {
                alert('Hata: ' + result.error);
            }
        } catch (error) {
            alert('Bir hata oluştu: ' + error.message);
        }
    });
});

function loadDevices() {
    // Mock function - in real app, this would load actual devices
    console.log('Loading devices...');
}

function openDeviceSettings(deviceId) {
    // Mock function - in real app, this would open device settings
    console.log('Opening settings for device', deviceId);
    alert('Cihaz ayarları açılıyor...');
}

function viewDeviceDetails(deviceId) {
    // Mock function - in real app, this would show device details
    console.log('Viewing details for device', deviceId);
    alert('Cihaz detayları gösteriliyor...');
}

function openDeviceMap(deviceId) {
    // Mock function - in real app, this would open map
    console.log('Opening map for device', deviceId);
    alert('Harita açılıyor...');
}
</script>
