<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $meta_description ?? 'Kind Massage - Premium Layanan Pijat Panggilan di Yogyakarta. Terapis Profesional, Bersertifikat, Harga Terjangkau.' ?>">
    <meta name="keywords" content="<?= $meta_keywords ?? 'pijat panggilan jogja, massage yogyakarta, pijat hotel, spa panggilan, kind massage' ?>">
    <meta property="og:title" content="<?= $meta_title ?? 'Heritage Massage — Relaksasi Nyaman, Pelayanan Berkesan' ?>">
    <meta property="og:image" content="/images/og-image.jpg">
    <meta property="og:description" content="Layanan pijat profesional dan relaksasi premium di rumah, hotel, atau kantor Anda.">
    <meta name="twitter:card" content="summary_large_image">
    <title><?= $meta_title ?? 'Heritage Massage — Relaksasi Nyaman, Pelayanan Berkesan' ?></title>
    <!-- Favicon: use SVG data URI that matches header icon -->
    <link rel="icon" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHZpZXdCb3g9JzAgMCAxMDAgMTAwJz48cmVjdCB3aWR0aD0nMTAwJyBoZWlnaHQ9JzEwMCcgZmlsbD0nJTIzM0QyODE3Jy8+PHBhdGggZD0nTTIwIDUwIEMzNSAxMCw2NSAxMCw4MCA1MCBDNjUgOTAsMzUgOTAsMjAgNTAgWicgZmlsbD0nJTIzRDRBRjM3Jy8+PC9zdmc+" type="image/svg+xml">
    <link rel="shortcut icon" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHZpZXdCb3g9JzAgMCAxMDAgMTAwJz48cmVjdCB3aWR0aD0nMTAwJyBoZWlnaHQ9JzEwMCcgZmlsbD0nJTIzM0QyODE3Jy8+PHBhdGggZD0nTTIwIDUwIEMzNSAxMCw2NSAxMCw4MCA1MCBDNjUgOTAsMzUgOTAsMjAgNTAgWicgZmlsbD0nJTIzRDRBRjM3Jy8+PC9zdmc+">
    <meta name="theme-color" content="#D4AF37">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preload" as="image" href="/images/hero-bg.webp">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        /* Universal Reset - CRITICAL */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            height: 100%;
            width: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            overflow-y: auto;
            scrollbar-width: thin;
            scroll-behavior: smooth;
            scroll-padding-top: 60px;
        }

        /* Layout Premium Adjustments */
        body {
            width: 100%;
            max-width: 100%;
            height: auto;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            position: relative;
            z-index: 1;
        }
        
        @media (max-width: 768px) {
            body {
                padding-bottom: 140px;
            }
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0) !important;
            box-shadow: none;
            border-bottom: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            width: 100%;
            backdrop-filter: none;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            background: linear-gradient(180deg, rgba(20, 30, 48, 0.95) 0%, rgba(20, 30, 48, 0.85) 100%) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            border-bottom: 1px solid rgba(255, 215, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-size: 1.2rem;
            color: #FFD700 !important;
            font-weight: 800;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
            display: flex !important;
            flex-direction: column;
            align-items: center;
            gap: 0;
            line-height: 1.1;
        }
        
        .navbar-brand i {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 2px;
        }
        
        .navbar-brand span {
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        
        
        .navbar .nav-link {
            color: #FFF !important;
            transition: all 0.3s;
            font-weight: 500;
            margin: 0 0.8rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        
        .navbar .nav-link:hover {
            color: #FFD700 !important;
            text-shadow: none;
        }
        
        /* Custom Navbar Toggler - Hamburger Menu */
        .navbar-toggler {
            border: none !important;
            padding: 6px 10px !important;
            border-radius: 4px;
            background: transparent !important;
        }
        
        .navbar-toggler span {
            background-color: #FFF !important;
            height: 4px !important;
            width: 25px !important;
            margin: 5px 0 !important;
            display: block;
            transition: all 0.3s;
            border-radius: 2px;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        /* Desktop Menu - Hidden by default, shown on large screens */
        .navbar-nav {
            display: none !important;
        }
        
        @media (min-width: 992px) {
            .navbar-nav {
                display: flex !important;
                gap: 0.5rem;
                margin: 0 !important;
            }
            
            .navbar-toggler {
                display: none !important;
            }
            
            .sidebar-nav,
            .sidebar-overlay {
                display: none !important;
            }
            
            .navbar-brand {
                font-size: 1.2rem;
                color: #FFD700 !important;
                display: flex !important;
                flex-direction: row;
                align-items: center;
                gap: 8px;
                line-height: 1;
            }
            
            .navbar-brand i {
                font-size: 1.3rem;
                margin-bottom: 0;
            }
            
            .navbar-brand span {
                font-size: 1rem;
                letter-spacing: 1px;
            }
            
            .navbar .nav-link {
                color: #FFF !important;
                font-weight: 500;
                transition: all 0.3s;
                text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
                padding: 8px 12px !important;
                white-space: nowrap;
                font-size: 0.9rem;
            }
            
            .navbar .nav-link:hover {
                color: #FFD700 !important;
            }
        }
        
        .sidebar-nav {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            max-width: 300px;
            height: 100vh;
            background: linear-gradient(135deg, rgba(20, 30, 48, 0.98) 0%, rgba(30, 40, 60, 0.98) 100%);
            backdrop-filter: blur(10px);
            border-left: 3px solid #FFD700;
            transition: right 0.4s ease;
            z-index: 1001;
            overflow-y: auto;
            padding: 80px 0 20px 0;
            visibility: hidden;
        }
        
        .sidebar-nav.show {
            right: 0;
            visibility: visible;
        }
        
        .sidebar-nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            width: 100%;
        }
        
        .sidebar-nav li {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 24px;
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav a:hover {
            background-color: rgba(255, 215, 0, 0.1);
            border-left-color: #FFD700;
            color: #FFD700;
        }
        
        .sidebar-nav a i {
            font-size: 1.1rem;
            color: inherit;
        }
        
        /* Overlay when sidebar open */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0);
            transition: background 0.4s ease;
            z-index: 998;
            display: none;
            visibility: hidden;
            pointer-events: none;
        }
        
        .sidebar-overlay.show {
            background: rgba(0, 0, 0, 0.5);
            display: block;
            visibility: visible;
            pointer-events: auto;
        }
        }
        
        .footer-premium {
            background: linear-gradient(135deg, #3D2817 0%, #5C3D2E 50%, #4A3728 100%);
            border-top: 3px solid #D4AF37;
            padding: 3rem 0 150px;
            position: relative;
            overflow: hidden;
        }
        
        .footer-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            /* subtle gold radial highlights */
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(212, 175, 55, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(212, 175, 55, 0.03) 0%, transparent 50%),
                /* repeating leaf ornament (SVG data URI) */
                url("data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20viewBox=%220%200%20200%20200%22%3E%3Cg%20fill=%22none%22%20stroke=%22%23D4AF37%22%20stroke-opacity=%220.06%22%20stroke-width=%222%22%3E%3Cpath%20d=%22M20%20100%20C60%2020,140%2020,180%20100%20C140%20180,60%20180,20%20100%20Z%22/%3E%3C/g%3E%3C/svg%3E");
            background-repeat: repeat, repeat, repeat;
            background-position: center, center, 0 0;
            background-size: auto, auto, 220px 220px;
            pointer-events: none;
            mix-blend-mode: overlay;
            opacity: 0.12;
        }
        
        .footer-premium > .container-lg {
            position: relative;
            z-index: 1;
        }
        
        .footer-premium h5 {
            color: #D4AF37;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        
        .footer-premium a {
            color: #E8C95F;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .footer-premium a:hover {
            color: #FFD700;
            text-shadow: 0 0 8px rgba(212, 175, 55, 0.5);
        }
        
        .footer-premium p {
            color: #E8D5C4;
            line-height: 1.8;
        }
        
        /* Floating WhatsApp Premium */
        .whatsapp-btn {
            position: fixed;
            bottom: 100px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 8px 32px rgba(37, 211, 102, 0.4), 0 0 24px rgba(37,211,102,0.25);
            transition: all 0.3s;
            z-index: 999;
            animation: bounceIn 0.6s ease-out, wa-glow 2.5s ease-in-out infinite;
        }

        @keyframes wa-glow {
            0% { box-shadow: 0 8px 32px rgba(37,211,102,0.2), 0 0 8px rgba(37,211,102,0.08); transform: translateY(0); }
            50% { box-shadow: 0 12px 48px rgba(37,211,102,0.28), 0 0 20px rgba(37,211,102,0.18); transform: translateY(-4px); }
            100% { box-shadow: 0 8px 32px rgba(37,211,102,0.2), 0 0 8px rgba(37,211,102,0.08); transform: translateY(0); }
        }
        
        .whatsapp-btn:hover {
            transform: scale(1.15);
            box-shadow: 0 12px 48px rgba(37, 211, 102, 0.6);
        }
        
        @keyframes bounceIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        @media (max-width: 768px) {
            .whatsapp-btn {
                bottom: 90px;
                width: 56px;
                height: 56px;
                font-size: 24px;
            }
        }
        
        /* Sticky Footer Booking - Mobile Only */
        .sticky-booking-footer {
            position: fixed;
            bottom: 70px;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, #D4AF37 0%, #E8C95F 100%);
            padding: 12px 20px;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.2);
            display: none;
            z-index: 100;
        }
        
        @media (max-width: 768px) {
            .sticky-booking-footer {
                display: block;
            }
            
            .sticky-booking-footer a {
                display: flex;
                align-items: center;
                justify-content: center;
                background: #2B1810;
                color: #D4AF37;
                text-decoration: none;
                padding: 10px 20px;
                border-radius: 25px;
                font-weight: 700;
                width: 100%;
                transition: all 0.3s;
            }
            
            .sticky-booking-footer a:hover {
                background: #111;
                transform: scale(1.05);
            }
        }
        
        /* Bottom Navigation - Mobile Only */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #2B1810;
            border-top: 2px solid #D4AF37;
            padding: 0;
            display: none;
            z-index: 1000;
            box-shadow: 0 -4px 12px rgba(0,0,0,0.3);
        }
        
        @media (max-width: 768px) {
            .bottom-nav {
                display: flex;
            }
            
            .bottom-nav a {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 8px 0;
                color: #B8A87E;
                text-decoration: none;
                font-size: 0.75rem;
                transition: all 0.3s;
                border-radius: 8px 8px 0 0;
            }
            
            .bottom-nav a i {
                font-size: 1.5rem;
                margin-bottom: 4px;
                transition: all 0.3s;
            }
            
            .bottom-nav a:hover,
            .bottom-nav a.active {
                color: #D4AF37;
                background: rgba(212, 175, 55, 0.1);
            }
            
            .bottom-nav a:hover i,
            .bottom-nav a.active i {
                transform: scale(1.2);
            }
        }
        
        /* Hero Section - Desktop/Mobile */
        .hero-section {
            width: 100% !important;
            height: 100vh !important;
            margin: 0 !important;
            padding: 0 !important;
            position: relative !important;
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            overflow: visible !important;
            max-width: none !important;
            pointer-events: auto !important;
            z-index: 2 !important;
        }
        
        .hero-section > div {
            width: 100% !important;
            pointer-events: auto !important;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                background-attachment: scroll !important;
            }
        }
        
        @media (min-width: 769px) {
            .hero-section {
                background-attachment: fixed !important;
            }
        }
        
        
        /* Sections - Fade in on scroll */
        section {
            opacity: 1;
        }
         
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
        }
         
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
         
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards !important;
        }
    </style>
    <?= $this->renderSection('additional_css') ?>
