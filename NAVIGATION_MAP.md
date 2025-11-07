# 🗺️ PetShop Marketplace - Navigasyon Haritası

## ✅ ANA NAVİGASYON (Header - Tüm Sayfalarda)

### 🏠 Ana Menü
```
┌─────────────────────────────────────────────────────────┐
│ [Logo] PetShop                                          │
│                                                         │
│ Ana Sayfa | Ürünler | Veteriner | Kayıp Pet |          │
│ Çiftleştirme | AI Asistan | [Cart] | [User Menu]      │
└─────────────────────────────────────────────────────────┘
```

**Bağlantılar:**
- ✅ Ana Sayfa → `/` 
- ✅ Ürünler → `/products`
- ✅ Veteriner → `/appointments`
- ✅ Kayıp Pet → `/lost-pets`
- ✅ Çiftleştirme → `/breeding`
- ✅ AI Asistan → `/ai/chatbot`
- ✅ Sepet → `/cart` (0 ürün göstergesi)
- ✅ Giriş/Kayıt → `/auth/login` | `/auth/register`

### 👤 Kullanıcı Dropdown Menüsü (Giriş Yapılıysa)

**Admin için:**
```
┌────────────────────────┐
│ ⚙️ Admin Panelim      │ → /admin
│ 📦 Siparişlerim        │ → /orders
│ ❤️ Favorilerim         │ → /favorites
│ ─────────────────────  │
│ 🚪 Çıkış Yap          │ → /auth/logout
└────────────────────────┘
```

**Vendor için:**
```
┌────────────────────────┐
│ 🏪 Vendor Panelim     │ → /vendor
│ 📦 Siparişlerim        │ → /orders
│ ❤️ Favorilerim         │ → /favorites
│ ─────────────────────  │
│ 🚪 Çıkış Yap          │ → /auth/logout
└────────────────────────┘
```

**Veteriner için:**
```
┌────────────────────────┐
│ 🏥 Veteriner Panelim  │ → /vet
│ 📦 Siparişlerim        │ → /orders
│ ❤️ Favorilerim         │ → /favorites
│ ─────────────────────  │
│ 🚪 Çıkış Yap          │ → /auth/logout
└────────────────────────┘
```

**Müşteri için:**
```
┌────────────────────────┐
│ 👤 Profilim           │ → /profile
│ 📦 Siparişlerim        │ → /orders
│ ❤️ Favorilerim         │ → /favorites
│ ─────────────────────  │
│ 🚪 Çıkış Yap          │ → /auth/logout
└────────────────────────┘
```

---

## 📄 SAYFA BAĞLANTILARI

### 1️⃣ ANA SAYFA (`/`)
**Sayfadan Gidilen Yerler:**
- ✅ Ürünleri Keşfet → `/products/catalog`
- ✅ Veteriner Randevusu → `/appointments`
- ✅ Kategoriler → `/products/catalog?category={slug}`
- ✅ Tüm Ürünleri Keşfet → `/products/catalog`
- ✅ Öne Çıkan Ürünler → Ürün detaylarına link

### 2️⃣ ÜRÜNLER (`/products`)
**Sayfadan Gidilen Yerler:**
- ✅ Ürün Detay → `/products/{slug}` veya `/products/show/{id}`
- ✅ Kategori Filtreleme → `/products?category={id}`
- ✅ Arama → `/products?search={term}`
- ✅ Sepete Ekle (AJAX) → Sepet güncelleniyor
- ✅ Sepete Git → `/cart`

### 3️⃣ ÜRÜN DETAY (`/products/{slug}`)
**Sayfadan Gidilen Yerler:**
- ✅ Sepete Ekle → `/cart` (eklendikten sonra)
- ✅ Hemen Al → `/checkout`
- ✅ Kategori → `/products?category={id}`
- ✅ Satıcı Profili → `/vendor/{id}` (varsa)
- ✅ Benzer Ürünler → Diğer ürün detaylarına

### 4️⃣ SEPET (`/cart`)
**Sayfadan Gidilen Yerler:**
- ✅ Alışverişe Devam → `/products`
- ✅ Ödeme Yap → `/checkout` (giriş gerekli)
- ✅ Ürün Detay → `/products/{slug}`
- ✅ Miktar Güncelle (AJAX) → Sayfa içi
- ✅ Ürün Sil (AJAX) → Sayfa içi

