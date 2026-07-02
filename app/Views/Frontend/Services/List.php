<?= $this->extend('Frontend/Layout') ?>
<?= $this->section('content') ?>

<section style="padding: 3rem 0; background: linear-gradient(135deg, #F8F3E7 0%, #FEFAF2 100%);">
    <div class="container-lg">
        <h1 style="text-align: center; font-size: 2.5rem; color: #2B1810; margin-bottom: 1rem;">🌺 Semua Layanan Kami</h1>
        <p style="text-align: center; color: #8B4513; font-size: 1.1rem; margin-bottom: 3rem;">Pilih layanan pijat terbaik sesuai kebutuhan Anda</p>
        
        <div class="row g-4">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                <div class="col-md-6 col-lg-4">
                    <div style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(212, 175, 55, 0.2); transition: all 0.3s;">
                        <img src="<?= $service['image'] ?>" alt="<?= $service['name'] ?>" style="width: 100%; height: 250px; object-fit: cover;">
                        <div style="padding: 1.5rem;">
                            <h4 style="color: #2B1810; font-weight: 700; margin-bottom: 0.5rem;"><?= $service['name'] ?></h4>
                            <p style="color: #666; font-size: 0.95rem; line-height: 1.5; margin-bottom: 1rem;"><?= substr($service['description'], 0, 100) ?>...</p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #D4AF37; font-weight: 700;">Rp <?= number_format($service['price'] ?? 0, 0, ',', '.') ?></span>
                                <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="btn btn-sm" style="background: #D4AF37; color: #111; padding: 8px 16px; border-radius: 20px; text-decoration: none; font-weight: 600;">Pesan</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12" style="text-align: center; padding: 3rem;">
                    <p style="color: #8B4513; font-size: 1.1rem;">Belum ada layanan tersedia</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section style="padding: 3rem 0; text-align: center; background: linear-gradient(135deg, #D4AF37 0%, #E8C95F 100%);">
    <div class="container-lg">
        <h2 style="color: #2B1810; font-size: 2rem; margin-bottom: 1.5rem;">Siap Booking?</h2>
        <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="btn btn-lg" style="background: #2B1810; color: #D4AF37; font-weight: 700; padding: 16px 40px; border-radius: 50px; text-decoration: none;" target="_blank">
            <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp Sekarang
        </a>
    </div>
</section>

<?= $this->endSection() ?>
