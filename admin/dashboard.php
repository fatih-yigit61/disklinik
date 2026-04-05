<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdminLogin();

$db = (new Database())->getConnection();

$toplam_randevu  = getRandevuSayisi($db);
$bekleyen        = getRandevuSayisi($db, 'beklemede');
$onaylanan       = getRandevuSayisi($db, 'onaylandi');
$mesaj_sayisi    = getMesajSayisi($db);

// Son randevular
$stmt = $db->prepare("SELECT * FROM randevular ORDER BY olusturma_tarihi DESC LIMIT 8");
$stmt->execute();
$son_randevular = $stmt->fetchAll();

// Son mesajlar
$stmt = $db->prepare("SELECT * FROM iletisim_mesajlari ORDER BY olusturma_tarihi DESC LIMIT 5");
$stmt->execute();
$son_mesajlar = $stmt->fetchAll();

// Bu haftaki randevular
$stmt = $db->prepare("SELECT COUNT(*) as c FROM randevular WHERE tarih BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)");
$stmt->execute();
$bu_hafta = $stmt->fetch()['c'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — <?= SITE_NAME ?> Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body.admin-body { background:#F0F2F7; overflow-x:hidden; }
        .stats-row { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:28px; }
        .dashboard-grid { display:grid; grid-template-columns:1fr 380px; gap:24px; }
        .durum-select {
            padding:5px 10px; border-radius:var(--radius-sm);
            border:1px solid var(--border); font-family:inherit; font-size:0.82rem; cursor:pointer;
            background:var(--white); color:var(--text);
        }
        @media(max-width:992px){ .stats-row{grid-template-columns:1fr 1fr;} .dashboard-grid{grid-template-columns:1fr;} }
        @media(max-width:576px){ .stats-row{grid-template-columns:1fr;} }
    </style>
</head>
<body class="admin-body">

<!-- Sidebar -->
<aside class="admin-sidebar">
    <div class="sidebar-logo">
        <i class="fas fa-tooth" style="color:var(--primary);font-size:1.8rem;"></i>
        <span>Dental <strong style="color:var(--primary);">Admin</strong></span>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section-title">Ana Menü</div>
        <a href="dashboard.php" class="sidebar-nav-item active">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="randevu-yonetimi.php" class="sidebar-nav-item">
            <i class="fas fa-calendar-check"></i> Randevular
            <?php if ($bekleyen > 0): ?>
            <span style="margin-left:auto;background:var(--danger);color:#fff;font-size:0.75rem;padding:2px 8px;border-radius:50px;"><?= $bekleyen ?></span>
            <?php endif; ?>
        </a>
        <a href="#" class="sidebar-nav-item">
            <i class="fas fa-envelope"></i> Mesajlar
            <?php if ($mesaj_sayisi > 0): ?>
            <span style="margin-left:auto;background:var(--primary);color:#fff;font-size:0.75rem;padding:2px 8px;border-radius:50px;"><?= $mesaj_sayisi ?></span>
            <?php endif; ?>
        </a>

        <div class="sidebar-section-title">İçerik</div>
        <a href="#" class="sidebar-nav-item"><i class="fas fa-tooth"></i> Hizmetler</a>
        <a href="#" class="sidebar-nav-item"><i class="fas fa-user-md"></i> Ekip</a>
        <a href="#" class="sidebar-nav-item"><i class="fas fa-images"></i> Galeri</a>
        <a href="#" class="sidebar-nav-item"><i class="fas fa-newspaper"></i> Blog</a>

        <div class="sidebar-section-title">Sistem</div>
        <a href="<?= SITE_URL ?>" target="_blank" class="sidebar-nav-item"><i class="fas fa-external-link-alt"></i> Siteyi Gör</a>
        <a href="logout.php" class="sidebar-nav-item" style="color:rgba(255,100,100,0.8);">
            <i class="fas fa-sign-out-alt"></i> Çıkış
        </a>
    </nav>
</aside>

<!-- Main -->
<div class="admin-main">
    <header class="admin-topbar">
        <h1><i class="fas fa-tachometer-alt" style="color:var(--primary);"></i> Dashboard</h1>
        <div style="display:flex;align-items:center;gap:16px;">
            <span style="color:var(--text-light);font-size:0.88rem;">
                Hoş geldiniz, <strong style="color:var(--dark);"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong>
            </span>
            <a href="logout.php" class="btn btn-sm" style="background:rgba(255,68,68,0.1);color:var(--danger);border:none;">
                <i class="fas fa-sign-out-alt"></i> Çıkış
            </a>
        </div>
    </header>

    <div class="admin-content">
        <!-- Stats -->
        <div class="stats-row">
            <div class="admin-stat-card">
                <div class="admin-stat-icon blue"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <div class="admin-stat-value"><?= $toplam_randevu ?></div>
                    <div class="admin-stat-label">Toplam Randevu</div>
                </div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-icon orange"><i class="fas fa-clock"></i></div>
                <div>
                    <div class="admin-stat-value"><?= $bekleyen ?></div>
                    <div class="admin-stat-label">Bekleyen Randevu</div>
                </div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div>
                    <div class="admin-stat-value"><?= $onaylanan ?></div>
                    <div class="admin-stat-label">Onaylanan</div>
                </div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-icon purple"><i class="fas fa-envelope"></i></div>
                <div>
                    <div class="admin-stat-value"><?= $mesaj_sayisi ?></div>
                    <div class="admin-stat-label">Okunmamış Mesaj</div>
                </div>
            </div>
        </div>

        <!-- Quick Info Banner -->
        <?php if ($bekleyen > 0): ?>
        <div style="background:rgba(255,187,51,0.1);border:1px solid rgba(255,187,51,0.3);border-radius:var(--radius-lg);padding:16px 24px;margin-bottom:24px;display:flex;align-items:center;gap:14px;">
            <i class="fas fa-bell" style="color:var(--warning);font-size:1.3rem;"></i>
            <span style="color:var(--dark);">
                <strong><?= $bekleyen ?> randevu</strong> onayınızı bekliyor.
                <a href="randevu-yonetimi.php" style="color:var(--primary);font-weight:600;"> Hemen İncele →</a>
            </span>
        </div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <!-- Recent Appointments -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="fas fa-calendar" style="color:var(--primary);"></i> Son Randevular</h3>
                    <a href="randevu-yonetimi.php" class="btn btn-sm" style="background:rgba(0,217,255,0.1);color:var(--primary);border:none;">
                        Tümünü Gör
                    </a>
                </div>
                <?php if (empty($son_randevular)): ?>
                <p style="padding:40px;text-align:center;color:var(--text-light);">Henüz randevu yok.</p>
                <?php else: ?>
                <div style="overflow-x:auto;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Hasta</th>
                                <th>Telefon</th>
                                <th>Tarih / Saat</th>
                                <th>Tedavi</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($son_randevular as $r): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($r['ad_soyad']) ?></strong></td>
                                <td><?= htmlspecialchars($r['telefon']) ?></td>
                                <td><?= htmlspecialchars($r['tarih']) ?> <small style="color:var(--text-muted);"><?= htmlspecialchars(substr($r['saat'],0,5)) ?></small></td>
                                <td><?= htmlspecialchars(mb_substr($r['hizmet'],0,25)) ?></td>
                                <td>
                                    <?php
                                    $badge = ['beklemede'=>'warning','onaylandi'=>'success','iptal'=>'danger'];
                                    $label = ['beklemede'=>'Bekliyor','onaylandi'=>'Onaylandı','iptal'=>'İptal'];
                                    ?>
                                    <span class="badge badge-<?= $badge[$r['durum']] ?>"><?= $label[$r['durum']] ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="randevu-yonetimi.php" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                        <select name="durum" class="durum-select" onchange="this.form.submit()">
                                            <option value="beklemede" <?= $r['durum']==='beklemede'?'selected':'' ?>>Bekliyor</option>
                                            <option value="onaylandi" <?= $r['durum']==='onaylandi'?'selected':'' ?>>Onayla</option>
                                            <option value="iptal"     <?= $r['durum']==='iptal'?'selected':'' ?>>İptal</option>
                                        </select>
                                        <input type="hidden" name="action" value="update_durum">
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar: Messages + Stats -->
            <div style="display:flex;flex-direction:column;gap:20px;">
                <!-- This week -->
                <div class="admin-card" style="padding:24px;">
                    <h3 style="font-size:0.95rem;color:var(--dark);margin-bottom:16px;">
                        <i class="fas fa-calendar-week" style="color:var(--primary);"></i> Bu Hafta
                    </h3>
                    <div style="font-size:2.8rem;font-weight:900;color:var(--primary);"><?= $bu_hafta ?></div>
                    <p style="color:var(--text-light);font-size:0.88rem;">Randevu planlandı</p>
                </div>

                <!-- Messages -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-inbox" style="color:var(--primary);"></i> Son Mesajlar</h3>
                    </div>
                    <?php if (empty($son_mesajlar)): ?>
                    <p style="padding:20px;text-align:center;color:var(--text-light);font-size:0.88rem;">Mesaj yok.</p>
                    <?php else: ?>
                    <div style="padding:8px 0;">
                        <?php foreach($son_mesajlar as $m): ?>
                        <div style="padding:14px 20px;border-bottom:1px solid var(--border);<?= !$m['okundu'] ? 'background:rgba(0,217,255,0.03);' : '' ?>">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
                                <strong style="font-size:0.88rem;color:var(--dark);"><?= htmlspecialchars($m['ad_soyad']) ?></strong>
                                <?php if (!$m['okundu']): ?>
                                <span style="width:8px;height:8px;background:var(--primary);border-radius:50%;flex-shrink:0;"></span>
                                <?php endif; ?>
                            </div>
                            <p style="font-size:0.82rem;color:var(--text-light);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%;">
                                <?= htmlspecialchars(mb_substr($m['mesaj'], 0, 60)) ?>...
                            </p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
