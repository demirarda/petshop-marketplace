<?php

namespace Core;

/**
 * AI-Powered Chatbot for V3 Features
 * Automated customer support, FAQ handling, and intelligent responses
 */
class Chatbot
{
    private static $instance = null;
    private $db;
    private $cache;
    private $config;
    private $aiService; // Added AIService property
    
    // Conversation patterns and responses
    private $patterns = [
        'greeting' => [
            'patterns' => ['merhaba', 'selam', 'hello', 'hi', 'hey', 'günaydın', 'iyi günler'],
            'responses' => [
                'Merhaba! PetShop Marketplace\'e hoş geldiniz. Size nasıl yardımcı olabilirim?',
                'Selam! Bugün size nasıl yardımcı olabilirim?',
                'Merhaba! Hangi konuda yardıma ihtiyacınız var?'
            ]
        ],
        'farewell' => [
            'patterns' => ['görüşürüz', 'bye', 'hoşça kal', 'teşekkürler', 'sağol', 'thanks'],
            'responses' => [
                'Rica ederim! Başka bir konuda yardıma ihtiyacınız olursa buradayım.',
                'Görüşürüz! İyi günler dilerim.',
                'Hoşça kalın! PetShop Marketplace\'i tercih ettiğiniz için teşekkürler.'
            ]
        ],
        'help' => [
            'patterns' => ['yardım', 'help', 'how', 'nedir', 'what'],
            'responses' => [
                'Size yardımcı olmaktan mutluluk duyarım. Hangi konuda bilgi almak istiyorsunuz?',
                'Tabii ki yardımcı olabilirim. Ne hakkında soru sormak istiyorsunuz?',
                'Elbette! Size nasıl yardımcı olabilirim?'
            ]
        ],
        'order_status' => [
            'patterns' => ['sipariş durumu', 'sipariş durum', 'order status', 'siparişim nerede', 'sipariş takibi', 'sipariş numarası', 'sipariş kodu'],
            'responses' => [
                'Sipariş durumunuzu öğrenmek için sipariş numaranızı paylaşabilir misiniz?',
                'Siparişinizin durumunu kontrol etmek için sipariş numaranız gerekiyor.',
                'Sipariş durumu hakkında bilgi almak için sipariş numaranızı girin.'
            ]
        ],
        'how_to_order' => [
            'patterns' => ['nasıl sipariş', 'sipariş etmek', 'sipariş vermek', 'nasıl alırım', 'nasıl satın alırım', 'order', 'buy', 'ürünlerinizi nasıl sipariş', 'nasıl sipariş edebilirim', 'sipariş edebilirim', 'nasıl satın alırım', 'nasıl alırım', 'sipariş nasıl', 'nasıl sipariş veririm', 'sipariş süreci', 'sipariş adımları'],
            'responses' => [
                'Ürünlerimizi sipariş etmek çok kolay! 🛒\n\n1️⃣ Ürün sayfasından istediğiniz ürünü seçin\n2️⃣ "Sepete Ekle" butonuna tıklayın\n3️⃣ Sepetinizi kontrol edin ve "Ödemeye Geç" butonuna tıklayın\n4️⃣ Teslimat bilgilerinizi girin\n5️⃣ Ödeme yönteminizi seçin ve siparişinizi tamamlayın\n\nSiparişiniz 1-3 iş günü içinde kapınıza gelir! 🚚',
                'Sipariş vermek için önce sepetinize ürün eklemeniz gerekiyor. Ürün sayfasında "Sepete Ekle" butonunu kullanabilirsiniz. Sonra sepetinizden ödeme sayfasına geçebilirsiniz.',
                'PetShop Marketplace\'den sipariş vermek için:\n• Ürünü seçin ve sepete ekleyin\n• Teslimat bilgilerinizi girin\n• Ödeme yönteminizi belirleyin\n• Siparişinizi onaylayın\n\nKargo süresi: 1-3 iş günü 📦'
            ]
        ],
        'product_info' => [
            'patterns' => ['ürün', 'product', 'fiyat', 'price', 'stok', 'stock', 'özellik'],
            'responses' => [
                'Ürün bilgileri için ürün sayfasını ziyaret edebilirsiniz.',
                'Fiyat ve stok bilgileri ürün sayfasında yer alıyor.',
                'Ürün özellikleri hakkında detaylı bilgi için ürün sayfasına bakabilirsiniz.'
            ]
        ],
        'shipping' => [
            'patterns' => ['kargo', 'shipping', 'teslimat', 'delivery', 'ne zaman', 'when'],
            'responses' => [
                'Kargo bilgileri siparişinizde belirtilmiştir. Genellikle 1-3 iş günü içinde teslim edilir.',
                'Teslimat süresi 1-3 iş günüdür. Kargo takip numaranızı kullanarak durumu kontrol edebilirsiniz.',
                'Kargo süresi adresinize göre değişiklik gösterebilir. Detaylı bilgi için kargo takip sistemini kullanın.'
            ]
        ],
        'return_policy' => [
            'patterns' => ['iade', 'return', 'değişim', 'exchange', 'geri gönder'],
            'responses' => [
                '14 gün içinde ürünleri iade edebilirsiniz. İade koşulları için müşteri hizmetleri ile iletişime geçin.',
                'Ürün iade ve değişim politikası hakkında detaylı bilgi için müşteri hizmetlerini arayın.',
                'İade işlemleri için ürününüzün orijinal ambalajında olması gerekmektedir.'
            ]
        ],
        'payment' => [
            'patterns' => ['ödeme', 'payment', 'kart', 'card', 'para', 'money', 'fiyat'],
            'responses' => [
                'Kredi kartı, banka kartı ve kapıda ödeme seçeneklerimiz bulunmaktadır.',
                'Güvenli ödeme sistemimiz ile güvenle alışveriş yapabilirsiniz.',
                'Ödeme seçenekleri: Kredi kartı, banka kartı, kapıda ödeme.'
            ]
        ],
        'vet_appointment' => [
            'patterns' => ['veteriner', 'vet', 'randevu', 'appointment', 'muayene'],
            'responses' => [
                'Veteriner randevusu almak için veterineler sayfasını ziyaret edebilirsiniz.',
                'Uygun veteriner bulmak için konumunuza en yakın klinikleri arayabilirsiniz.',
                'Acil durumlar için acil veteriner hizmetlerimiz 7/24 hizmetinizdedir.'
            ]
        ],
        'breeding' => [
            'patterns' => ['çiftleştirme', 'breeding', 'eşleştirme', 'mating'],
            'responses' => [
                'Çiftleştirme ilanları için çiftleştirme sayfasını ziyaret edebilirsiniz.',
                'Evcil hayvanınız için uygun eş bulmak için çiftleştirme ilanlarına bakabilirsiniz.',
                'Çiftleştirme ilanı oluşturmak için üye girişi yapmanız gerekmektedir.'
            ]
        ],
        'lost_pet' => [
            'patterns' => ['kayıp', 'lost', 'bulunamadı', 'missing', 'bulundu'],
            'responses' => [
                'Kayıp evcil hayvan ilanları için kayıp hayvanlar sayfasını ziyaret edebilirsiniz.',
                'Kayıp evcil hayvanınızı bulmak için detaylı ilan oluşturabilirsiniz.',
                'Kayıp hayvan ilanı oluşturmak için fotoğraf ve detaylı bilgi gerekmektedir.'
            ]
        ],
        'contact' => [
            'patterns' => ['iletişim', 'contact', 'telefon', 'phone', 'adres', 'address'],
            'responses' => [
                'İletişim bilgilerimiz: Telefon: 0850 123 45 67, E-posta: info@petshop.com',
                'Müşteri hizmetlerimiz hafta içi 09:00-18:00 arası hizmetinizdedir.',
                'Sosyal medya hesaplarımızdan da bize ulaşabilirsiniz.'
            ]
        ],
        'complaint' => [
            'patterns' => ['şikayet', 'complaint', 'problem', 'sorun', 'memnun değil'],
            'responses' => [
                'Yaşadığınız sorun için özür dileriz. Müşteri hizmetlerimiz ile iletişime geçin.',
                'Sorununuzu çözmek için müşteri hizmetleri ekibimiz size yardımcı olacaktır.',
                'Şikayetinizi değerlendirmek için detaylı bilgi gerekmektedir.'
            ]
        ],
        'praise' => [
            'patterns' => ['harika', 'mükemmel', 'great', 'excellent', 'beğendim', 'like'],
            'responses' => [
                'Geri bildiriminiz için teşekkür ederiz!',
                'Memnuniyetiniz bizim için çok önemli.',
                'Bu tür geri bildirimler bizi motive ediyor.'
            ]
        ]
    ];
    
