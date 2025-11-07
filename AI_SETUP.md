# 🤖 PetShop Marketplace AI Chatbot Kurulum Rehberi

## 📋 Genel Bakış

PetShop Marketplace'in AI chatbot sistemi, OpenAI GPT API'si ile entegre edilmiş gelişmiş bir yapay zeka asistanıdır. Bu sistem evcil hayvan sahipleri için özelleştirilmiş bilgi ve destek sağlar.

## ✨ Özellikler

### 🔧 AI Özellikleri
- **OpenAI GPT-3.5-turbo** entegrasyonu
- **Evcil hayvan odaklı bilgi tabanı** (köpek, kedi, kuş, balık, diğer)
- **Bağlam hafızası** (son 10 mesaj)
- **Akıllı fallback sistemi**
- **Gerçek zamanlı yanıt süresi takibi**

### 🐾 Evcil Hayvan Bilgileri
- **Köpek**: 10 popüler cins, bakım, sağlık
- **Kedi**: 10 popüler cins, bakım, sağlık  
- **Kuş**: 8 popüler cins, bakım, sağlık
- **Balık**: 10 popüler cins, akvaryum bakımı
- **Diğer**: Hamster, tavşan, kaplumbağa vb.

### 🛡️ Güvenlik ve Güvenilirlik
- **Fallback sistemi**: AI başarısız olduğunda otomatik geçiş
- **Kural tabanlı yanıtlar**: AI olmadan da çalışma
- **Hata yönetimi**: Kapsamlı exception handling
- **Cache sistemi**: Performans optimizasyonu

## 🚀 Kurulum Adımları

### 1. OpenAI API Key Alma

