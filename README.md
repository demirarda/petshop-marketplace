# 🐾 PetShop Marketplace

Modern, tam özellikli evcil hayvan ürünleri e-ticaret platformu

![Status](https://img.shields.io/badge/status-production--ready-success)
![PHP](https://img.shields.io/badge/PHP-8.0%2B-blue)
![License](https://img.shields.io/badge/license-MIT-green)

## ✨ Özellikler

### 🛒 E-Ticaret
- Tam özellikli ürün kataloğu
- Gelişmiş arama & filtreleme
- Sepet yönetimi
- Güvenli ödeme sistemi
- Sipariş takibi

### 🏪 Çoklu Rol Desteği
- **Müşteri:** Alışveriş, randevu, profil
- **Satıcı:** Ürün/sipariş yönetimi, analytics
- **Veteriner:** Randevu yönetimi, klinik profili
- **Admin:** Tam sistem kontrolü

### 🏥 Veteriner Sistemi
- Online randevu alma
- Çalışma saatleri yönetimi
- Veteriner profilleri
- Randevu onaylama/yönetimi

### 🔐 Güvenlik
- CSRF koruması
- 2FA desteği
- SQL injection koruması
- XSS koruması
- Rate limiting

## 🚀 Hızlı Başlangıç

```bash
# 1. Ortam değişkenlerini ayarla
cp env.example .env
# .env dosyasını düzenleyin (APP_KEY ve DB_PATH = storage/database/app.sqlite)

# 2. Bağımlılıkları yükle
composer install

# 3. Sunucuyu başlat
php -S localhost:8000 -t public

# 4. Tarayıcıda aç
http://localhost:8000
```

> 💡 Artık tüm SQLite verisi `storage/database/app.sqlite` dosyasında tutuluyor. Önceki `database/*.db` dosyalarınız varsa,
> dosyayı bu konuma taşıyabilir ya da ilk çalıştırmada otomatik kopyalanmasına izin verebilirsiniz.

### 🧪 Test Çalıştırma

```bash
composer test
```

### 🪵 Loglama
- Varsayılan günlükler `storage/logs/app.log` dosyasına günlük rotasyonuyla yazılır.
- Log seviyesini ve hedefini `.env` içinde `LOG_LEVEL`, `LOG_CHANNEL`, `LOG_STDOUT` değişkenleriyle kontrol edebilirsiniz.

### 🔐 Yedekleme
- SQLite veritabanı yedekleri için `scripts/backup_database.sh` scriptini kullanın:
  ```bash
  chmod +x scripts/backup_database.sh
  ./scripts/backup_database.sh
  ```
- Varsayılan olarak yedekler `storage/backups` klasörüne alınır ve 30 günden eski dosyalar temizlenir. `APP_DB_PATH`, `APP_BACKUP_DIR`, `APP_BACKUP_RETENTION_DAYS` değişkenleriyle özelleştirebilirsiniz.

### ⚙️ CI/CD
- `.github/workflows/ci.yml` GitHub Actions pipeline’ı, her push/pull request’te composer bağımlılıklarını kurar ve `composer test` çalıştırır.
- Pipeline’ın sorunsuz çalışması için repoda `composer.lock` dosyasını versiyonlamayı unutmayın.

## 📋 Giriş Bilgileri

| Rol | Email | Şifre |
|-----|-------|-------|
| Admin | admin@example.com | admin123 |
| Vendor | vendor@example.com | password |
| Vet | vet@example.com | password |
| Customer | user@example.com | password |

## 📚 Dokümantasyon

- [Kurulum](INSTALL.md) - Detaylı kurulum talimatları
- [Hızlı Başlangıç](QUICK_START.md) - 5 dakikada başlayın
- [Sistem Durumu](SYSTEM_STATUS.md) - Tüm özellikler
- [Navigasyon](NAVIGATION_MAP.md) - Sayfa bağlantıları
- [Öneriler](RECOMMENDATIONS.md) - Geliştirme önerileri
- [Final Rapor](FINAL_REPORT.md) - Proje özeti

## 📊 Sistem İstatistikleri

- **Controllers:** 41
- **Models:** 30
- **Views:** 112+
- **Routes:** 447
- **Database Tables:** 115
- **Lines of Code:** 50,000+

## 🎯 Teknoloji

- PHP 8.0+
- SQLite
- Tailwind CSS
- Chart.js
- Vanilla JavaScript

## 📄 Lisans

MIT License

## 👥 Destek

- Email: destek@petshop.com
- Tel: 0555 123 45 67

---

**Developed with ❤️ for pet lovers**
