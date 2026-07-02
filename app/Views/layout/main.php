<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#2B1810">
    <meta name="description" content="<?= isset($meta_description) ? $meta_description : 'Kind Massage - Pijat Panggilan Profesional di Yogyakarta. Layanan pijat berkualitas dengan terapis berpengalaman ke rumah, hotel, apartemen Anda.' ?>">
    <meta name="keywords" content="<?= isset($meta_keywords) ? $meta_keywords : 'pijat panggilan jogja, massage yogyakarta, pijat refleksi, spa panggilan' ?>">
    <meta name="author" content="Kind Massage">
    <meta name="robots" content="index, follow">
    <meta name="revisit-after" content="7 days">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= isset($meta_title) ? $meta_title : 'Kind Massage - Pijat Panggilan Profesional di Yogyakarta' ?>">
    <meta property="og:description" content="<?= isset($meta_description) ? $meta_description : 'Layanan pijat panggilan profesional ke rumah, hotel, apartemen, villa Anda di Yogyakarta dan sekitarnya.' ?>">
    <meta property="og:image" content="<?= base_url('assets/images/og-image.jpg') ?>">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:site_name" content="Kind Massage">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= isset($meta_title) ? $meta_title : 'Kind Massage - Pijat Panggilan Profesional' ?>">
    <meta name="twitter:description" content="<?= isset($meta_description) ? $meta_description : 'Pijat panggilan profesional di Yogyakarta' ?>">
    <meta name="twitter:image" content="<?= base_url('assets/images/og-image.jpg') ?>">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?= current_url() ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/images/apple-touch-icon.png') ?>">
    
    <title><?= isset($meta_title) ? $meta_title : 'Kind Massage - Pijat Panggilan Profesional di Yogyakarta' ?></title>
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Schema Markup -->
    <?php if (isset($schema_markup)): ?>
        <?= $schema_markup ?>
    <?php endif; ?>
    
    <?php if (isset($breadcrumb_schema)): ?>
        <?= $breadcrumb_schema ?>
    <?php endif; ?>
    
    <!-- Local Business Schema (Global) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Kind Massage",
        "image": "<?= base_url('assets/images/logo.png') ?>",
        "description": "Pijat Panggilan Profesional di Yogyakarta",
        "telephone": "<?= env('BRAND_PHONE', '+62 81 1234 5678') ?>",
        "priceRange": "$$",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Yogyakarta",
            "addressLocality": "Yogyakarta",
            "addressRegion": "DI Yogyakarta",
            "postalCode": "55000",
            "addressCountry": "ID"
        },
        "areaServed": "Yogyakarta",
        "url": "<?= base_url() ?>",
        "sameAs": [
            "https://www.facebook.com/kindmassage",
            "https://www.instagram.com/kindmassage",
            "<?= \App\Helpers\WhatsAppHelper::link() ?>"
        ]
    }
    </script>
