<?= $this->extend('Frontend/Layout') ?>
<?= $this->section('content') ?>

<!-- HERO BANNER - Full Screen -->
<section class="hero-section" style="background-image: linear-gradient(135deg, rgba(20, 30, 48, 0.4), rgba(30, 40, 60, 0.4)), url('/images/hero-bg.webp'); background-position: center; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; position: relative; top: 0; left: 0; width: 100%; height: 100vh; margin: 0 !important; padding: 0 !important; display: flex; align-items: center; justify-content: flex-start; overflow: hidden; z-index: 5; box-sizing: border-box;">
    <div style="z-index: 10; width: 100%; padding: 0 20px; max-width: 1200px; margin: 0 auto; position: relative;">
        <div style="max-width: 600px;">
            <!-- Main Title -->
            <h1 style="color: #FFF; font-size: clamp(1.75rem, 5vw, 3.2rem); font-weight: 900; margin-bottom: 0.5rem; line-height: 1.2; text-shadow: 2px 2px 6px rgba(0,0,0,0.6);">
                Layanan Pijat Panggilan Kota Yogyakarta
            </h1>
            
            <!-- Subtitle -->
            <p style="color: #E6EEF4; font-size: clamp(0.95rem, 2vw, 1.1rem); margin-bottom: 2rem; text-shadow: 1px 1px 3px rgba(0,0,0,0.5);">
                Pijat panggilan profesional ke rumah atau hotel Anda — terapis bersertifikat, layanan cepat dan aman.
            </p>

            <!-- Features List (original style with icons) -->
            <div style="margin-bottom: 2.5rem;">
                <div style="display: flex; align-items: center; margin-bottom: 0.8rem; color: #FFF; text-shadow: 1px 1px 2px rgba(0,0,0,0.5); font-size: clamp(0.85rem, 1.5vw, 1rem);">
                    <i class="fas fa-check-circle" style="color: #06B6D4; margin-right: 12px; font-size: 1.2rem; flex-shrink: 0;"></i>
                    <span>Terapis Ramah & Profesional Bersertifikat</span>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 0.8rem; color: #FFF; text-shadow: 1px 1px 2px rgba(0,0,0,0.5); font-size: clamp(0.85rem, 1.5vw, 1rem);">
                    <i class="fas fa-check-circle" style="color: #06B6D4; margin-right: 12px; font-size: 1.2rem; flex-shrink: 0;"></i>
                    <span>Pemesanan Mudah & Cepat</span>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 0.8rem; color: #FFF; text-shadow: 1px 1px 2px rgba(0,0,0,0.5); font-size: clamp(0.85rem, 1.5vw, 1rem);">
                    <i class="fas fa-check-circle" style="color: #06B6D4; margin-right: 12px; font-size: 1.2rem; flex-shrink: 0;"></i>
                    <span>Gratis Biaya Transportasi</span>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 0.8rem; color: #FFF; text-shadow: 1px 1px 2px rgba(0,0,0,0.5); font-size: clamp(0.85rem, 1.5vw, 1rem);">
                    <i class="fas fa-check-circle" style="color: #06B6D4; margin-right: 12px; font-size: 1.2rem; flex-shrink: 0;"></i>
                    <span>Tarif Terjangkau Mulai Rp 150 Ribu</span>
                </div>
                <div style="display: flex; align-items: center; color: #FFF; text-shadow: 1px 1px 2px rgba(0,0,0,0.5); font-size: clamp(0.85rem, 1.5vw, 1rem);">
                    <i class="fas fa-check-circle" style="color: #06B6D4; margin-right: 12px; font-size: 1.2rem; flex-shrink: 0;"></i>
                    <span>Melayani: Seluruh daerah Yogyakarta</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; flex-direction: column; gap: 12px; max-width: 300px;">
                <a href="<?= base_url('pricing') ?>" style="display: block; background: #E67E22; color: white; font-weight: 700; padding: 16px 32px; border-radius: 6px; text-decoration: none; text-align: center; transition: all 0.25s; box-shadow: 0 8px 20px rgba(230, 126, 34, 0.3);">
                    Lihat Harga Paket
                </a>
                <a href="<?= \App\Helpers\WhatsAppHelper::link() ?>" style="display: block; background: linear-gradient(135deg, #25D366 0%, #06B6D4 100%); border: none; color: #ffffff; font-weight: 700; padding: 14px 32px; border-radius: 6px; text-decoration: none; text-align: center; transition: transform 0.2s ease, box-shadow 0.2s ease; box-shadow: 0 8px 24px rgba(6,182,212,0.18);" target="_blank" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 36px rgba(6,182,212,0.22)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 8px 24px rgba(6,182,212,0.18)'">
                    <i class="fab fa-whatsapp me-2"></i>Pesan Sekarang
                </a>
                <a href="<?= base_url('blog') ?>" style="display: block; background: linear-gradient(135deg, #D4AF37 0%, #E8C95F 100%); border: none; color: #111; font-weight: 700; padding: 14px 32px; border-radius: 6px; text-decoration: none; text-align: center; transition: transform 0.2s ease, box-shadow 0.2s ease; box-shadow: 0 8px 20px rgba(212,175,55,0.12);" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 36px rgba(212,175,55,0.18)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 8px 20px rgba(212,175,55,0.12)'">
                    Lihat Testimoni
                </a>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG KAMI SECTION -->
