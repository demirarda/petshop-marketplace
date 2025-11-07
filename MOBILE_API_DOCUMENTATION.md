# 📱 MOBİL UYGULAMA API DOKÜMANTASYONU

## 🚀 Genel Bilgiler

**Base URL:** `http://localhost:8000/api`

**Authentication:** Bearer Token (JWT benzeri)

**Content-Type:** `application/json`

**CORS:** Tüm origin'lere açık

---

## 🔐 Authentication Endpoints

### POST /api/auth/login
Kullanıcı girişi yapar ve API token döner.

**Request:**
```json
{
  "email": "user@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Giriş başarılı",
  "data": {
    "user": {
      "id": 1,
      "name": "Kullanıcı Adı",
      "email": "user@example.com",
      "role": "customer",
      "avatar": "avatar.jpg"
    },
    "token": "abc123...",
    "expires_at": "2024-12-10 15:30:00"
  }
}
```

### POST /api/auth/register
Yeni kullanıcı kaydı.

**Request:**
```json
{
  "name": "Yeni Kullanıcı",
  "email": "new@example.com",
  "password": "password123",
  "phone": "05551234567",
  "role": "customer"
}
```

### POST /api/auth/logout
Çıkış yapar ve token'ı geçersiz kılar.

**Headers:** `Authorization: Bearer {token}`

### GET /api/auth/me
Mevcut kullanıcı bilgilerini getirir.

**Headers:** `Authorization: Bearer {token}`

---

## 🛍️ Products Endpoints

### GET /api/products
Ürün listesi (sayfalama, filtreleme, sıralama destekli).

**Query Parameters:**
- `page` (int): Sayfa numarası (default: 1)
- `limit` (int): Sayfa başına ürün (default: 20)
- `category` (int): Kategori ID
- `brand` (int): Marka ID
- `search` (string): Arama terimi
- `min_price` (float): Minimum fiyat
- `max_price` (float): Maksimum fiyat
- `sort` (string): Sıralama (newest, price_low, price_high, name)

**Response:**
```json
{
  "success": true,
  "data": {
    "products": [
      {
        "id": 1,
        "title": "Ürün Adı",
        "description": "Ürün açıklaması",
        "price": 99.99,
        "stock": 50,
        "category_name": "Köpek",
        "brand_name": "Royal Canin",
        "vendor_name": "Pet Shop",
        "main_image": "product1.jpg",
        "images": [
          {
            "id": 1,
            "path": "product1.jpg",
            "alt_text": "Ürün görseli"
          }
        ]
      }
    ],
    "pagination": {
      "current_page": 1,
      "per_page": 20,
      "total": 100,
      "total_pages": 5
    }
  }
}
```

### GET /api/products/{id}
Ürün detayı ve benzer ürünler.

**Response:**
```json
{
  "success": true,
  "data": {
    "product": {
      "id": 1,
      "title": "Ürün Adı",
      "description": "Detaylı açıklama",
      "price": 99.99,
      "stock": 50,
      "category_name": "Köpek",
      "brand_name": "Royal Canin",
      "vendor_name": "Pet Shop",
      "images": [...],
      "similar_products": [...]
    }
  }
}
```

### GET /api/categories
Kategoriler ve alt kategoriler (hiyerarşik yapı).

**Response:**
```json
{
  "success": true,
  "data": {
    "categories": [
      {
        "id": 1,
        "name": "Köpek",
        "slug": "kopek",
        "product_count": 25,
        "subcategories": [
          {
            "id": 2,
            "name": "Mama",
            "slug": "kopek-mama",
            "product_count": 15
          }
        ]
      }
    ]
  }
}
```

### GET /api/brands
Aktif markalar listesi.

---

## 🛒 Cart Endpoints

### GET /api/cart
Sepet içeriğini getirir.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
  "success": true,
  "data": {
    "items": [
      {
        "id": 1,
        "product_id": 5,
        "quantity": 2,
        "price": 99.99,
        "title": "Ürün Adı",
        "main_image": "product.jpg",
        "stock": 50
      }
    ],
    "total": 199.98,
    "item_count": 1
  }
}
```

### POST /api/cart/add
Sepete ürün ekler.

**Headers:** `Authorization: Bearer {token}`

**Request:**
```json
{
  "product_id": 5,
  "quantity": 2
}
```

### PUT /api/cart/update
Sepet öğesi miktarını günceller.

**Headers:** `Authorization: Bearer {token}`

**Request:**
```json
{
  "item_id": 1,
  "quantity": 3
}
```

### DELETE /api/cart/remove
Sepetten ürün çıkarır.

**Headers:** `Authorization: Bearer {token}`

**Request:**
```json
{
  "item_id": 1
}
```

### DELETE /api/cart/clear
Sepeti tamamen temizler.

**Headers:** `Authorization: Bearer {token}`

---

## 📦 Orders Endpoints

### GET /api/orders
Kullanıcının siparişlerini listeler.

**Headers:** `Authorization: Bearer {token}`

### GET /api/orders/{id}
Sipariş detayı.

**Headers:** `Authorization: Bearer {token}`

### POST /api/orders/create
Yeni sipariş oluşturur.

**Headers:** `Authorization: Bearer {token}`

**Request:**
```json
{
  "shipping_address": {
    "name": "Ad Soyad",
    "address": "Adres",
    "city": "İstanbul",
    "district": "Kadıköy",
    "postal_code": "34710",
    "phone": "05551234567"
  },
  "payment_method": "credit_card",
  "notes": "Özel notlar"
}
```

---

## 👤 User Profile Endpoints

### PUT /api/profile
Profil bilgilerini günceller.

**Headers:** `Authorization: Bearer {token}`

**Request:**
```json
{
  "name": "Yeni Ad",
  "phone": "05551234567",
  "avatar": "new-avatar.jpg"
}
```

### GET /api/favorites
Favori ürünleri listeler.

**Headers:** `Authorization: Bearer {token}`

### POST /api/favorites/add
Favorilere ürün ekler.

**Headers:** `Authorization: Bearer {token}`

**Request:**
```json
{
  "product_id": 5
}
```

### DELETE /api/favorites/remove
Favorilerden ürün çıkarır.

**Headers:** `Authorization: Bearer {token}`

**Request:**
```json
{
  "product_id": 5
}
```

---

## 🏪 Vendor Endpoints

### GET /api/vendor/dashboard
Vendor dashboard istatistikleri.

**Headers:** `Authorization: Bearer {token}`

**Role Required:** `vendor`

**Response:**
```json
{
  "success": true,
  "data": {
    "vendor": {
      "id": 1,
      "business_name": "Pet Shop",
      "email": "vendor@example.com"
    },
    "stats": {
      "total_products": 25,
      "active_products": 20,
      "total_orders": 150,
      "total_revenue": 15750.50
    }
  }
}
```

### GET /api/vendor/products
Vendor'ın ürünlerini listeler.

**Headers:** `Authorization: Bearer {token}`

**Role Required:** `vendor`

---

## 🩺 Vet Endpoints

### GET /api/vet/appointments
Veterinerin randevularını listeler.

**Headers:** `Authorization: Bearer {token}`

**Role Required:** `vet`

---

## 🔔 Push Notifications

### POST /api/notifications/register
FCM token kaydı.

**Headers:** `Authorization: Bearer {token}`

**Request:**
```json
{
  "fcm_token": "fcm_token_here",
  "device_type": "android"
}
```

---

## 📱 Mobil Uygulama Örnekleri

### React Native ile Kullanım

```javascript
// API Base URL
const API_BASE = 'http://localhost:8000/api';

