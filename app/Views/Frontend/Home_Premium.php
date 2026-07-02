<?= $this->extend('Frontend/Layout') ?>
<?= $this->section('content') ?>

<!-- HERO BANNER dengan Background Image -->
<section class="hero-premium" style="background: linear-gradient(135deg, rgba(43, 24, 16, 0.75), rgba(43, 24, 16, 0.75)), url('/assets/images/pijat.jpg'); background-size: cover; background-position: center; background-attachment: fixed; min-height: 550px; display: flex; align-items: center; position: relative; overflow: hidden;">
    <div class="container-lg">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div style="animation: slideInUp 0.8s ease-out;">
                    <h1 class="hero-title" style="color: #D4AF37; font-size: 3.5rem; font-weight: 800; text-shadow: 3px 3px 12px rgba(0,0,0,0.8); margin-bottom: 1rem; line-height: 1.1;">
                        Kind Massage
                    </h1>
                    <div style="height: 4px; width: 80px; background: linear-gradient(90deg, #D4AF37, #E8C95F); border-radius: 2px; margin-bottom: 2rem;"></div>
                    <h2 class="hero-subtitle" style="color: #F8F3E7; font-size: 1.75rem; margin-bottom: 1.5rem; font-weight: 600; line-height: 1.3; text-shadow: 2px 2px 8px rgba(0,0,0,0.8);">
                        Pijat Profesional & Relaksasi Premium di Yogyakarta
                    </h2>
                    <p class="hero-desc" style="color: #F8F3E7; font-size: 1.1rem; margin-bottom: 2.5rem; line-height: 1.8; text-shadow: 1px 1px 4px rgba(0,0,0,0.8); max-width: 500px;">
                        Nikmati pengalaman wellness kelas dunia dengan terapis bersertifikat internasional. Datang ke rumah, hotel, atau kantor Anda.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="btn btn-lg" style="background: #D4AF37; color: #111; font-weight: 700; padding: 16px 36px; border-radius: 50px; box-shadow: 0 8px 32px rgba(212, 175, 55, 0.4); transition: all 0.3s; font-size: 1.1rem;" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Booking WhatsApp
                        </a>
                        <a href="#featured-services" class="btn btn-lg" style="background: transparent; border: 2px solid #D4AF37; color: #D4AF37; font-weight: 700; padding: 14px 32px; border-radius: 50px; transition: all 0.3s; font-size: 1.1rem;">
                            Lihat Layanan
                        </a>
                    </div>
                </div>
            </div>
    </div>
</section>

