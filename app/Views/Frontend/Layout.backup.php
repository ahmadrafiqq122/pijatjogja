<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $meta_description ?? 'Kind Massage - Premium Layanan Pijat di Yogyakarta' ?>">
    <meta name="keywords" content="<?= $meta_keywords ?? 'pijat, massage, yogyakarta' ?>">
    <meta name="og:title" content="<?= $meta_title ?? 'Kind Massage' ?>">
    <meta name="og:image" content="<?= base_url('images/og-image.jpg') ?>">
    <title><?= $meta_title ?? 'Kind Massage - Premium Massage Service Yogyakarta' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <?= $this->renderSection('additional_css') ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color: #2B1810;">
        <div class="container-lg">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">
                <i class="fas fa-spa me-2" style="color: #D4AF37;"></i>Kind Massage
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('layanan') ?>">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('area-layanan') ?>">Area Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('pricing') ?>">Harga</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('blog') ?>">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('faq') ?>">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('tentang') ?>">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('kontak') ?>">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-vh-100">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/<?= env('WHATSAPP_NUMBER', '6281234567890') ?>" class="whatsapp-btn" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Footer -->
    <footer style="background-color: #2B1810; color: #F8F3E7;">
        <div class="container-lg py-5">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5 style="color: #D4AF37;">Kind Massage</h5>
                    <p>Premium layanan pijat di Yogyakarta dengan profesional bersertifikat.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 style="color: #D4AF37;">Layanan</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= base_url('layanan/traditional-massage') ?>" class="text-decoration-none" style="color: #F8F3E7;">Traditional Massage</a></li>
                        <li><a href="<?= base_url('layanan/pijat-refleksi') ?>" class="text-decoration-none" style="color: #F8F3E7;">Pijat Refleksi</a></li>
                        <li><a href="<?= base_url('layanan/totok-wajah') ?>" class="text-decoration-none" style="color: #F8F3E7;">Totok Wajah</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 style="color: #D4AF37;">Area Layanan</h5>
                    <p><?= env('BRAND_ADDRESS', 'Yogyakarta, Indonesia') ?></p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 style="color: #D4AF37;">Kontak</h5>
                    <p><i class="fas fa-phone"></i> <?= env('BRAND_PHONE', '+62 812 3456 7890') ?></p>
                    <p><i class="fas fa-envelope"></i> <?= env('ADMIN_EMAIL', 'admin@kindmassage.com') ?></p>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p>&copy; <?= date('Y') ?> Kind Massage. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/script.js') ?>"></script>
    <?= $this->renderSection('additional_js') ?>
</body>
</html>
