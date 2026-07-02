<?= $this->extend('Frontend/Layout') ?>
<?= $this->section('content') ?>

<!-- Hero Banner -->
<section class="hero" id="hero">
    <div class="hero-content">
        <div class="container-lg">
            <h1 data-aos="fade-up" data-aos-duration="1000">Relaksasi Premium di Yogyakarta</h1>
            <p data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">Manjakan diri Anda dengan layanan pijat profesional dan berkesan dari Kind Massage</p>
            <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" class="btn btn-gold btn-lg" target="_blank" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
                <i class="fab fa-whatsapp me-2"></i>Booking Sekarang via WhatsApp
            </a>
        </div>
    </div>
</section>

<!-- Tentang Kami -->
<section class="py-5" id="tentang-kami" style="background: white;">
    <div class="container-lg">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <h2 class="section-title" data-aos="fade-up" data-aos-duration="800">Tentang Kami</h2>
            
            <p data-aos="fade-up" data-aos-delay="200" data-aos-duration="800" style="color: #64748B; font-size: 1rem; line-height: 1.8; margin-bottom: 1.5rem; text-align: left;">
                Heritage Massage adalah penyedia layanan pijat panggilan profesional di Yogyakarta. Kami memiliki tim terapis bersertifikat internasional dengan pengalaman bertahun-tahun di bidangnya, memberikan pengalaman relaksasi yang optimal dengan teknik massage tradisional dan modern.
            </p>
            
            <p data-aos="fade-up" data-aos-delay="400" data-aos-duration="800" style="color: #64748B; font-size: 1rem; line-height: 1.8; margin-bottom: 3rem; text-align: left;">
                Kepuasan pelanggan adalah prioritas kami. Kami melayani panggilan ke rumah, hotel, apartemen Anda di seluruh Yogyakarta dengan tarif terjangkau dan transparan.
            </p>
            
            <img data-aos="zoom-in" data-aos-delay="600" data-aos-duration="800" src="/heritage.png" alt="Heritage Massage" style="width: 100%; max-width: 100%; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5" id="why-choose-us">
    <div class="container-lg">
        <h2 class="section-title" data-aos="fade-up" data-aos-duration="800">Mengapa Memilih Kind Massage</h2>
        <div class="row g-4">
            <div class="col-md-6" data-aos="slide-right" data-aos-duration="800" data-aos-delay="0">
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x" style="color: #D4AF37;"></i>
                    </div>
                    <div>
                        <h4>Profesional Bersertifikat</h4>
                        <p>Terapis kami terlatih dan bersertifikat internasional dengan pengalaman bertahun-tahun</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="slide-left" data-aos-duration="800" data-aos-delay="100">
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <i class="fas fa-spa fa-2x" style="color: #D4AF37;"></i>
                    </div>
                    <div>
                        <h4>Produk Premium</h4>
                        <p>Menggunakan produk organik terbaik dan aromaterapi berkualitas tinggi</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="slide-right" data-aos-duration="800" data-aos-delay="200">
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <i class="fas fa-home fa-2x" style="color: #D4AF37;"></i>
                    </div>
                    <div>
                        <h4>Layanan Home Service</h4>
                        <p>Kami datang ke rumah, hotel, atau kantor Anda dengan peralatan lengkap</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="slide-left" data-aos-duration="800" data-aos-delay="300">
                <div class="d-flex mb-4">
                    <div class="me-3">
                        <i class="fas fa-star fa-2x" style="color: #D4AF37;"></i>
                    </div>
                    <div>
                        <h4>Kepuasan Pelanggan 100%</h4>
                        <p>Ribuan pelanggan puas dengan pelayanan dan hasil pijat kami</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Services -->
<section class="py-5" style="background-color: #F8F3E7;" id="featured-services">
    <div class="container-lg">
        <h2 class="section-title" data-aos="fade-up" data-aos-duration="800">Layanan Unggulan Kami</h2>
        <div class="row g-4">
            <?php foreach ($featured_services as $index => $service): ?>
            <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="<?= $index * 100 ?>">
                <div class="service-card">
                    <?php if ($service['icon']): ?>
                    <div class="service-card-icon">
                        <i class="<?= htmlspecialchars($service['icon']) ?>"></i>
                    </div>
                    <?php endif; ?>
                    <h5 class="service-card-title"><?= htmlspecialchars($service['name']) ?></h5>
                    <div class="service-card-text">
                        <p><?= substr(htmlspecialchars($service['description'] ?? ''), 0, 100) ?>...</p>
                    </div>
                    <div class="service-card-footer">
                        <a href="/layanan/<?= $service['slug'] ?>" class="text-decoration-none" style="color: #D4AF37;">
                            Pelajari Lebih <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Booking Process -->
