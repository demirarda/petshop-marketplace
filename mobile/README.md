# 📱 PetShop Marketplace - Mobil Uygulamalar

Bu dizinde PetShop Marketplace'in mobil uygulamalarını bulacaksınız.

## 🎯 Hedef Platformlar

- ✅ **Android**
- ✅ **iOS**

## 📂 Proje Yapısı

```
mobile/
├── react-native/      # React Native projesi (Cross-platform)
├── flutter/          # Flutter projesi (Cross-platform)
└── shared/           # Ortak dokümantasyon ve kaynaklar
```

## 🚀 Hızlı Başlangıç

### React Native

Detaylı bilgi için: [React Native README](./react-native/README.md)

```bash
cd react-native
npm install
npm run android  # Android
npm run ios      # iOS (sadece Mac)
```

### Flutter

Detaylı bilgi için: [Flutter README](./flutter/README.md)

```bash
cd flutter
flutter pub get
flutter run  # Her iki platform için
```

## 🔗 Backend API

Her iki mobil uygulama da aynı backend API'yi kullanır:

- **Base URL**: `http://localhost:8000/api` (development)
- **Documentation**: [MOBILE_API_DOCUMENTATION.md](../MOBILE_API_DOCUMENTATION.md)
- **Authentication**: Bearer Token (JWT)

## ✨ Özellikler

### Ana Ekran (Her İki Platform)

2x2 Grid Layout:
- **Satış Platform** - Ürün ve hizmet satışı
- **Veteriner Hizmeti** - Randevu ve sağlık takibi
- **Kayıp Pet** - Bulma ve buldurma
- **Çiftleştirme** - Kayıtlı üretim

Özel Özellik:
- **AI Asistan** - Akıllı destek ve öneriler (Gradient buton)

### Alt Navigasyon

5 sekmeli bottom navigation bar:
1. Ana Sayfa
2. Satış Platform
3. **AI** (Özel gradient tasarım)
4. Kayıp Pet
5. Çiftleştirme

## 🎨 Tasarım

Web sitesi ile tutarlı bir tasarım dili kullanılır:

- **Renkler**:
  - Satış: Mavi (#3b82f6)
  - Veteriner: Yeşil (#22c55e)
  - Kayıp Pet: Turuncu (#f97316)
  - Çiftleştirme: Mor (#a855f7)
  - AI: Gradient (Indigo → Purple → Pink)

- **Typography**: System fonts
- **Icons**: Material Community Icons (RN), Material Icons (Flutter)

## 🔐 Güvenlik

- ✅ Secure token storage (Keychain/Keystore)
- ✅ HTTPS (production)
- ✅ Input validation
- ✅ Error handling
- ✅ Rate limiting

## 📊 Offline Support

Her iki platform da:
- Local caching
- Offline-first architecture
- Sync mechanism

## 🔔 Push Notifications

- Firebase Cloud Messaging (FCM)
- Platform-specific implementations
- Deep linking support

## 📱 Erişilebilirlik

- Screen reader support
- High contrast mode
- Dynamic type scaling
- RTL support (gelecekte)

## 🧪 Test

- Unit tests
- Widget/Component tests
- Integration tests
- E2E tests

## 🚀 Build & Deploy

### Android

```bash
# React Native
cd react-native/android
./gradlew assembleRelease

# Flutter
cd flutter
flutter build apk
```

### iOS

```bash
# React Native (sadece Mac)
cd react-native/ios
pod install
xcodebuild ...

# Flutter
cd flutter
flutter build ios
```

## 📈 Performans

- Image optimization
- Lazy loading
- Code splitting
- Bundle size optimization

## 🤝 Geliştirme

### React Native

- TypeScript
- Redux Toolkit
- React Navigation
- Modern hooks

### Flutter

- Dart
- Provider/Riverpod
- Flutter Navigation
- Clean Architecture

## 📚 Dokümantasyon

- [API Documentation](../MOBILE_API_DOCUMENTATION.md)
- [Setup Guide](./MOBILE_APP_SETUP.md)
- [React Native README](./react-native/README.md)
- [Flutter README](./flutter/README.md)

## 🐛 Hata Bildirimi

Sorunları GitHub Issues üzerinden bildirin:
https://github.com/yourusername/petshop/issues

## 📄 Lisans

MIT License

---

**Not**: Mobil uygulamalar, web uygulaması ile tam entegre çalışır ve aynı veritabanını kullanır.

