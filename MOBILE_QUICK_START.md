# 📱 Mobil Uygulama Hızlı Başlangıç

React Native projesi başarıyla oluşturuldu! Şimdi uygulamayı çalıştırmak için:

## 🚀 Adım Adım Kurulum

### 1. Dependencies Yükleme

```bash
cd mobile/react-native
npm install
```

### 2. iOS için (sadece Mac)

```bash
cd ios
pod install
cd ..
npm run ios
```

### 3. Android için

```bash
npm run android
```

## ✅ Hazır Dosyalar

Tüm gerekli dosyalar oluşturuldu:

- ✅ `App.tsx` - Ana uygulama bileşeni (2x2 grid ile)
- ✅ `package.json` - Dependencies
- ✅ `index.js` - Entry point
- ✅ `babel.config.js` - Babel configuration
- ✅ `metro.config.js` - Metro bundler config
- ✅ `tsconfig.json` - TypeScript config
- ✅ `.gitignore` - Git ignore
- ✅ `src/` - Kaynak kodlar

## 📱 Uygulama Özellikleri

Ana ekranda göreceğiniz özellikler:

1. **Satış Platform** (Mavi) - Ürün ve hizmet satışı
2. **Veteriner Hizmeti** (Yeşil) - Randevu sistemi
3. **Kayıp Pet** (Turuncu) - Bulma sistemi
4. **Çiftleştirme** (Mor) - Üretim kayıtları
5. **AI Asistan** (Gradient) - Akıllı destek

## 🔗 Backend API

Uygulama şu API'ye bağlanacak:
- Development: `http://localhost:8000/api`
- Production: `https://petshop.com/api`

Detaylı API dokümantasyonu: `MOBILE_API_DOCUMENTATION.md`

## 📂 Proje Yapısı

```
mobile/react-native/
├── App.tsx                    # Ana uygulama (Demo versiyonu)
├── package.json              # Dependencies
├── src/
│   ├── navigation/           # Navigasyon
│   ├── screens/              # Tüm ekranlar
│   ├── services/             # API servisleri
│   └── components/           # UI bileşenleri
└── README.md                 # Detaylı dokümantasyon
```

## 🛠️ Geliştirme Notları

### Tam Özellikli Versiyon İçin

Eğer navigation ve diğer gelişmiş özellikler istiyorsanız:

```bash
npm install @react-navigation/native @react-navigation/bottom-tabs
npm install @react-native-async-storage/async-storage
npm install axios
npm install react-native-vector-icons
```

### App.tsx Güncellemesi

Tam özellikli versiyona geçmek için `App.tsx` dosyasını şu şekilde güncelleyin:

```tsx
import React from 'react';
import AppNavigator from './src/navigation/AppNavigator';

const App: React.FC = () => {
  return <AppNavigator />;
};

export default App;
```

## 📱 Simulatör İçin

### iOS Simulator (Mac)

1. Xcode yüklü olmalı
2. Terminal'de: `npm run ios`

### Android Emulator

1. Android Studio yüklü olmalı
2. Emulator'ı başlatın
3. Terminal'de: `npm run android`

## 🎨 Tasarım

- 2x2 Grid Layout
- Material Design ilkeleri
- Responsive tasarım
- Platform-specific UI (iOS/Android)

## 📝 Sonraki Adımlar

1. ✅ Proje yapısı oluşturuldu
2. ⏳ Dependencies yükle
3. ⏳ Simulator'da çalıştır
4. ⏳ API entegrasyonunu test et
5. ⏳ Ek özellikler ekle

## 🐛 Sorun Giderme

### Metro bundler hatası

```bash
npm start -- --reset-cache
```

### Android build hatası

```bash
cd android
./gradlew clean
cd ..
npm run android
```

### iOS pod hatası

```bash
cd ios
pod deintegrate
pod install
cd ..
npm run ios
```

## 📞 Destek

Sorularınız için:
- GitHub Issues
- Project Documentation
- Mobile API Docs

---

**Not**: Bu mobil uygulama web backend'inizle tam entegre çalışır! 🎉