// Token yönetimi
const getToken = () => {
  return AsyncStorage.getItem('auth_token');
};

// Login
const login = async (email, password) => {
  const response = await fetch(`${API_BASE}/auth/login`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ email, password }),
  });
  
  const data = await response.json();
  if (data.success) {
    await AsyncStorage.setItem('auth_token', data.data.token);
    return data.data.user;
  }
  throw new Error(data.message);
};

// Ürünleri getir
const getProducts = async (page = 1, filters = {}) => {
  const token = await getToken();
  const params = new URLSearchParams({ page, ...filters });
  
  const response = await fetch(`${API_BASE}/products?${params}`, {
    headers: {
      'Authorization': `Bearer ${token}`,
    },
  });
  
  return response.json();
};

// Sepete ekle
const addToCart = async (productId, quantity) => {
  const token = await getToken();
  
  const response = await fetch(`${API_BASE}/cart/add`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`,
    },
    body: JSON.stringify({ product_id: productId, quantity }),
  });
  
  return response.json();
};
```

### Flutter ile Kullanım

```dart
class ApiService {
  static const String baseUrl = 'http://localhost:8000/api';
  
  Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/auth/login'),
      headers: {'Content-Type': 'application/json'},
      body: jsonEncode({
        'email': email,
        'password': password,
      }),
    );
    
    return jsonDecode(response.body);
  }
  
  Future<List<dynamic>> getProducts({int page = 1}) async {
    final token = await getStoredToken();
    final response = await http.get(
      Uri.parse('$baseUrl/products?page=$page'),
      headers: {'Authorization': 'Bearer $token'},
    );
    
    final data = jsonDecode(response.body);
    return data['data']['products'];
  }
}
```

---

## 🚨 Error Handling

Tüm API endpoint'leri standart error formatı kullanır:

```json
{
  "success": false,
  "message": "Hata mesajı"
}
```

**HTTP Status Codes:**
- `200` - Başarılı
- `400` - Bad Request (Geçersiz veri)
- `401` - Unauthorized (Token gerekli/geçersiz)
- `403` - Forbidden (Yetki yok)
- `404` - Not Found (Kaynak bulunamadı)
- `409` - Conflict (Çakışma, örn. email zaten var)
- `500` - Server Error

---

## 🔧 Test Endpoints

### Postman Collection
```json
{
  "info": {
    "name": "Pet Shop Mobile API",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Auth",
      "item": [
        {
          "name": "Login",
          "request": {
            "method": "POST",
            "header": [{"key": "Content-Type", "value": "application/json"}],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"email\": \"customer@example.com\",\n  \"password\": \"password\"\n}"
            },
            "url": "{{baseUrl}}/api/auth/login"
          }
        }
      ]
    }
  ]
}
```

---

## 📊 Analytics & Monitoring

API kullanımını izlemek için:

1. **Rate Limiting:** Her kullanıcı için dakikada 100 request
2. **Logging:** Tüm API çağrıları loglanır
3. **Metrics:** Response time, error rate, popular endpoints

---

## 🔐 Security Best Practices

1. **Token Expiration:** 30 gün sonra otomatik yenileme
2. **HTTPS:** Production'da SSL zorunlu
3. **Input Validation:** Tüm input'lar validate edilir
4. **SQL Injection:** Prepared statements kullanılır
5. **CORS:** Sadece güvenilir domain'lere açık

---

## 🚀 Deployment

### Production Checklist:
- [ ] HTTPS aktif
- [ ] Rate limiting aktif
- [ ] Database backup
- [ ] Error monitoring (Sentry)
- [ ] Performance monitoring
- [ ] API documentation güncel

### Environment Variables:
```env
API_RATE_LIMIT=100
API_TOKEN_EXPIRY=30
CORS_ALLOWED_ORIGINS=https://yourapp.com
```

---

Bu API dokümantasyonu ile mobil uygulamanızı kolayca entegre edebilirsiniz! 🎉
