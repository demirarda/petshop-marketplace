# 📱 Mobil Uygulama Kurulum Rehberi

## 🚀 Hedefler

Bu projede **hem Android hem iOS** için mobil uygulama geliştireceğiz. İki platform için ayrı ayrı projeler oluşturacağız:

1. **React Native** - Cross-platform (bir kod tabanı)
2. **Native geliştirme** opsiyonu

## 🛠️ Gereksinimler

### React Native için:
```bash
# Node.js ve npm
node --version  # v18 veya üzeri
npm --version

# React Native CLI
npm install -g react-native-cli

# Android Studio (Android için)
# Xcode (iOS için - sadece Mac'te)
```

### Flutter için:
```bash
# Flutter SDK
flutter --version

# Android Studio veya Xcode
```

## 📁 Proje Yapısı

```
mobile/
├── react-native/          # React Native projesi
│   ├── src/
│   │   ├── components/    # UI bileşenleri
│   │   ├── screens/       # Ekranlar
│   │   ├── services/      # API servisleri
│   │   ├── navigation/    # Navigation
│   │   └── store/         # State management
│   ├── android/           # Android native kod
│   ├── ios/               # iOS native kod
│   └── package.json
│
├── flutter/               # Flutter projesi
│   ├── lib/
│   │   ├── models/        # Data modelleri
│   │   ├── screens/       # Ekranlar
│   │   ├── services/      # API servisleri
│   │   └── widgets/       # UI bileşenleri
│   ├── android/           # Android native kod
│   ├── ios/               # iOS native kod
│   └── pubspec.yaml
│
└── shared/                # Ortak dokümantasyon
    ├── API_CONTRACT.md    # API anlaşması
    └── DESIGN_GUIDE.md    # Tasarım kılavuzu
```

## 🎯 İlk Adımlar

### React Native Kurulumu:
```bash
cd mobile
npx react-native init PetShopApp --template react-native-template-typescript
cd PetShopApp
```

### Flutter Kurulumu:
```bash
cd mobile
flutter create petshop_flutter
cd petshop_flutter
```

## 🔗 API Bağlantıları

Backend API zaten hazır ve şu endpoint'leri sunuyor:
- Base URL: `http://localhost:8000/api` (development)
- Auth: JWT token tabanlı
- Tüm CRUD operasyonları için endpoint'ler mevcut

Detaylı API dokümantasyonu: `MOBILE_API_DOCUMENTATION.md`

## 🎨 Tasarım Referansları

### Ana Ekran (2x2 Grid):
1. **Satış Platform** - Mavi renk, alışveriş ikonu
2. **Veteriner Hizmeti** - Yeşil renk, steteskop ikonu  
3. **Kayıp Pet** - Turuncu renk, arama ikonu
4. **Çiftleştirme** - Mor renk, kalp ikonu

### Alt Navigasyon:
- Satış
- Veteriner
- **A1** (Özel gradient buton)
- Kayıp
- Çiftleştirme

## 📱 Platform Özellikleri

Her iki platform için de implement edilecek:
- ✅ Offline support (local caching)
- ✅ Push notifications
- ✅ Deep linking
- ✅ Image caching & optimization
- ✅ Biometric authentication (optional)
- ✅ Dark mode support

## 🔒 Güvenlik

- Token storage: Secure storage (Keychain/Keystore)
- Certificate pinning
- Input validation
- Rate limiting on client side

## 📊 State Management

### React Native:
- Redux Toolkit + RTK Query (önerilen)

### Flutter:
- Provider veya Riverpod (önerilen)
- Bloc pattern (opsiyonel)

## 🧪 Testing

- Unit tests
- Widget/Component tests
- Integration tests
- E2E tests (Detox for RN, Flutter driver for Flutter)

## 🚀 Deployment

### Android:
- Google Play Store
- APK/AAB generation
- Signing

### iOS:
- App Store
- TestFlight
- Signing & provisioning

## 📈 CI/CD

- GitHub Actions veya CircleCI
- Automated testing
- Build automation
- Distribution

## 📝 Sonraki Adımlar

1. Proje yapılarını oluştur
2. API service layer'ları implement et
3. Auth flow'u tamamla
4. Ana ekran UI'ını oluştur
5. Bottom navigation implement et
6. Her özellik için detay ekranları
7. Push notification entegrasyonu
8. Testing & bug fix
9. Store submission

---

**Not:** Bu dokümantasyon geliştikçe güncellenecektir.

