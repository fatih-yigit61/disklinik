<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$hizmetler   = getHizmetler($db, 6);
$blog_yazilar = getBlogYazilari($db, 3);
$ekip        = getEkip($db);

$page_title = "Ana Sayfa";
include 'includes/header.php';
?>

<!-- ============================================================
     HERO SECTION
============================================================ -->
<section class="hero" id="hero">
    <canvas id="tooth-canvas"></canvas>
    <div class="hero-particles" id="heroParticles"></div>

    <!-- Animated background orbs -->
    <div class="hero-orb hero-orb--1"></div>
    <div class="hero-orb hero-orb--2"></div>
    <div class="hero-orb hero-orb--3"></div>

    <div class="container hero-container">
        <!-- Sol: Metin içeriği -->
        <div class="hero-content" data-aos="fade-right" data-aos-delay="100">
            <div class="hero-tag">
                <i class="fas fa-star"></i>
                <span>Premium Diş Kliniği — İstanbul</span>
            </div>
            <h1 class="hero-title">
                Gülüşünüzün<br>
                <span class="gradient-text" id="typewriter">Mimarları</span>
            </h1>
            <p class="hero-subtitle">
                Modern teknoloji, uzman kadro ve kişiye özel tedavi yaklaşımıyla hayalinizdeki gülüşe kavuşun.
            </p>
            <div class="hero-buttons">
                <a href="pages/iletisim.php#randevu" class="btn btn-primary btn-lg">
                    <i class="fas fa-calendar-check"></i> Ücretsiz Randevu
                </a>
                <a href="#hizmetler" class="btn btn-outline btn-lg">
                    <i class="fas fa-tooth"></i> Hizmetlerimiz
                </a>
            </div>

            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number" data-count="15000">0</div>
                    <div class="stat-label">Mutlu Hasta</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number" data-count="25">0</div>
                    <div class="stat-label">Yıl Deneyim</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number" data-count="12">0</div>
                    <div class="stat-label">Uzman Hekim</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number" data-count="98">0</div>
                    <div class="stat-label">% Memnuniyet</div>
                </div>
            </div>
        </div>

        <!-- Sağ: Görsel panel -->
        <div class="hero-visual" data-aos="fade-left" data-aos-delay="300">

            <!-- Ana diş SVG kartı -->
            <div class="hero-visual-main">
                <div class="hero-tooth-bg"></div>
                <img src="assets/images/hero-smile.png" alt="Mükemmel Gülüş" class="hero-smile-img">

                <!-- Floating sertifika badge -->
                <div class="hero-float-badge hfb--top">
                    <div class="hfb-icon"><i class="fas fa-award"></i></div>
                    <div class="hfb-text">
                        <strong>ISO 9001</strong>
                        <span>Sertifikalı Klinik</span>
                    </div>
                </div>

                <!-- Floating başarı badge -->
                <div class="hero-float-badge hfb--bottom">
                    <div class="hfb-icon hfb-icon--green"><i class="fas fa-check-circle"></i></div>
                    <div class="hfb-text">
                        <strong>%98 Memnuniyet</strong>
                        <span>15.000+ Hasta</span>
                    </div>
                </div>
            </div>

            <!-- Alt küçük kartlar -->
            <div class="hero-mini-cards">
                <div class="hero-mini-card">
                    <i class="fas fa-tooth"></i>
                    <div>
                        <strong>İmplant</strong>
                        <span>Tek Seansta</span>
                    </div>
                </div>
                <div class="hero-mini-card">
                    <i class="fas fa-star"></i>
                    <div>
                        <strong>Hollywood Smile</strong>
                        <span>Dijital Tasarım</span>
                    </div>
                </div>
                <div class="hero-mini-card">
                    <i class="fas fa-shield-alt"></i>
                    <div>
                        <strong>Ağrısız Tedavi</strong>
                        <span>Modern Sedasyon</span>
                    </div>
                </div>
            </div>

            <!-- Hekim profil önizleme -->
            <div class="hero-doctors">
                <div class="hero-doctor-avatars">
                    <?php foreach(array_slice($ekip, 0, 3) as $dr): ?>
                    <div class="hero-doctor-avatar" title="<?= htmlspecialchars($dr['ad_soyad']) ?>">
                        <img src="<?= htmlspecialchars($dr['resim']) ?>" alt="<?= htmlspecialchars($dr['ad_soyad']) ?>">
                    </div>
                    <?php endforeach; ?>
                    <div class="hero-doctor-avatar hero-doctor-more">+9</div>
                </div>
                <div class="hero-doctor-text">
                    <strong>12 Uzman Hekim</strong>
                    <span>Alanında uzman kadromuz</span>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-indicator">
        <div class="mouse"><div class="wheel"></div></div>
        <span>Kaydır</span>
    </div>
