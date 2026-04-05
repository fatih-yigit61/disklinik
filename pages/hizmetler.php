<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$db = $database->getConnection();
$hizmetler = getHizmetler($db);

$page_title = "Hizmetlerimiz";
include '../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="section-tag page-hero-tag"><i class="fas fa-tooth"></i> Hizmetlerimiz</span>
        <h1>Premium <span class="gradient-text">Tedavi Seçenekleri</span></h1>
        <p>Modern teknoloji ve uzman kadromuzla kapsamlı diş sağlığı hizmetleri sunuyoruz.</p>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Ana Sayfa</a>
            <i class="fas fa-chevron-right"></i>
            <span>Hizmetler</span>
        </div>
    </div>
</section>

<section class="section" style="background:var(--light);">
    <div class="container">
        <?php
        $services_data = [
            'implant'    => ['icon' => 'tooth',       'title' => 'İmplant Tedavisi',       'color' => '#00D9FF'],
            'beyazlatma' => ['icon' => 'star',         'title' => 'Diş Beyazlatma',          'color' => '#FFB800'],
            'ortodonti'  => ['icon' => 'align-center', 'title' => 'Ortodonti',               'color' => '#6C5CE7'],
            'estetik'    => ['icon' => 'smile',        'title' => 'Estetik Diş Hekimliği',  'color' => '#FF7675'],
            'kanal'      => ['icon' => 'shield-alt',   'title' => 'Kanal Tedavisi',          'color' => '#00C851'],
            'protez'     => ['icon' => 'teeth',        'title' => 'Protez Tedavileri',       'color' => '#FF4757'],
            'cocuk'      => ['icon' => 'child',        'title' => 'Çocuk Diş Hekimliği',   'color' => '#FFC312'],
        ];
        ?>

        <?php foreach($hizmetler as $index => $h):
            $anchor = array_keys($services_data)[$index] ?? "hizmet-$index";
        ?>
        <div class="service-detail-card" id="<?= $anchor ?>" data-aos="fade-up" style="margin-bottom:48px;">
            <div class="service-detail-grid">
                <div class="service-detail-content <?= $index % 2 === 1 ? 'order-2' : '' ?>">
                    <span class="section-tag">
                        <i class="fas fa-<?= htmlspecialchars($h['icon']) ?>"></i>
                        Hizmet <?= str_pad($index+1, 2, '0', STR_PAD_LEFT) ?>
                    </span>
                    <h2><?= htmlspecialchars($h['baslik']) ?></h2>
                    <p class="lead"><?= htmlspecialchars($h['aciklama']) ?></p>
                    <?php if ($h['detay']): ?>
                    <p><?= htmlspecialchars($h['detay']) ?></p>
                    <?php endif; ?>
                    <ul class="service-detail-list">
                        <li><i class="fas fa-check"></i> Uzman hekim gözetiminde uygulama</li>
                        <li><i class="fas fa-check"></i> Modern teknoloji ile ağrısız tedavi</li>
                        <li><i class="fas fa-check"></i> Kişiye özel tedavi planı</li>
                        <li><i class="fas fa-check"></i> Detaylı tedavi sonrası takip</li>
                    </ul>
                    <div class="service-detail-actions">
                        <a href="iletisim.php#randevu" class="btn btn-primary">
                            <i class="fas fa-calendar-check"></i> Randevu Al
                        </a>
                        <a href="iletisim.php" class="btn btn-outline-dark">
                            <i class="fas fa-phone"></i> Bilgi Al
                        </a>
                    </div>
                </div>
                <div class="service-detail-visual <?= $index % 2 === 1 ? 'order-1' : '' ?>">
                    <div class="service-visual-card" style="--accent: <?= $services_data[$anchor]['color'] ?? '#00D9FF' ?>">
                        <?php if ($h['resim']): ?>
                        <img src="<?= SITE_URL . htmlspecialchars($h['resim']) ?>" alt="<?= htmlspecialchars($h['baslik']) ?>" class="service-main-img">
                        <div class="service-img-overlay"></div>
                        <?php endif; ?>
                        
                        <div class="service-visual-icon">
                            <i class="fas fa-<?= htmlspecialchars($h['icon']) ?>"></i>
                        </div>
                        <?php if ($h['fiyat']): ?>
                        <div class="service-price-badge">
                            <span>Başlangıç Fiyatı</span>
                            <strong><?= number_format($h['fiyat'], 0, ',', '.') ?> ₺</strong>
                        </div>
                        <?php endif; ?>
                        <div class="service-visual-bg"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- FAQ -->
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag"><i class="fas fa-question-circle"></i> SSS</span>
            <h2 class="section-title">Sıkça Sorulan <span class="gradient-text">Sorular</span></h2>
        </div>
        <div class="faq-list" data-aos="fade-up">
            <?php
            $faqs = [
                ['s' => 'Diş implantı ne kadar sürer?',    'c' => 'İmplant yerleştirme işlemi genellikle 30-60 dakika sürer. Kemik ile kaynaşma (osseointegrasyon) süreci 3-6 ay sürebilir.'],
                ['s' => 'Diş beyazlatma kalıcı mı?',       'c' => 'Profesyonel diş beyazlatma etkisi genellikle 1-3 yıl sürer. Kahve, çay ve sigara tüketimi bu süreyi kısaltabilir.'],
                ['s' => 'Şeffaf plak tedavisi etkili mi?', 'c' => 'Şeffaf plak (Invisalign) hafif-orta dereceli ortodontik problemlerde tel tedavisiyle eşdeğer etkinlik göstermektedir.'],
                ['s' => 'Kanal tedavisi ağrılı mı?',       'c' => 'Modern anestezi yöntemleri sayesinde kanal tedavisi sırasında ağrı hissedilmez. Tedavi sonrası hafif hassasiyet olabilir.'],
                ['s' => 'Tedaviler SGK kapsamında mı?',   'c' => 'Klinik hizmetlerimiz özel sağlık sigortaları kapsamında olabilir. SGK kapsamı için diş hekiminize danışınız.'],
            ];
            foreach($faqs as $i => $faq):
            ?>
            <div class="faq-item" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                <button class="faq-question">
                    <span><?= $faq['s'] ?></span>
                    <i class="fas fa-plus"></i>
                </button>
                <div class="faq-answer">
                    <p><?= $faq['c'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.service-detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:center; }
