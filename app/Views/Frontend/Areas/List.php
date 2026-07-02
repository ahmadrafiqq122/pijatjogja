<?= $this->extend('Frontend/Layout') ?>
<?= $this->section('content') ?>
<section style="padding: 3rem 0; background: linear-gradient(135deg, #F8F3E7 0%, #FEFAF2 100%);">
    <div class="container-lg">
        <h1 style="text-align: center; font-size: 2.5rem; color: #2B1810; margin-bottom: 3rem;">📍 Area Layanan Kami</h1>
        <div class="row g-3">
            <?php if (!empty($areas)): ?>
                <?php foreach ($areas as $area): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div style="background: white; padding: 1.5rem; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 4px solid #D4AF37; transition: all 0.3s; cursor: pointer;">
                        <i class="fas fa-map-marker-alt fa-2x mb-2" style="color: #D4AF37;"></i>
                        <h5 style="color: #2B1810; font-weight: 700;"><?= $area['name'] ?></h5>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<section style="padding: 3rem 0; text-align: center; background: linear-gradient(135deg, #D4AF37 0%, #E8C95F 100%);">
    <div class="container-lg">
        <h2 style="color: #2B1810; font-size: 2rem; margin-bottom: 1.5rem;">Pesan Sekarang</h2>
        <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="btn btn-lg" style="background: #2B1810; color: #D4AF37; font-weight: 700; padding: 16px 40px; border-radius: 50px; text-decoration: none;" target="_blank">
            <i class="fab fa-whatsapp me-2"></i>WhatsApp
        </a>
    </div>
</section>
<?= $this->endSection() ?>