</section>

<style>
/* ---- Hero 2-col layout ---- */
.hero-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    padding-top: 80px;
    padding-bottom: 60px;
    min-height: 100vh;
}
.hero-content { max-width: 580px; }

/* Orbs */
.hero-orb {
    position: absolute; border-radius: 50%;
    filter: blur(80px); pointer-events: none;
    animation: orbFloat 8s ease-in-out infinite alternate;
}
.hero-orb--1 { width:400px; height:400px; background:rgba(0,217,255,0.08); top:10%; left:5%; }
.hero-orb--2 { width:300px; height:300px; background:rgba(108,92,231,0.09); bottom:10%; right:10%; animation-delay:-3s; }
.hero-orb--3 { width:200px; height:200px; background:rgba(0,217,255,0.06); top:50%; left:45%; animation-delay:-5s; }
@keyframes orbFloat { from{transform:translate(0,0) scale(1);} to{transform:translate(30px,20px) scale(1.1);} }

/* ---- Hero Visual ---- */
.hero-visual { display:flex; flex-direction:column; gap:16px; position:relative; }

.hero-visual-main {
    position: relative; border-radius: 28px; overflow: hidden;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    height: 320px;
}
.hero-tooth-bg {
    position: absolute; inset: 0;
    background: radial-gradient(ellipse at 60% 40%, rgba(0,217,255,0.12) 0%, rgba(108,92,231,0.08) 60%, transparent 100%);
}
.hero-smile-img {
    width: 100%; height: 100%; object-fit: cover;
    border-radius: 28px;
    transition: transform 0.6s ease;
}
.hero-visual-main:hover .hero-smile-img { transform: scale(1.03); }

/* Float badges */
.hero-float-badge {
    position: absolute; display: flex; align-items: center; gap: 12px;
    background: rgba(10,10,26,0.85); backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,0.12);
    padding: 12px 18px; border-radius: 16px;
    color: white; white-space: nowrap;
    animation: badgeFloat 4s ease-in-out infinite alternate;
}
.hfb--top    { top: 16px; left: 16px; }
.hfb--bottom { bottom: 16px; left: 16px; animation-delay: -2s; }
.hfb-icon {
    width: 38px; height: 38px; border-radius: 10px;
    background: linear-gradient(135deg, rgba(0,217,255,0.25), rgba(108,92,231,0.25));
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; color: #00D9FF; flex-shrink: 0;
}
.hfb-icon--green { background: linear-gradient(135deg, rgba(0,200,81,0.25), rgba(0,217,255,0.15)); color: #00C851; }
.hfb-text strong { display: block; font-size: 0.88rem; margin-bottom: 2px; }
.hfb-text span   { font-size: 0.76rem; color: rgba(255,255,255,0.6); }
@keyframes badgeFloat { from{transform:translateY(0);} to{transform:translateY(-8px);} }

/* Mini cards */
.hero-mini-cards {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;
}
.hero-mini-card {
    display: flex; align-items: center; gap: 10px;
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px; padding: 12px 14px;
    transition: all 0.3s ease;
}
.hero-mini-card:hover {
    background: rgba(0,217,255,0.08);
    border-color: rgba(0,217,255,0.25);
    transform: translateY(-3px);
}
.hero-mini-card i {
    font-size: 1.4rem; color: #00D9FF;
    width: 32px; flex-shrink: 0; text-align: center;
}
.hero-mini-card strong { display: block; font-size: 0.78rem; color: white; margin-bottom: 2px; }
.hero-mini-card span  { font-size: 0.7rem; color: rgba(255,255,255,0.5); }

/* Doctor avatars */
.hero-doctors {
    display: flex; align-items: center; gap: 16px;
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);
    border-radius: 16px; padding: 14px 18px;
}
.hero-doctor-avatars { display: flex; }
.hero-doctor-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    border: 2px solid rgba(255,255,255,0.2);
    overflow: hidden; margin-left: -10px; background: #1a1a3e;
    flex-shrink: 0;
}
.hero-doctor-avatar:first-child { margin-left: 0; }
.hero-doctor-avatar img { width: 100%; height: 100%; object-fit: cover; }
.hero-doctor-more {
    display: flex; align-items: center; justify-content: center;
    font-size: 0.72rem; font-weight: 700; color: white;
    background: linear-gradient(135deg, #00D9FF, #6C5CE7);
}
.hero-visual-main {
    box-shadow: 0 0 40px rgba(0, 217, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.2);
}
.hero-float-badge {
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.25);
}
.hero-doctor-text strong { display: block; color: white; font-size: 0.9rem; margin-bottom: 2px; }
.hero-doctor-text span   { color: rgba(255,255,255,0.55); font-size: 0.78rem; }

