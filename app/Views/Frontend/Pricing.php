<?= $this->extend('Frontend/Layout') ?>
<?= $this->section('content') ?>
<section style="padding: 3rem 0; background: linear-gradient(135deg, #F8F3E7 0%, #FEFAF2 100%);">
    <div class="container-lg">
        <h1 style="text-align: center; font-size: 2.5rem; color: #2B1810; margin-bottom: 3rem;">💰 Daftar Harga Layanan</h1>
        <div class="row g-4">
            <?php if (!empty($pricing)): ?>
                <?php foreach ($pricing as $price): ?>
                <div class="col-md-6 col-lg-4">
                    <div style="background: white; padding: 2rem; border-radius: 16px; text-align: center; box-shadow: 0 8px 24px rgba(212, 175, 55, 0.2); transition: all 0.3s; border-top: 4px solid #D4AF37;">
                        <h5 style="color: #2B1810; font-weight: 700; margin-bottom: 1rem;"><?= $price['service_name'] ?? 'Paket' ?></h5>
                        <p style="color: #D4AF37; font-size: 1.8rem; font-weight: 700; margin-bottom: 1rem;">Rp <?= number_format($price['price'], 0, ',', '.') ?></p>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 1.5rem;"><?= $price['duration'] ?? '60' ?> Menit</p>
                        <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="btn btn-sm" style="background: #D4AF37; color: #111; padding: 10px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; display: inline-block;">Pesan Sekarang</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