.service-detail-content h2 { font-size:2.2rem; font-weight:800; color:var(--dark); margin:12px 0 16px; }
.service-detail-content .lead { font-size:1.1rem; color:var(--text-light); margin-bottom:16px; }
.service-detail-list { display:flex; flex-direction:column; gap:10px; margin:20px 0 32px; }
.service-detail-list li { display:flex; align-items:center; gap:12px; font-size:0.95rem; }
.service-detail-list li i { color:var(--primary); }
.service-detail-actions { display:flex; gap:14px; flex-wrap:wrap; }
.order-1 { order:-1; }
.order-2 { order:1; }
.service-visual-card {
    position:relative; border-radius:var(--radius-xl); overflow:hidden;
    background: linear-gradient(135deg, var(--dark-2) 0%, var(--dark-3) 100%);
    aspect-ratio:1; display:flex; align-items:center; justify-content:center;
    box-shadow: var(--shadow-xl);
}
.service-visual-icon {
    font-size:3.5rem; color:var(--white);
    opacity:1; z-index:2; position:relative;
    filter: drop-shadow(0 0 20px rgba(0,0,0,0.5));
    animation: float 5s ease-in-out infinite;
}
.service-main-img {
    position:absolute; inset:0; width:100%; height:100%; object-fit:cover;
    transition:var(--transition-slow); z-index:0;
}
.service-visual-card:hover .service-main-img { transform:scale(1.1); }
.service-img-overlay {
    position:absolute; inset:0; z-index:1;
    background: linear-gradient(to bottom, rgba(0,217,255,0.2), rgba(0,0,0,0.6));
}
.service-visual-bg {
    position:absolute; inset:0; z-index:1;
    background: radial-gradient(ellipse at center, rgba(var(--accent, 0,217,255),0.12) 0%, transparent 70%);
}
.service-price-badge {
    position:absolute; bottom:24px; right:24px; z-index:2;
    background:rgba(255,255,255,0.1); backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,0.2); padding:12px 20px; border-radius:var(--radius-lg);
    text-align:center;
}
.service-price-badge span { display:block; color:rgba(255,255,255,0.7); font-size:0.75rem; margin-bottom:4px; }
.service-price-badge strong { color:var(--white); font-size:1.3rem; }
.faq-list { max-width:800px; margin:0 auto; display:flex; flex-direction:column; gap:12px; }
.faq-item { background:var(--white); border:1.5px solid var(--border); border-radius:var(--radius-lg); overflow:hidden; }
.faq-question {
    width:100%; display:flex; align-items:center; justify-content:space-between;
    padding:20px 28px; background:none; border:none; font-family:inherit;
    font-size:1rem; font-weight:600; color:var(--dark); text-align:left; cursor:pointer;
    transition:var(--transition-fast);
}
.faq-question i { transition:var(--transition-fast); flex-shrink:0; color:var(--primary); }
.faq-item.open .faq-question i { transform:rotate(45deg); }
.faq-answer { max-height:0; overflow:hidden; transition:max-height 0.4s ease, padding 0.3s ease; }
.faq-item.open .faq-answer { max-height:200px; }
.faq-answer p { padding:0 28px 20px; color:var(--text-light); line-height:1.7; }
@media(max-width:768px){
    .service-detail-grid { grid-template-columns:1fr; gap:32px; }
    .order-1, .order-2 { order:0; }
}
</style>

<script>
document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    });
});
</script>

<?php include '../includes/footer.php'; ?>