/* Responsive */
@media (max-width: 992px) {
    .hero-container { grid-template-columns: 1fr; padding-top: 120px; }
    .hero-visual { display: none; }
}
@media (max-width: 640px) {
    .hero-title { font-size: 2.4rem; }
}
</style>

<!-- ============================================================
     MARQUEE - Trust Bar
============================================================ -->
<div class="trust-bar">
    <div class="trust-bar-inner">
        <?php $items = ['İmplant Tedavisi', 'Diş Beyazlatma', 'Ortodonti', 'Hollywood Smile', 'Gülüş Tasarımı', 'Kanal Tedavisi', 'Protez', 'Zirkonyum Kaplama']; ?>
        <?php for ($i = 0; $i < 2; $i++): ?>
        <div class="trust-bar-track">
            <?php foreach($items as $item): ?>
            <span><i class="fas fa-tooth"></i><?= $item ?></span>
            <?php endforeach; ?>
        </div>
        <?php endfor; ?>
    </div>
</div>

<!-- ============================================================
     HIZMETLER
============================================================ -->
<section class="services section" id="hizmetler">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-sparkles"></i> Hizmetlerimiz</span>
            <h2 class="section-title">Premium <span class="gradient-text">Tedavi Seçenekleri</span></h2>
            <p class="section-description">Modern teknoloji ve uzman kadromuzla size en iyi diş sağlığı hizmetlerini sunuyoruz</p>
        </div>

        <div class="services-grid">
            <?php foreach($hizmetler as $index => $h): ?>
            <div class="service-card" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 100 ?>">
                <div class="service-card-header">
                    <div class="service-icon">
                        <i class="fas fa-<?= htmlspecialchars($h['icon']) ?>"></i>
                    </div>
                    <div class="service-number">0<?= $index + 1 ?></div>
                </div>
                <h3 class="service-title"><?= htmlspecialchars($h['baslik']) ?></h3>
                <p class="service-desc"><?= htmlspecialchars($h['aciklama']) ?></p>
                <a href="pages/hizmetler.php" class="service-link">
                    Detaylı Bilgi <i class="fas fa-arrow-right"></i>
                </a>
                <div class="service-glow"></div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="services-cta" data-aos="fade-up">
            <a href="pages/hizmetler.php" class="btn btn-primary">
                Tüm Hizmetleri Gör <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     NEDEN BİZ — Feature Strip
============================================================ -->
<section class="why-us section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-check-circle"></i> Neden Biz?</span>
            <h2 class="section-title">Farkımızı <span class="gradient-text">Hissedin</span></h2>
        </div>

        <div class="features-grid">
            <div class="feature-card" data-aos="zoom-in" data-aos-delay="0">
                <div class="feature-icon-wrap">
                    <i class="fas fa-user-md"></i>
                </div>
                <h3>Uzman Kadro</h3>
                <p>Alanında uzman, uluslararası sertifikalı 12 deneyimli hekimimiz</p>
            </div>
            <div class="feature-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="feature-icon-wrap">
                    <i class="fas fa-microscope"></i>
                </div>
                <h3>Modern Teknoloji</h3>
                <p>Dijital röntgen, CAD/CAM sistemi ve 3D implant planlama</p>
            </div>
            <div class="feature-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="feature-icon-wrap">
                    <i class="fas fa-shield-virus"></i>
                </div>
                <h3>Sterilizasyon</h3>
                <p>ISO sertifikalı, uluslararası standartlarda hijyen ve sterilizasyon</p>
            </div>
            <div class="feature-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="feature-icon-wrap">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <h3>Ağrısız Tedavi</h3>
                <p>Modern sedasyon ve anestezi yöntemleri ile konforlu tedavi</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ÖNCE / SONRA
