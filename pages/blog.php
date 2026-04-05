<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$db = $database->getConnection();

$slug = sanitize($_GET['slug'] ?? '');

if ($slug) {
    // Single post view
    $stmt = $db->prepare("SELECT b.*, a.ad_soyad as yazar_ad FROM blog b LEFT JOIN admin_users a ON b.yazar_id = a.id WHERE b.slug = ? AND b.yayinlanma_tarihi <= NOW()");
    $stmt->execute([$slug]);
    $post = $stmt->fetch();

    if ($post) {
        $db->prepare("UPDATE blog SET goruntulenme = goruntulenme + 1 WHERE id = ?")->execute([$post['id']]);
        $page_title = $post['baslik'];
        $related = getBlogYazilari($db, 3);
    } else {
        header("Location: blog.php");
        exit;
    }
} else {
    $page_title = "Blog";
    $kategori  = sanitize($_GET['kategori'] ?? '');
    $posts     = getBlogYazilari($db, null, $kategori ?: null);
}

include '../includes/header.php';
?>

<?php if ($slug && isset($post)): ?>
<!-- Single Post -->
<section class="page-hero">
    <div class="container">
        <span class="section-tag page-hero-tag"><i class="fas fa-newspaper"></i> <?= htmlspecialchars($post['kategori'] ?? 'Blog') ?></span>
        <h1 style="font-size:clamp(1.8rem,4vw,3rem);"><?= htmlspecialchars($post['baslik']) ?></h1>
        <div class="post-meta">
            <span><i class="fas fa-calendar"></i> <?= formatDate($post['yayinlanma_tarihi']) ?></span>
            <span><i class="fas fa-user"></i> <?= htmlspecialchars($post['yazar_ad'] ?? 'Editör') ?></span>
            <span><i class="fas fa-eye"></i> <?= $post['goruntulenme'] ?> görüntülenme</span>
        </div>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Ana Sayfa</a>
            <i class="fas fa-chevron-right"></i>
            <a href="blog.php">Blog</a>
            <i class="fas fa-chevron-right"></i>
            <span><?= htmlspecialchars(mb_substr($post['baslik'], 0, 40)) ?>...</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="post-layout">
            <article class="post-body" data-aos="fade-up">
                <?php if ($post['resim']): ?>
                <div class="post-featured-img">
                    <img src="<?= htmlspecialchars($post['resim']) ?>" alt="<?= htmlspecialchars($post['baslik']) ?>">
                </div>
                <?php endif; ?>
                <div class="post-content">
                    <?= $post['icerik'] ?>
                </div>
                <?php if ($post['etiketler']): ?>
                <div class="post-tags">
                    <?php foreach(explode(',', $post['etiketler']) as $tag): ?>
                    <a href="blog.php?tag=<?= urlencode(trim($tag)) ?>" class="post-tag"><?= htmlspecialchars(trim($tag)) ?></a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </article>
            <aside class="post-sidebar" data-aos="fade-left">
                <div class="sidebar-card">
                    <h4>Hızlı Randevu</h4>
                    <p>Uzman hekimlerimizden bilgi almak için randevu oluşturun.</p>
                    <a href="iletisim.php#randevu" class="btn btn-primary btn-block">
                        <i class="fas fa-calendar-check"></i> Randevu Al
                    </a>
                </div>
                <div class="sidebar-card">
                    <h4>Bizi Arayın</h4>
                    <a href="tel:+905551234567" class="sidebar-phone">
                        <i class="fas fa-phone-alt"></i>
                        <?= SITE_PHONE ?>
                    </a>
                </div>
                <?php if (!empty($related)): ?>
                <div class="sidebar-card">
                    <h4>İlgili Yazılar</h4>
                    <?php foreach($related as $rel): if ($rel['id'] == $post['id']) continue; ?>
                    <a href="blog.php?slug=<?= htmlspecialchars($rel['slug']) ?>" class="sidebar-post">
                        <strong><?= htmlspecialchars(mb_substr($rel['baslik'], 0, 55)) ?>...</strong>
                        <span><?= formatDate($rel['yayinlanma_tarihi']) ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<?php else: ?>
<!-- Blog List -->
<section class="page-hero">
    <div class="container">
        <span class="section-tag page-hero-tag"><i class="fas fa-newspaper"></i> Blog</span>
        <h1>Faydalı <span class="gradient-text">Bilgiler</span></h1>
        <p>Diş sağlığı hakkında uzman görüşleri ve güncel bilgiler.</p>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Ana Sayfa</a>
            <i class="fas fa-chevron-right"></i>
            <span>Blog</span>
        </div>
    </div>
