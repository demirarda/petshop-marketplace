<?php

namespace Core;

/**
 * AI Service for OpenAI GPT Integration
 * Handles communication with OpenAI API for intelligent chatbot responses
 */
class AIService
{
    private static $instance = null;
    private $config;
    private $cache;
    private $db;
    
    // Pet-specific knowledge base - Enhanced with comprehensive information
    private $petKnowledge = [
        'dogs' => [
            'breeds' => ['Golden Retriever', 'Labrador', 'German Shepherd', 'French Bulldog', 'Beagle', 'Poodle', 'Bulldog', 'Rottweiler', 'Siberian Husky', 'Dachshund', 'Border Collie', 'Shih Tzu', 'Chihuahua', 'Yorkshire Terrier'],
            'care' => ['Günlük yürüyüş', 'Düzenli aşı', 'Dengeli beslenme', 'Diş bakımı', 'Tırnak kesimi', 'Kulak temizliği', 'Fırçalama', 'Banyo', 'Göz temizliği'],
            'health' => ['Aşı takvimi', 'Parazit koruması', 'Düzenli check-up', 'Diş sağlığı', 'Kilo kontrolü', 'Eklem sağlığı', 'Kulak enfeksiyonları', 'Deri problemleri'],
            'nutrition' => [
                'yavru' => 'Yavru köpekler günde 4-6 öğün beslenmelidir. Yüksek proteinli, yavru köpeklere özel formüle edilmiş mama tercih edin. Ağırlığa göre günlük mama miktarı hesaplanmalıdır.',
                'yetişkin' => 'Yetişkin köpekler günde 2-3 öğün beslenmelidir. Köpeğinizin yaşına, ırkına ve aktivite seviyesine uygun mama seçin. Su her zaman erişilebilir olmalıdır.',
                'yaşlı' => 'Yaşlı köpekler daha az kaloriye ihtiyaç duyar. Eklem sağlığı ve sindirim için özel formüle edilmiş yaşlı köpek maması tercih edin.',
                'genel' => 'Köpekler için %100 et bazlı mamalar önerilir. Tahıl içeren mamalardan kaçının. Ödül mamaları günlük kalori ihtiyacının %10\'unu geçmemelidir.'
            ],
            'training' => [
                'temel' => 'Temel komutlar: Otur, bekle, gel, yat. Pozitif pekiştirme kullanın. Her komut için 10-15 dakika çalışın. Tutarlı olun ve sabırlı olun.',
                'tuvalet' => 'Yavru köpeklere tuvalet eğitimi: Belirli saatlerde dışarı çıkarın, başarıda ödüllendirin, kazalarda cezalandırmayın. Rutin oluşturun.',
                'sosyalleşme' => 'Köpeğinizi farklı insanlar, hayvanlar ve ortamlarla tanıştırın. İlk 3-4 ay kritik dönemdir. Olumlu deneyimler yaratın.'
            ],
            'common_issues' => [
                'agresyon' => 'Agresyon genellikle korku, kaynak koruma veya sosyalleşme eksikliğinden kaynaklanır. Profesyonel eğitmen desteği alın.',
                'havlama' => 'Aşırı havlama için: Fiziksel ve zihinsel aktivite artırın, görsel uyaranları azaltın, pozitif pekiştirme kullanın.',
                'ısırma' => 'Yavru köpekler oyun sırasında ısırabilir. Bu normaldir ancak "Ağrı!" diyerek oyunu bırakın ve alternatif oyuncaklar sunun.'
            ]
        ],
        'cats' => [
            'breeds' => ['Persian', 'British Shorthair', 'Maine Coon', 'Ragdoll', 'Sphynx', 'Scottish Fold', 'Siamese', 'Abyssinian', 'Russian Blue', 'American Shorthair', 'Bengal', 'Turkish Angora', 'Van Kedisi'],
            'care' => ['Kum kabı temizliği', 'Düzenli oyun', 'Tırmalama tahtası', 'Dengeli beslenme', 'Su temini', 'Temizlik', 'Tüy bakımı', 'Diş fırçalama', 'Tırnak kesimi'],
            'health' => ['Aşı takvimi', 'Parazit koruması', 'Düzenli check-up', 'Kilo kontrolü', 'Diş sağlığı', 'Böbrek sağlığı', 'Tüy topu önleme', 'İdrar yolu problemleri'],
            'nutrition' => [
                'yavru' => 'Yavru kediler günde 4-6 küçük öğün beslenmelidir. Yüksek proteinli, yavru kedilere özel mama tercih edin. Büyüme için kritik besinler içermelidir.',
                'yetişkin' => 'Yetişkin kediler günde 2-4 küçük öğün beslenmelidir. Kuru ve yaş mama kombinasyonu idealdir. %100 et bazlı, tahılsız mamalar önerilir.',
                'yaşlı' => 'Yaşlı kediler böbrek sağlığı için özel mamalar gerektirir. Düşük fosforlu, yüksek kaliteli protein içeren mamalar tercih edin.',
                'genel' => 'Kediler zorunlu etoburdur. Vejetaryen diyet uygulanmamalıdır. Taze su her zaman temiz ve erişilebilir olmalıdır.'
            ],
            'behavior' => [
                'tuvalet' => 'Kum kabı her zaman temiz olmalı, evin sakin bir yerinde bulunmalıdır. Kedileriniz kadar kum kabı bulundurun. Düzenli temizleyin.',
                'tırmalama' => 'Tırmalama doğal bir davranıştır. Tırmalama tahtaları sağlayın ve kedinizin beğendiği yüzeyleri kullanın. Alternatif yerler sunun.',
                'saldırganlık' => 'Kedi saldırganlığı genellikle korku veya kaynak korumadan kaynaklanır. Stres faktörlerini azaltın, güvenli alanlar yaratın.'
            ],
            'common_issues' => [
                'tüy_yutma' => 'Tüy topu önlemek için: Düzenli fırçalama, tüy topu önleyici mamalar, lif takviyeleri kullanın. Kedi çimi yetiştirin.',
                'idrar_problemleri' => 'İdrar yolu problemleri acil durumdur. Veterinere başvurun. Yeterli su içme, kum kabı temizliği önemlidir.',
                'obezite' => 'Kedi obezitesi: Düzenli oyun aktiviteleri, porsiyon kontrolü, yaş ve aktivite seviyesine uygun mama seçimi gereklidir.'
            ]
        ],
        'birds' => [
            'breeds' => ['Muhabbet Kuşu', 'Kanarya', 'Sultan Papağanı', 'Cennet Papağanı', 'Jako', 'Ara Papağanı', 'Lovebird', 'Cockatiel', 'Finch'],
            'care' => ['Kafes temizliği', 'Taze su', 'Çeşitli yem', 'Oyun oynama', 'Güvenli ortam', 'Sosyalleşme', 'Banyo imkanı', 'Tüy bakımı'],
            'health' => ['Düzenli check-up', 'Tüy sağlığı', 'Gaga bakımı', 'Vitamin takviyesi', 'Hijyen', 'Solunum sağlığı', 'Aşılar'],
            'nutrition' => [
                'genel' => 'Kuşlar çeşitli besinlere ihtiyaç duyar: Tohumlar, meyveler, sebzeler, tahıllar. Taze yiyecekler günlük verilmelidir. Kalsiyum ve vitamin takviyeleri gerekebilir.',
                'papağan' => 'Papağanlar daha çeşitli diyet gerektirir: Meyveler, sebzeler, fındık, tahıllar. Avokado, çikolata, kafein zehirlidir ve verilmemelidir.'
            ],
            'housing' => [
                'kafes' => 'Kafes kuşun kanat açıklığının en az 2 katı genişlikte olmalıdır. Tırmanma için dallar, oyuncaklar, temiz su ve yem kapları bulundurun.',
                'konum' => 'Kafesi doğrudan güneş ışığı ve cereyan almayan, evin aktif bir bölgesine yerleştirin. Ama aşırı gürültülü olmamalı.'
            ]
        ],
        'fish' => [
            'breeds' => ['Goldfish', 'Beta', 'Tetra', 'Guppy', 'Platy', 'Molly', 'Angel Fish', 'Discus', 'Koi', 'Cichlid', 'Neon Tetra', 'Zebra Fish'],
            'care' => ['Su kalitesi', 'Filtre bakımı', 'Düzenli beslenme', 'Sıcaklık kontrolü', 'Temizlik', 'Aydınlatma', 'Su değişimi', 'pH kontrolü'],
            'health' => ['Su parametreleri', 'Hastalık önleme', 'Düzenli gözlem', 'Kaliteli yem', 'Stres azaltma', 'Karantina', 'Hasta balık izolasyonu'],
            'aquarium' => [
                'kurulum' => 'Akvaryum kurulumu: Filtre, ısıtıcı, havalandırma sistemi gerekir. Su döngüsü için 2-4 hafta bekleyin. Balık eklemeden önce su testleri yapın.',
                'su_kalitesi' => 'Su kalitesi: pH 6.5-8.0, amonyak 0, nitrit 0, nitrat düşük olmalı. Haftalık %20-30 su değişimi yapın. Düzenli testler önemlidir.',
                'beslenme' => 'Balıklar günde 1-2 kez, 2-3 dakikada tüketebilecekleri kadar yem ile beslenmelidir. Aşırı besleme su kalitesini bozar ve hastalığa neden olur.'
            ]
        ],
        'other' => [
            'breeds' => ['Hamster', 'Tavşan', 'Guinea Pig', 'Turtle', 'Snake', 'Lizard', 'Ferret', 'Hedgehog', 'Rat', 'Mouse'],
            'care' => ['Uygun habitat', 'Dengeli beslenme', 'Temizlik', 'Güvenli ortam', 'Düzenli bakım', 'Sıcaklık kontrolü', 'Nem kontrolü'],
            'health' => ['Düzenli check-up', 'Hijyen', 'Stres yönetimi', 'Uygun sıcaklık', 'Vitamin desteği', 'Aşılar', 'Parazit kontrolü'],
            'hamster' => [
                'bakım' => 'Hamsterlar gece aktif hayvanlardır. Tekerlek, oyuncaklar, gizlenme yerleri sağlayın. Temizlik haftada bir yapılmalıdır.',
                'beslenme' => 'Hamsterlar için özel yemler, taze sebzeler, meyveler ve protein kaynakları gereklidir. Su her zaman temiz olmalıdır.'
            ],
            'tavşan' => [
                'bakım' => 'Tavşanlar sosyal hayvanlardır. Çift olarak bakılmalıdır. Büyük kafes, taze saman, oyuncaklar gereklidir. Düzenli egzersiz yaptırın.',
                'beslenme' => 'Tavşanlar için sınırsız saman, taze yeşillikler, sebzeler gereklidir. Kuru yem sınırlı verilmelidir. Su her zaman temiz olmalıdır.'
            ]
        ]
    ];
    
