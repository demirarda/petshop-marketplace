# 📱 PetShop Marketplace - React Native App

PetShop Marketplace mobil uygulaması (React Native + TypeScript)

## 🚀 Kurulum

### Gereksinimler

- Node.js 18+ 
- npm veya yarn
- React Native CLI
- Android Studio (Android için)
- Xcode (iOS için - sadece Mac)

### Adımlar

```bash
# Proje dizinine gir
cd mobile/react-native

# Dependencies yükle
npm install
# veya
yarn install

# iOS için pod yükle (sadece Mac)
cd ios && pod install && cd ..
```

## 🏃 Çalıştırma

### Android

```bash
# Android emülatörü başlat veya cihazı bağla
npm run android
```

### iOS (sadece Mac)

```bash
# iOS simulator başlat
npm run ios
```

### Metro Bundler

```bash
npm start
```

## 📁 Proje Yapısı

```
mobile/react-native/
├── src/
│   ├── components/        # Yeniden kullanılabilir UI bileşenleri
│   ├── screens/           # Ekranlar
│   │   ├── HomeScreen.tsx         # Ana ekran (2x2 grid)
│   │   ├── ProductsScreen.tsx     # Ürünler
│   │   ├── AppointmentsScreen.tsx # Veteriner randevuları
│   │   ├── LostPetsScreen.tsx     # Kayıp petler
│   │   ├── BreedingScreen.tsx     # Çiftleştirme
│   │   └── AIScreen.tsx           # AI asistan
│   ├── services/          # API servisleri
│   │   └── ApiService.ts          # Backend API entegrasyonu
│   ├── navigation/        # Navigasyon yapılandırması
│   │   └── AppNavigator.tsx       # Ana navigasyon
│   ├── store/             # Redux store
│   └── utils/             # Yardımcı fonksiyonlar
├── android/               # Android native kod
├── ios/                   # iOS native kod
├── package.json
└── README.md
```

## 🔗 API Entegrasyonu

Backend API'ye şu şekilde bağlanır:
- Base URL: `http://localhost:8000/api` (development)
- Authentication: Bearer token
- Detaylı API dokümantasyonu: `../../MOBILE_API_DOCUMENTATION.md`

### Örnek Kullanım

```typescript
import ApiService from './services/ApiService';

// Login
const result = await ApiService.login('user@example.com', 'password');

// Ürünleri getir
const products = await ApiService.getProducts();

// Sepete ekle
await ApiService.addToCart(productId, quantity);
```

## 🎨 Tasarım

Uygulama, web sitesi ile tutarlı bir tasarım kullanır:

- **Ana Ekran**: 2x2 grid layout
  - Satış Platform (Mavi)
  - Veteriner Hizmeti (Yeşil)
  - Kayıp Pet (Turuncu)
  - Çiftleştirme (Mor)

- **Alt Navigasyon**: 5 sekmeli bottom tab
  - Ana Sayfa
  - Satış
  - **AI** (Özel gradient buton)
  - Kayıp
  - Çiftleştirme

## 📦 Bağımlılıklar

### Ana Kütüphaneler

- **React Native**: 0.72.6
- **React Navigation**: Navigasyon
- **Redux Toolkit**: State management
- **Axios**: HTTP client
- **AsyncStorage**: Local storage
- **React Native Vector Icons**: İkonlar

### Önerilen Eklemeler

```bash
# Image optimization
npm install react-native-fast-image

# Offline support
npm install @react-native-async-storage/async-storage

# Push notifications
npm install @react-native-firebase/app @react-native-firebase/messaging

# Deep linking
npm install @react-navigation/native
```

## 🧪 Test

```bash
# Jest ile test
npm test

# Coverage raporu
npm test -- --coverage
```

## 📱 Build

### Android

```bash
cd android
./gradlew assembleRelease
```

APK: `android/app/build/outputs/apk/release/app-release.apk`

### iOS

```bash
cd ios
pod install
xcodebuild -workspace PetShopApp.xcworkspace -scheme PetShopApp
```

## 🚀 Deployment

### Google Play Store

1. Signing key oluştur
2. `android/app/build.gradle` güncelle
3. Release build al
4. Play Console'a yükle

### App Store

1. Xcode'da signing ayarla
2. Archive oluştur
3. App Store Connect'e yükle

## 📝 Geliştirme Notları

- TypeScript strict mode aktif
- ESLint yapılandırılmış
- Prettier code formatting
- Pre-commit hooks önerilir (Husky)

## 🤝 Katkıda Bulunma

1. Fork yap
2. Feature branch oluştur (`git checkout -b feature/amazing-feature`)
3. Commit yap (`git commit -m 'Add amazing feature'`)
4. Push et (`git push origin feature/amazing-feature`)
5. Pull Request aç

## 📄 Lisans

Bu proje MIT lisansı altında lisanslanmıştır.

## 📧 İletişim

Sorularınız için: [Proje Repository](https://github.com/yourusername/petshop)

---

**Not**: Bu mobil uygulama, PetShop Marketplace web uygulaması ile eş zamanlı çalışır.