    // FAQ database
    private $faq = [
        'sipariş' => [
            'Siparişimi nasıl takip edebilirim?' => 'Sipariş numaranızı kullanarak kargo takip sisteminden siparişinizin durumunu kontrol edebilirsiniz.',
            'Siparişimi iptal edebilir miyim?' => 'Henüz kargoya verilmemiş siparişlerinizi iptal edebilirsiniz.',
            'Minimum sipariş tutarı var mı?' => 'Evet, minimum sipariş tutarı 50 TL\'dir.',
            'Hangi ödeme yöntemlerini kabul ediyorsunuz?' => 'Kredi kartı, banka kartı ve kapıda ödeme kabul ediyoruz.'
        ],
        'kargo' => [
            'Kargo ücreti ne kadar?' => '150 TL ve üzeri siparişlerde kargo ücretsizdir.',
            'Kargo süresi ne kadar?' => 'Genellikle 1-3 iş günü içinde teslim edilir.',
            'Hangi kargo firmasını kullanıyorsunuz?' => 'Aras Kargo, MNG Kargo ve Yurtiçi Kargo ile çalışıyoruz.',
            'Kargo takip numarası nasıl alırım?' => 'Siparişiniz kargoya verildiğinde e-posta ile takip numarası gönderilir.'
        ],
        'iade' => [
            'Ürün iade süresi ne kadar?' => '14 gün içinde ürünleri iade edebilirsiniz.',
            'İade koşulları nelerdir?' => 'Ürünün orijinal ambalajında ve kullanılmamış olması gerekmektedir.',
            'İade işlemi nasıl yapılır?' => 'Müşteri hizmetleri ile iletişime geçerek iade işlemini başlatabilirsiniz.',
            'İade ücreti kim karşılıyor?' => 'Ürün hatası durumunda iade ücreti tarafımızca karşılanır.'
        ],
        'veteriner' => [
            'Veteriner randevusu nasıl alınır?' => 'Veterinerler sayfasından uygun veterineri seçerek randevu alabilirsiniz.',
            'Acil veteriner hizmeti var mı?' => 'Evet, acil durumlar için 7/24 hizmet veren veterinerlerimiz bulunmaktadır.',
            'Veteriner ücretleri ne kadar?' => 'Muayene ücretleri veterinerden veterinere değişiklik göstermektedir.',
            'Online veteriner danışmanlığı var mı?' => 'Evet, mesajlaşma sistemi üzerinden veteriner danışmanlığı alabilirsiniz.'
        ]
    ];
    