============================================================ -->
<section class="before-after section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-images"></i> Başarı Hikayeleri</span>
            <h2 class="section-title">Gerçek <span class="gradient-text">Dönüşümler</span></h2>
            <p class="section-description">Hastalarımızın hayatını değiştiren gülüş dönüşümleri</p>
        </div>

        <div class="comparison-wrapper" data-aos="fade-up">
            <div class="comparison-container" id="comparisonContainer">
                <div class="comparison-before">
                    <img src="assets/images/before-after-split.png" alt="Tedavi Öncesi" style="object-position: 0% 50%; object-fit: cover; width: 100%; height: 100%;">
                    <span class="comparison-label">Önce</span>
                </div>
                <div class="comparison-after">
                    <img src="assets/images/before-after-split.png" alt="Tedavi Sonrası" style="object-position: 100% 50%; object-fit: cover; width: 100%; height: 100%;">
                    <span class="comparison-label">Sonra</span>
                </div>
                <div class="comparison-handle" id="comparisonHandle">
                    <div class="handle-line"></div>
                    <div class="handle-circle">
                        <i class="fas fa-arrows-left-right"></i>
                    </div>
                    <div class="handle-line"></div>
                </div>
                <input type="range" min="0" max="100" value="50" class="comparison-range" id="comparisonSlider">
            </div>
        </div>

        <div class="comparison-tabs" data-aos="fade-up">
            <button class="tab-btn active" data-case="implant">İmplant</button>
            <button class="tab-btn" data-case="ortho">Ortodonti</button>
            <button class="tab-btn" data-case="veneer">Veneer</button>
            <button class="tab-btn" data-case="beyazlatma">Beyazlatma</button>
        </div>
    </div>
</section>

<!-- ============================================================
     EKİP
