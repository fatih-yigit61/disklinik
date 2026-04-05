<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$kategori = sanitize($_GET['kategori'] ?? '');
$galeri   = getGaleri($db, $kategori ?: null);

$page_title = "Galeri";
include '../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="section-tag page-hero-tag"><i class="fas fa-images"></i> Galeri</span>
        <h1>Başarı <span class="gradient-text">Hikayelerimiz</span></h1>
        <p>Gerçek hastalarımızın hayatını değiştiren gülüş dönüşümleri.</p>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Ana Sayfa</a>
            <i class="fas fa-chevron-right"></i>
            <span>Galeri</span>
        </div>
    </div>
</section>

<section class="section" style="background:var(--light);">
    <div class="container">
        <!-- Filter Tabs -->
        <div class="gallery-filter" data-aos="fade-up">
            <a href="galeri.php" class="filter-btn <?= empty($kategori) ? 'active' : '' ?>">
                <i class="fas fa-th"></i> Tümü
            </a>
            <a href="galeri.php?kategori=oncesi-sonrasi" class="filter-btn <?= $kategori === 'oncesi-sonrasi' ? 'active' : '' ?>">
                <i class="fas fa-exchange-alt"></i> Önce / Sonra
            </a>
            <a href="galeri.php?kategori=klinik" class="filter-btn <?= $kategori === 'klinik' ? 'active' : '' ?>">
                <i class="fas fa-clinic-medical"></i> Klinik
            </a>
            <a href="galeri.php?kategori=ekip" class="filter-btn <?= $kategori === 'ekip' ? 'active' : '' ?>">
                <i class="fas fa-user-md"></i> Ekibimiz
            </a>
        </div>

        <?php if (empty($galeri)): ?>
        <!-- Demo gallery when DB is empty -->
        <div class="gallery-grid" data-aos="fade-up">
            <?php for($i = 1; $i <= 9; $i++): ?>
            <div class="gallery-item" data-aos="zoom-in" data-aos-delay="<?= ($i % 3) * 80 ?>">
                <div class="gallery-placeholder">
                    <i class="fas fa-<?= ['tooth','star','smile','user-md','certificate','heart','sparkles','shield-alt','award'][$i-1] ?>"></i>
                    <span>Görsel <?= $i ?></span>
                </div>
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            <?php endfor; ?>
        </div>
        <?php else: ?>
        <div class="gallery-grid" data-aos="fade-up">
            <?php foreach($galeri as $i => $item): ?>
            <div class="gallery-item <?= $item['kategori'] === 'oncesi-sonrasi' ? 'gallery-comparison' : '' ?>"
                 data-aos="zoom-in" data-aos-delay="<?= ($i % 3) * 80 ?>">
                <?php if ($item['kategori'] === 'oncesi-sonrasi' && $item['once_resim'] && $item['sonra_resim']): ?>
                <div class="gallery-before-after">
                    <img src="<?= SITE_URL . htmlspecialchars($item['once_resim']) ?>" alt="Önce">
                    <div class="ba-label-before">Önce</div>
                    <div class="ba-label-after">Sonra</div>
                    <img src="<?= SITE_URL . htmlspecialchars($item['sonra_resim']) ?>" alt="Sonra" style="position:absolute; inset:0; opacity:0;">
                </div>
                <?php else: ?>
                <img src="<?= SITE_URL . htmlspecialchars($item['once_resim'] ?? '') ?>" alt="<?= htmlspecialchars($item['baslik'] ?? '') ?>">
                <?php endif; ?>
                <div class="gallery-overlay">
                    <?php if ($item['baslik']): ?>
                    <span><?= htmlspecialchars($item['baslik']) ?></span>
                    <?php endif; ?>
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="cta-banner">
    <div class="cta-banner-bg"></div>
    <div class="container">
        <div class="cta-banner-content" data-aos="fade-up">
            <h2>Siz de Bu Gülüşe Kavuşun</h2>
            <p>Uzman hekimlerimizle ücretsiz konsültasyon randevusu alın</p>
            <div class="cta-banner-buttons">
                <a href="iletisim.php#randevu" class="btn btn-primary btn-lg">
                    <i class="fas fa-calendar-check"></i> Randevu Al
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.gallery-filter { display:flex; gap:12px; flex-wrap:wrap; justify-content:center; margin-bottom:48px; }
.filter-btn {
    display:inline-flex; align-items:center; gap:8px;
    padding:10px 24px; border-radius:50px;
    background:var(--white); border:1.5px solid var(--border);
    color:var(--text-light); font-weight:600; font-size:0.9rem;
    transition:var(--transition-fast);
}
.filter-btn:hover, .filter-btn.active {
    background:var(--gradient-primary); color:var(--white); border-color:transparent;
    box-shadow:var(--glow-primary);
}
.gallery-grid {
    display:grid; grid-template-columns:repeat(3,1fr);
    gap:20px;
}
.gallery-item {
    position:relative; border-radius:var(--radius-xl); overflow:hidden;
    aspect-ratio:1; cursor:pointer;
    transition:var(--transition);
}
.gallery-item:nth-child(4n+1) { grid-column:span 2; }
.gallery-item:hover { transform:scale(0.98); box-shadow:var(--shadow-xl); }
.gallery-item img { width:100%; height:100%; object-fit:cover; transition:var(--transition-slow); }
.gallery-item:hover img { transform:scale(1.06); }
.gallery-placeholder {
    width:100%; height:100%; background:linear-gradient(135deg,rgba(0,217,255,0.1) 0%,rgba(108,92,231,0.1) 100%);
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    gap:12px; color:rgba(0,217,255,0.4); font-size:3.5rem;
    border:2px dashed rgba(0,217,255,0.2);
}
.gallery-placeholder span { font-size:0.9rem; color:var(--text-muted); font-weight:500; }
.gallery-overlay {
    position:absolute; inset:0; background:linear-gradient(to top,rgba(0,0,0,0.7) 0%,transparent 60%);
    display:flex; flex-direction:column; align-items:center; justify-content:flex-end;
    padding:20px; opacity:0; transition:var(--transition);
    color:var(--white);
}
.gallery-item:hover .gallery-overlay { opacity:1; }
.gallery-overlay i { font-size:2rem; margin-bottom:8px; }
.gallery-overlay span { font-size:0.9rem; font-weight:600; }
@media(max-width:768px){ .gallery-grid{grid-template-columns:1fr 1fr;} .gallery-item:nth-child(4n+1){grid-column:span 1;} }
@media(max-width:480px){ .gallery-grid{grid-template-columns:1fr;} }
</style>

<?php include '../includes/footer.php'; ?>
