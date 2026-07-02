<?= $this->extend('Frontend/Layout') ?>
<?= $this->section('content') ?>
<section style="padding: 3rem 0; background: linear-gradient(135deg, #F8F3E7 0%, #FEFAF2 100%);">
    <div class="container-lg">
        <h1 style="text-align: center; font-size: 2.5rem; color: #2B1810; margin-bottom: 3rem;">Hubungi Kami</h1>
        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <h4 style="color: #2B1810; font-weight: 700; margin-bottom: 1rem;">Informasi Kontak</h4>
                <div style="background: white; padding: 1rem; border-radius: 12px; margin-bottom: 0.75rem; display:flex; align-items:center; gap:12px;">
                    <div style="font-size:1.25rem; color:#2B1810;"><i class="fas fa-phone"></i></div>
                    <div style="font-weight:600; color:#2B1810;"><?= env('BRAND_PHONE') ?></div>
                </div>
                <div style="background: white; padding: 1rem; border-radius: 12px; margin-bottom: 0.75rem; display:flex; align-items:center; gap:12px;">
                    <div style="font-size:1.25rem; color:#25D366;"><i class="fab fa-whatsapp"></i></div>
                    <div><a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" style="color: #2B1810; font-weight:600; text-decoration: none;">Chat via WhatsApp</a></div>
                </div>
                <div style="background: white; padding: 1rem; border-radius: 12px; display:flex; align-items:center; gap:12px;">
                    <div style="font-size:1.25rem; color:#2B1810;"><i class="fas fa-map-marker-alt"></i></div>
                    <div style="color:#2B1810; font-weight:600;"><?= env('BRAND_ADDRESS') ?></div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div style="background: white; padding: 1rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.06);">
                    <h4 style="color: #2B1810; font-weight: 700; margin-bottom: 1rem;">Chat WhatsApp</h4>
                    <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="btn btn-lg" style="width: 100%; background: #25D366; color: white; font-weight: 700; padding: 12px 20px; border-radius: 12px; text-decoration: none; text-align: center; display: block;" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>Klik untuk Chat
                    </a>
                    <p style="margin-top:12px; color:#64748B; font-size:0.95rem;">Atau kirim email: <a href="mailto:<?= env('ADMIN_EMAIL') ?>" style="color:#2B1810; text-decoration:none; font-weight:600;"><?= env('ADMIN_EMAIL') ?></a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