1. [OpenAI Platform](https://platform.openai.com/) hesabı oluşturun
2. API Keys bölümüne gidin
3. "Create new secret key" ile yeni bir key oluşturun
4. Key'i güvenli bir yerde saklayın

### 2. Environment Variables Ayarlama

`env.example` dosyasını `.env` olarak kopyalayın:

```bash
cp env.example .env
```

`.env` dosyasını düzenleyin:

```env
# AI Configuration
OPENAI_API_KEY=your_openai_api_key_here

# Diğer ayarlar...
```

### 3. Veritabanı Kurulumu

Chatbot tablosunu oluşturun:

```bash
sqlite3 database/database.sqlite < database/migrations/024_create_chatbot_table.sql
```

### 4. Sunucu Başlatma

```bash
php -S localhost:8003 -t public
```

## 🔧 Konfigürasyon

### AI Ayarları (`config/app.php`)

```php
'ai' => [
    'openai' => [
        'api_key' => $_ENV['OPENAI_API_KEY'] ?? '',
        'model' => 'gpt-3.5-turbo',
        'max_tokens' => 500,
        'temperature' => 0.7,
        'timeout' => 30,
    ],
    'fallback_enabled' => true,
    'context_memory' => true,
    'max_context_length' => 10,
],
```

### Özelleştirme Seçenekleri

- **Model**: `gpt-3.5-turbo` veya `gpt-4`
- **Max Tokens**: Yanıt uzunluğu (50-1000)
- **Temperature**: Yaratıcılık seviyesi (0.0-1.0)
- **Context Memory**: Konuşma hafızası açık/kapalı
- **Max Context Length**: Hafızada tutulacak mesaj sayısı

## 📊 Kullanım

### Chatbot Arayüzü

1. `/ai/chatbot` sayfasını ziyaret edin
2. Mesajınızı yazın ve gönderin
3. AI yanıtını alın
4. Yanıt süresi ve AI durumunu görün

### API Kullanımı

```bash
# Mesaj gönderme
curl -X POST http://localhost:8003/ai/chatbot \
  -d "message=Köpeğim için hangi mama önerirsiniz?" \
  -H "Content-Type: application/x-www-form-urlencoded"
```

### Yanıt Formatı

```json
{
  "response": "AI yanıtı...",
  "intent": {
    "name": "product_info",
    "confidence": 0.85,
    "matched_patterns": ["mama", "köpek"]
  },
  "suggestions": ["Ürün arama", "Fiyat bilgisi"],
  "confidence": 0.85,
  "ai_used": true,
  "response_time": 1250.5
}
```

## 🔍 AI Durum Kontrolü

### Chatbot Arayüzünde
- **Yeşil nokta**: AI aktif
- **Sarı nokta**: Kural tabanlı sistem
- **Yanıt süresi**: Milisaniye cinsinden

### Programatik Kontrol

```php
$chatbot = \Core\Chatbot::getInstance();
$status = $chatbot->getAIStatus();

// Çıktı:
[
  'available' => true,
  'model' => 'gpt-3.5-turbo',
  'fallback_enabled' => true,
  'context_memory' => true
]
```

## 🛠️ Geliştirme

### Yeni Evcil Hayvan Türü Ekleme

```php
$aiService = \Core\AIService::getInstance();
$aiService->addPetKnowledge('hamster', 'breeds', 'Golden Hamster');
$aiService->addPetKnowledge('hamster', 'care', 'Günlük temizlik');
```

### Yeni Intent Ekleme

```php
$chatbot = \Core\Chatbot::getInstance();
$chatbot->trainWithPattern('new_intent', ['pattern1', 'pattern2'], ['response1', 'response2']);
```

### FAQ Ekleme

```php
$chatbot = \Core\Chatbot::getInstance();
$chatbot->addFAQ('kategori', 'Soru?', 'Cevap.');
```

## 📈 Analytics ve İzleme

### Chatbot Analytics

```php
$analytics = $chatbot->getAnalytics('30d');
// Toplam konuşma, yaygın intent'ler, memnuniyet oranı
```

### Veritabanı Kayıtları

```sql
-- Son 24 saatteki AI kullanımı
SELECT 
  COUNT(*) as total,
  SUM(ai_used) as ai_count,
  AVG(response_time) as avg_time
FROM chatbot_conversations 
WHERE created_at >= datetime('now', '-1 day');

-- En yaygın intent'ler
SELECT intent, COUNT(*) as count 
FROM chatbot_conversations 
GROUP BY intent 
ORDER BY count DESC;
```

## 🚨 Sorun Giderme

### Yaygın Sorunlar

1. **"AI Aktif" görünmüyor**
   - OpenAI API key kontrol edin
   - Environment variables ayarlayın
   - API key geçerliliğini test edin

2. **Yanıt süresi çok uzun**
   - `timeout` değerini artırın
   - `max_tokens` değerini azaltın
   - Network bağlantısını kontrol edin

3. **Fallback çalışmıyor**
   - `fallback_enabled` ayarını kontrol edin
   - Error loglarını inceleyin
   - Pattern eşleşmelerini kontrol edin

### Debug Modu

```php
// config/app.php
'debug' => true,
'ai' => [
    'debug' => true, // AI debug bilgileri
]
```

### Log İnceleme

```bash
# PHP error log
tail -f /var/log/php_errors.log

# Custom AI log
tail -f storage/logs/ai.log
```

## 💡 İpuçları

### Performans Optimizasyonu
- Cache kullanımını artırın
- Context memory'yi sınırlayın
- Gereksiz API çağrılarını azaltın

### AI Kalitesi
- Daha spesifik sorular sorun
- Evcil hayvan türü belirtin
- Bağlam sağlayın

### Güvenlik
- API key'i güvenli saklayın
- Rate limiting uygulayın
- Input validation yapın

## 📚 Kaynaklar

- [OpenAI API Documentation](https://platform.openai.com/docs)
- [GPT-3.5-turbo Model](https://platform.openai.com/docs/models/gpt-3-5)
- [Pet Care Best Practices](https://example.com/pet-care)

## 🤝 Katkıda Bulunma

1. Fork yapın
2. Feature branch oluşturun
3. Değişikliklerinizi commit edin
4. Pull request gönderin

## 📄 Lisans

Bu proje MIT lisansı altında lisanslanmıştır.

---

**Not**: Bu AI chatbot sistemi, evcil hayvan sahipleri için özelleştirilmiştir. Veteriner tavsiyeleri için mutlaka uzman görüşü alınmasını önerir.