============================================================ -->
<section class="team-preview section" style="background: var(--light);">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-users"></i> Ekibimiz</span>
            <h2 class="section-title">Uzman <span class="gradient-text">Hekimlerimiz</span></h2>
            <p class="section-description">Alanında uzman, deneyimli ve güler yüzlü hekimlerimizle tanışın</p>
        </div>

        <div class="team-grid">
            <?php foreach(array_slice($ekip, 0, 4) as $index => $dr): ?>
            <div class="team-card" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="team-card-photo">
                    <?php if ($dr['resim']): ?>
                    <img src="<?= htmlspecialchars($dr['resim']) ?>" alt="<?= htmlspecialchars($dr['ad_soyad']) ?>">
                    <?php else: ?>
                    <div class="team-card-placeholder">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <?php endif; ?>
                    <div class="team-card-overlay">
                        <div class="team-social">
                            <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-card-info">
                    <h3><?= htmlspecialchars($dr['ad_soyad']) ?></h3>
                    <span><?= htmlspecialchars($dr['unvan']) ?></span>
                    <p><?= htmlspecialchars($dr['uzmanlik']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="services-cta" data-aos="fade-up">
            <a href="pages/ekibimiz.php" class="btn btn-primary">
                Tüm Ekibi Gör <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     RANDEVU FORMU
============================================================ -->
<section class="appointment section" id="randevu">
    <div class="appointment-bg" style="background-image: url('assets/images/clinic-hallway.png'); background-size: cover; background-position: center; opacity: 0.15; filter: grayscale(1);"></div>
    <div class="container">
        <div class="appointment-wrapper">
            <div class="appointment-info" data-aos="fade-right">
                <span class="section-tag light"><i class="fas fa-calendar-alt"></i> Online Randevu</span>
                <h2>Hemen <span class="gradient-text">Randevu Alın</span></h2>
                <p>Uzman hekimlerimizle ücretsiz konsültasyon için formu doldurun, sizi arayalım.</p>

                <div class="appointment-features">
                    <div class="appt-feature">
                        <div class="appt-feature-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <strong>Hızlı Cevap</strong>
                            <span>30 dakika içinde geri dönüş</span>
                        </div>
                    </div>
                    <div class="appt-feature">
                        <div class="appt-feature-icon"><i class="fas fa-tag"></i></div>
                        <div>
                            <strong>Ücretsiz Konsültasyon</strong>
                            <span>İlk muayene ve planlama ücretsiz</span>
                        </div>
                    </div>
                    <div class="appt-feature">
                        <div class="appt-feature-icon"><i class="fas fa-lock"></i></div>
                        <div>
                            <strong>Gizlilik</strong>
                            <span>Bilgileriniz güvende</span>
                        </div>
                    </div>
                </div>

                <div class="appointment-contact">
                    <a href="tel:+905551234567" class="appt-contact-btn">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <span>Bizi Arayın</span>
                            <strong><?= SITE_PHONE ?></strong>
                        </div>
                    </a>
                    <a href="https://wa.me/905551234567" class="appt-contact-btn whatsapp" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                        <div>
                            <span>WhatsApp</span>
                            <strong>Hemen Mesaj</strong>
                        </div>
                    </a>
                </div>
            </div>

            <div class="appointment-form-card" data-aos="fade-left">
                <div class="form-header">
                    <h3>Randevu Formu</h3>
                    <p>Tüm alanları eksiksiz doldurun</p>
                </div>
                <form id="appointmentForm" class="appointment-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

                    <div class="form-group">
                        <label>Ad Soyad *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user"></i>
                            <input type="text" name="ad_soyad" placeholder="Adınız ve soyadınız" required minlength="3">
                        </div>
                        <span class="form-error"></span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Telefon *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-phone-alt"></i>
                                <input type="tel" name="telefon" placeholder="05XX XXX XX XX" required>
                            </div>
                            <span class="form-error"></span>
                        </div>
                        <div class="form-group">
                            <label>E-posta</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" placeholder="ornek@mail.com">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tarih *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-calendar"></i>
                                <input type="date" name="tarih" required min="<?= date('Y-m-d') ?>">
                            </div>
                            <span class="form-error"></span>
                        </div>
                        <div class="form-group">
                            <label>Saat *</label>
                            <div class="input-wrapper">
                                <i class="fas fa-clock"></i>
                                <input type="time" name="saat" required min="09:00" max="19:00">
                            </div>
                            <span class="form-error"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tedavi *</label>
                        <div class="input-wrapper">
                            <i class="fas fa-tooth"></i>
                            <select name="hizmet" required>
                                <option value="">Tedavi seçiniz</option>
                                <?php foreach($hizmetler as $h): ?>
                                <option value="<?= htmlspecialchars($h['baslik']) ?>"><?= htmlspecialchars($h['baslik']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <span class="form-error"></span>
                    </div>

                    <div class="form-group">
                        <label>Notlar</label>
                        <div class="input-wrapper">
                            <i class="fas fa-comment"></i>
                            <textarea name="notlar" placeholder="Belirtmek istediğiniz herhangi bir şey..." rows="3"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" id="appointmentSubmit">
                        <span class="btn-text"><i class="fas fa-calendar-check"></i> Randevu Oluştur</span>
                        <span class="btn-loader"><i class="fas fa-spinner fa-spin"></i></span>
                    </button>

                    <div class="form-success" id="formSuccess">
                        <i class="fas fa-check-circle"></i>
                        <h4>Randevunuz Alındı!</h4>
                        <p>En kısa sürede sizi arayacağız.</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     BLOG
============================================================ -->
<?php if (!empty($blog_yazilar)): ?>
<section class="blog-preview section" style="background: var(--light);">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-newspaper"></i> Blog</span>
            <h2 class="section-title">Faydalı <span class="gradient-text">Bilgiler</span></h2>
            <p class="section-description">Diş sağlığı hakkında uzman görüşleri ve güncel bilgiler</p>
        </div>

        <div class="blog-grid">
            <?php foreach($blog_yazilar as $index => $post): ?>
            <article class="blog-card" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="blog-card-image">
                    <?php if($post['resim']): ?>
                    <img src="<?= htmlspecialchars($post['resim']) ?>" alt="<?= htmlspecialchars($post['baslik']) ?>">
                    <?php else: ?>
                    <div class="blog-card-placeholder">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <?php endif; ?>
                    <span class="blog-category"><?= htmlspecialchars($post['kategori'] ?? 'Genel') ?></span>
                </div>
                <div class="blog-card-body">
                    <div class="blog-meta">
                        <span><i class="fas fa-calendar"></i> <?= formatDate($post['yayinlanma_tarihi']) ?></span>
                        <span><i class="fas fa-eye"></i> <?= $post['goruntulenme'] ?> görüntülenme</span>
                    </div>
                    <h3 class="blog-title">
                        <a href="pages/blog.php?slug=<?= htmlspecialchars($post['slug']) ?>">
                            <?= htmlspecialchars($post['baslik']) ?>
                        </a>
                    </h3>
                    <p class="blog-excerpt"><?= htmlspecialchars(mb_substr($post['ozet'] ?? '', 0, 120)) ?>...</p>
                    <a href="pages/blog.php?slug=<?= htmlspecialchars($post['slug']) ?>" class="blog-read-more">
                        Devamını Oku <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="services-cta" data-aos="fade-up">
            <a href="pages/blog.php" class="btn btn-primary">
                Tüm Yazıları Gör <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     TESTIMONIALS
============================================================ -->
<section class="testimonials section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-star"></i> Yorumlar</span>
            <h2 class="section-title">Hasta <span class="gradient-text">Görüşleri</span></h2>
        </div>

        <div class="swiper testimonials-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php
                $testimonials = [
                    ['name' => 'Ayşe T.', 'text' => 'İmplant tedavisinden çok memnun kaldım. Dr. Mehmet Bey gerçekten uzmanında en iyisi. Hiç ağrı hissetmedim, sonuç muhteşem!', 'rating' => 5, 'treatment' => 'İmplant Tedavisi'],
                    ['name' => 'Kerem S.', 'text' => 'Ortodonti tedavisini burada yaptırdım. Şeffaf plak tedavisi sayesinde kimse fark etmedi ve sonuçlar inanılmaz güzel.', 'rating' => 5, 'treatment' => 'Ortodonti'],
                    ['name' => 'Fatma K.', 'text' => 'Hollywood smile yaptırdım ve hayatım değişti. Artık çok daha özgüvenle gülümseyebiliyorum. Teşekkürler!', 'rating' => 5, 'treatment' => 'Estetik Diş Hekimliği'],
                    ['name' => 'Mehmet A.', 'text' => 'Kanal tedavisinden çok korkuyordum ama hiç hissetmedim. Personel çok ilgili ve güler yüzlü. Herkese tavsiye ederim.', 'rating' => 5, 'treatment' => 'Kanal Tedavisi'],
                    ['name' => 'Zeynep Ö.', 'text' => 'Diş beyazlatma sonucundan çok mutluyum. Tek seansta 7-8 ton beyazladı. Fiyat/performans çok iyi.', 'rating' => 5, 'treatment' => 'Diş Beyazlatma'],
                ];
                foreach($testimonials as $t):
                ?>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <?php for($i=0; $i<$t['rating']; $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
                        </div>
                        <p class="testimonial-text">"<?= $t['text'] ?>"</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="author-info">
                                <strong><?= $t['name'] ?></strong>
                                <span><?= $t['treatment'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- ============================================================
     CTA BANNER
============================================================ -->
<section class="cta-banner">
    <div class="cta-banner-bg"></div>
    <div class="container">
        <div class="cta-banner-content" data-aos="fade-up">
            <h2>Hayalinizdeki Gülüşe Bir Adım Kaldı</h2>
            <p>Ücretsiz konsültasyon için hemen randevu alın veya bizi arayın</p>
            <div class="cta-banner-buttons">
                <a href="pages/iletisim.php#randevu" class="btn btn-primary btn-lg">
                    <i class="fas fa-calendar-check"></i> Ücretsiz Randevu
                </a>
                <a href="tel:+905551234567" class="btn btn-outline btn-lg">
                    <i class="fas fa-phone-alt"></i> <?= SITE_PHONE ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