</head>
<body style="background: #FEFAF2;" data-whatsapp-number="<?= env('WHATSAPP_NUMBER') ?>" data-whatsapp-message="<?= env('WHATSAPP_MESSAGE') ?>">
    <!-- Navbar Premium -->
    <nav class="navbar navbar-expand-lg" style="position: fixed; top: 0; left: 0; right: 0; z-index: 1000; width: 100%; padding: 12px 20px;">
        <div class="container-lg" style="padding: 0; display: flex; justify-content: space-between; align-items: center;">
            <a class="navbar-brand" href="/" id="brandLink">
                <i class="fas fa-spa"></i>
                <span><?= env('BRAND_NAME', 'Heritage Massage') ?></span>
            </a>
            
            <!-- Desktop Menu -->
            <ul class="navbar-nav" style="flex-direction: row; margin: 0;">
                <li class="nav-item"><a class="nav-link" href="#tentang-kami"><i class="fas fa-info-circle me-1"></i>Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="#services"><i class="fas fa-spa me-1"></i>Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonial"><i class="fas fa-star me-1"></i>Testimonial</a></li>
                <li class="nav-item"><a class="nav-link" href="#features"><i class="fas fa-heart me-1"></i>Kenapa Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="/faq"><i class="fas fa-question-circle me-1"></i>FAQ</a></li>
                <li class="nav-item"><a class="nav-link" href="/kontak"><i class="fas fa-envelope me-1"></i>Kontak</a></li>
            </ul>
            
            <!-- Mobile Hamburger -->
            <button class="navbar-toggler" type="button" id="sidebarToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar Navigation (Mobile Only) -->
    <div class="sidebar-nav" id="sidebarNav">
        <ul style="list-style: none; margin: 0; padding: 0; width: 100%;">
            <li><a class="nav-link" href="#tentang-kami"><i class="fas fa-info-circle"></i>Tentang Kami</a></li>
            <li><a class="nav-link" href="#services"><i class="fas fa-spa"></i>Layanan</a></li>
            <li><a class="nav-link" href="#testimonial"><i class="fas fa-star"></i>Testimonial</a></li>
            <li><a class="nav-link" href="#features"><i class="fas fa-heart"></i>Kenapa Kami</a></li>
            <li><a class="nav-link" href="<?= base_url('faq') ?>"><i class="fas fa-question-circle"></i>FAQ</a></li>
            <li><a class="nav-link" href="<?= base_url('kontak') ?>"><i class="fas fa-envelope"></i>Kontak</a></li>
        </ul>
    </div>
    </nav>

    <!-- Main Content -->
    <main class="min-vh-100" style="position: relative; z-index: 20; background: #FEFAF2;">
        <?= $this->renderSection('content') ?>
    </main>
    
    <!-- Sticky Booking Footer - Mobile (HIDDEN) -->
    <div class="sticky-booking-footer" style="display: none;">
        <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" target="_blank">
            <i class="fab fa-whatsapp me-2"></i>Booking Sekarang!
        </a>
    </div>

    <!-- Floating WhatsApp Button -->
    <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="whatsapp-btn" target="_blank" title="Chat WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    
    <!-- Bottom Navigation - Mobile (HIDDEN) -->
    <div class="bottom-nav" style="display: none;">
        <a href="<?= base_url('/') ?>" onclick="setActive(this)">
            <i class="fas fa-home"></i>
            <span>Beranda</span>
        </a>
        <a href="<?= base_url('layanan') ?>" onclick="setActive(this)">
            <i class="fas fa-spa"></i>
            <span>Layanan</span>
        </a>
        <a href="<?= base_url('pricing') ?>" onclick="setActive(this)">
            <i class="fas fa-tag"></i>
            <span>Harga</span>
        </a>
        <a href="<?= base_url('area-layanan') ?>" onclick="setActive(this)">
            <i class="fas fa-map-marker-alt"></i>
            <span>Area</span>
        </a>
        <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" target="_blank">
            <i class="fab fa-whatsapp"></i>
            <span>Chat</span>
        </a>
    </div>

    <!-- Footer Premium -->
    <footer class="footer-premium">
        <div class="container-lg">
            <div class="row g-4">
                <div class="col-md-4 col-sm-6 mb-3 text-center text-md-start">
                    <h5 style="font-size: 1.1rem; margin-bottom: 1rem;"><i class="fas fa-spa me-2"></i><?= env('BRAND_NAME', 'Heritage Massage') ?></h5>
                    <p style="font-size: 0.9rem; line-height: 1.6;"><?= env('BRAND_TAGLINE', 'Relaksasi Nyaman, Pelayanan Berkesan') ?></p>
                </div>
                <div class="col-md-4 col-sm-6 mb-3 text-center text-md-start">
                    <h5 style="font-size: 1.1rem; margin-bottom: 1rem;"><i class="fas fa-map-marker-alt me-2"></i>Wilayah Layanan</h5>
                    <p style="font-size: 0.9rem; line-height: 1.6;">
                        <strong><?= env('BRAND_ADDRESS', 'Yogyakarta, Indonesia') ?></strong><br>
                        <small>Melayani: Malioboro, Sleman, Bantul, Depok, dan sekitarnya</small>
                    </p>
                </div>
                <div class="col-md-4 col-sm-12 mb-3 text-center text-md-start">
                    <h5 style="font-size: 1.1rem; margin-bottom: 1rem;"><i class="fas fa-phone me-2"></i>Hubungi Kami</h5>
                    <p style="font-size: 0.9rem; line-height: 1.8;">
                        <span><i class="fas fa-phone-alt me-2" style="color: #D4AF37;"></i><?= env('BRAND_PHONE', '+62 812 3456 7890') ?></span><br>
                        <a href="https://wa.me/<?= env('WHATSAPP_NUMBER', '6281234567890') ?>" target="_blank" class="text-decoration-none" style="color: #25D366;"><i class="fab fa-whatsapp me-2"></i>WhatsApp</a><br>
                        <span><i class="fas fa-envelope me-2" style="color: #D4AF37;"></i><?= env('ADMIN_EMAIL', 'admin@kindmassage.com') ?></span>
                    </p>
                </div>
            </div>
            <hr class="bg-light opacity-25 my-3">
            <div class="text-center">
                <p style="color: #B8A87E; margin: 0; font-size: 0.9rem;">&copy; <?= date('Y') ?> <?= env('BRAND_NAME', 'Heritage Massage') ?>. All rights reserved.</p>
                <p style="color: #8B6F47; font-size: 0.85rem; margin-top: 0.5rem;"><?= env('BRAND_TAGLINE', 'Pijat Panggilan Profesional Yogyakarta | Relaksasi Premium di Rumah Anda') ?></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
       // Sidebar Toggle - Only for mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarNav = document.getElementById('sidebarNav');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
       if (sidebarToggle && sidebarNav && sidebarOverlay) {
           function closeSidebar() {
               sidebarNav.classList.remove('show');
               sidebarOverlay.classList.remove('show');
               sidebarToggle.classList.remove('active');
           }
            
           sidebarToggle.addEventListener('click', (e) => {
               e.stopPropagation();
               sidebarNav.classList.toggle('show');
               sidebarOverlay.classList.toggle('show');
               sidebarToggle.classList.toggle('active');
           });
            
           sidebarOverlay.addEventListener('click', closeSidebar);
            
           // Handle sidebar links - close and ensure navigation/scroll works on mobile
           document.querySelectorAll('.sidebar-nav a').forEach(link => {
               link.addEventListener('click', function(e) {
                   const href = this.getAttribute('href');
                   // Always close sidebar first
                   closeSidebar();

                   try {
                       if (!href) return;
                       // If href is a hash-only anchor (e.g., #services) on the same page, allow smooth scroll
                       if (href.startsWith('#')) {
                           // Smooth scroll handled elsewhere; allow default behavior
                           return;
                       }

                       // If href contains a hash and points to the same origin, check if it's the current page
                       var url = new URL(href, window.location.origin);
                       if (url.origin === window.location.origin && url.hash) {
                           // If navigating from a different page (e.g., /kontak -> /#services), force navigation
                           if (url.pathname !== window.location.pathname || url.search !== window.location.search) {
                               window.location.href = url.href;
                               return;
                           }
                           // same page + hash: smooth scroll after closing
                           setTimeout(function() {
                               var target = document.querySelector(url.hash);
                               if (target) target.scrollIntoView({ behavior: 'smooth' });
                           }, 220);
                           return;
                       }

                       // For regular links, let browser navigate (default)
                   } catch (err) {
                       // Fallback: do nothing special
                       console.error('Sidebar nav error', err);
                   }
               });
           });
       }
        
       // Navbar Scroll Effect
       const navbar = document.querySelector('.navbar');
       if (navbar) {
           window.addEventListener('scroll', () => {
               if (window.scrollY > 100) {
                   navbar.classList.add('scrolled');
               } else {
                   navbar.classList.remove('scrolled');
               }
           });
       }
        
       function setActive(element) {
           document.querySelectorAll('.bottom-nav a').forEach(el => el.classList.remove('active'));
           element.classList.add('active');
       }
        
       // Set active on page load
       document.addEventListener('DOMContentLoaded', function() {
           const currentUrl = window.location.pathname;
           document.querySelectorAll('.bottom-nav a').forEach(link => {
               if (link.getAttribute('href') === currentUrl || currentUrl === '/' && link.getAttribute('href') === '/') {
                   link.classList.add('active');
               }
           });
       });
       
       // Handle navbar links - smooth scroll to anchor
       document.querySelectorAll('.navbar-nav a[href*="#"]').forEach(link => {
           link.addEventListener('click', function(e) {
               const href = this.getAttribute('href');
               if (href && href.includes('#')) {
                   const hash = href.substring(href.indexOf('#'));
                   const target = document.querySelector(hash);
                   if (target) {
                       setTimeout(function() {
                           target.scrollIntoView({ behavior: 'smooth' });
                       }, 50);
                   }
               }
           });
       });

       // Ensure root-relative links use current origin (preserve host and port)
       document.querySelectorAll('a[href^="/"]').forEach(link => {
           const href = link.getAttribute('href');
           // Skip links that are just '/' or contain protocol
           if (!href || href === '/' || href.startsWith('//') || href.startsWith('/#')) return;
           link.addEventListener('click', function(e) {
               // Use current origin + href to preserve the host and port
               const targetUrl = window.location.origin + href;
               // If already the same origin, allow default navigation; otherwise force using origin
               if (new URL(targetUrl).origin === window.location.origin) {
                   // allow default
                   return;
               }
               e.preventDefault();
               window.location.href = targetUrl;
           });
       });

       // Make clicking the header brand always go to the server at port 8080 on the current host
       const brandLink = document.getElementById('brandLink');
       if (brandLink) {
           brandLink.addEventListener('click', function(e) {
               e.preventDefault();
               const target = window.location.protocol + '//' + window.location.hostname + ':8080/';
               // If already on that origin+port, reload; otherwise navigate
               if (window.location.href.startsWith(target)) {
                   window.location.reload();
               } else {
                   window.location.href = target;
               }
           });
       }
    </script>
    <?= $this->renderSection('additional_js') ?>
</body>
</html>