<section id="tentang-kami" class="animate-on-scroll" style="background: white; padding: 5rem 2rem;">
    <div class="container-lg">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <!-- Konten -->
            <h2 style="font-size: 2.2rem; font-weight: 900; color: #0F172A; margin-bottom: 2rem;">
                Tentang Kami
            </h2>
            
            <p style="color: #64748B; font-size: 1rem; line-height: 1.8; margin-bottom: 1.5rem; text-align: left;">
                Heritage Massage adalah penyedia layanan pijat panggilan profesional di Yogyakarta. Kami memiliki tim terapis bersertifikat internasional dengan pengalaman bertahun-tahun di bidangnya, memberikan pengalaman relaksasi yang optimal dengan teknik massage tradisional dan modern.
            </p>
            
            <p style="color: #64748B; font-size: 1rem; line-height: 1.8; margin-bottom: 3rem; text-align: left;">
                Kepuasan pelanggan adalah prioritas kami. Kami melayani panggilan ke rumah, hotel, apartemen Anda di seluruh Yogyakarta dengan tarif terjangkau dan transparan.
            </p>
            
            <!-- Foto dibawah -->
            <img src="/heritage.png" alt="Heritage Massage" style="width: 100%; max-width: 100%; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
        </div>
    </div>
</section>


<!-- SERVICES GRID -->
<section id="services" class="animate-on-scroll" style="background: #F8FAFC; padding: 5rem 0;">
    <div class="container-lg">
        <h2 style="text-align: center; font-size: 2.5rem; font-weight: 800; color: #0F172A; margin-bottom: 1rem;">
            Layanan Kami
        </h2>
        <p style="text-align: center; color: #64748B; font-size: 1.1rem; margin-bottom: 4rem;">
            Berbagai pilihan massage untuk kebutuhan Anda
        </p>
        
        <div class="row g-4">
            <?php foreach ($featured_services as $idx => $service): ?>
            <div class="col-md-6 col-lg-4">
                <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: all 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 32px rgba(6,182,212,0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)'">
                    <a href="<?= base_url('layanan/' . $service['slug']) ?>" style="text-decoration: none; color: inherit; display: block;">
                        <div style="height: 200px; overflow: hidden; background: #E2E8F0;">
                            <?php if (!empty($service['image'])): ?>
                                <img src="<?= base_url('uploads/' . $service['image']) ?>" alt="<?= $service['name'] ?>" fetchpriority="high" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <img src="/pijat.jpg" alt="<?= $service['name'] ?>" fetchpriority="high" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php endif; ?>
                        </div>
                        <div style="padding: 2rem;">
                            <h5 style="color: #0F172A; font-weight: 700; margin-bottom: 0.8rem; font-size: 1.1rem;">
                                <?= $service['name'] ?>
                            </h5>
                            <p style="color: #64748B; font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.5rem;">
                                <?= substr($service['description'], 0, 100) ?>...
                            </p>
                            <a href="https://wa.me/<?= env('WHATSAPP_NUMBER') ?>?text=<?= urlencode('Halo, saya tertarik dengan layanan ' . $service['name'] . '. Bisa tolong jelaskan lebih detail?') ?>" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #25D366, #1FAD57); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s; width: 100%;" onmouseover="this.style.boxShadow='0 8px 24px rgba(37,211,102,0.4)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none'; this.style.transform='translateY(0)'">
                                <i class="fab fa-whatsapp"></i> Hubungi via WA
                            </a>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TESTIMONIAL SECTION -->
