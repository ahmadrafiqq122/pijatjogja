<?= $this->extend('Frontend/Layout') ?>
<?= $this->section('content') ?>
<section style="padding: 3rem 0; background: linear-gradient(135deg, #F8F3E7 0%, #FEFAF2 100%);">
    <div class="container-lg">
        <h1 style="text-align: center; font-size: 2.5rem; color: #2B1810; margin-bottom: 3rem;">❓ Pertanyaan Umum</h1>
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <?php if (!empty($faqs)): ?>
                    <?php foreach ($faqs as $idx => $faq): ?>
                    <div style="background: white; padding: 1.5rem; margin-bottom: 1rem; border-radius: 12px; border-top: 4px solid #D4AF37;">
                        <h5 style="color: #2B1810; font-weight: 700; margin-bottom: 0.5rem;"><?= $faq['question'] ?></h5>
                        <p style="color: #666; line-height: 1.8;"><?= $faq['answer'] ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