<!-- WHY CHOOSE US - dengan Icons & Gradients -->
<section class="py-5" id="why-choose-us" style="background: linear-gradient(180deg, #F8F3E7 0%, #FEFAF2 100%); position: relative;">
    <div class="container-lg">
        <h2 class="section-title" style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #2B1810;">
            ✨ Mengapa Memilih Kind Massage ✨
        </h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="why-card" style="background: white; padding: 2rem; border-radius: 16px; text-align: center; box-shadow: 0 8px 24px rgba(212, 175, 55, 0.15); transition: all 0.3s; border-top: 4px solid #D4AF37;">
                    <i class="fas fa-medal fa-3x mb-3" style="color: #D4AF37;"></i>
                    <h4 style="color: #2B1810; font-weight: 700; margin-bottom: 1rem;">Terapis Bersertifikat</h4>
                    <p style="color: #666; line-height: 1.6;">Profesional dengan sertifikasi internasional dan 10+ tahun pengalaman</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card" style="background: white; padding: 2rem; border-radius: 16px; text-align: center; box-shadow: 0 8px 24px rgba(212, 175, 55, 0.15); transition: all 0.3s; border-top: 4px solid #D4AF37;">
                    <i class="fas fa-leaf fa-3x mb-3" style="color: #D4AF37;"></i>
                    <h4 style="color: #2B1810; font-weight: 700; margin-bottom: 1rem;">Produk Organik Premium</h4>
                    <p style="color: #666; line-height: 1.6;">Minyak aromaterapi alami dan produk perawatan berkualitas tinggi</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card" style="background: white; padding: 2rem; border-radius: 16px; text-align: center; box-shadow: 0 8px 24px rgba(212, 175, 55, 0.15); transition: all 0.3s; border-top: 4px solid #D4AF37;">
                    <i class="fas fa-door-open fa-3x mb-3" style="color: #D4AF37;"></i>
                    <h4 style="color: #2B1810; font-weight: 700; margin-bottom: 1rem;">Home Service Lengkap</h4>
                    <p style="color: #666; line-height: 1.6;">Kami datang dengan peralatan profesional ke rumah, hotel, atau kantor</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card" style="background: white; padding: 2rem; border-radius: 16px; text-align: center; box-shadow: 0 8px 24px rgba(212, 175, 55, 0.15); transition: all 0.3s; border-top: 4px solid #D4AF37;">
                    <i class="fas fa-star fa-3x mb-3" style="color: #D4AF37;"></i>
                    <h4 style="color: #2B1810; font-weight: 700; margin-bottom: 1rem;">Rating 5 Bintang</h4>
                    <p style="color: #666; line-height: 1.6;">Ribuan pelanggan puas dengan layanan dan keprofesionalan kami</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURED SERVICES - dengan Images -->
<section class="py-5" id="featured-services" style="background: #FFF; position: relative;">
    <div class="container-lg">
        <h2 class="section-title" style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #2B1810;">
            🌺 Layanan Unggulan Kami 🌺
        </h2>
        <div class="row g-4">
            <?php foreach ($featured_services as $idx => $service): ?>
            <div class="col-md-6 col-lg-3">
                <div class="service-card-premium" style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(212, 175, 55, 0.2); transition: all 0.3s; cursor: pointer; border: 1px solid #E8D4B8;">
                    <!-- Service Image -->
                    <div style="height: 200px; overflow: hidden; background: #F8F3E7; position: relative;">
                        <img src="<?= $service['image'] ?? 'https://via.placeholder.com/300x200?text=' . urlencode($service['name']) ?>" alt="<?= $service['name'] ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">
                        <div style="position: absolute; top: 10px; right: 10px; background: #D4AF37; color: #111; padding: 6px 12px; border-radius: 20px; font-size: 0.9rem; font-weight: 600;">
                            <?= number_format($service['price'] ?? 0, 0, ',', '.') ?> Rp
                        </div>
                    </div>
                    <!-- Service Info -->
                    <div style="padding: 1.5rem;">
                        <h4 style="color: #2B1810; font-weight: 700; margin-bottom: 0.5rem;"><?= $service['name'] ?></h4>
                        <p style="color: #666; font-size: 0.95rem; line-height: 1.5; margin-bottom: 1rem;">
                            <?= substr($service['description'], 0, 80) ?>...
                        </p>
                        <div style="display: flex; align-items: center; margin-bottom: 1rem; color: #8B4513;">
                            <i class="far fa-clock me-2"></i>
                            <span style="font-size: 0.9rem;"><?= $service['duration'] ?? '60' ?> menit</span>
                        </div>
                        <a href="/layanan/<?= $service['slug'] ?>" class="btn btn-sm" style="background: #D4AF37; color: #111; width: 100%; font-weight: 600; border-radius: 8px; padding: 10px; text-align: center;">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- AREAS SECTION -->
<section class="py-5" id="areas" style="background: linear-gradient(180deg, #F8F3E7 0%, #FEFAF2 100%); position: relative;">
    <div class="container-lg">
        <h2 class="section-title" style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #2B1810;">
            📍 Wilayah Layanan Kami di Yogyakarta
        </h2>
        <div class="row g-3">
            <?php foreach ($areas as $area): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="area-badge" style="background: white; padding: 1.5rem; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: all 0.3s; border: 2px solid #D4AF37; cursor: pointer;">
                    <i class="fas fa-map-marker-alt fa-2x mb-2" style="color: #D4AF37;"></i>
                    <h5 style="color: #2B1810; font-weight: 700;"><?= $area['name'] ?></h5>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- GALLERY SECTION - Premium Grid -->
