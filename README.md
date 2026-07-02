# 🎉 Kind Massage - Website Premium Pijat Panggilan Yogyakarta

> Relaksasi Nyaman, Pelayanan Berkesan

Ini adalah website profesional premium untuk bisnis pijat panggilan **Kind Massage** yang dibangun dengan:
- **CodeIgniter 4** (PHP 8.3+)
- **MySQL 8.0+**
- **Bootstrap 5** + Custom Luxury Javanese Design
- **Mobile-First Responsive**
- **SEO Optimization** (LocalBusiness, Schema Markup, Sitemap)
- **WhatsApp Booking Integration**

## 🚀 Quick Start

### 1. Setup Database

```bash
# Create MySQL database
mysql -u root -e "CREATE DATABASE pijatjogja CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Navigate to project
cd /Applications/XAMPP/xamppfiles/htdocs/pijatjogja

# Run migrations
php spark migrate

# Seed data (optional - for demo)
php spark db:seed ServiceSeeder
php spark db:seed ServiceAreaSeeder
php spark db:seed PricingSeeder
```

### 2. Environment Configuration

Edit `.env` file dengan konfigurasi Anda:

```env
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost/pijatjogja/'

database.default.database = pijatjogja
database.default.username = root
database.default.password = 

WHATSAPP_NUMBER = 6281234567890
BRAND_PHONE = +62 81 1234 5678
BRAND_ADDRESS = Yogyakarta, Indonesia
```

### 3. Run Server

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/pijatjogja
php spark serve --port 8080
```

Akses: **http://localhost:8080**

### 4. Admin Dashboard

**URL**: http://localhost:8080/admin/login

## 📁 Project Structure

```
pijatjogja/
├── app/
│   ├── Config/              # Konfigurasi (Routes, Database, dll)
│   ├── Controllers/
│   │   ├── Frontend/        # Frontend pages
│   │   ├── Admin/           # Admin CRUD
│   │   └── BaseController.php
│   ├── Models/              # Database models
│   ├── Views/
│   │   ├── layout/          # Base layout
│   │   ├── frontend/        # Frontend views
│   │   └── admin/           # Admin views
│   ├── Database/
│   │   ├── Migrations/      # Database schemas
│   │   └── Seeds/           # Sample data
│   └── Helpers/             # Custom helpers
├── public/
│   ├── assets/
│   │   ├── css/             # Stylesheets
│   │   ├── js/              # JavaScript
│   │   └── images/          # Images & media
│   ├── uploads/             # User uploads
│   └── index.php            # Entry point
├── .env                     # Environment config
└── spark                    # CLI tool
```

## 🎨 Design System

### Colors (Luxury Javanese Theme)
- **Gold**: `#D4AF37` - Primary accent
- **Dark Brown**: `#2B1810` - Text & headers
- **Cream**: `#F8F3E7` - Background
- **Black**: `#111111` - High contrast text

### Typography
- Font: Poppins (Google Fonts)
- H1: 2.25rem bold
- Body: 1rem regular, 1.6 line-height

### Breakpoints (Mobile-First)
- Mobile: 360px - 430px
- Tablet: 768px+
- Desktop: 1024px+

## 📱 Mobile Optimization

✅ Floating WhatsApp Button
✅ Sticky Booking Footer
✅ Bottom Navigation (5 items)
✅ Touch-friendly buttons (48px minimum)
✅ Lazy loading images
✅ WebP image support
✅ Optimized for Core Web Vitals

## 🔍 SEO Features

✅ Schema Markup:
- LocalBusiness
- Service
- FAQ
- Review/AggregateRating
- BreadcrumbList
- BlogPosting

✅ Meta Tags:
- Dynamic title & description
- Open Graph
- Twitter Card
- Canonical URL

✅ Technical SEO:
- Sitemap XML
- Robots.txt
- Breadcrumb navigation
- Internal linking
- Fast performance
- Mobile-responsive

## 🛠️ Admin Features

### CRUD Management
- **Services**: 8 layanan pijat
- **Areas**: 9 area layanan Yogyakarta
- **Pricing**: Paket harga per layanan
- **Blogs**: Artikel & kategori
- **Testimonials**: Review pelanggan
- **FAQs**: Pertanyaan umum
- **Banners**: Promosi & hero images
- **Gallery**: Foto-foto layanan

## 🔐 Security

✅ CSRF Protection
✅ SQL Injection Prevention
✅ XSS Prevention
✅ Password Hashing
✅ Session Management
✅ Admin Authentication

## 📈 Performance

✅ Gzip compression
✅ Browser caching
✅ Lazy loading images
✅ Core Web Vitals optimized

---

**Dibuat dengan ❤️ menggunakan CodeIgniter 4**
