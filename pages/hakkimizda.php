<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$page_title = "Hakkımızda";
include '../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="section-tag page-hero-tag"><i class="fas fa-info-circle"></i> Hakkımızda</span>
        <h1>25 Yıllık <span class="gradient-text">Deneyim</span></h1>
        <p>İstanbul'un kalbinde, en güncel teknoloji ve uzman kadromuzla sizlere hizmet veriyoruz.</p>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Ana Sayfa</a>
            <i class="fas fa-chevron-right"></i>
            <span>Hakkımızda</span>
        </div>
    </div>
</section>

<!-- Story Section -->
<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-content" data-aos="fade-right">
                <span class="section-tag"><i class="fas fa-star"></i> Hikayemiz</span>
                <h2 class="section-title" style="text-align:left;">1999'dan Bugüne<br><span class="gradient-text">Premium Dental</span></h2>
                <p class="about-lead">
                    1999 yılında küçük bir klinik olarak başladığımız bu yolculukta, bugün İstanbul'un en köklü ve donanımlı diş kliniklerinden biri haline geldik.
                </p>
                <p>
                    25 yıl boyunca binlerce hastamızın sağlıklı ve güzel gülüşlere kavuşmasına yardımcı olduk. Teknolojinin sunduğu en yeni imkânları takip ederek, her hasta için kişiye özel tedavi protokolleri geliştiriyoruz.
                </p>
                <p>
                    Misyonumuz; en modern tedavi yöntemlerini, en insani dokunuşla birleştirerek her hastamızı sağlıklı, güzel bir gülüşe kavuşturmak ve diş hekimliğini bir korku değil, bir güven deneyimine dönüştürmektir.
                </p>
                <div class="about-values">
                    <div class="value-item">
                        <i class="fas fa-award"></i>
                        <div>
                            <strong>Kalite</strong>
                            <span>Uluslararası standartlarda tedavi</span>
                        </div>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-heart"></i>
                        <div>
                            <strong>Empati</strong>
                            <span>Her hastaya özel yaklaşım</span>
                        </div>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-lightbulb"></i>
                        <div>
                            <strong>İnovasyon</strong>
                            <span>En yeni teknoloji ve yöntemler</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-visual" data-aos="fade-left">
                <div class="about-img-grid">
                    <div class="about-img-main">
                            <img src="<?= SITE_URL ?>assets/images/clinic-about.png" alt="Kliniğimiz" style="width:100%; height:100%; object-fit:cover; border-radius:inherit;">
                    </div>
                    <div class="about-img-stats">
                        <div class="about-stat-card">
                            <strong class="gradient-text">1999</strong>
                            <span>Kuruluş Yılı</span>
                        </div>
                        <div class="about-stat-card">
                            <strong class="gradient-text">15K+</strong>
                            <span>Mutlu Hasta</span>
                        </div>
                        <div class="about-stat-card">
                            <strong class="gradient-text">12</strong>
                            <span>Uzman Hekim</span>
                        </div>
                        <div class="about-stat-card">
                            <strong class="gradient-text">%98</strong>
                            <span>Memnuniyet</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technology -->
