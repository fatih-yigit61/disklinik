<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdminLogin();

$db = (new Database())->getConnection();

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_durum') {
    $id    = (int)($_POST['id'] ?? 0);
    $durum = sanitize($_POST['durum'] ?? '');
    if ($id && in_array($durum, ['beklemede', 'onaylandi', 'iptal'])) {
        $db->prepare("UPDATE randevular SET durum = ? WHERE id = ?")->execute([$durum, $id]);
        header("Location: randevu-yonetimi.php?updated=1");
        exit;
    }
}

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $db->prepare("DELETE FROM randevular WHERE id = ?")->execute([$id]);
        header("Location: randevu-yonetimi.php?deleted=1");
        exit;
    }
}

// Filters
$durum_filter = sanitize($_GET['durum'] ?? '');
$tarih_filter = sanitize($_GET['tarih'] ?? '');
$arama        = sanitize($_GET['arama'] ?? '');

$sql    = "SELECT * FROM randevular WHERE 1=1";
$params = [];

if ($durum_filter) { $sql .= " AND durum = ?"; $params[] = $durum_filter; }
if ($tarih_filter) { $sql .= " AND tarih = ?"; $params[] = $tarih_filter; }
if ($arama)        { $sql .= " AND (ad_soyad LIKE ? OR telefon LIKE ?)"; $params[] = "%$arama%"; $params[] = "%$arama%"; }

$sql .= " ORDER BY olusturma_tarihi DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$randevular = $stmt->fetchAll();