<section id="testimonial" class="animate-on-scroll" style="background: white; padding: 4rem 0;">
    <div class="container-lg">
        <h2 style="text-align: center; font-size: 2rem; font-weight: 800; color: #0F172A; margin-bottom: 3rem;">
            Testimonial
        </h2>
        
        <div style="display: flex; align-items: center; justify-content: center; gap: 2rem; flex-wrap: wrap;">
            <!-- Testimoni Card -->
            <div style="flex: 1; min-width: 250px; max-width: 380px;">
                <div style="background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: center; border-top: 4px solid #D4AF37;">
                    <p style="color: #0F172A; font-size: 0.95rem; line-height: 1.7; font-style: italic; margin-bottom: 1.5rem; font-weight: 500;">
                        "Begus, terapisnya ramah dan pijatannya juga sangat enak hingga akhir tidur telap. Terimakasih."
                    </p>
                    
                    <div style="display: flex; justify-content: center; gap: 3px; margin-bottom: 1rem;">
                        <i class="fas fa-star" style="color: #D4AF37; font-size: 1rem;"></i>
                        <i class="fas fa-star" style="color: #D4AF37; font-size: 1rem;"></i>
                        <i class="fas fa-star" style="color: #D4AF37; font-size: 1rem;"></i>
                        <i class="fas fa-star" style="color: #D4AF37; font-size: 1rem;"></i>
                        <i class="fas fa-star" style="color: #D4AF37; font-size: 1rem;"></i>
                    </div>
                    
                    <p style="color: #0F172A; font-weight: 700; font-size: 0.95rem; margin: 0;">
                        Heritage Massage
                    </p>
                </div>
            </div>
            
            <!-- Image/Visual -->
            <div style="flex: 1; min-width: 250px; max-width: 380px; text-align: center;">
                <div style="background: #E2E8F0; border-radius: 16px; height: 280px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <img src="/foto.webp" alt="Testimoni" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2.5rem;">
            <a href="<?= base_url('testimoni') ?>" style="display: inline-block; padding: 0.75rem 2rem; background: #1E5A5A; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; transition: all 0.3s; font-size: 0.95rem;" onmouseover="this.style.background='#14403F'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#1E5A5A'; this.style.transform='translateY(0)'">
                Lihat Testimonial Lebih Lengkap
            </a>
        </div>
    </div>
</section>