<section class="section" style="background:var(--gradient-dark);">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag light"><i class="fas fa-microscope"></i> Teknoloji</span>
            <h2 class="section-title" style="color:var(--white); font-weight: 800; text-shadow: 0 4px 12px rgba(0,0,0,0.3);">En Modern <span class="gradient-text">Ekipmanlar</span></h2>
            <p class="section-description" style="color:rgba(255,255,255,0.7);">Dünya standartlarında teknoloji ile en hassas ve güvenilir tedavileri sunuyoruz</p>
        </div>
        <div class="tech-grid">
            <?php
            $technologies = [
                ['icon' => 'radiation',       'title' => 'Dijital Röntgen',     'desc' => 'Düşük radyasyon, yüksek çözünürlüklü görüntüleme'],
                ['icon' => 'cube',             'title' => 'CAD/CAM Sistemi',     'desc' => 'Tek seansta dijital diş tasarımı ve üretimi'],
                ['icon' => 'eye',              'title' => '3D CBCT Tomografi',   'desc' => 'Üç boyutlu çene ve kemik analizi'],
                ['icon' => 'magic',            'title' => 'Lazer Diş Hekimliği', 'desc' => 'Ağrısız ve hızlı iyileşme için lazer tedavisi'],
                ['icon' => 'camera',           'title' => 'İntraoral Kamera',    'desc' => 'Ağız içi görüntüleme ile şeffaf tedavi süreci'],
                ['icon' => 'laptop-medical',   'title' => 'Dijital Gülüş Tasarımı','desc' => 'Tedavi öncesi dijital simülasyon'],
            ];
            foreach($technologies as $i => $tech):
            ?>
            <div class="tech-card" data-aos="zoom-in" data-aos-delay="<?= $i * 80 ?>">
                <div class="tech-icon">
                    <i class="fas fa-<?= $tech['icon'] ?>"></i>
                </div>
                <h3><?= $tech['title'] ?></h3>
                <p><?= $tech['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Certificates -->
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-certificate"></i> Sertifikalar</span>
            <h2 class="section-title">Kalite <span class="gradient-text">Belgelerimiz</span></h2>
        </div>
        <div class="cert-grid" data-aos="fade-up">
            <?php
            $certs = [
                ['icon' => 'award',       'title' => 'ISO 9001:2015',           'desc' => 'Kalite Yönetim Sistemi Belgesi'],
                ['icon' => 'shield-alt',  'title' => 'Sterilizasyon Sertifikası','desc' => 'Uluslararası hijyen standartları'],
                ['icon' => 'star',        'title' => 'Hasta Memnuniyeti Ödülü', 'desc' => '2023 — İstanbul Sağlık Ödülleri'],
                ['icon' => 'graduation-cap','title'=>'Eğitim Merkezi',          'desc' => 'Akredite diş hekimi eğitim merkezi'],
            ];
            foreach($certs as $i => $c):
            ?>
            <div class="cert-card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                <div class="cert-icon"><i class="fas fa-<?= $c['icon'] ?>"></i></div>
                <h4><?= $c['title'] ?></h4>
                <p><?= $c['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.about-grid { display:grid; grid-template-columns:1fr 1fr; gap:72px; align-items:center; }
.about-lead { font-size:1.1rem; color:var(--text); margin:16px 0 14px; font-weight:500; }
.about-values { display:flex; flex-direction:column; gap:16px; margin-top:28px; }
.value-item { display:flex; gap:16px; align-items:flex-start; }
.value-item i { font-size:1.4rem; color:var(--primary); margin-top:2px; }
.value-item strong { display:block; color:var(--dark); font-size:0.95rem; margin-bottom:2px; }
.value-item span   { color:var(--text-light); font-size:0.88rem; }
.about-img-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.about-img-main { grid-column:1/-1; }
.about-img-placeholder {
    background: var(--gradient-dark); border-radius:var(--radius-xl);
    aspect-ratio:16/9; display:flex; flex-direction:column; align-items:center; justify-content:center;
    color:rgba(255,255,255,0.3); gap:12px; font-size:4rem;
}
.about-img-placeholder span { font-size:1rem; font-weight:600; }
.about-img-stats { grid-column:1/-1; display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.about-stat-card {
    background:var(--white); border:1.5px solid var(--border); border-radius:var(--radius-lg);
    padding:20px; text-align:center; transition:var(--transition);
}
.about-stat-card:hover { box-shadow:var(--shadow-md); border-color:var(--primary); }
.about-stat-card strong { display:block; font-size:2rem; font-weight:900; margin-bottom:4px; }
.about-stat-card span { color:var(--text-light); font-size:0.85rem; }
.tech-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:20px; }
.tech-card {
    background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.08);
    border-radius:var(--radius-xl); padding:32px 28px; transition:var(--transition);
}
.tech-card:hover { background:rgba(0,217,255,0.08); border-color:rgba(0,217,255,0.25); transform:translateY(-4px); }
.tech-icon {
    width:56px; height:56px; border-radius:var(--radius-md);
    background:rgba(0,217,255,0.1); display:flex; align-items:center; justify-content:center;
    font-size:1.5rem; color:var(--primary); margin-bottom:18px;
}
.tech-card h3 { font-size:1.05rem; font-weight:700; color:var(--white); margin-bottom:8px; }
.tech-card p  { color:rgba(255,255,255,0.6); font-size:0.9rem; line-height:1.6; }
.cert-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:24px; }
.cert-card {
    background:var(--white); border:1.5px solid var(--border); border-radius:var(--radius-xl);
    padding:32px 24px; text-align:center; transition:var(--transition);
}
.cert-card:hover { box-shadow:var(--shadow-lg); border-color:var(--primary); transform:translateY(-4px); }
.cert-icon {
    width:64px; height:64px; border-radius:50%;
    background:linear-gradient(135deg,rgba(0,217,255,0.12) 0%,rgba(108,92,231,0.12) 100%);
    display:flex; align-items:center; justify-content:center;
    font-size:1.6rem; color:var(--primary); margin:0 auto 18px;
    border:2px solid rgba(0,217,255,0.2);
}
.cert-card h4 { font-size:1rem; font-weight:700; color:var(--dark); margin-bottom:8px; }
.cert-card p  { color:var(--text-light); font-size:0.88rem; }
@media(max-width:768px){ .about-grid{grid-template-columns:1fr;gap:40px;} }
</style>

<?php include '../includes/footer.php'; ?>