<section class="py-5" id="gallery" style="background: #FFF;">
    <div class="container-lg">
        <h2 class="section-title" style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #2B1810;">
            🖼️ Galeri Keindahan Kind Massage 🖼️
        </h2>
        <div class="row g-3">
            <?php foreach ($gallery as $idx => $photo): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="gallery-item" style="overflow: hidden; border-radius: 12px; aspect-ratio: 1; cursor: pointer; box-shadow: 0 8px 24px rgba(0,0,0,0.1); transition: all 0.3s;">
                    <img src="<?= $photo['image'] ?>" alt="Gallery" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TESTIMONIALS SECTION -->
<section class="py-5" id="testimonials" style="background: linear-gradient(135deg, #2B1810 0%, #8B4513 100%); position: relative; color: white;">
    <div class="container-lg">
        <h2 class="section-title" style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #D4AF37;">
            ⭐ Testimoni Pelanggan Kami ⭐
        </h2>
        <div class="row g-4">
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); padding: 2rem; border-radius: 16px; border: 1px solid rgba(212,175,55,0.3); transition: all 0.3s;">
                    <div style="margin-bottom: 1rem; color: #D4AF37;">
                        <?php for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++): ?>
                        <i class="fas fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p style="font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.5rem; color: #F8F3E7;">
                        "<?= $testimonial['comment'] ?>"
                    </p>
                    <div>
                        <h5 style="color: #D4AF37; font-weight: 700; margin-bottom: 0.25rem;">
                            <?= $testimonial['customer_name'] ?>
                        </h5>
                        <p style="color: #B8A87E; font-size: 0.9rem;">
                            Pelanggan Setia
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FAQ SECTION -->
<section class="py-5" id="faq" style="background: #F8F3E7;">
    <div class="container-lg">
        <h2 class="section-title" style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem; color: #2B1810;">
            ❓ Pertanyaan Umum ❓
        </h2>
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="accordion" id="faqAccordion">
                    <?php foreach ($faqs as $idx => $faq): ?>
                    <div class="accordion-item" style="background: white; border: 1px solid #E8D4B8; margin-bottom: 1rem; border-radius: 12px; overflow: hidden;">
                        <h2 class="accordion-header" id="faqHead<?= $idx ?>">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?= $idx ?>" style="background: white; color: #2B1810; font-weight: 600; padding: 1.5rem; border: none;">
                                <?= $faq['question'] ?>
                            </button>
                        </h2>
                        <div id="faqCollapse<?= $idx ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="padding: 1.5rem; color: #666; line-height: 1.8;">
                                <?= $faq['answer'] ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA FINAL SECTION -->
<section class="py-5" style="background: linear-gradient(135deg, #D4AF37 0%, #E8C95F 100%); text-align: center; position: relative;">
    <div class="container-lg">
        <h2 style="color: #2B1810; font-size: 2.2rem; font-weight: 700; margin-bottom: 1.5rem;">
            Siap Merasakan Pijat Premium Kami?
        </h2>
        <p style="color: #2B1810; font-size: 1.1rem; margin-bottom: 2rem; opacity: 0.9;">
            Hubungi kami sekarang dan dapatkan pengalaman relaksasi terbaik
        </p>
        <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="btn btn-lg" style="background: #2B1810; color: #D4AF37; font-weight: 700; padding: 16px 40px; border-radius: 50px; font-size: 1.1rem; transition: all 0.3s;" target="_blank">
            <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp Sekarang
        </a>
    </div>
</section>

<?= $this->endSection() ?>