</head>
<body data-whatsapp-number="<?= env('WHATSAPP_NUMBER', '6285742238316') ?>" data-whatsapp-message="<?= env('WHATSAPP_MESSAGE', 'Halo Heritage Massage, saya ingin booking layanan.') ?>">
    <!-- Header Navigation -->
    <header>
        <div class="header-content">
            <a href="<?= route('home') ?>" class="logo">
                <div class="logo-icon">💆</div>
                <span><?= env('BRAND_NAME', 'Heritage Massage') ?></span>
            </a>
            <button class="nav-toggle" id="navToggle">
                <i class="fas fa-bars"></i>
            </button>
            <nav id="nav">
                <a href="<?= route('service.index') ?>"><i class="fas fa-spa"></i> Layanan</a>
                <a href="<?= route('area.index') ?>"><i class="fas fa-map-marker-alt"></i> Area</a>
                <a href="<?= route('pricing') ?>"><i class="fas fa-tag"></i> Harga</a>
                <a href="<?= route('blog.index') ?>"><i class="fas fa-newspaper"></i> Blog</a>
                <a href="<?= route('about') ?>"><i class="fas fa-info-circle"></i> Tentang</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <?php if (session()->has('message')): ?>
            <div class="alert" style="margin: 0; padding: 1rem; text-align: center; background-color: <?= (session()->getFlashdata('message_type') ?? 'success') === 'error' ? '#f8d7da' : '#d4edda' ?>; color: <?= (session()->getFlashdata('message_type') ?? 'success') === 'error' ? '#721c24' : '#155724' ?>;">
                <?= session()->getFlashdata('message') ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <!-- Floating WhatsApp Button -->
    <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="whatsapp-floating-btn" title="Chat dengan kami di WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.946 1.196c-1.505.897-2.578 2.31-2.846 3.861-.268 1.551.213 3.14 1.43 4.357 1.326 1.326 3.037 2.05 4.765 2.05h.005c1.728 0 3.439-.724 4.765-2.05 1.217-1.216 1.698-2.805 1.43-4.357-.268-1.551-1.341-2.964-2.846-3.861a9.869 9.869 0 00-4.757-1.196zM12 0C5.383 0 0 5.383 0 12s5.383 12 12 12 12-5.383 12-12S18.617 0 12 0z"/>
        </svg>
    </a>

    <!-- Sticky Footer Booking CTA (Mobile) -->
    <div class="sticky-footer-booking">
        <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>">
            <i class="fas fa-whatsapp"></i> BOOKING SEKARANG
        </a>
    </div>

    <!-- Bottom Navigation (Mobile) -->
    <nav class="bottom-nav">
        <a href="<?= route('home') ?>" class="<?= uri_string() === '' ? 'active' : '' ?>">
            <i class="fas fa-home"></i>
            <span>Beranda</span>
        </a>
        <a href="<?= route('service.index') ?>" class="<?= strpos(uri_string(), 'layanan') === 0 ? 'active' : '' ?>">
            <i class="fas fa-spa"></i>
            <span>Layanan</span>
        </a>
        <a href="<?= route('pricing') ?>" class="<?= uri_string() === 'harga' ? 'active' : '' ?>">
            <i class="fas fa-tag"></i>
            <span>Harga</span>
        </a>
        <a href="<?= route('area.index') ?>" class="<?= strpos(uri_string(), 'area-layanan') === 0 ? 'active' : '' ?>">
            <i class="fas fa-map-marker-alt"></i>
            <span>Area</span>
        </a>
        <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="whatsapp-link">
            <i class="fab fa-whatsapp"></i>
            <span>Chat</span>
        </a>
    </nav>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3>Kind Massage</h3>
                    <p>Pijat Panggilan Profesional di Yogyakarta dan sekitarnya. Relaksasi nyaman, pelayanan berkesan.</p>
                </div>
                <div class="footer-links">
                    <h3>Layanan</h3>
                    <a href="<?= route('service.show', 'traditional-massage') ?>">Pijat Tradisional</a>
                    <a href="<?= route('service.show', 'pijat-refleksi') ?>">Refleksi Kaki</a>
                    <a href="<?= route('service.show', 'totok-wajah') ?>">Totok Wajah</a>
                    <a href="<?= route('service.show', 'pijat-lulur') ?>">Pijat Lulur</a>
                </div>
                <div class="footer-links">
                    <h3>Tautan</h3>
                    <a href="<?= route('about') ?>">Tentang Kami</a>
                    <a href="<?= route('faq') ?>">FAQ</a>
                    <a href="<?= route('blog.index') ?>">Blog</a>
                    <a href="<?= route('contact') ?>">Kontak</a>
                </div>
                <div class="footer-links">
                    <h3>Hubungi Kami</h3>
                    <a href="tel:<?= env('BRAND_PHONE', '') ?>">
                        <i class="fas fa-phone"></i> <?= env('BRAND_PHONE', '') ?>
                    </a>
                    <a href="https://wa.me/<?= env('WHATSAPP_NUMBER', '6281234567890') ?>">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <a href="<?= route('contact') ?>">
                        <i class="fas fa-envelope"></i> Email
                    </a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Kind Massage. Semua hak cipta dilindungi. | Pijat Panggilan Yogyakarta</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
    
    <!-- Google Analytics -->
    <?php if (env('GOOGLE_ANALYTICS_ID')): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= env('GOOGLE_ANALYTICS_ID') ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= env('GOOGLE_ANALYTICS_ID') ?>');
    </script>
    <?php endif; ?>
</body>
</html>