<section class="py-5" id="booking-process">
    <div class="container-lg">
        <h2 class="section-title">Proses Pemesanan Mudah</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="mb-3">
                    <div class="display-4" style="color: #D4AF37;">1</div>
                    <h5>Pilih Layanan</h5>
                    <p>Pilih jenis pijat yang Anda inginkan</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <div class="display-4" style="color: #D4AF37;">2</div>
                    <h5>Hubungi Kami</h5>
                    <p>Chat via WhatsApp atau hubungi kami</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <div class="display-4" style="color: #D4AF37;">3</div>
                    <h5>Konfirmasi Jadwal</h5>
                    <p>Tentukan waktu yang sesuai</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <div class="display-4" style="color: #D4AF37;">4</div>
                    <h5>Nikmati Relaksasi</h5>
                    <p>Rileks dan rasakan manfaatnya</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Pricing -->
<section class="py-5" style="background-color: #2B1810; color: #F8F3E7;" id="quick-pricing">
    <div class="container-lg">
        <h2 class="section-title" style="color: #D4AF37;">Harga Spesial</h2>
        <div class="row g-4">
            <?php foreach (array_slice($featured_services, 0, 4) as $service): ?>
            <div class="col-md-6 col-lg-3">
                <div class="p-4" style="background: rgba(248,243,231,0.1); border-radius: 10px; border-left: 4px solid #D4AF37;">
                    <h5 class="mb-3"><?= htmlspecialchars($service['name']) ?></h5>
                    <p><i class="far fa-clock me-2"></i><?= $service['duration'] ?> menit</p>
                    <h3 class="text-gold">Rp <?= number_format($service['price'], 0, ',', '.') ?></h3>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/pricing" class="btn btn-gold">Lihat Semua Paket</a>
        </div>
    </div>
</section>

<!-- Service Areas -->
<section class="py-5" id="service-areas">
    <div class="container-lg">
        <h2 class="section-title">Area Pelayanan Kami</h2>
        <div class="row g-3">
            <?php foreach (array_slice($areas, 0, 9) as $area): ?>
            <div class="col-md-4">
                <div class="p-3" style="background: white; border-radius: 8px; border-left: 4px solid #D4AF37; text-align: center;">
                    <h6 class="mb-0">
                        <a href="/area-layanan/<?= $area['slug'] ?>" class="text-decoration-none" style="color: #2B1810;">
                            <?= htmlspecialchars($area['name']) ?>
                        </a>
                    </h6>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5" style="background-color: #F8F3E7;" id="testimonials">
    <div class="container-lg">
        <h2 class="section-title">Testimoni Pelanggan</h2>
        <div class="row g-4">
            <?php foreach (array_slice($testimonials, 0, 3) as $testimonial): ?>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                        <i class="fas fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="testimonial-text">"<?= htmlspecialchars($testimonial['review']) ?>"</p>
                    <p class="testimonial-author">- <?= htmlspecialchars($testimonial['name']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-5" id="faq">
    <div class="container-lg">
        <h2 class="section-title">Pertanyaan Umum</h2>
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="accordion" id="faqAccordion">
                    <?php foreach (array_slice($faqs, 0, 6) as $index => $faq): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $index ?>">
                                <?= htmlspecialchars($faq['question']) ?>
                            </button>
                        </h2>
                        <div id="faq<?= $index ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <?= htmlspecialchars($faq['answer']) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Booking CTA Footer -->
<section class="cta-section my-5">
    <div class="container-lg">
        <h2>Siap Merasakan Relaksasi?</h2>
        <p class="mb-4">Hubungi kami sekarang untuk mendapatkan penawaran spesial!</p>
        <a href="https://wa.me/<?= env('WHATSAPP_NUMBER', '6281234567890') ?>" class="btn btn-gold btn-lg" target="_blank">
            <i class="fab fa-whatsapp me-2"></i>Chat via WhatsApp
        </a>
    </div>
</section>

<?= $this->endSection() ?>
