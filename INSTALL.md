# 📦 Kurulum Talimatları

## Gereksinimler
- PHP 8.0+
- SQLite3
- Composer (opsiyonel)

## Kurulum

### 1. Dosyaları İndirin
```bash
git clone [repository-url]
cd pt-yns
```

### 2. Ortam Değişkenlerini Ayarlayın
```bash
cp .env.example .env
# .env dosyasını düzenleyin
```

### 3. Klasör İzinlerini Ayarlayın
```bash
chmod -R 755 storage
chmod -R 755 public/uploads
```

### 4. Database'i Hazırlayın
Database zaten hazır! (database.db)

### 5. Sunucuyu Başlatın
```bash
php -S localhost:8000 -t public
```

### 6. Tarayıcıda Açın
```
http://localhost:8000
```

## ✅ HAZIR!

Demo hesaplar:
- admin@example.com / admin123
- vendor@example.com / password
- vet@example.com / password
- user@example.com / password