</section>

<section class="section" style="background:var(--light);">
    <div class="container">
        <?php if (empty($posts)): ?>
        <p style="text-align:center; color:var(--text-light); padding:60px 0;">Henüz blog yazısı bulunmamaktadır.</p>
        <?php else: ?>
        <div class="blog-grid">
            <?php foreach($posts as $i => $post): ?>
            <article class="blog-card" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="blog-card-image">
                    <?php if($post['resim']): ?>
                    <img src="<?= htmlspecialchars($post['resim']) ?>" alt="<?= htmlspecialchars($post['baslik']) ?>">
                    <?php else: ?>
                    <div class="blog-card-placeholder"><i class="fas fa-newspaper"></i></div>
                    <?php endif; ?>
                    <span class="blog-category"><?= htmlspecialchars($post['kategori'] ?? 'Genel') ?></span>
                </div>
                <div class="blog-card-body">
                    <div class="blog-meta">
                        <span><i class="fas fa-calendar"></i> <?= formatDate($post['yayinlanma_tarihi']) ?></span>
                        <span><i class="fas fa-eye"></i> <?= $post['goruntulenme'] ?></span>
                    </div>
                    <h3 class="blog-title">
                        <a href="blog.php?slug=<?= htmlspecialchars($post['slug']) ?>">
                            <?= htmlspecialchars($post['baslik']) ?>
                        </a>
                    </h3>
                    <p class="blog-excerpt"><?= htmlspecialchars(mb_substr($post['ozet'] ?? '', 0, 120)) ?>...</p>
                    <a href="blog.php?slug=<?= htmlspecialchars($post['slug']) ?>" class="blog-read-more">
                        Devamını Oku <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<style>
.post-meta { display:flex; gap:24px; flex-wrap:wrap; margin:16px 0; color:rgba(255,255,255,0.7); font-size:0.88rem; }
.post-meta span { display:flex; align-items:center; gap:6px; }
.post-meta i { color:var(--primary); }
.post-layout { display:grid; grid-template-columns:1fr 340px; gap:48px; align-items:start; }
.post-featured-img { border-radius:var(--radius-xl); overflow:hidden; margin-bottom:36px; }
.post-featured-img img { width:100%; max-height:480px; object-fit:cover; }
.post-content { font-size:1.02rem; line-height:1.9; color:var(--text); }
.post-content h2 { font-size:1.6rem; font-weight:700; color:var(--dark); margin:32px 0 14px; }
.post-content h3 { font-size:1.3rem; font-weight:700; color:var(--dark); margin:24px 0 12px; }
.post-content p  { margin-bottom:16px; }
.post-content ul { margin:16px 0 16px 24px; display:flex; flex-direction:column; gap:6px; }
.post-tags { display:flex; gap:8px; flex-wrap:wrap; margin-top:36px; padding-top:24px; border-top:1px solid var(--border); }
.post-tag {
    padding:5px 14px; background:var(--light); border-radius:50px;
    font-size:0.82rem; font-weight:600; color:var(--text-light);
    border:1px solid var(--border); transition:var(--transition-fast);
}
.post-tag:hover { background:var(--primary); color:var(--white); border-color:var(--primary); }
.post-sidebar { display:flex; flex-direction:column; gap:20px; position:sticky; top:100px; }
.sidebar-card { background:var(--white); border:1.5px solid var(--border); border-radius:var(--radius-xl); padding:24px; }
.sidebar-card h4 { font-size:1rem; font-weight:700; color:var(--dark); margin-bottom:10px; }
.sidebar-card p  { color:var(--text-light); font-size:0.88rem; margin-bottom:16px; }
.sidebar-phone {
    display:flex; align-items:center; gap:12px;
    color:var(--primary); font-size:1.05rem; font-weight:700; padding:12px 0;
}
.sidebar-phone i { font-size:1.3rem; }
.sidebar-post {
    display:block; padding:12px 0; border-bottom:1px solid var(--border);
    transition:var(--transition-fast);
}
.sidebar-post:last-child { border:none; }
.sidebar-post:hover strong { color:var(--primary); }
.sidebar-post strong { display:block; font-size:0.88rem; color:var(--dark); margin-bottom:4px; font-weight:600; line-height:1.4; }
.sidebar-post span  { font-size:0.78rem; color:var(--text-muted); }
@media(max-width:992px){ .post-layout{grid-template-columns:1fr;} .post-sidebar{position:static;} }
</style>

<?php include '../includes/footer.php'; ?>
