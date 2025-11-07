# 📱 Simulator'da Çalıştırma Talimatları

## ⚠️ Önemli Not

Şu anda mobil uygulama için **kodu ve yapıyı hazırladık** ama **gerçek bir React Native projesi** için bazı native dosyalar eksik.

## 🔧 İki Seçenek

### Seçenek 1: Expo Go ile Hızlı Test (Önerilen)

En kolay yöntem - gerçek zamanlı test:

```bash
cd mobile
npx create-expo-app petshop-expo
cd petshop-expo
npm start
```

Expo Go uygulamasını telefonunuza indirin ve QR kodu okutun.

### Seçenek 2: React Native CLI ile Tam Proje

Tam özellikli native uygulama için:

#### Mac + iOS Simulator

```bash
# 1. Xcode'u yükle (App Store'dan)
# 2. React Native projesi oluştur
cd ~
npx react-native@latest init PetShopApp
cd PetShopApp

# 3. Hazırladığımız dosyaları kopyala
cp -r /Users/ardademir/Desktop/pt-yns/mobile/react-native/src ./src

# 4. App.tsx'i değiştir
# 5. Dependencies yükle
npm install

# 6. iOS için
cd ios && pod install && cd ..

# 7. Çalıştır
npm run ios
```

#### Android Emulator

```bash
# 1. Android Studio'yu yükle
# 2. AVD (Android Virtual Device) oluştur
# 3. Emulator'ı başlat
# 4. Yukarıdaki adımları tekrarla
npm run android
```

## 🎯 Mevcut Durum

Hazırladığımız dosyalar:

✅ **Kod hazır**: 
- `src/` - Tüm kaynak kodlar
- `App.tsx` - Ana ekran
- API servisleri
- Navigation yapısı

❌ **Eksikler**:
- iOS proje dosyaları (.xcodeproj)
- Android Gradle dosyaları
- Native modüller

## 💡 Hızlı Test İçin

Web browser'da test edebilirsiniz:

1. Backend'inizi başlatın: `php -S localhost:8000 -t public`
2. Tarayıcıda açın: `http://localhost:8000`
3. Mobil responsive tasarımı görün!

## 📋 Kontrol Listesi

- [x] Proje yapısı oluşturuldu
- [x] Kaynak kodlar hazır
- [x] API entegrasyonu yapıldı
- [x] UI tasarımı tamamlandı
- [ ] Native proje dosyaları eklenecek
- [ ] Dependencies yüklenecek
- [ ] Simulator test edilecek

## 🚀 En Hızlı Yol

**Web versiyonunu kullanın!** Zaten responsive ve mobil-friendly. Gerçek native uygulama için yukarıdaki adımları takip edin.

## 📞 Yardım

Sorun mu yaşıyorsunuz? 

1. React Native kurulum rehberi: https://reactnative.dev/docs/environment-setup
2. Backend API test: `curl http://localhost:8000/api/products`
3. Web versiyonu: Zaten çalışıyor! 🎉

