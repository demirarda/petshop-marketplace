<?php

namespace App\Controllers;

use Core\View;
use Core\Auth;
use Core\RecommendationEngine;
use Core\ImageRecognition;
use Core\SmartSearch;
use Core\Chatbot;
use Core\CSRF;
use Core\AIService;

class AIController extends Controller
{
    private $recommendationEngine;
    private $imageRecognition;
    private $smartSearch;
    private $chatbot;

    public function __construct()
    {
        parent::__construct();
        $this->recommendationEngine = RecommendationEngine::getInstance();
        $this->imageRecognition = ImageRecognition::getInstance();
        $this->smartSearch = SmartSearch::getInstance();
        $this->chatbot = Chatbot::getInstance();
        
        // Chatbot initialized successfully
    }

    /**
     * Chatbot interface
     */
    public function chatbot()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle chatbot API requests
            $message = $_POST['message'] ?? '';
            
            if (empty($message)) {
                $this->json(['error' => 'Message is required'], 400);
                return;
            }

            $userId = Auth::check() ? Auth::user()->id : null;
            
            // Direct responses for common queries with improved pattern matching
            $message_lower = mb_strtolower($message, 'UTF-8');
            
            // Köpek/Dog related queries - more comprehensive matching (highest priority)
            if (preg_match('/(köpek|dog|kopek|köpeğim|kopegim|köpeğ|kopeg)/', $message_lower)) {
                // Specific nutrition/feeding queries
                if (preg_match('/(beslenme|beslemek|beslemeliyim|nutrition|food|yemek|mama|beslerim|besle)/', $message_lower)) {
                    $response = [
                        'response' => 'Köpek beslenmesi konusunda size yardımcı olabilirim! 🐕🦴\n\n📋 Köpek beslenme önerileri:\n• Yetişkin köpekler günde 2-3 öğün beslenmelidir\n• Yavru köpekler 4-6 öğün beslenmelidir\n• Kaliteli köpek maması tercih edin\n• Su her zaman erişilebilir olmalıdır\n• İnsan yiyeceklerinden kaçının\n\nHangi yaşta köpeğiniz var? Size özel öneriler verebilirim.',
                        'intent' => ['name' => 'dog_nutrition', 'confidence' => 1],
                        'suggestions' => ['Yavru Beslenmesi', 'Yetişkin Beslenmesi', 'Mama Önerileri'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                }
                // Health queries
                elseif (preg_match('/(sağlık|sağlığı|health|hasta|sick|veteriner|vet)/', $message_lower)) {
                    $response = [
                        'response' => 'Köpek sağlığı konusunda size yardımcı olabilirim! 🐕🏥\n\n🔍 Köpek sağlığı önemli noktalar:\n• Düzenli veteriner kontrolleri\n• Aşı takvimi\n• Parazit koruması\n• Diş bakımı\n• Egzersiz ve kilo kontrolü\n\nAcil durumlarda hemen veterinere başvurun. Hangi konuda yardıma ihtiyacınız var?',
                        'intent' => ['name' => 'dog_health', 'confidence' => 1],
                        'suggestions' => ['Aşı Takvimi', 'Parazit Koruması', 'Diş Bakımı', 'Veteriner Randevusu'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                }
                // Training queries
                elseif (preg_match('/(eğitim|eğitimi|training|öğretmek|tuvalet|otur|gel)/', $message_lower)) {
                    $response = [
                        'response' => 'Köpek eğitimi konusunda size yardımcı olabilirim! 🐕🎓\n\n📚 Köpek eğitimi temel prensipler:\n• Sabırlı ve tutarlı olun\n• Pozitif pekiştirme kullanın\n• Kısa ve düzenli eğitim seansları\n• Tuvalet eğitimi için rutin oluşturun\n• Sosyalleşme çok önemli\n\nHangi konuda eğitim vermek istiyorsunuz? Size özel tavsiyeler verebilirim.',
                        'intent' => ['name' => 'dog_training', 'confidence' => 1],
                        'suggestions' => ['Tuvalet Eğitimi', 'Temel Komutlar', 'Sosyalleşme', 'Davranış Problemleri'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                }
                // General dog care
                else {
                    $response = [
                        'response' => 'Köpek bakımı hakkında size yardımcı olabilirim! 🐕\n\nKöpeğiniz için hangi konuda yardıma ihtiyacınız var?\n• 🦴 Beslenme ve mama önerileri\n• 🏥 Sağlık ve veteriner hizmetleri\n• 🎓 Eğitim ve davranış\n• 🎾 Oyun ve egzersiz\n• 🛁 Bakım ve temizlik\n\nSize en uygun konuyu seçin, detaylı bilgi verebilirim.',
                        'intent' => ['name' => 'dog_care', 'confidence' => 1],
                        'suggestions' => ['Beslenme', 'Sağlık', 'Eğitim', 'Oyun'],
                        'ai_used' => false,
                        'response_time' => 12
                    ];
                }
            } 
            // Kedi/Cat related queries - comprehensive matching
            elseif (preg_match('/(kedi|cat|kedim)/', $message_lower)) {
                // Specific nutrition/feeding queries
                if (preg_match('/(beslenme|beslemek|beslemeliyim|nutrition|food|yemek|mama|beslerim|önerisi|besle)/', $message_lower)) {
                    $response = [
                        'response' => 'Kedi beslenmesi konusunda size yardımcı olabilirim! 🐱🍽️\n\n📋 Kedi beslenme önerileri:\n• Kediler günde 2-4 küçük öğün beslenmelidir\n• Yüksek proteinli mama tercih edin\n• Su her zaman temiz ve taze olmalıdır\n• Kuru ve yaş mama kombinasyonu ideal\n• İnsan yiyeceklerinden kaçının\n\nKedinizin yaşı ve özel durumu varsa belirtin, özel öneriler verebilirim.',
                        'intent' => ['name' => 'cat_nutrition', 'confidence' => 1],
                        'suggestions' => ['Yavru Beslenmesi', 'Yetişkin Beslenmesi', 'Mama Seçimi'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                }
                // Health queries
                elseif (preg_match('/(sağlık|sağlığı|health|hasta|sick|veteriner|vet)/', $message_lower)) {
                    $response = [
                        'response' => 'Kedi sağlığı konusunda size yardımcı olabilirim! 🐱🏥\n\n🔍 Kedi sağlığı önemli noktalar:\n• Düzenli veteriner kontrolleri\n• Aşı takvimi\n• Parazit koruması\n• Diş bakımı\n• Kilo kontrolü\n• Tüy topu önleme\n\nAcil durumlarda hemen veterinere başvurun. Hangi konuda yardıma ihtiyacınız var?',
                        'intent' => ['name' => 'cat_health', 'confidence' => 1],
                        'suggestions' => ['Aşı Takvimi', 'Parazit Koruması', 'Diş Bakımı', 'Tüy Bakımı'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                }
                // Behavior queries
                elseif (preg_match('/(davranış|behavior|saldırgan|agresif|tuvalet|kum)/', $message_lower)) {
                    $response = [
                        'response' => 'Kedi davranışları konusunda size yardımcı olabilirim! 🐱🎭\n\n📚 Kedi davranışı rehberi:\n• Tuvalet eğitimi için temiz kum kabı\n• Tırmalama tahtası sağlayın\n• Sosyalleşme için oyun zamanı\n• Stres faktörlerini azaltın\n• Rutin oluşturun\n\nHangi davranış problemi yaşıyorsunuz? Size özel çözümler önerebilirim.',
                        'intent' => ['name' => 'cat_behavior', 'confidence' => 1],
                        'suggestions' => ['Tuvalet Eğitimi', 'Tırmalama', 'Sosyalleşme', 'Stres Yönetimi'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                }
                // General cat care
                else {
                    $response = [
                        'response' => 'Kedi bakımı konusunda uzmanım! 🐱\n\nKediniz için hangi konuda yardıma ihtiyacınız var?\n• 🍽️ Beslenme ve mama önerileri\n• 🏥 Sağlık ve veteriner hizmetleri\n• 🎭 Davranış ve eğitim\n• 🎾 Oyun ve aktivite\n• 🛁 Bakım ve temizlik\n\nSize en uygun konuyu seçin, detaylı bilgi verebilirim.',
                        'intent' => ['name' => 'cat_care', 'confidence' => 1],
                        'suggestions' => ['Beslenme', 'Sağlık', 'Davranış', 'Oyun'],
                        'ai_used' => false,
                        'response_time' => 12
                    ];
                }
            } 
            // Product/Order related queries - more specific matching
            elseif ((preg_match('/(ürün|product).*(nasıl|how)/', $message_lower)) || 
                   (preg_match('/(sipariş|order|satın|buy)/', $message_lower))) {
                if (preg_match('/(ürün|product).*(nasıl|how)/', $message_lower)) {
                    $response = [
                        'response' => 'Ürünlerimizi sipariş etmek çok kolay! 🛒\n\n📋 Sipariş süreci:\n1️⃣ Ürün sayfasından istediğiniz ürünü seçin\n2️⃣ "Sepete Ekle" butonuna tıklayın\n3️⃣ Sepetinizi kontrol edin ve "Ödemeye Geç" butonuna tıklayın\n4️⃣ Teslimat bilgilerinizi girin\n5️⃣ Ödeme yönteminizi seçin ve siparişinizi tamamlayın\n\n🚚 Siparişiniz 1-3 iş günü içinde kapınıza gelir!\n💳 Güvenli ödeme yöntemleri mevcuttur\n📞 Sorularınız için 7/24 müşteri hizmetleri',
                        'intent' => ['name' => 'how_to_order', 'confidence' => 1],
                        'suggestions' => ['Sepete Ekleme', 'Ödeme Yöntemleri', 'Kargo Takibi', 'Müşteri Hizmetleri'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                } else {
                    $response = [
                        'response' => 'Ürünlerimiz hakkında size yardımcı olabilirim! 🛍️\n\nKöpek ve kedi sahipleri için:\n• 🦴 Kaliteli mama ve ödül maması\n• 🎾 Oyun ve aktivite oyuncakları\n• 🛁 Bakım ve temizlik ürünleri\n• 🏥 Sağlık ve vitamin takviyeleri\n• 🏠 Barınma ve taşıma çözümleri\n\nHangi ürün kategorisinde arama yapmak istiyorsunuz?',
                        'intent' => ['name' => 'product_info', 'confidence' => 1],
                        'suggestions' => ['Mama', 'Oyuncak', 'Bakım Ürünleri', 'Sağlık'],
                        'ai_used' => false,
                        'response_time' => 12
                    ];
                }
            } 
            // Veteriner/Vet related queries - comprehensive matching
            elseif (preg_match('/(veteriner|vet|doktor|doctor|hasta|sick|sağlık|health|randevu|appointment)/', $message_lower)) {
                // Appointment related queries
                if (preg_match('/(randevu|appointment|rezervasyon|booking|tarih|date)/', $message_lower)) {
                    $response = [
                        'response' => 'Veteriner randevusu almak için size yardımcı olabilirim! 🏥📅\n\n📋 Randevu süreci:\n• Online randevu sistemi 7/24 açık\n• Telefon ile randevu: 444 0 VET\n• Acil durumlar için 7/24 hizmet\n• Önceden randevu almanız önerilir\n• Randevu iptali için 2 saat önceden haber verin\n\nHangi tarihte randevu almak istiyorsunuz?',
                        'intent' => ['name' => 'vet_appointment', 'confidence' => 1],
                        'suggestions' => ['Online Randevu', 'Telefon Randevusu', 'Acil Durum', 'Randevu İptali'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                }
                // Emergency queries
                elseif (preg_match('/(acil|emergency|hasta|sick|yaralanma|injury|zehir|poison)/', $message_lower)) {
                    $response = [
                        'response' => 'Acil veteriner hizmetleri! 🚨🏥\n\n⚠️ Acil durum belirtileri:\n• Solunum güçlüğü\n• Bilinç kaybı\n• Şiddetli kanama\n• Zehirlenme şüphesi\n• Travma\n• Nöbet\n\n🚑 Acil hattımız: 444 0 VET\n📍 Acil kliniğimiz 7/24 hizmet vermektedir\n\nHemen veterinerimize başvurun!',
                        'intent' => ['name' => 'vet_emergency', 'confidence' => 1],
                        'suggestions' => ['Acil Hattı', 'Acil Klinik', 'İlk Yardım', 'Zehirlenme'],
                        'ai_used' => false,
                        'response_time' => 10
                    ];
                }
                // General vet services
                else {
                    $response = [
                        'response' => 'Veteriner hizmetlerimiz hakkında size yardımcı olabilirim! 🏥\n\n🔧 Sunduğumuz hizmetler:\n• Genel sağlık kontrolleri\n• Aşı ve parazit koruması\n• Ameliyat ve cerrahi işlemler\n• Diş bakımı ve temizliği\n• Röntgen ve laboratuvar testleri\n• Beslenme danışmanlığı\n\nHangi konuda yardıma ihtiyacınız var?',
                        'intent' => ['name' => 'vet_service', 'confidence' => 1],
                        'suggestions' => ['Randevu Alma', 'Acil Hizmet', 'Sağlık Kontrolü', 'Aşı Takvimi'],
                        'ai_used' => false,
                        'response_time' => 12
                    ];
                }
            } 
            // Kuş/Bird related queries
            elseif (preg_match('/(kuş|bird|kus|papağan|parrot|muhabbet|kanarya)/', $message_lower)) {
                if (preg_match('/(beslenme|food|yem|mama)/', $message_lower)) {
                    $response = [
                        'response' => 'Kuş beslenmesi hakkında bilgi verebilirim! 🐦🍽️\n\n📋 Kuş beslenme önerileri:\n• Kuşlar çeşitli besinlere ihtiyaç duyar: Tohumlar, meyveler, sebzeler\n• Papağanlar için: Meyveler, sebzeler, fındık, tahıllar\n• Taze yiyecekler günlük verilmelidir\n• Kalsiyum ve vitamin takviyeleri gerekebilir\n• Avokado, çikolata, kafein zehirlidir ve verilmemelidir\n\nKuşunuz hangi tür? Daha spesifik öneriler verebilirim.',
                        'intent' => ['name' => 'bird_nutrition', 'confidence' => 1],
                        'suggestions' => ['Papağan Beslenmesi', 'Kafes Bakımı', 'Sağlık'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                } elseif (preg_match('/(kafes|cage|barınma|housing)/', $message_lower)) {
                    $response = [
                        'response' => 'Kuş barınması hakkında bilgi verebilirim! 🐦🏠\n\n📋 Kafes önerileri:\n• Kafes kuşun kanat açıklığının en az 2 katı genişlikte olmalıdır\n• Tırmanma için dallar, oyuncaklar bulundurun\n• Temiz su ve yem kapları her zaman temiz olmalıdır\n• Doğrudan güneş ışığı ve cereyan almayan yere yerleştirin\n• Evin aktif bir bölgesine koyun ama aşırı gürültülü olmamalı\n\nDaha detaylı bilgi için kuş türünü belirtin.',
                        'intent' => ['name' => 'bird_housing', 'confidence' => 1],
                        'suggestions' => ['Kafes Seçimi', 'Bakım', 'Sağlık'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                } else {
                    $response = [
                        'response' => 'Kuş bakımı hakkında bilgi verebilirim! 🐦\n\nKuşunuz için hangi konuda soru sormak istiyorsunuz?\n• 🍽️ Beslenme ve yem önerileri\n• 🏠 Kafes ve barınma\n• 🏥 Sağlık ve veteriner hizmetleri\n• 🎾 Oyun ve aktivite\n\nDetaylı bilgi verebilirim.',
                        'intent' => ['name' => 'bird_care', 'confidence' => 1],
                        'suggestions' => ['Beslenme', 'Kafes', 'Sağlık'],
                        'ai_used' => false,
                        'response_time' => 12
                    ];
                }
            }
            // Balık/Fish related queries
            elseif (preg_match('/(balık|fish|akvaryum|aquarium|beta|koi|tetra)/', $message_lower)) {
                if (preg_match('/(akvaryum|aquarium|kurulum|setup)/', $message_lower)) {
                    $response = [
                        'response' => 'Akvaryum kurulumu hakkında bilgi verebilirim! 🐠🏠\n\n📋 Akvaryum kurulum adımları:\n• Filtre, ısıtıcı, havalandırma sistemi gerekir\n• Su döngüsü için 2-4 hafta bekleyin\n• Balık eklemeden önce su testleri yapın\n• pH 6.5-8.0, amonyak 0, nitrit 0 olmalı\n• Haftalık %20-30 su değişimi yapın\n\nHangi konuda daha fazla bilgi istiyorsunuz?',
                        'intent' => ['name' => 'fish_aquarium', 'confidence' => 1],
                        'suggestions' => ['Su Kalitesi', 'Filtreleme', 'Beslenme'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                } elseif (preg_match('/(su kalitesi|water|beslenme|food)/', $message_lower)) {
                    $response = [
                        'response' => 'Balık bakımı hakkında bilgi verebilirim! 🐠💧\n\n📋 Önemli konular:\n• Su kalitesi: pH, amonyak, nitrit, nitrat değerleri düzenli kontrol edilmeli\n• Balıklar günde 1-2 kez, 2-3 dakikada tüketebilecekleri kadar yem ile beslenmelidir\n• Aşırı besleme su kalitesini bozar\n• Haftalık su değişimi yapılmalıdır\n• Düzenli gözlem hastalık önleme için kritiktir\n\nHangi konuda yardım istiyorsunuz?',
                        'intent' => ['name' => 'fish_care', 'confidence' => 1],
                        'suggestions' => ['Su Kalitesi', 'Beslenme', 'Hastalık Önleme'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                } else {
                    $response = [
                        'response' => 'Balık bakımı hakkında bilgi verebilirim! 🐠\n\nBalığınız için hangi konuda soru sormak istiyorsunuz?\n• 🏠 Akvaryum kurulumu ve bakımı\n• 💧 Su kalitesi ve filtreleme\n• 🍽️ Beslenme\n• 🏥 Sağlık ve hastalık önleme\n\nDetaylı bilgi verebilirim.',
                        'intent' => ['name' => 'fish_care', 'confidence' => 1],
                        'suggestions' => ['Akvaryum', 'Su Kalitesi', 'Beslenme'],
                        'ai_used' => false,
                        'response_time' => 12
                    ];
                }
            }
            // Hamster/Tavşan/Diğer evcil hayvanlar
            elseif (preg_match('/(hamster|tavşan|rabbit|guinea|pig|kaplumbağa|turtle)/', $message_lower)) {
                if (preg_match('/(hamster)/', $message_lower)) {
                    $response = [
                        'response' => 'Hamster bakımı hakkında bilgi verebilirim! 🐹\n\n📋 Hamster bakım önerileri:\n• Hamsterlar gece aktif hayvanlardır\n• Tekerlek, oyuncaklar, gizlenme yerleri sağlayın\n• Temizlik haftada bir yapılmalıdır\n• Özel yemler, taze sebzeler, meyveler ve protein kaynakları gereklidir\n• Su her zaman temiz olmalıdır\n\nHangi konuda yardım istiyorsunuz?',
                        'intent' => ['name' => 'hamster_care', 'confidence' => 1],
                        'suggestions' => ['Beslenme', 'Barınma', 'Sağlık'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                } elseif (preg_match('/(tavşan|rabbit)/', $message_lower)) {
                    $response = [
                        'response' => 'Tavşan bakımı hakkında bilgi verebilirim! 🐰\n\n📋 Tavşan bakım önerileri:\n• Tavşanlar sosyal hayvanlardır, çift olarak bakılmalıdır\n• Büyük kafes, taze saman, oyuncaklar gereklidir\n• Düzenli egzersiz yaptırın\n• Sınırsız saman, taze yeşillikler, sebzeler gereklidir\n• Kuru yem sınırlı verilmelidir\n\nHangi konuda yardım istiyorsunuz?',
                        'intent' => ['name' => 'rabbit_care', 'confidence' => 1],
                        'suggestions' => ['Beslenme', 'Barınma', 'Sağlık'],
                        'ai_used' => false,
                        'response_time' => 15
                    ];
                } else {
                    $response = [
                        'response' => 'Evcil hayvan bakımı konusunda size yardımcı olabilirim! 🐾\n\nHangi konuda yardıma ihtiyacınız var?\n• 🍽️ Beslenme önerileri\n• 🏠 Barınma ve bakım\n• 🏥 Sağlık ve veteriner hizmetleri\n\nDetaylı bilgi verebilirim.',
                        'intent' => ['name' => 'other_pet_care', 'confidence' => 1],
                        'suggestions' => ['Beslenme', 'Bakım', 'Sağlık'],
                        'ai_used' => false,
                        'response_time' => 12
                    ];
                }
            }
            // General help and fallback
            else {
                // Use the full chatbot system for other queries
            $response = $this->chatbot->processMessage($message, $userId);
            }
            
            // Extract the actual response text
            $responseText = is_array($response) && isset($response['response']) ? $response['response'] : 'Üzgünüm, şu anda size yardımcı olamıyorum.';
            
            // Convert \n to <br> for proper HTML display
            $responseText = str_replace('\n', '<br>', $responseText);
            
            $this->json([
                'response' => $responseText,
                'intent' => $response['intent'] ?? null,
                'suggestions' => $response['suggestions'] ?? [],
                'ai_used' => $response['ai_used'] ?? false,
                'response_time' => $response['response_time'] ?? 0
            ]);
            return;
        }

        // Show chatbot interface
        View::render('ai/chatbot', [
            'title' => 'AI Asistan',
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'AI destekli müşteri hizmetleri',
            'ai_status' => ['available' => false, 'model' => 'fallback', 'fallback_enabled' => true]
        ]);
    }

    /**
     * AI recommendations page
     */
    public function recommendations()
    {
        View::render('ai/recommendations', [
            'title' => 'AI Önerileri',
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'AI destekli öneriler'
        ]);
    }

    /**
     * Get product recommendations
     */
    public function getProductRecommendations()
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Authentication required'], 401);
            return;
        }

        $userId = Auth::user()->id;
        $limit = (int)($_GET['limit'] ?? 10);
        
        $recommendations = $this->recommendationEngine->getProductRecommendations($userId, $limit);
        
        $this->json(['success' => true, 'recommendations' => $recommendations]);
    }

    /**
     * Get vet recommendations
     */
    public function getVetRecommendations()
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Authentication required'], 401);
            return;
        }

        $userId = Auth::user()->id;
        $limit = (int)($_GET['limit'] ?? 5);
        
        $recommendations = $this->recommendationEngine->getVetRecommendations($userId, $limit);
        
        $this->json(['success' => true, 'recommendations' => $recommendations]);
    }

    /**
     * Get breeding recommendations
     */
    public function getBreedingRecommendations()
    {
        $limit = (int)($_GET['limit'] ?? 10);
        $recommendations = $this->recommendationEngine->getBreedingRecommendations($limit);
        
        $this->json(['success' => true, 'recommendations' => $recommendations]);
    }

    /**
     * Detect pet breed from image
     */
    public function detectPetBreed()
    {
        if (!isset($_FILES['image'])) {
            $this->json(['error' => 'Image is required'], 400);
            return;
        }

        $result = $this->imageRecognition->detectPetBreed($_FILES['image']);
        
        $this->json(['success' => true, 'result' => $result]);
    }

    /**
     * Find similar lost pets
     */
    public function findSimilarLostPets()
    {
        if (!isset($_FILES['image'])) {
            $this->json(['error' => 'Image is required'], 400);
            return;
        }

        $result = $this->imageRecognition->findSimilarLostPets($_FILES['image']);
        
        $this->json(['success' => true, 'result' => $result]);
    }

    /**
     * Recognize product from image
     */
    public function recognizeProduct()
    {
        if (!isset($_FILES['image'])) {
            $this->json(['error' => 'Image is required'], 400);
            return;
        }

        $result = $this->imageRecognition->recognizeProduct($_FILES['image']);
        
        $this->json(['success' => true, 'result' => $result]);
    }

    /**
     * Smart search
     */
    public function smartSearch()
    {
        $query = $_GET['q'] ?? $_POST['q'] ?? '';
        
        if (empty($query)) {
            $this->json(['error' => 'Search query is required'], 400);
            return;
        }

        $results = $this->smartSearch->search($query);
        
        $this->json(['success' => true, 'results' => $results]);
    }

    /**
     * Get search suggestions
     */
    public function getSearchSuggestions()
    {
        $query = $_GET['q'] ?? '';
        
        if (empty($query)) {
            $this->json(['error' => 'Search query is required'], 400);
            return;
        }

        $suggestions = $this->smartSearch->getSuggestions($query);
        
        $this->json(['success' => true, 'suggestions' => $suggestions]);
    }

    /**
     * Voice search
     */
    public function voiceSearch()
    {
        if (!isset($_FILES['audio'])) {
            $this->json(['error' => 'Audio file is required'], 400);
            return;
        }

        $result = $this->smartSearch->voiceSearch($_FILES['audio']);
        
        $this->json(['success' => true, 'result' => $result]);
    }

    /**
     * Get chatbot history
     */
    public function getChatbotHistory()
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Authentication required'], 401);
            return;
        }

        $userId = Auth::user()->id;
        $limit = (int)($_GET['limit'] ?? 20);
        $offset = (int)($_GET['offset'] ?? 0);
        
        $history = $this->chatbot->getHistory($userId, $limit, $offset);
        
        $this->json(['success' => true, 'history' => $history]);
    }

    /**
     * Get FAQ
     */
    public function getFAQ()
    {
        $faq = $this->chatbot->getFAQ();
        
        $this->json(['success' => true, 'faq' => $faq]);
    }

    /**
     * Get AI analytics
     */
    public function getAnalytics()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->json(['error' => 'Admin access required'], 403);
            return;
        }

        $analytics = $this->chatbot->getAnalytics();
        
        $this->json(['success' => true, 'analytics' => $analytics]);
    }

    /**
     * Chatbot training management page
     */
    public function chatbotTraining()
    {
        if (!Auth::check()) {
            $this->redirect('/auth/login?redirect=' . urlencode('/ai/chatbot/training'));
            return;
        }

        if (!Auth::isAdmin()) {
            http_response_code(403);
            View::render('errors/403', [
                'title' => 'Erişim Reddedildi',
                'message' => 'Bu sayfaya erişmek için admin yetkisine ihtiyacınız var. Lütfen admin hesabı ile giriş yapın.',
                'user' => Auth::user()
            ]);
            return;
        }

        View::render('ai/chatbot-training', [
            'title' => 'Chatbot Eğitimi',
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'AI Chatbot Eğitim Yönetimi'
        ]);
    }

    /**
     * Train chatbot - Enhanced
     */
    public function trainChatbot()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->json(['error' => 'Admin access required'], 403);
            return;
        }

        $type = $_POST['type'] ?? 'faq'; // 'faq' or 'pattern'
        $userId = Auth::user()->id;

        if ($type === 'faq') {
            $category = $_POST['category'] ?? 'general';
            $question = $_POST['question'] ?? '';
            $answer = $_POST['answer'] ?? '';
            $keywords = isset($_POST['keywords']) ? json_decode($_POST['keywords'], true) : [];
            
            if (empty($question) || empty($answer)) {
                $this->json(['error' => 'Question and answer are required'], 400);
                return;
            }

            $result = $this->chatbot->addFAQ($category, $question, $answer, $keywords, $userId);
            $this->json($result);
        } elseif ($type === 'pattern') {
            $intentName = $_POST['intent_name'] ?? '';
            $pattern = $_POST['pattern'] ?? '';
            $response = $_POST['response'] ?? '';
            $priority = (int)($_POST['priority'] ?? 0);
            
            if (empty($intentName) || empty($pattern) || empty($response)) {
                $this->json(['error' => 'Intent name, pattern and response are required'], 400);
                return;
            }

            $result = $this->chatbot->addPattern($intentName, $pattern, $response, $priority, $userId);
            $this->json($result);
        } else {
            $this->json(['error' => 'Invalid training type'], 400);
        }
    }

    /**
     * Add FAQ - Enhanced
     */
    public function addFAQ()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->json(['error' => 'Admin access required'], 403);
            return;
        }

        $category = $_POST['category'] ?? 'general';
        $question = $_POST['question'] ?? '';
        $answer = $_POST['answer'] ?? '';
        $keywords = isset($_POST['keywords']) ? json_decode($_POST['keywords'], true) : [];
        $userId = Auth::user()->id;
        
        if (empty($question) || empty($answer)) {
            $this->json(['error' => 'Question and answer are required'], 400);
            return;
        }

        $result = $this->chatbot->addFAQ($category, $question, $answer, $keywords, $userId);
        $this->json($result);
    }

    /**
     * Get all FAQs
     */
    public function getAllFAQs()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->json(['error' => 'Admin access required'], 403);
            return;
        }

        $category = $_GET['category'] ?? null;
        $faqs = $this->chatbot->getAllFAQs($category);
        $this->json(['success' => true, 'faqs' => $faqs]);
    }

    /**
     * Get all patterns
     */
    public function getAllPatterns()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->json(['error' => 'Admin access required'], 403);
            return;
        }

        $intentName = $_GET['intent_name'] ?? null;
        $patterns = $this->chatbot->getAllPatterns($intentName);
        $this->json(['success' => true, 'patterns' => $patterns]);
    }

    /**
     * Delete FAQ
     */
    public function deleteFAQ()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->json(['error' => 'Admin access required'], 403);
            return;
        }

        $faqId = (int)($_POST['faq_id'] ?? 0);
        if (!$faqId) {
            $this->json(['error' => 'FAQ ID is required'], 400);
            return;
        }

        $result = $this->chatbot->deleteFAQ($faqId);
        $this->json(['success' => $result]);
    }

    /**
     * Delete pattern
     */
    public function deletePattern()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->json(['error' => 'Admin access required'], 403);
            return;
        }

        $patternId = (int)($_POST['pattern_id'] ?? 0);
        if (!$patternId) {
            $this->json(['error' => 'Pattern ID is required'], 400);
            return;
        }

        $result = $this->chatbot->deletePattern($patternId);
        $this->json(['success' => $result]);
    }

    /**
     * Get training history
     */
    public function getTrainingHistory()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->json(['error' => 'Admin access required'], 403);
            return;
        }

        $limit = (int)($_GET['limit'] ?? 50);
        $history = $this->chatbot->getTrainingHistory($limit);
        $this->json(['success' => true, 'history' => $history]);
    }
}