$bekleyen = getRandevuSayisi($db, 'beklemede');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Randevu Yönetimi — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body.admin-body { background:#F0F2F7; overflow-x:hidden; }
        .filters-bar {
            display:flex; gap:14px; align-items:center; flex-wrap:wrap;
            margin-bottom:24px; background:var(--white); padding:18px 24px;
            border-radius:var(--radius-xl); border:1.5px solid var(--border);
        }
        .filters-bar input, .filters-bar select {
            padding:9px 16px; border:1.5px solid var(--border); border-radius:var(--radius-md);
            font-family:inherit; font-size:0.88rem; color:var(--text);
        }
        .filters-bar input:focus, .filters-bar select:focus { outline:none; border-color:var(--primary); }
        .action-form { display:inline; }
        .btn-icon {
            width:34px; height:34px; border-radius:var(--radius-sm);
            display:inline-flex; align-items:center; justify-content:center;
            font-size:0.9rem; border:none; cursor:pointer; transition:var(--transition-fast);
        }
        .btn-icon.green  { background:rgba(0,200,81,0.1);  color:var(--success); }
        .btn-icon.red    { background:rgba(255,68,68,0.1);  color:var(--danger); }
        .btn-icon:hover  { opacity:0.8; transform:scale(1.1); }
        .durum-select { padding:6px 10px; border-radius:var(--radius-sm); border:1px solid var(--border); font-family:inherit; font-size:0.82rem; }
        .alert {
            padding:14px 20px; border-radius:var(--radius-lg); margin-bottom:20px;
            display:flex; align-items:center; gap:12px; font-size:0.9rem;
        }
        .alert-success { background:rgba(0,200,81,0.1); border:1px solid rgba(0,200,81,0.25); color:#007A40; }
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
        <a href="dashboard.php" class="sidebar-nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="randevu-yonetimi.php" class="sidebar-nav-item active">
            <i class="fas fa-calendar-check"></i> Randevular
            <?php if ($bekleyen > 0): ?>
            <span style="margin-left:auto;background:var(--danger);color:#fff;font-size:0.75rem;padding:2px 8px;border-radius:50px;"><?= $bekleyen ?></span>
            <?php endif; ?>
        </a>
        <a href="#" class="sidebar-nav-item"><i class="fas fa-envelope"></i> Mesajlar</a>
        <div class="sidebar-section-title">İçerik</div>
        <a href="#" class="sidebar-nav-item"><i class="fas fa-tooth"></i> Hizmetler</a>
        <a href="#" class="sidebar-nav-item"><i class="fas fa-user-md"></i> Ekip</a>
        <a href="#" class="sidebar-nav-item"><i class="fas fa-images"></i> Galeri</a>
        <a href="#" class="sidebar-nav-item"><i class="fas fa-newspaper"></i> Blog</a>
        <div class="sidebar-section-title">Sistem</div>
        <a href="<?= SITE_URL ?>" target="_blank" class="sidebar-nav-item"><i class="fas fa-external-link-alt"></i> Siteyi Gör</a>
        <a href="logout.php" class="sidebar-nav-item" style="color:rgba(255,100,100,0.8);"><i class="fas fa-sign-out-alt"></i> Çıkış</a>
    </nav>
</aside>

<div class="admin-main">
    <header class="admin-topbar">
        <h1><i class="fas fa-calendar-check" style="color:var(--primary);"></i> Randevu Yönetimi</h1>
        <span style="color:var(--text-light);font-size:0.88rem;">Toplam: <strong><?= count($randevular) ?></strong> kayıt</span>
    </header>

    <div class="admin-content">
        <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Randevu durumu güncellendi.</div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Randevu silindi.</div>
        <?php endif; ?>

        <!-- Filters -->
        <form method="GET" class="filters-bar">
            <i class="fas fa-search" style="color:var(--text-muted);"></i>
            <input type="text" name="arama" value="<?= htmlspecialchars($arama) ?>" placeholder="Ad veya telefon ara...">
            <select name="durum">
                <option value="">Tüm Durumlar</option>
                <option value="beklemede" <?= $durum_filter==='beklemede'?'selected':'' ?>>Bekleyen</option>
                <option value="onaylandi" <?= $durum_filter==='onaylandi'?'selected':'' ?>>Onaylandı</option>
                <option value="iptal"     <?= $durum_filter==='iptal'?'selected':'' ?>>İptal</option>
            </select>
            <input type="date" name="tarih" value="<?= htmlspecialchars($tarih_filter) ?>">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filtrele</button>
            <a href="randevu-yonetimi.php" class="btn btn-sm" style="background:var(--light);color:var(--text);border:1.5px solid var(--border);">
                <i class="fas fa-times"></i> Temizle
            </a>
        </form>

        <!-- Table -->
        <div class="admin-card">
            <div style="overflow-x:auto;">
                <?php if (empty($randevular)): ?>
                <p style="padding:60px;text-align:center;color:var(--text-light);">
                    <i class="fas fa-calendar-times" style="font-size:3rem;display:block;margin-bottom:12px;color:var(--border);"></i>
                    Randevu bulunamadı.
                </p>
                <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Hasta Adı</th>
                            <th>Telefon</th>
                            <th>E-posta</th>
                            <th>Tarih</th>
                            <th>Saat</th>
                            <th>Tedavi</th>
                            <th>Notlar</th>
                            <th>Durum</th>
                            <th>Kayıt</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($randevular as $r): ?>
                        <tr>
                            <td style="color:var(--text-muted);font-size:0.82rem;">#<?= $r['id'] ?></td>
                            <td><strong><?= htmlspecialchars($r['ad_soyad']) ?></strong></td>
                            <td>
                                <a href="tel:<?= htmlspecialchars($r['telefon']) ?>" style="color:var(--primary);">
                                    <?= htmlspecialchars($r['telefon']) ?>
                                </a>
                            </td>
                            <td style="font-size:0.85rem;"><?= htmlspecialchars($r['email'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($r['tarih']) ?></td>
                            <td><?= htmlspecialchars(substr($r['saat'],0,5)) ?></td>
                            <td style="font-size:0.85rem;"><?= htmlspecialchars(mb_substr($r['hizmet'],0,28)) ?></td>
                            <td style="font-size:0.82rem;color:var(--text-muted);" title="<?= htmlspecialchars($r['notlar'] ?? '') ?>">
                                <?= htmlspecialchars(mb_substr($r['notlar'] ?? '—', 0, 30)) ?>
                            </td>
                            <td>
                                <form method="POST" class="action-form">
                                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                    <input type="hidden" name="action" value="update_durum">
                                    <select name="durum" class="durum-select" onchange="this.form.submit()">
                                        <option value="beklemede" <?= $r['durum']==='beklemede'?'selected':'' ?>>⏳ Bekliyor</option>
                                        <option value="onaylandi" <?= $r['durum']==='onaylandi'?'selected':'' ?>>✅ Onaylandı</option>
                                        <option value="iptal"     <?= $r['durum']==='iptal'?'selected':'' ?>>❌ İptal</option>
                                    </select>
                                </form>
                            </td>
                            <td style="font-size:0.78rem;color:var(--text-muted);">
                                <?= date('d.m.Y H:i', strtotime($r['olusturma_tarihi'])) ?>
                            </td>
                            <td>
                                <form method="POST" class="action-form" onsubmit="return confirm('Bu randevuyu silmek istediğinizden emin misiniz?')">
                                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn-icon red" title="Sil">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