<!-- JAM KERJA SECTION -->
<section id="jam-kerja" class="animate-on-scroll" style="background: linear-gradient(135deg, rgba(43, 24, 16, 0.85) 0%, rgba(15, 23, 42, 0.85) 100%), url('/pijat.webp') center/cover no-repeat; padding: 3rem 2rem; position: relative; min-height: 200px; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.4) 100%); z-index: 1;"></div>
    
    <div style="text-align: center; color: white; position: relative; z-index: 2; max-width: 600px;">
        <p style="font-size: 0.85rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 0.75rem; color: #D4AF37;">
            JAM KERJA
        </p>
        
        <h2 style="font-size: 2rem; font-weight: 900; margin-bottom: 1rem; line-height: 1.2;">
            Setiap Hari
        </h2>
        
        <p style="font-size: 1.5rem; font-weight: 700; margin: 0;">
            (08:00 - 23:00 WIB)
        </p>
    </div>
</section>


<!-- FEATURES - Why Choose Us -->
<section id="features" class="animate-on-scroll" style="background: white; padding: 5rem 0;">
    <div class="container-lg">
        <h2 style="text-align: center; font-size: 2.5rem; font-weight: 800; color: #0F172A; margin-bottom: 0.5rem;">
            Kenapa Harus Memilih
        </h2>
        <h3 style="text-align: center; font-size: 2rem; font-weight: 900; color: #D4AF37; margin-bottom: 3rem;">
            Heritage Massage
        </h3>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div style="background: #F8FAFC; padding: 2.5rem; border-radius: 12px; border-top: 4px solid #06B6D4; transition: all 0.3s; cursor: pointer; text-align: center;" onmouseover="this.style.boxShadow='0 12px 36px rgba(6,182,212,0.2)'; this.style.transform='translateY(-8px)'" onmouseout="this.style.boxShadow='none'; this.style.transform='none'">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #06B6D4, #0891B2); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <i class="fas fa-users" style="color: white; font-size: 1.8rem;"></i>
                    </div>
                    <h4 style="color: #0F172A; font-weight: 700; margin-bottom: 1rem; font-size: 1.3rem;">Terapis Berpengalaman</h4>
                    <p style="color: #64748B; line-height: 1.8; font-size: 0.95rem;">Kami menyediakan terapis pria dan wanita yang berpengalaman dan bersertifikat internasional</p>
                </div>
            </div>
            <div class="col-md-4">
                <div style="background: #F8FAFC; padding: 2.5rem; border-radius: 12px; border-top: 4px solid #25D366; transition: all 0.3s; cursor: pointer; text-align: center;" onmouseover="this.style.boxShadow='0 12px 36px rgba(37,211,102,0.2)'; this.style.transform='translateY(-8px)'" onmouseout="this.style.boxShadow='none'; this.style.transform='none'">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #25D366, #1FA350); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <i class="fas fa-spa" style="color: white; font-size: 1.8rem;"></i>
                    </div>
                    <h4 style="color: #0F172A; font-weight: 700; margin-bottom: 1rem; font-size: 1.3rem;">Bersih & Higienis</h4>
                    <p style="color: #64748B; line-height: 1.8; font-size: 0.95rem;">Semua terapis dalam keadaan sehat dan menerapkan protokol kesehatan serta kebersihan tertinggi</p>
                </div>
            </div>
            <div class="col-md-4">
                <div style="background: #F8FAFC; padding: 2.5rem; border-radius: 12px; border-top: 4px solid #E67E22; transition: all 0.3s; cursor: pointer; text-align: center;" onmouseover="this.style.boxShadow='0 12px 36px rgba(230,126,34,0.2)'; this.style.transform='translateY(-8px)'" onmouseout="this.style.boxShadow='none'; this.style.transform='none'">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #E67E22, #D35400); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <i class="fas fa-star" style="color: white; font-size: 1.8rem;"></i>
                    </div>
                    <h4 style="color: #0F172A; font-weight: 700; margin-bottom: 1rem; font-size: 1.3rem;">Kualitas Pelayanan</h4>
                    <p style="color: #64748B; line-height: 1.8; font-size: 0.95rem;">Kami berkomitmen memberikan pelayanan terbaik dengan kepuasan pelanggan sebagai prioritas utama</p>
                </div>
            </div>
        </div>
    </div>
</section>


<?= $this->endSection() ?>
