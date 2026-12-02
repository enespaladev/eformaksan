# Efor Makina — eformaksan.com

Efor Makina için geliştirilen, **4 dilli (TR / EN / AR / RU)** kurumsal web sitesi ve yönetim paneli. Kuruyemiş ve kahve kavurma makinalarının tanıtımı, ürün katalogları, blog ve bayilik başvuruları için tasarlandı.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-proprietary-lightgrey)

---

## ✨ Özellikler

- 🌍 **Çok dilli yapı** — `/{locale}` prefix'li route grubu ve `localize` middleware
- 🔗 **SEO uyumlu URL'ler** — dile göre slug (`slug_tr`, `slug_en`, `slug_ru`, `slug_ar`)
- 🔍 **Canonical + hreflang** — her sayfa için doğru dil alternatifleri
- 🛠️ **Yönetim paneli** — kategori, ürün ve blog yönetimi
- 📰 **Blog** ve ürün katalogları
- 🤝 **Bayilik, İK ve iletişim** formları
- 🔐 Sosyal giriş (Google / Facebook) ve bülten desteği

## 🧱 Teknoloji

| Katman | Teknoloji |
| --- | --- |
| Backend | Laravel 12, PHP 8.4 |
| Veritabanı | MySQL 8 |
| Frontend | Blade, Bootstrap |
| Admin | SB Admin 2 tabanlı özel tema |
| Geliştirme | Docker (MySQL + phpMyAdmin), WSL |

## 🚀 Kurulum

```bash
# Depoyu klonla
git clone <repo-url> eformaksan
cd eformaksan

# Bağımlılıkları yükle
composer install
npm install && npm run build

# Ortam dosyası
cp .env.example .env
php artisan key:generate
```

`.env` dosyasında veritabanı bilgilerini düzenle, ardından:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Site `http://localhost:8000` adresinde çalışır.

### Docker ile veritabanı (opsiyonel)

```bash
docker compose up -d   # MySQL 8 + phpMyAdmin
```

## 🌐 Dil ve Route Yapısı

```
/tr/kurumsal      → Türkçe
/en/corporate     → English
/ru/corporate-ru  → Русский
/ar/corporate-ar  → العربية
```

Route'larda `locale` parametresi her zaman açıkça verilmelidir:

```php
route('corporate-ru', ['locale' => 'ru'])
```

Sayfa slug'ları `config/page_slugs.php` içinde tanımlanır.

## 📁 Proje Yapısı

```
app/
 ├─ Http/Middleware/    # localize, CanonicalLocale
 └─ Models/
config/
 └─ page_slugs.php      # Sayfa slug tanımları
resources/views/        # Blade şablonları (front + admin)
routes/web.php          # Locale route grubu
public/
```

## 🗺️ Yol Haritası

- [ ] Canonical + hreflang düzeltmesinin tüm sayfalara uygulanması
- [ ] Prefix'siz eski URL'ler için fallback route
- [ ] Dinamik `sitemap.xml`
- [ ] Admin panelin yeni temaya geçişi (`modern-admin.css`)
- [ ] Canlıya taşıma (PHP sürümü, DB yedeği)

## 🚢 Yayına Alma

```bash
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 📄 Lisans

Bu proje Efor Makina'ya aittir; tüm hakları saklıdır.
