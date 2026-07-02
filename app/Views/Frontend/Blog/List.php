<?= $this->extend('Frontend/Layout') ?>
<?= $this->section('content') ?>
<section style="padding: 3rem 0; background: linear-gradient(135deg, #F8F3E7 0%, #FEFAF2 100%);">
    <div class="container-lg">
        <h1 style="text-align: center; font-size: 2.5rem; color: #2B1810; margin-bottom: 3rem;">📰 Blog & Tips Kesehatan</h1>
        <div class="row g-4">
            <?php if (!empty($blogs)): ?>
                <?php foreach ($blogs as $blog): ?>
                <div class="col-md-6 col-lg-4">
                    <div style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(212, 175, 55, 0.2); transition: all 0.3s;">
                        <div style="background: #D4AF37; height: 200px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-newspaper fa-5x" style="color: rgba(255,255,255,0.5);"></i>
                        </div>
                        <div style="padding: 1.5rem;">
                            <h5 style="color: #2B1810; font-weight: 700; margin-bottom: 0.5rem;"><?= $blog['title'] ?></h5>
                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">Baca tips dan trik seputar manfaat pijat dan relaksasi</p>
                            <a href="#" style="color: #D4AF37; font-weight: 600; text-decoration: none;">Baca Selengkapnya →</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