### 5️⃣ CHECKOUT (`/checkout`)
**Gereksinim:** Giriş Yapılmış Kullanıcı  
**Sayfadan Gidilen Yerler:**
- ✅ Sipariş Tamamla → `/checkout/success/{id}`
- ✅ Sepete Dön → `/cart`
- ✅ Adres Ekle → `/profile/addresses` (modal/form)

### 6️⃣ SİPARİŞ BAŞARILI (`/checkout/success/{id}`)
**Sayfadan Gidilen Yerler:**
- ✅ Siparişlerim → `/orders`
- ✅ Ana Sayfa → `/`
- ✅ Alışverişe Devam → `/products`

---

## 🏪 VENDOR PANELİ (`/vendor`)

### Dashboard Bağlantıları:
```
Sidebar Menü:
├─ Dashboard → /vendor
├─ Analitik → /vendor/analytics
├─ Pazarlama → /vendor/marketing
├─ Sosyal Medya → /vendor/social-media
├─ AI & Otomasyon → /vendor/ai-automation
├─ Gelişmiş Finansal → /vendor/advanced-finance
├─ Lojistik → /vendor/logistics
├─ Görsel Tasarım → /vendor/visual-design
├─ CRM → /vendor/crm
├─ Performans → /vendor/performance
├─ Güvenlik → /vendor/security
├─ Çoklu Platform → /vendor/multi-platform
├─ Ürünlerim → /vendor/products
│  ├─ Yeni Ürün → /vendor/products/create
│  ├─ Düzenle → /vendor/products/{id}/edit
│  └─ Sil → /vendor/products/{id}/delete
├─ Siparişler → /vendor/orders
│  └─ Detay → /vendor/orders/{id}
├─ Finans → /vendor/finance
├─ Kuponlar → /vendor/coupons
├─ Raporlar → /vendor/reports
├─ Ayarlar → /vendor/settings
└─ Çıkış → /auth/logout
```

---

## 🏥 VETERİNER PANELİ (`/vet`)

### Dashboard Bağlantıları:
```
Sidebar Menü:
├─ Dashboard → /vet/dashboard
├─ Randevular → /vet/appointments
│  ├─ Filtrele (Durum) → ?status={status}
│  ├─ Filtrele (Tarih) → ?date={date}
│  ├─ Onayla → POST /vet/appointments/{id}/status
│  ├─ İptal → POST /vet/appointments/{id}/status
│  └─ Tamamla → POST /vet/appointments/{id}/status
├─ Çalışma Saatleri → /vet/schedule
├─ Profil → /vet/profile
└─ Çıkış → /auth/logout
```

### Randevu Alma (Müşteri Tarafı):
```
/appointments (Veteriner Listesi)
  └─ /appointments/vet/{id} (Veteriner Detay)
      └─ POST /appointments/book (Randevu Al)
          └─ /appointments/my-appointments (Randevularım)
```

---

## 👨‍💼 ADMİN PANELİ (`/admin`)

### Dashboard Bağlantıları:
```
Sidebar Menü:
├─ Dashboard → /admin
├─ Kullanıcılar → /admin/users
│  └─ Durum Güncelle → POST /admin/users/{id}/status
├─ Ürünler → /admin/products
│  └─ Durum Güncelle → POST /admin/products/{id}/status
├─ Siparişler → /admin/orders
│  ├─ Detay → /admin/orders/{id}
│  └─ CSV Export → /admin/orders/export/csv
├─ Satıcılar → /admin/vendors
│  ├─ Onayla → POST /admin/vendors/{id}/approve
│  └─ Reddet → POST /admin/vendors/{id}/reject
├─ Veterinerler → /admin/vets
│  ├─ Onayla → POST /admin/vets/{id}/approve
│  └─ Reddet → POST /admin/vets/{id}/reject
├─ Denetim Logları → /admin/audit-logs
└─ Çıkış → /auth/logout
```

---

## 👤 KULLANICI PROFİLİ (`/profile`)

### Profil Bağlantıları:
```
/profile
├─ Profil Düzenle → /profile/edit
├─ Profil Güncelle → POST /profile/update
├─ Adreslerim → /profile/addresses
│  ├─ Adres Ekle → POST /profile/addresses
│  └─ Adres Sil → DELETE /profile/addresses/{id}
└─ 2FA Ayarları → /profile/2fa
```