    private function __construct()
    {
        $this->config = require __DIR__ . '/../config/app.php';
        $this->cache = Cache::getInstance();
        $this->db = Database::getInstance();
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Generate AI response using OpenAI GPT
     */
    public function generateResponse($message, $context = [], $userId = null)
    {
        $cacheKey = 'ai_response_' . md5($message . json_encode($context));
        
        // Check cache first
        $cachedResponse = $this->cache->get($cacheKey);
        if ($cachedResponse !== null) {
            return $cachedResponse;
        }
        
        try {
            // Check if API key is configured
            if (empty($this->config['ai']['openai']['api_key'])) {
                return $this->getFallbackResponse($message, $context);
            }
            
            // Prepare system prompt with pet knowledge
            $systemPrompt = $this->buildSystemPrompt($context, $userId);
            
            // Prepare messages for API
            $messages = [
                ['role' => 'system', 'content' => $systemPrompt]
            ];
            
            // Add context if available
            if (!empty($context)) {
                foreach ($context as $msg) {
                    $messages[] = ['role' => $msg['role'], 'content' => $msg['content']];
                }
            }
            
            // Add current user message
            $messages[] = ['role' => 'user', 'content' => $message];
            
            // Call OpenAI API
            $response = $this->callOpenAI($messages);
            
            // Cache the response
            $this->cache->set($cacheKey, $response, 3600); // 1 hour cache
            
            return $response;
            
        } catch (\Exception $e) {
            error_log("AI Service Error: " . $e->getMessage());
            return $this->getFallbackResponse($message, $context);
        }
    }
    
    /**
     * Build system prompt with pet-specific knowledge
     */
    private function buildSystemPrompt($context, $userId)
    {
        $prompt = "Sen PetShop Marketplace'in AI asistanısın. Evcil hayvan sahipleri için uzman bir yardımcısın.\n\n";
        
        $prompt .= "Uzmanlık alanların:\n";
        $prompt .= "- Evcil hayvan bakımı ve sağlığı\n";
        $prompt .= "- Ürün önerileri\n";
        $prompt .= "- Veteriner hizmetleri\n";
        $prompt .= "- Çiftleştirme ve kayıp hayvan konularında yardım\n";
        $prompt .= "- Genel pet shop hizmetleri\n\n";
        
        $prompt .= "Önemli kurallar:\n";
        $prompt .= "- Her zaman Türkçe cevap ver\n";
        $prompt .= "- Samimi ve yardımsever ol\n";
        $prompt .= "- Veteriner tavsiyeleri için mutlaka uzman görüşü alınmasını söyle\n";
        $prompt .= "- Acil durumlarda veteriner kliniğine gidilmesini öner\n";
        $prompt .= "- Ürün önerilerinde PetShop Marketplace'deki ürünleri öncelikle öner\n";
        $prompt .= "- Kısa, net ve anlaşılır cevaplar ver\n";
        $prompt .= "- Emoji kullanarak samimi bir ton sergile\n\n";
        
        // Add pet knowledge
        $prompt .= "Evcil hayvan türleri ve bakım bilgileri:\n";
        foreach ($this->petKnowledge as $type => $info) {
            $prompt .= "- " . ucfirst($type) . ": " . implode(', ', $info['breeds']) . "\n";
        }
        
        $prompt .= "\nEğer kullanıcı sorduğu konuda yeterli bilgiye sahip değilsen, 'Bu konuda size yardımcı olmak için müşteri hizmetlerimiz ile iletişime geçmenizi öneririm' şeklinde yönlendir.";
        
        return $prompt;
    }
    
    /**
     * Call OpenAI API
     */
    private function callOpenAI($messages)
    {
        $apiKey = $this->config['ai']['openai']['api_key'];
        $model = $this->config['ai']['openai']['model'];
        $maxTokens = $this->config['ai']['openai']['max_tokens'];
        $temperature = $this->config['ai']['openai']['temperature'];
        
        $data = [
            'model' => $model,
            'messages' => $messages,
            'max_tokens' => $maxTokens,
            'temperature' => $temperature,
            'stream' => false
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.openai.com/v1/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->config['ai']['openai']['timeout']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new \Exception("cURL Error: " . $error);
        }
        
        if ($httpCode !== 200) {
            throw new \Exception("OpenAI API Error: HTTP " . $httpCode . " - " . $response);
        }
        
        $responseData = json_decode($response, true);
        
        if (isset($responseData['choices'][0]['message']['content'])) {
            return trim($responseData['choices'][0]['message']['content']);
        }
        
        throw new \Exception("Invalid OpenAI API response");
    }
    
    /**
     * Get fallback response when AI is unavailable - Enhanced with comprehensive knowledge
     * Made public so Chatbot can use it
     */
    public function getFallbackResponse($message, $context)
    {
        // Enhanced fallback responses based on message content
        $originalMessage = $message;
        $message = mb_strtolower($message, 'UTF-8');
        
        // Pet-specific detailed responses
        if (preg_match('/(köpek|dog|kopek|köpeğim|kopegim|köpeğ|kopeg)/', $message)) {
            // Nutrition queries
            if (preg_match('/(beslenme|beslemek|beslemeliyim|nutrition|food|yemek|mama|beslerim|önerisi|besle|yavru|yetişkin|yaşlı)/', $message)) {
                $age = 'genel';
                if (preg_match('/(yavru|puppy|bebek)/', $message)) $age = 'yavru';
                elseif (preg_match('/(yetişkin|adult|yetiskin)/', $message)) $age = 'yetişkin';
                elseif (preg_match('/(yaşlı|senior|yasli)/', $message)) $age = 'yaşlı';
                
                $info = $this->petKnowledge['dogs']['nutrition'][$age] ?? $this->petKnowledge['dogs']['nutrition']['genel'];
                return "Köpek beslenmesi konusunda size yardımcı olabilirim! 🐕🦴\n\n" . $info . "\n\nHangi yaşta köpeğiniz var? Daha spesifik öneriler verebilirim.";
            }
            // Training queries
            elseif (preg_match('/(eğitim|eğitimi|training|öğretmek|tuvalet|otur|gel|komut|sosyalleşme)/', $message)) {
                if (preg_match('/(tuvalet|potty)/', $message)) {
                    $info = $this->petKnowledge['dogs']['training']['tuvalet'];
                } elseif (preg_match('/(sosyalleşme|social)/', $message)) {
                    $info = $this->petKnowledge['dogs']['training']['sosyalleşme'];
                } else {
                    $info = $this->petKnowledge['dogs']['training']['temel'];
                }
                return "Köpek eğitimi konusunda size yardımcı olabilirim! 🐕🎓\n\n" . $info . "\n\nHangi konuda eğitim vermek istiyorsunuz?";
            }
            // Health queries
            elseif (preg_match('/(sağlık|sağlığı|health|hasta|sick|veteriner|vet|aşı|parazit)/', $message)) {
                return "Köpek sağlığı konusunda size yardımcı olabilirim! 🐕🏥\n\n" . 
                       "Önemli sağlık konuları:\n" . 
                       "• " . implode("\n• ", $this->petKnowledge['dogs']['health']) . "\n\n" .
                       "Acil durumlarda hemen veterinere başvurun. Hangi konuda yardıma ihtiyacınız var?";
            }
            // General dog care
            else {
                return "Köpek bakımı hakkında size yardımcı olabilirim! 🐕\n\n" .
                       "Köpeğiniz için hangi konuda yardıma ihtiyacınız var?\n" .
                       "• 🦴 Beslenme ve mama önerileri\n" .
                       "• 🏥 Sağlık ve veteriner hizmetleri\n" .
                       "• 🎓 Eğitim ve davranış\n" .
                       "• 🎾 Oyun ve egzersiz\n" .
                       "• 🛁 Bakım ve temizlik\n\n" .
                       "Size en uygun konuyu seçin, detaylı bilgi verebilirim.";
            }
        }
        
        if (preg_match('/(kedi|cat|kedim)/', $message)) {
            // Nutrition queries
            if (preg_match('/(beslenme|beslemek|beslemeliyim|nutrition|food|yemek|mama|beslerim|önerisi|besle|yavru|yetişkin|yaşlı)/', $message)) {
                $age = 'genel';
                if (preg_match('/(yavru|kitten|bebek)/', $message)) $age = 'yavru';
                elseif (preg_match('/(yetişkin|adult|yetiskin)/', $message)) $age = 'yetişkin';
                elseif (preg_match('/(yaşlı|senior|yasli)/', $message)) $age = 'yaşlı';
                
                $info = $this->petKnowledge['cats']['nutrition'][$age] ?? $this->petKnowledge['cats']['nutrition']['genel'];
                return "Kedi beslenmesi konusunda size yardımcı olabilirim! 🐱🍽️\n\n" . $info;
            }
            // Behavior queries
            elseif (preg_match('/(davranış|behavior|saldırgan|agresif|tuvalet|kum|tırmalama)/', $message)) {
                if (preg_match('/(tuvalet|kum)/', $message)) {
                    $info = $this->petKnowledge['cats']['behavior']['tuvalet'];
                } elseif (preg_match('/(tırmalama|scratch)/', $message)) {
                    $info = $this->petKnowledge['cats']['behavior']['tırmalama'];
                } else {
                    $info = $this->petKnowledge['cats']['behavior']['saldırganlık'];
                }
                return "Kedi davranışları konusunda size yardımcı olabilirim! 🐱🎭\n\n" . $info;
            }
            // Health queries
            elseif (preg_match('/(sağlık|sağlığı|health|hasta|sick|veteriner|vet|aşı|parazit)/', $message)) {
                return "Kedi sağlığı konusunda size yardımcı olabilirim! 🐱🏥\n\n" . 
                       "Önemli sağlık konuları:\n" . 
                       "• " . implode("\n• ", $this->petKnowledge['cats']['health']) . "\n\n" .
                       "Acil durumlarda hemen veterinere başvurun.";
            }
            // General cat care
            else {
                return "Kedi bakımı konusunda uzmanım! 🐱\n\n" .
                       "Kediniz için hangi konuda yardıma ihtiyacınız var?\n" .
                       "• 🍽️ Beslenme ve mama önerileri\n" .
                       "• 🏥 Sağlık ve veteriner hizmetleri\n" .
                       "• 🎭 Davranış ve eğitim\n" .
                       "• 🎾 Oyun ve aktivite\n" .
                       "• 🛁 Bakım ve temizlik\n\n" .
                       "Size en uygun konuyu seçin, detaylı bilgi verebilirim.";
            }
        }
        
        if (preg_match('/(kuş|bird|kus|papağan|parrot)/', $message)) {
            // Nutrition queries
            if (preg_match('/(beslenme|food|yem|mama)/', $message)) {
                $info = isset($this->petKnowledge['birds']['nutrition']['papağan']) && preg_match('/(papağan|parrot|jako|ara)/', $message)
                    ? $this->petKnowledge['birds']['nutrition']['papağan']
                    : $this->petKnowledge['birds']['nutrition']['genel'];
                return "Kuş beslenmesi hakkında bilgi verebilirim! 🐦🍽️\n\n" . $info;
            }
            // Housing queries
            elseif (preg_match('/(kafes|cage|barınma|housing)/', $message)) {
                $info = $this->petKnowledge['birds']['housing']['kafes'] ?? '';
                return "Kuş barınması hakkında bilgi verebilirim! 🐦🏠\n\n" . $info;
            }
            else {
                return "Kuş bakımı hakkında bilgi verebilirim! 🐦\n\n" .
                       "Kuşunuz için hangi konuda soru sormak istiyorsunuz?\n" .
                       "• 🍽️ Beslenme ve yem önerileri\n" .
                       "• 🏠 Kafes ve barınma\n" .
                       "• 🏥 Sağlık ve veteriner hizmetleri\n" .
                       "• 🎾 Oyun ve aktivite\n\n" .
                       "Detaylı bilgi verebilirim.";
            }
        }
        
        if (preg_match('/(balık|fish|akvaryum|aquarium)/', $message)) {
            // Aquarium queries
            if (preg_match('/(akvaryum|aquarium|su kalitesi|kurulum)/', $message)) {
                if (preg_match('/(kurulum|setup)/', $message)) {
                    $info = $this->petKnowledge['fish']['aquarium']['kurulum'] ?? '';
                } elseif (preg_match('/(su kalitesi|water|su)/', $message)) {
                    $info = $this->petKnowledge['fish']['aquarium']['su_kalitesi'] ?? '';
                } else {
                    $info = $this->petKnowledge['fish']['aquarium']['beslenme'] ?? '';
                }
                return "Akvaryum bakımı hakkında bilgi verebilirim! 🐠🏠\n\n" . $info;
            }
            else {
                return "Balık bakımı hakkında bilgi verebilirim! 🐠\n\n" .
                       "Balığınız için hangi konuda soru sormak istiyorsunuz?\n" .
                       "• 🏠 Akvaryum kurulumu ve bakımı\n" .
                       "• 💧 Su kalitesi ve filtreleme\n" .
                       "• 🍽️ Beslenme\n" .
                       "• 🏥 Sağlık ve hastalık önleme\n\n" .
                       "Detaylı bilgi verebilirim.";
            }
        }
        
        // Other pets (hamster, rabbit, etc.)
        if (preg_match('/(hamster|tavşan|rabbit|guinea|pig|turtle|kaplumbağa)/', $message)) {
            $petType = 'other';
            if (preg_match('/(hamster)/', $message)) {
                $info = isset($this->petKnowledge['other']['hamster']) 
                    ? implode("\n\n", $this->petKnowledge['other']['hamster'])
                    : '';
                return "Hamster bakımı hakkında bilgi verebilirim! 🐹\n\n" . $info;
            }
            if (preg_match('/(tavşan|rabbit)/', $message)) {
                $info = isset($this->petKnowledge['other']['tavşan']) 
                    ? implode("\n\n", $this->petKnowledge['other']['tavşan'])
                    : '';
                return "Tavşan bakımı hakkında bilgi verebilirim! 🐰\n\n" . $info;
            }
            return "Evcil hayvan bakımı konusunda size yardımcı olabilirim! 🐾 Hangi konuda soru sormak istiyorsunuz?";
        }
        
        // Database integration - Product queries
        if (preg_match('/(ürün|product|mama|oyuncak|aksesuar|satın|buy)/', $message)) {
            try {
                $products = $this->searchProducts($message);
                if (!empty($products)) {
                    $productList = array_slice($products, 0, 3);
                    $response = "Size uygun ürünler buldum! 🛒\n\n";
                    foreach ($productList as $product) {
                        $response .= "• " . $product['title'] . " - " . number_format($product['price'], 2) . " TL\n";
                    }
                    $response .= "\nTüm ürünleri görmek için ürünler sayfasını ziyaret edebilirsiniz!";
                    return $response;
                }
            } catch (\Exception $e) {
                // Fall through to general response
            }
            return "Ürün önerileri konusunda size yardımcı olabilirim! 🛒 Evcil hayvanınız için hangi tür ürün arıyorsunuz? Beslenme, oyuncak, bakım veya sağlık ürünleri konularında önerilerde bulunabilirim.";
        }
        
        // Database integration - Vet queries
        if (preg_match('/(veteriner|vet|doktor|doctor|klinik|clinic|randevu|appointment)/', $message)) {
            try {
                $vets = $this->searchVets($message);
                if (!empty($vets)) {
                    $vetList = array_slice($vets, 0, 3);
                    $response = "Size uygun veterinerler buldum! 🏥\n\n";
                    foreach ($vetList as $vet) {
                        $response .= "• " . $vet['clinic_name'] . " - " . ($vet['city'] ?? '') . "\n";
                        if (isset($vet['rating'])) {
                            $response .= "  ⭐ " . $vet['rating'] . "/5\n";
                        }
                    }
                    $response .= "\nRandevu almak için veterinerler sayfasını ziyaret edebilirsiniz!";
                    return $response;
                }
            } catch (\Exception $e) {
                // Fall through to general response
            }
            return "Veteriner hizmetlerimiz hakkında bilgi verebilirim! 🏥 Randevu almak, acil durumlar veya genel sağlık sorularınız için size yardımcı olabilirim.";
        }
        
        // Service-specific responses
        if (preg_match('/(çiftleştirme|breeding|eşleştirme|mating)/', $message)) {
            return "Çiftleştirme hizmetlerimiz hakkında bilgi verebilirim! 💕 Evcil hayvanınız için uygun eş bulma, çiftleştirme ilanları veya genel bilgiler konularında size yardımcı olabilirim.";
        }
        
        if (preg_match('/(kayıp|lost|bulunamadı|missing)/', $message)) {
            return "Kayıp evcil hayvan konusunda size yardımcı olabilirim! 🔍 Kayıp hayvan ilanı oluşturma, arama yapma veya bulunan hayvanlar konularında bilgi verebilirim.";
        }
        
        // General responses
        $generalResponses = [
            "Merhaba! PetShop Marketplace'in AI asistanıyım. 🐾 Size nasıl yardımcı olabilirim?",
            "Evcil hayvanınız için hangi konuda yardıma ihtiyacınız var? 😊",
            "Size yardımcı olmaktan mutluluk duyarım! Hangi konuda soru sormak istiyorsunuz? 🐕🐱",
            "PetShop Marketplace'de evcil hayvanlarınız için her şeyi bulabilirsiniz! Hangi konuda bilgi almak istiyorsunuz? 🛒",
            "Evcil hayvan bakımı, ürün önerileri veya hizmetlerimiz hakkında sorularınızı yanıtlayabilirim! 🏥"
        ];
        
        return $generalResponses[array_rand($generalResponses)];
    }
    
    /**
     * Search products from database
     */
    private function searchProducts($query)
    {
        try {
            $db = Database::getInstance();
            $normalizedQuery = mb_strtolower($query, 'UTF-8');
            
            // Extract keywords
            $keywords = [];
            if (preg_match('/(köpek|dog|kopek)/', $normalizedQuery)) $keywords[] = 'köpek';
            if (preg_match('/(kedi|cat)/', $normalizedQuery)) $keywords[] = 'kedi';
            if (preg_match('/(mama|food)/', $normalizedQuery)) $keywords[] = 'mama';
            if (preg_match('/(oyuncak|toy)/', $normalizedQuery)) $keywords[] = 'oyuncak';
            if (preg_match('/(aksesuar|accessory)/', $normalizedQuery)) $keywords[] = 'aksesuar';
            
            $whereConditions = ['p.is_active = 1'];
            $params = [];
            
            if (!empty($keywords)) {
                $conditions = [];
                foreach ($keywords as $keyword) {
                    $conditions[] = "(p.title LIKE ? OR p.description LIKE ?)";
                    $params[] = "%{$keyword}%";
                    $params[] = "%{$keyword}%";
                }
                $whereConditions[] = "(" . implode(" OR ", $conditions) . ")";
            }
            
            $whereClause = implode(" AND ", $whereConditions);
            
            return $db->fetchAll(
                "SELECT p.*, c.name as category_name 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 WHERE {$whereClause}
                 ORDER BY p.is_featured DESC, p.created_at DESC 
                 LIMIT 10",
                $params
            );
        } catch (\Exception $e) {
            error_log("Product search error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Search vets from database
     */
    private function searchVets($query)
    {
        try {
            $db = Database::getInstance();
            $normalizedQuery = mb_strtolower($query, 'UTF-8');
            
            $whereConditions = ['v.is_active = 1'];
            $params = [];
            
            // City search
            if (preg_match('/(istanbul|ankara|izmir|antalya|bursa|adana)/', $normalizedQuery, $matches)) {
                $whereConditions[] = "v.city LIKE ?";
                $params[] = "%" . ucfirst($matches[1]) . "%";
            }
            
            // Emergency search
            if (preg_match('/(acil|emergency)/', $normalizedQuery)) {
                $whereConditions[] = "v.is_emergency = 1";
            }
            
            $whereClause = implode(" AND ", $whereConditions);
            
            return $db->fetchAll(
                "SELECT v.*, v.rating, v.review_count 
                 FROM vets v 
                 WHERE {$whereClause}
                 ORDER BY v.rating DESC, v.review_count DESC 
                 LIMIT 10",
                $params
            );
        } catch (\Exception $e) {
            error_log("Vet search error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get pet-specific knowledge
     */
    public function getPetKnowledge($petType = null)
    {
        if ($petType && isset($this->petKnowledge[$petType])) {
            return $this->petKnowledge[$petType];
        }
        
        return $this->petKnowledge;
    }
    
    /**
     * Add new pet knowledge
     */
    public function addPetKnowledge($petType, $category, $data)
    {
        if (!isset($this->petKnowledge[$petType])) {
            $this->petKnowledge[$petType] = [];
        }
        
        if (!isset($this->petKnowledge[$petType][$category])) {
            $this->petKnowledge[$petType][$category] = [];
        }
        
        $this->petKnowledge[$petType][$category][] = $data;
        
        return true;
    }
    
    /**
     * Detect pet type from message
     */
    public function detectPetType($message)
    {
        $message = strtolower($message);
        
        foreach ($this->petKnowledge as $type => $info) {
            if (strpos($message, $type) !== false) {
                return $type;
            }
            
            // Check for Turkish equivalents
            $turkishNames = [
                'dogs' => ['köpek', 'kopek', 'it', 'köpeğim', 'köpeğimiz'],
                'cats' => ['kedi', 'kedim', 'kedimiz', 'pisi', 'pisik'],
                'birds' => ['kuş', 'kus', 'kuşum', 'kuşumuz', 'muhabbet', 'kanarya', 'papağan'],
                'fish' => ['balık', 'balik', 'balığım', 'balığımız', 'akvaryum', 'beta', 'koi']
            ];
            
            if (isset($turkishNames[$type])) {
                foreach ($turkishNames[$type] as $name) {
                    if (strpos($message, $name) !== false) {
                        return $type;
                    }
                }
            }
        }
        
        return 'other';
    }
    
    /**
     * Get context from conversation history
     */
    public function getContext($userId, $sessionId = null, $limit = 10)
    {
        try {
            $db = Database::getInstance();
            
            $conditions = ['user_id = ?'];
            $params = [$userId];
            
            if ($sessionId) {
                $conditions[] = 'session_id = ?';
                $params[] = $sessionId;
            }
            
            $whereClause = implode(' AND ', $conditions);
            
            $history = $db->fetchAll(
                "SELECT user_message, bot_response, created_at 
                 FROM chatbot_conversations 
                 WHERE {$whereClause}
                 ORDER BY created_at DESC 
                 LIMIT ?",
                array_merge($params, [$limit])
            );
            
            $context = [];
            foreach (array_reverse($history) as $msg) {
                $context[] = [
                    'role' => 'user',
                    'content' => $msg['user_message']
                ];
                $context[] = [
                    'role' => 'assistant',
                    'content' => $msg['bot_response']
                ];
            }
            
            return $context;
            
        } catch (\Exception $e) {
            error_log("Context retrieval error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Check if AI service is available
     */
    public function isAvailable()
    {
        return !empty($this->config['ai']['openai']['api_key']);
    }
    
    /**
     * Get AI service status
     */
    public function getStatus()
    {
        return [
            'available' => $this->isAvailable(),
            'model' => $this->config['ai']['openai']['model'],
            'fallback_enabled' => $this->config['ai']['fallback_enabled'],
            'context_memory' => $this->config['ai']['context_memory']
        ];
    }
}