    private function __construct()
    {
        $this->db = Database::getInstance();
        $this->cache = Cache::getInstance();
        $this->config = require __DIR__ . '/../config/app.php';
        $this->aiService = AIService::getInstance(); // Initialized AIService
        
        // Load custom FAQs from database
        $this->loadCustomFAQs();
        
        // Chatbot initialized
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Process user message and generate response
     */
    public function processMessage($message, $userId = null, $sessionId = null)
    {
        $startTime = microtime(true);
        
        try {
        
        // Clean and normalize message
        $normalizedMessage = $this->normalizeMessage($message);
        
        // Detect intent
        $intent = $this->detectIntent($normalizedMessage);
        
        // Get context if enabled
        $context = [];
        if ($this->config['ai']['context_memory'] && $userId) {
            $context = $this->aiService->getContext($userId, $sessionId, $this->config['ai']['max_context_length']);
        }
        
        // Try AI service first
        $response = null;
        $aiUsed = false;
        
        // For now, force rule-based system to test
        $response = $this->generateResponse($intent, $message, $userId);
        
        if ($this->aiService->isAvailable()) {
            try {
                $aiResponse = $this->aiService->generateResponse($message, $context, $userId);
                if ($aiResponse) {
                    $response = $aiResponse;
                    $aiUsed = true;
                }
            } catch (\Exception $e) {
                error_log("AI Service failed: " . $e->getMessage());
                // Keep rule-based response
            }
        }
        
        // Calculate response time
        $responseTime = round((microtime(true) - $startTime) * 1000, 2);
        
        // Save conversation
        $this->saveConversation($userId, $sessionId, $message, $response, $intent, $responseTime, $aiUsed);
        
        // Track analytics
        $this->trackChatbotUsage($userId, $intent, $normalizedMessage, $aiUsed);
        
        return [
            'response' => $response,
            'intent' => $intent,
            'suggestions' => $this->getSuggestions($intent),
            'confidence' => $intent['confidence'],
            'ai_used' => $aiUsed,
            'response_time' => $responseTime
        ];
        
        } catch (\Exception $e) {
            error_log("Chatbot processMessage error: " . $e->getMessage());
            return [
                'response' => 'Üzgünüm, bir hata oluştu. Lütfen tekrar deneyin.',
                'intent' => ['name' => 'error', 'confidence' => 0],
                'suggestions' => ['Yardım', 'İletişim'],
                'ai_used' => false,
                'response_time' => 0
            ];
        }
    }
    
    /**
     * Get FAQ answer - Enhanced with database search
     */
    public function getFAQAnswer($question)
    {
        $normalizedQuestion = $this->normalizeMessage($question);
        
        // First check in-memory FAQs
        foreach ($this->faq as $category => $questions) {
            foreach ($questions as $faqQuestion => $answer) {
                $similarity = $this->calculateSimilarity($normalizedQuestion, $faqQuestion);
                
                if ($similarity > 0.7) {
                    return [
                        'question' => $faqQuestion,
                        'answer' => $answer,
                        'category' => $category,
                        'similarity' => $similarity
                    ];
                }
            }
        }
        
        // Then check database FAQs
        try {
            $dbFAQs = $this->db->fetchAll(
                "SELECT * FROM chatbot_faqs WHERE is_active = 1 ORDER BY priority DESC, usage_count DESC",
                []
            );
            
            $bestMatch = null;
            $bestSimilarity = 0;
            
            foreach ($dbFAQs as $faq) {
                // Check question similarity
                $similarity = $this->calculateSimilarity($normalizedQuestion, mb_strtolower($faq['question'], 'UTF-8'));
                
                // Check keywords if available
                if (!empty($faq['keywords'])) {
                    $keywords = json_decode($faq['keywords'], true);
                    if (is_array($keywords)) {
                        foreach ($keywords as $keyword) {
                            if (stripos($normalizedQuestion, mb_strtolower($keyword, 'UTF-8')) !== false) {
                                $similarity += 0.2; // Boost similarity if keyword matches
                            }
                        }
                    }
                }
                
                if ($similarity > $bestSimilarity && $similarity > 0.6) {
                    $bestSimilarity = $similarity;
                    $bestMatch = [
                        'question' => $faq['question'],
                        'answer' => $faq['answer'],
                        'category' => $faq['category'],
                        'similarity' => min($similarity, 1.0),
                        'faq_id' => $faq['id']
                    ];
                }
            }
            
            if ($bestMatch) {
                return $bestMatch;
            }
        } catch (\Exception $e) {
            error_log("Database FAQ search error: " . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * Get conversation history
     */
    public function getConversationHistory($userId, $sessionId = null, $limit = 20)
    {
        $conditions = ['user_id = ?'];
        $params = [$userId];
        
        if ($sessionId) {
            $conditions[] = 'session_id = ?';
            $params[] = $sessionId;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        return $this->db->fetchAll(
            "SELECT * FROM chatbot_conversations 
             WHERE {$whereClause}
             ORDER BY created_at DESC 
             LIMIT ?",
            array_merge($params, [$limit])
        );
    }
    
    /**
     * Get chatbot analytics
     */
    public function getAnalytics($period = '30d')
    {
        $cacheKey = "chatbot_analytics_{$period}";
        
        return $this->cache->remember($cacheKey, function() use ($period) {
            $dateFilter = $this->getDateFilter($period);
            
            // Total conversations
            $totalConversations = $this->db->fetch(
                "SELECT COUNT(*) as count 
                 FROM chatbot_conversations 
                 WHERE created_at >= ? AND created_at <= ?",
                [$dateFilter['start'], $dateFilter['end']]
            )['count'];
            
            // Most common intents
            $commonIntents = $this->db->fetchAll(
                "SELECT intent, COUNT(*) as count 
                 FROM chatbot_conversations 
                 WHERE created_at >= ? AND created_at <= ?
                 GROUP BY intent 
                 ORDER BY count DESC 
                 LIMIT 10",
                [$dateFilter['start'], $dateFilter['end']]
            );
            
            // User satisfaction
            $satisfaction = $this->db->fetchAll(
                "SELECT rating, COUNT(*) as count 
                 FROM chatbot_conversations 
                 WHERE created_at >= ? AND created_at <= ?
                 AND rating IS NOT NULL
                 GROUP BY rating 
                 ORDER BY rating DESC",
                [$dateFilter['start'], $dateFilter['end']]
            );
            
            // Response time
            $avgResponseTime = $this->db->fetch(
                "SELECT AVG(response_time) as avg_time 
                 FROM chatbot_conversations 
                 WHERE created_at >= ? AND created_at <= ?
                 AND response_time IS NOT NULL",
                [$dateFilter['start'], $dateFilter['end']]
            )['avg_time'] ?? 0;
            
            return [
                'total_conversations' => $totalConversations,
                'common_intents' => $commonIntents,
                'satisfaction' => $satisfaction,
                'avg_response_time' => round($avgResponseTime, 2),
                'period' => $period
            ];
        }, 3600); // 1 hour cache
    }
    
    /**
     * Train chatbot with new patterns
     */
    public function trainWithPattern($intent, $patterns, $responses)
    {
        if (!isset($this->patterns[$intent])) {
            $this->patterns[$intent] = [
                'patterns' => [],
                'responses' => []
            ];
        }
        
        $this->patterns[$intent]['patterns'] = array_merge(
            $this->patterns[$intent]['patterns'], 
            $patterns
        );
        
        $this->patterns[$intent]['responses'] = array_merge(
            $this->patterns[$intent]['responses'], 
            $responses
        );
        
        return true;
    }
    
    /**
     * Add FAQ entry - Enhanced with database storage
     */
    public function addFAQ($category, $question, $answer, $keywords = [], $userId = null)
    {
        // Add to in-memory FAQ
        if (!isset($this->faq[$category])) {
            $this->faq[$category] = [];
        }
        $this->faq[$category][$question] = $answer;
        
        // Save to database
        try {
            $result = $this->db->insert('chatbot_faqs', [
                'category' => $category,
                'question' => $question,
                'answer' => $answer,
                'keywords' => json_encode($keywords),
                'is_active' => 1,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            // Log training history
            if ($userId) {
                $this->db->insert('chatbot_training_history', [
                    'training_type' => 'faq',
                    'data' => json_encode([
                        'category' => $category,
                        'question' => $question,
                        'faq_id' => $result
                    ]),
                    'trained_by' => $userId,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
            
            return ['success' => true, 'id' => $result];
        } catch (\Exception $e) {
            error_log("FAQ save error: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Add custom pattern to database
     */
    public function addPattern($intentName, $pattern, $response, $priority = 0, $userId = null)
    {
        try {
            $result = $this->db->insert('chatbot_patterns', [
                'intent_name' => $intentName,
                'pattern' => $pattern,
                'response' => $response,
                'priority' => $priority,
                'is_active' => 1,
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            // Log training history
            if ($userId) {
                $this->db->insert('chatbot_training_history', [
                    'training_type' => 'pattern',
                    'data' => json_encode([
                        'intent_name' => $intentName,
                        'pattern' => $pattern,
                        'pattern_id' => $result
                    ]),
                    'trained_by' => $userId,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
            
            return ['success' => true, 'id' => $result];
        } catch (\Exception $e) {
            error_log("Pattern save error: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Get all FAQs from database
     */
    public function getAllFAQs($category = null)
    {
        try {
            $conditions = ['is_active = 1'];
            $params = [];
            
            if ($category) {
                $conditions[] = 'category = ?';
                $params[] = $category;
            }
            
            $whereClause = implode(' AND ', $conditions);
            
            return $this->db->fetchAll(
                "SELECT * FROM chatbot_faqs WHERE {$whereClause} ORDER BY usage_count DESC, created_at DESC",
                $params
            );
        } catch (\Exception $e) {
            error_log("Get FAQs error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get all patterns from database
     */
    public function getAllPatterns($intentName = null)
    {
        try {
            $conditions = ['is_active = 1'];
            $params = [];
            
            if ($intentName) {
                $conditions[] = 'intent_name = ?';
                $params[] = $intentName;
            }
            
            $whereClause = implode(' AND ', $conditions);
            
            return $this->db->fetchAll(
                "SELECT * FROM chatbot_patterns WHERE {$whereClause} ORDER BY priority DESC, usage_count DESC",
                $params
            );
        } catch (\Exception $e) {
            error_log("Get patterns error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Update FAQ usage count
     */
    public function updateFAQUsage($faqId)
    {
        try {
            $this->db->execute(
                "UPDATE chatbot_faqs SET usage_count = usage_count + 1 WHERE id = ?",
                [$faqId]
            );
        } catch (\Exception $e) {
            error_log("Update FAQ usage error: " . $e->getMessage());
        }
    }
    
    /**
     * Update pattern usage count
     */
    public function updatePatternUsage($patternId)
    {
        try {
            $this->db->execute(
                "UPDATE chatbot_patterns SET usage_count = usage_count + 1 WHERE id = ?",
                [$patternId]
            );
        } catch (\Exception $e) {
            error_log("Update pattern usage error: " . $e->getMessage());
        }
    }
    
    /**
     * Load custom FAQs from database
     */
    public function loadCustomFAQs()
    {
        try {
            $faqs = $this->getAllFAQs();
            foreach ($faqs as $faq) {
                $category = $faq['category'];
                if (!isset($this->faq[$category])) {
                    $this->faq[$category] = [];
                }
                $this->faq[$category][$faq['question']] = $faq['answer'];
            }
        } catch (\Exception $e) {
            error_log("Load custom FAQs error: " . $e->getMessage());
        }
    }
    
    /**
     * Get training history
     */
    public function getTrainingHistory($limit = 50)
    {
        try {
            return $this->db->fetchAll(
                "SELECT th.*, u.name as trainer_name 
                 FROM chatbot_training_history th
                 LEFT JOIN users u ON th.trained_by = u.id
                 ORDER BY th.created_at DESC 
                 LIMIT ?",
                [$limit]
            );
        } catch (\Exception $e) {
            error_log("Get training history error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Delete FAQ
     */
    public function deleteFAQ($faqId)
    {
        try {
            return $this->db->execute(
                "UPDATE chatbot_faqs SET is_active = 0 WHERE id = ?",
                [$faqId]
            );
        } catch (\Exception $e) {
            error_log("Delete FAQ error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete pattern
     */
    public function deletePattern($patternId)
    {
        try {
            return $this->db->execute(
                "UPDATE chatbot_patterns SET is_active = 0 WHERE id = ?",
                [$patternId]
            );
        } catch (\Exception $e) {
            error_log("Delete pattern error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Normalize message
     */
    private function normalizeMessage($message)
    {
        // Convert to lowercase (Turkish character safe)
        $message = mb_strtolower(trim($message), 'UTF-8');
        
        // Remove extra spaces
        $message = preg_replace('/\s+/', ' ', $message);
        
        return $message;
    }
    
    /**
     * Detect intent from message - Enhanced with better pattern matching
     */
    private function detectIntent($message)
    {
        $bestIntent = 'unknown';
        $bestScore = 0;
        $matchedPatterns = [];
        
        // Check for specific patterns first (longer patterns have priority)
        $specificPatterns = [
            'how_to_order' => [
                'nasıl sipariş edebilirim', 'nasıl sipariş', 'sipariş etmek', 'sipariş vermek', 
                'nasıl alırım', 'nasıl satın alırım', 'ürünlerinizi nasıl sipariş', 'sipariş nasıl',
                'nasıl sipariş veririm', 'sipariş nasıl verilir', 'nasıl sipariş edebilirim', 'sipariş etmek istiyorum',
                'nasıl alabilirim', 'nasıl satın alabilirim', 'sipariş süreci', 'sipariş adımları',
                'sipariş verme', 'sipariş nasıl', 'ürün nasıl alınır', 'nasıl satın alırım', 'almak istiyorum'
            ],
            'order_status' => [
                'sipariş durumu', 'sipariş nerede', 'sipariş takibi', 'siparişim nerede', 'sipariş durumum',
                'siparişim hazır mı', 'siparişim kargoda mı', 'sipariş numarası', 'sipariş takip'
            ],
            'product_info' => [
                'ürün bilgisi', 'fiyat bilgisi', 'stok durumu', 'ürün detayı', 'ürün fiyatı',
                'ne kadar', 'fiyat', 'stok var mı', 'ürün hakkında', 'mama fiyatı', 'oyuncak fiyatı'
            ],
            'product_search' => [
                'ürün ara', 'mama ara', 'oyuncak ara', 'bul', 'arıyorum', 'istiyorum',
                'köpek maması', 'kedi maması', 'oyuncak', 'aksesuar', 'ürün öner'
            ],
            'pet_care_dog' => [
                'köpek beslenme', 'köpek bakımı', 'köpek eğitimi', 'köpek sağlığı', 'köpeğim',
                'yavru köpek', 'köpek maması', 'köpek oyuncağı', 'köpek eğitimi nasıl'
            ],
            'pet_care_cat' => [
                'kedi beslenme', 'kedi bakımı', 'kedi eğitimi', 'kedi sağlığı', 'kedim',
                'yavru kedi', 'kedi maması', 'kedi oyuncağı', 'kedi davranış'
            ],
            'pet_care_bird' => [
                'kuş bakımı', 'kuş beslenme', 'kuş sağlığı', 'papağan', 'kuşum',
                'kuş maması', 'kuş kafesi', 'kuş barınma'
            ],
            'pet_care_fish' => [
                'balık bakımı', 'akvaryum', 'akvaryum kurulumu', 'su kalitesi', 'balık beslenme',
                'balık sağlığı', 'akvaryum bakımı'
            ],
            'payment' => [
                'ödeme yöntemi', 'nasıl ödeyebilirim', 'kart ile ödeme', 'nasıl ödeme',
                'hangi ödeme', 'kapıda ödeme', 'online ödeme', 'ödeme seçenekleri'
            ],
            'shipping' => [
                'kargo süresi', 'teslimat süresi', 'ne zaman gelir', 'kargo ne zaman',
                'kargo takip', 'kargo ücreti', 'teslimat ne zaman', 'kargo ne kadar sürer'
            ],
            'return_policy' => [
                'iade etmek', 'değişim', 'geri gönder', 'iade nasıl', 'iade koşulları',
                'iade süresi', 'nasıl iade', 'ürün iadesi'
            ],
            'vet_appointment' => [
                'veteriner randevusu', 'vet randevusu', 'muayene', 'veteriner', 'vet randevu',
                'randevu almak', 'randevu istiyorum', 'veteriner arıyorum'
            ],
            'vet_emergency' => [
                'acil veteriner', 'acil durum', 'acil muayene', 'acil tedavi', 'hasta',
                'yaralanma', 'zehir', 'emergency'
            ],
            'vet_search' => [
                'veteriner ara', 'vet ara', 'veteriner bul', 'yakınımdaki veteriner',
                'en yakın veteriner', 'veteriner listesi'
            ],
            'breeding' => [
                'çiftleştirme', 'eşleştirme', 'mating', 'çiftleşme', 'çiftleştirme ilanı',
                'eş arıyorum', 'çiftleştirme istiyorum'
            ],
            'lost_pet' => [
                'kayıp hayvan', 'kayıp pet', 'bulunamadı', 'kayıp', 'kayıp ilan',
                'kayıp hayvan ilanı', 'bulunan hayvan'
            ],
            'contact' => [
                'iletişim', 'telefon', 'adres', 'ulaşım', 'iletişim bilgisi',
                'telefon numarası', 'e-posta', 'email', 'adres bilgisi'
            ],
            'greeting' => [
                'merhaba', 'selam', 'hello', 'hi', 'günaydın', 'iyi günler',
                'merhabalar', 'selamlar', 'hey'
            ],
            'help' => [
                'yardım', 'help', 'bilgi', 'rehber', 'nasıl yardım',
                'ne yapabilirim', 'ne önerebilirsin'
            ],
            'complaint' => [
                'şikayet', 'complaint', 'problem', 'sorun', 'memnun değil',
                'hoşnut değilim', 'beklentimi karşılamadı'
            ],
            'praise' => [
                'harika', 'mükemmel', 'great', 'excellent', 'beğendim', 'like',
                'çok iyi', 'teşekkürler', 'başarılı'
            ]
        ];
        
        // First pass: exact phrase matching (highest priority)
        foreach ($specificPatterns as $intent => $patterns) {
            foreach ($patterns as $pattern) {
                if (stripos($message, $pattern) !== false) {
                    $score = strlen($pattern); // Longer patterns get higher score
                    
                    if ($score > $bestScore) {
                        $bestScore = $score;
                        $bestIntent = $intent;
                        $matchedPatterns = [$pattern];
                    }
                }
            }
        }
        
        // Second pass: pet-specific detection
        if ($bestIntent === 'unknown') {
            if (preg_match('/(köpek|dog|kopek|köpeğim)/', $message)) {
                if (preg_match('/(beslenme|mama|nutrition|food)/', $message)) {
                    $bestIntent = 'pet_care_dog';
                    $bestScore = 5;
                    $matchedPatterns = ['köpek beslenme'];
                } elseif (preg_match('/(eğitim|training|tuvalet)/', $message)) {
                    $bestIntent = 'pet_care_dog';
                    $bestScore = 5;
                    $matchedPatterns = ['köpek eğitimi'];
                } else {
                    $bestIntent = 'pet_care_dog';
                    $bestScore = 3;
                    $matchedPatterns = ['köpek'];
                }
            } elseif (preg_match('/(kedi|cat|kedim)/', $message)) {
                if (preg_match('/(beslenme|mama|nutrition|food)/', $message)) {
                    $bestIntent = 'pet_care_cat';
                    $bestScore = 5;
                    $matchedPatterns = ['kedi beslenme'];
                } elseif (preg_match('/(davranış|behavior|tuvalet|kum)/', $message)) {
                    $bestIntent = 'pet_care_cat';
                    $bestScore = 5;
                    $matchedPatterns = ['kedi davranış'];
                } else {
                    $bestIntent = 'pet_care_cat';
                    $bestScore = 3;
                    $matchedPatterns = ['kedi'];
                }
            } elseif (preg_match('/(kuş|bird|kus|papağan)/', $message)) {
                $bestIntent = 'pet_care_bird';
                $bestScore = 3;
                $matchedPatterns = ['kuş'];
            } elseif (preg_match('/(balık|fish|akvaryum)/', $message)) {
                $bestIntent = 'pet_care_fish';
                $bestScore = 3;
                $matchedPatterns = ['balık/akvaryum'];
            }
        }
        
        // Third pass: word-based matching for ordering-related questions
        if ($bestIntent === 'unknown' && stripos($message, 'sipariş') !== false) {
            $orderWords = ['nasıl', 'etmek', 'verme', 'alma', 'satın', 'veririm', 'edebilirim', 'yapılır'];
            $orderScore = 0;
            
            foreach ($orderWords as $word) {
                if (stripos($message, $word) !== false) {
                    $orderScore++;
                }
            }
            
            if ($orderScore > 0) {
                $bestIntent = 'how_to_order';
                $bestScore = $orderScore;
                $matchedPatterns = ['sipariş + nasıl'];
            }
        }
        
        // Fallback: if still unknown, use general help response
        if ($bestIntent === 'unknown') {
            $bestIntent = 'help';
            $bestScore = 0.1;
            $matchedPatterns = ['fallback'];
        }
        
        return [
            'name' => $bestIntent,
            'confidence' => min($bestScore / 10, 1), // Normalize to 0-1
            'matched_patterns' => $matchedPatterns
        ];
    }
    
    /**
     * Generate response based on intent - Enhanced with pet-specific knowledge
     */
    private function generateResponse($intent, $message, $userId)
    {
        $intentName = $intent['name'];
        $messageLower = mb_strtolower($message, 'UTF-8');
        
        // Pet-specific responses using AI service knowledge
        if (in_array($intentName, ['pet_care_dog', 'pet_care_cat', 'pet_care_bird', 'pet_care_fish'])) {
            return $this->aiService->getFallbackResponse($message, []);
        }
        
        // Product search intent
        if ($intentName === 'product_search') {
            return $this->aiService->getFallbackResponse($message, []);
        }
        
        // Vet search intent
        if ($intentName === 'vet_search') {
            return $this->aiService->getFallbackResponse($message, []);
        }
        
        // Special handling for order-related questions - check original message first
        if ($intentName === 'how_to_order' || (stripos($message, 'sipariş') !== false && stripos($message, 'nasıl') !== false)) {
            $orderResponses = [
                'Ürünlerimizi sipariş etmek çok kolay! 🛒\n\n1️⃣ Ürün sayfasından istediğiniz ürünü seçin\n2️⃣ "Sepete Ekle" butonuna tıklayın\n3️⃣ Sepetinizi kontrol edin ve "Ödemeye Geç" butonuna tıklayın\n4️⃣ Teslimat bilgilerinizi girin\n5️⃣ Ödeme yönteminizi seçin ve siparişinizi tamamlayın\n\nSiparişiniz 1-3 iş günü içinde kapınıza gelir! 🚚',
                'Sipariş vermek için önce sepetinize ürün eklemeniz gerekiyor. Ürün sayfasında "Sepete Ekle" butonunu kullanabilirsiniz. Sonra sepetinizden ödeme sayfasına geçebilirsiniz.',
                'PetShop Marketplace\'den sipariş vermek için:\n• Ürünü seçin ve sepete ekleyin\n• Teslimat bilgilerinizi girin\n• Ödeme yönteminizi belirleyin\n• Siparişinizi onaylayın\n\nKargo süresi: 1-3 iş günü 📦'
            ];
            return $orderResponses[array_rand($orderResponses)];
        }
        
        // Vet emergency - high priority
        if ($intentName === 'vet_emergency') {
            return 'Acil veteriner hizmetleri! 🚨🏥\n\n⚠️ Acil durum belirtileri:\n• Solunum güçlüğü\n• Bilinç kaybı\n• Şiddetli kanama\n• Zehirlenme şüphesi\n• Travma\n• Nöbet\n\n🚑 Acil hattımız: 444 0 VET\n📍 Acil kliniğimiz 7/24 hizmet vermektedir\n\nHemen veterinerimize başvurun!';
        }
        
        // Check FAQ first (including database FAQs)
        $faqAnswer = $this->getFAQAnswer($message);
        if ($faqAnswer && $faqAnswer['similarity'] > 0.8) {
            // Update usage count if it's from database
            if (isset($faqAnswer['faq_id'])) {
                $this->updateFAQUsage($faqAnswer['faq_id']);
            }
            return $faqAnswer['answer'];
        }
        
        // Generate response based on intent
        if (isset($this->patterns[$intentName])) {
            $responses = $this->patterns[$intentName]['responses'];
            
            if (!empty($responses)) {
                return $responses[array_rand($responses)];
            }
        }
        
        // Fallback response - use AI service
        return $this->getFallbackResponse($message, $userId);
    }
    
    /**
     * Get fallback response - Enhanced
     */
    private function getFallbackResponse($message, $userId)
    {
        // First try AI service if available
        if ($this->aiService->isAvailable()) {
            try {
                $response = $this->aiService->generateResponse($message, [], $userId);
                if ($response) {
                    return $response;
                }
            } catch (\Exception $e) {
                error_log("AI Service fallback error: " . $e->getMessage());
            }
        }
        
        // Use AI service fallback system (works without API key)
        return $this->aiService->getFallbackResponse($message, []);
    }
    
    /**
     * Get suggestions based on intent
     */
    private function getSuggestions($intent)
    {
        $suggestions = [
            'greeting' => ['Ürün arama', 'Sipariş durumu', 'Veteriner randevusu'],
            'order_status' => ['Sipariş numarası', 'Kargo takibi', 'İade işlemi'],
            'how_to_order' => ['Sepete ürün ekleme', 'Ödeme yöntemleri', 'Kargo süresi'],
            'product_info' => ['Fiyat bilgisi', 'Stok durumu', 'Ürün özellikleri'],
            'shipping' => ['Kargo süresi', 'Teslimat adresi', 'Kargo takibi'],
            'return_policy' => ['İade koşulları', 'İade süreci', 'Değişim politikası'],
            'payment' => ['Ödeme yöntemleri', 'Güvenli ödeme', 'Taksit seçenekleri'],
            'vet_appointment' => ['Veteriner arama', 'Randevu alma', 'Acil hizmet'],
            'breeding' => ['Çiftleştirme ilanları', 'Eş arama', 'İlan oluşturma'],
            'lost_pet' => ['Kayıp hayvan ilanları', 'İlan oluşturma', 'Arama yapma']
        ];
        
        return $suggestions[$intent['name']] ?? ['Yardım', 'İletişim', 'SSS'];
    }
    
    /**
     * Calculate similarity between two strings
     */
    private function calculateSimilarity($str1, $str2)
    {
        $words1 = explode(' ', $str1);
        $words2 = explode(' ', $str2);
        
        $intersection = array_intersect($words1, $words2);
        $union = array_unique(array_merge($words1, $words2));
        
        if (empty($union)) {
            return 0;
        }
        
        return count($intersection) / count($union);
    }
    
    /**
     * Save conversation
     */
    private function saveConversation($userId, $sessionId, $userMessage, $botResponse, $intent, $responseTime = 0.5, $aiUsed = false)
    {
        try {
            $this->db->insert('chatbot_conversations', [
                'user_id' => $userId,
                'session_id' => $sessionId,
                'user_message' => $userMessage,
                'bot_response' => $botResponse,
                'intent' => $intent['name'],
                'confidence' => $intent['confidence'],
                'response_time' => $responseTime,
                'ai_used' => $aiUsed ? 1 : 0,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            error_log("Chatbot conversation save error: " . $e->getMessage());
        }
    }
    
    /**
     * Track chatbot usage
     */
    private function trackChatbotUsage($userId, $intent, $message, $aiUsed = false)
    {
        try {
            $this->db->insert('analytics_actions', [
                'action' => 'chatbot_interaction',
                'user_id' => $userId,
                'metadata' => json_encode([
                    'intent' => $intent['name'],
                    'confidence' => $intent['confidence'],
                    'message_length' => strlen($message),
                    'ai_used' => $aiUsed
                ]),
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            error_log("Chatbot analytics tracking error: " . $e->getMessage());
        }
    }
    
    /**
     * Get date filter
     */
    private function getDateFilter($period)
    {
        $end = date('Y-m-d H:i:s');
        
        switch ($period) {
            case '7d':
                $start = date('Y-m-d H:i:s', strtotime('-7 days'));
                break;
            case '30d':
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
                break;
            default:
                $start = date('Y-m-d H:i:s', strtotime('-30 days'));
        }
        
        return ['start' => $start, 'end' => $end];
    }
    
    /**
     * Get AI service status
     */
    public function getAIStatus()
    {
        return $this->aiService->getStatus();
    }
    
    /**
     * Get pet-specific knowledge
     */
    public function getPetKnowledge($petType = null)
    {
        return $this->aiService->getPetKnowledge($petType);
    }
    
    /**
     * Detect pet type from message
     */
    public function detectPetType($message)
    {
        return $this->aiService->detectPetType($message);
    }
    
    /**
     * Get conversation history with AI context
     */
    public function getHistory($userId, $limit = 20, $offset = 0)
    {
        try {
            $history = $this->db->fetchAll(
                "SELECT * FROM chatbot_conversations 
                 WHERE user_id = ? 
                 ORDER BY created_at DESC 
                 LIMIT ? OFFSET ?",
                [$userId, $limit, $offset]
            );
            
            return $history;
        } catch (\Exception $e) {
            error_log("Chatbot history retrieval error: " . $e->getMessage());
            return [];
        }
    }
}