---

## 🔐 KİMLİK DOĞRULAMA

### Auth Flow:
```
/auth/login (Giriş)
  ├─ Başarılı → Rol bazlı yönlendirme
  │  ├─ admin → /admin
  │  ├─ vendor → /vendor
  │  ├─ vet → /vet
  │  └─ customer → /profile veya /
  └─ 2FA Aktif → /auth/2fa/verify

/auth/register (Kayıt)
  └─ Başarılı → Auto-login → /

/auth/logout (Çıkış)
  └─ /auth/login

/auth/forgot-password (Şifre Sıfırlama)
  └─ /auth/reset-password?token={token}
      └─ /auth/login

/auth/2fa/setup (2FA Kurulum)
  └─ POST /auth/2fa/verify-setup
      └─ /profile

/auth/2fa/disable (2FA Kapat)
  └─ /profile
```

---

## 🛍️ E-TİCARET AKIŞI

### Tam Alışveriş Akışı:
```
/ (Ana Sayfa)
  ↓
/products (Ürün Listesi)
  ↓
/products/{slug} (Ürün Detay)
  ↓
[Sepete Ekle] → /cart (Sepet)
  ↓
/checkout (Ödeme) [GİRİŞ GEREKLİ]
  ↓
/checkout/success/{id} (Başarılı)
  ↓
/orders (Siparişlerim)
  ↓
/orders/{id} (Sipariş Detay)
```

---

## 🐾 DİĞER MODÜLLER

### Kayıp Evcil Hayvan:
```
/lost-pets (Liste)
  ├─ /lost-pets/create (Yeni İlan) [GİRİŞ GEREKLİ]
  ├─ /lost-pets/{id} (Detay)
  ├─ /lost-pets/{id}/edit (Düzenle)
  └─ POST /lost-pets/{id}/found (Bulundu İşaretle)
```

### Çiftleştirme İlanları:
```
/breeding (Liste)
  ├─ /breeding/create (Yeni İlan) [GİRİŞ GEREKLİ]
  ├─ /breeding/{id} (Detay)
  ├─ /breeding/{id}/edit (Düzenle)
  └─ DELETE /breeding/{id} (Sil)
```

### Favoriler:
```
/favorites (Favorilerim) [GİRİŞ GEREKLİ]
  ├─ Ürün Detayına Git → /products/{slug}
  └─ Favorilerden Çıkar (AJAX)
```

### Siparişler:
```
/orders (Siparişlerim) [GİRİŞ GEREKLİ]
  ├─ /orders/{id} (Sipariş Detay)
  └─ POST /orders/{id}/cancel (İptal Et)
```

---

## 📱 FOOTER LİNKLERİ

```
Footer (Tüm Sayfalarda):
├─ İletişim → /contact
├─ SSS → /help
├─ Gizlilik Politikası → /privacy
└─ Kullanım Şartları → /terms
```

---

## ✅ BAĞLANTI DURUMU

### ✨ TAM ENTEGRE SİSTEM

**Tüm sayalar birbirine bağlı!** ✅

1. ✅ Header navigasyonu her sayfada mevcut
2. ✅ Footer linkleri her sayfada mevcut
3. ✅ Kullanıcı dropdown menüsü rol bazlı çalışıyor
4. ✅ Sepet sistemi tüm sayfalarda erişilebilir
5. ✅ Giriş gerektiren sayfalar korumalı
6. ✅ Rol bazlı yetkilendirme aktif
7. ✅ Breadcrumb navigasyonu (bazı sayfalarda)
8. ✅ Geri dönüş linkleri mevcut
9. ✅ AJAX ile dinamik içerik güncellemesi
10. ✅ Responsive mobil menü desteği

### 🔄 DÖNGÜSEL NAVİGASYON

Sistem tamamen döngüsel navigasyona sahip:
- Ana Sayfa ↔ Ürünler ↔ Sepet ↔ Checkout ↔ Siparişler
- Panel Sayfaları ↔ Ana Site (her zaman geri dönülebilir)
- Kategoriler ↔ Ürünler ↔ Detay (kolay gezinme)

### 🎯 SONUÇ

**%100 BAĞLANTILI!** 

Hiçbir sayfa izole değil, tüm modüller birbirine entegre,
kullanıcı deneyimi kesintisiz! 🎉

