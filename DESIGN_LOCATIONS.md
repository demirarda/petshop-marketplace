# 📱 Anasayfa Arayüz Tasarımı Dosya Konumları

## 🎯 Mobil Uygulama (React Native/Expo)

### Dosya Konumu
```
mobile/petshop-expo/App.tsx
```

### Özellikler
- ✅ 2x2 Grid Layout
- ✅ Satış Platform (Mavi #3b82f6)
- ✅ Veteriner Hizmeti (Yeşil #22c55e)
- ✅ Kayıp Pet (Turuncu #f97316)
- ✅ Çiftleştirme (Mor #a855f7)
- ✅ AI Asistan (Gradient)
- ✅ Diğer hizmetler (4 küçük kart)
- ✅ Responsive tasarım

### Tasarım Detayları
```typescript
// Satır 47-51: Feature kartları
{[
  {title: 'Satış Platform', color: '#3b82f6', icon: '🛍️', desc: 'Ürünler ve hizmetler'},
  {title: 'Veteriner Hizmeti', color: '#22c55e', icon: '🩺', desc: 'Randevu ve sağlık'},
  {title: 'Kayıp Pet', color: '#f97316', icon: '🔍', desc: 'Bulma ve buldurma'},
  {title: 'Çiftleştirme', color: '#a855f7', icon: '❤️', desc: 'Kayıtlı üretim'},
].map(...)}

// Satır 115-287: StyleSheet tanımları
const styles = StyleSheet.create({
  container: { ... },
  grid: { ... },
  card: { ... },
  aiCard: { ... },
  // ... tüm stil tanımları
});
```

---

## 🌐 Web Sitesi

### Dosya Konumu
```
app/Views/home/index.php
```

### Özellikler
- ✅ Aynı 2x2 Grid
- ✅ Hero section
- ✅ Popüler kategoriler
- ✅ Güvenilen markalar
- ✅ Newsletter
- ✅ Alt navigasyon (mobilde)

### Ana Grid (Satır 167-220)
```php
<!-- Main Features Grid (2x2) -->
<section class="bg-gray-50 py-16 sm:py-24">
  <div class="grid grid-cols-2 gap-6">
    <!-- Satış Platform -->
    <a href="/products" class="... bg-blue-500 to-blue-600 ...">
    
    <!-- Veteriner Hizmeti -->
    <a href="/appointments" class="... bg-green-500 to-green-600 ...">
    
    <!-- Kayıp Pet -->
    <a href="/lost-pets" class="... bg-orange-500 to-orange-600 ...">
    
    <!-- Çiftleştirme -->
    <a href="/breeding" class="... bg-purple-500 to-purple-600 ...">
  </div>
</section>
```

---

## 📐 Tasarım Karşılaştırması

### Renkler

| Özellik | Web | Mobil |
|---------|-----|-------|
| Satış | #3b82f6 (Mavi) | #3b82f6 (Mavi) |
| Veteriner | #22c55e (Yeşil) | #22c55e (Yeşil) |
| Kayıp Pet | #f97316 (Turuncu) | #f97316 (Turuncu) |
| Çiftleştirme | #a855f7 (Mor) | #a855f7 (Mor) |
| AI | Gradient | Gradient |

### Layout

Web:
- `grid grid-cols-2 gap-6` (Tailwind)
- `max-w-4xl` container
- Padding ve margins responsive

Mobil:
- `flexDirection: 'row'` + `flexWrap: 'wrap'`
- `CARD_WIDTH = (width - 48) / 2`
- Platform-specific styling

---

## 📂 Tüm Dosyalar

### Mobil
```
mobile/petshop-expo/
├── App.tsx                 # Ana ekran tasarımı (React Native)
├── README.md              # Dokümantasyon
└── package.json           # Dependencies

mobile/react-native/
└── src/screens/
    └── HomeScreen.tsx     # React Native version (daha gelişmiş)
```

### Web
```
app/Views/home/
└── index.php              # Web ana sayfa

app/Views/layouts/
└── app.php               # Alt navigasyon (mobilde)
```

---

## 🎨 Tasarım Düzenleme

### Mobil Tasarımı Değiştirmek İçin

1. **App.tsx** dosyasını düzenleyin
2. `styles` objesini değiştirin
3. Renkleri, boyutları ayarlayın
4. Hot reload otomatik yeni yükler

### Web Tasarımı Değiştirmek İçin

1. `app/Views/home/index.php` dosyasını düzenleyin
2. Tailwind CSS class'larını değiştirin
3. Tarayıcıda yenileyin

---

## 🔄 Senkronizasyon

Her iki platform da:
- ✅ Aynı 2x2 grid
- ✅ Aynı renkler
- ✅ Aynı özellikler
- ✅ Tutarlı tasarım dili

---

**Sonuç**: Mobil ve Web ana sayfaları **aynı tasarım dilini** kullanır! 🎨

