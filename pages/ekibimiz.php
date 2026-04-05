<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$db = $database->getConnection();
$ekip = getEkip($db);

$page_title = "Ekibimiz";
include '../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="section-tag page-hero-tag"><i class="fas fa-user-md"></i> Ekibimiz</span>
        <h1>Uzman <span class="gradient-text">Hekimlerimiz</span></h1>
        <p>Alanında uzman, deneyimli ve güler yüzlü ekibimizle tanışın.</p>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Ana Sayfa</a>
            <i class="fas fa-chevron-right"></i>
            <span>Ekibimiz</span>
        </div>
    </div>
</section>

<section class="section" style="background:var(--light);">
    <div class="container">
        <div class="team-grid-full">
            <?php if (empty($ekip)): ?>
            <p style="text-align:center; color:var(--text-light); padding:60px 0;">Ekip üyeleri yakında eklenecektir.</p>
            <?php endif; ?>
            <?php foreach($ekip as $index => $dr): ?>
            <div class="team-card-full" data-aos="fade-up" data-aos-delay="<?= ($index % 2) * 120 ?>">
                <div class="tcf-photo">
                    <?php if ($dr['resim']): ?>
                    <img src="<?= SITE_URL . htmlspecialchars($dr['resim']) ?>" alt="<?= htmlspecialchars($dr['ad_soyad']) ?>">
                    <?php else: ?>
                    <div class="tcf-photo-placeholder">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <?php endif; ?>
                    <div class="tcf-social">
                        <?php if ($dr['sosyal_medya']):
                            $sm = json_decode($dr['sosyal_medya'], true);
                            if ($sm):
                                foreach($sm as $platform => $url): ?>
                        <a href="<?= htmlspecialchars($url) ?>" target="_blank" title="<?= ucfirst($platform) ?>">
                            <i class="fab fa-<?= $platform ?>"></i>
                        </a>
                        <?php endforeach; endif; endif; ?>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="tcf-info">
                    <div class="tcf-badge">Uzman Hekim</div>
                    <h2><?= htmlspecialchars($dr['ad_soyad']) ?></h2>
                    <span class="tcf-title"><?= htmlspecialchars($dr['unvan']) ?></span>
                    <div class="tcf-specialties">
                        <?php foreach(explode(',', $dr['uzmanlik'] ?? '') as $spec): ?>
                        <span class="specialty-tag"><?= htmlspecialchars(trim($spec)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($dr['biyografi']): ?>
                    <p class="tcf-bio"><?= htmlspecialchars($dr['biyografi']) ?></p>
                    <?php endif; ?>
                    <a href="iletisim.php#randevu" class="btn btn-primary">
                        <i class="fas fa-calendar-check"></i> Randevu Al
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Join Team CTA -->
<section class="section" style="background:var(--gradient-dark);">
    <div class="container">
        <div style="text-align:center; max-width:620px; margin:0 auto;" data-aos="fade-up">
            <span class="section-tag light"><i class="fas fa-briefcase"></i> Kariyer</span>
            <h2 style="font-size:2.4rem; font-weight:800; color:var(--white); margin:16px 0;">Ekibimize Katılın</h2>
            <p style="color:rgba(255,255,255,0.72); margin-bottom:36px; font-size:1.05rem;">
                Büyüyen ekibimize katılmak ve hastalarımızın hayatına dokunmak ister misiniz? Özgeçmişinizi bize gönderin.
            </p>
            <a href="iletisim.php" class="btn btn-primary btn-lg">
                <i class="fas fa-paper-plane"></i> CV Gönderin
            </a>
        </div>
    </div>
</section>

<style>
.team-grid-full { display:flex; flex-direction:column; gap:48px; max-width:960px; margin:0 auto; }
.team-card-full {
    display:grid; grid-template-columns:320px 1fr; gap:48px; align-items:start;
    background:var(--white); border-radius:var(--radius-2xl); overflow:hidden;
    border:1.5px solid var(--border); transition:var(--transition);
}
.team-card-full:nth-child(even) { direction:rtl; }
.team-card-full:nth-child(even) > * { direction:ltr; }
.team-card-full:hover { box-shadow:var(--shadow-xl); border-color:transparent; }
.tcf-photo { position:relative; height:380px; }
.tcf-photo img { width:100%; height:100%; object-fit:cover; }
.tcf-photo-placeholder {
    width:100%; height:100%;
    background:linear-gradient(135deg,rgba(0,217,255,0.1) 0%,rgba(108,92,231,0.1) 100%);
    display:flex; align-items:center; justify-content:center; font-size:6rem; color:rgba(0,217,255,0.25);
}
.tcf-social {
    position:absolute; bottom:20px; left:50%; transform:translateX(-50%);
    display:flex; gap:8px;
}
.tcf-social a {
    width:38px; height:38px; border-radius:50%; background:rgba(255,255,255,0.2);
    backdrop-filter:blur(8px); display:flex; align-items:center; justify-content:center;
    color:var(--white); font-size:0.95rem; border:1px solid rgba(255,255,255,0.3);
    transition:var(--transition-fast);
}
.tcf-social a:hover { background:var(--primary); border-color:var(--primary); }
.tcf-info { padding:40px 40px 40px 0; }
.tcf-badge {
    display:inline-block; background:rgba(0,217,255,0.1); color:var(--primary);
    padding:5px 14px; border-radius:50px; font-size:0.8rem; font-weight:700;
    border:1px solid rgba(0,217,255,0.2); margin-bottom:12px;
}
.tcf-info h2 { font-size:2rem; font-weight:800; color:var(--dark); margin-bottom:6px; }
.tcf-title { color:var(--primary); font-weight:600; font-size:1rem; display:block; margin-bottom:16px; }
.tcf-specialties { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:18px; }
.specialty-tag {
    padding:5px 14px; background:var(--light); border-radius:50px;
    font-size:0.82rem; font-weight:600; color:var(--text-light);
    border:1px solid var(--border);
}
.tcf-bio { color:var(--text-light); font-size:0.95rem; line-height:1.75; margin-bottom:28px; }
@media(max-width:768px){
    .team-card-full { grid-template-columns:1fr; direction:ltr !important; }
    .tcf-photo { height:260px; }
    .tcf-info { padding:24px; }
}
</style>

<?php include '../includes/footer.php'; ?>
