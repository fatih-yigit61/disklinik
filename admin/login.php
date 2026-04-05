<?php
require_once '../config/config.php';
require_once '../config/database.php';

if (isAdminLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici_adi = sanitize($_POST['kullanici_adi'] ?? '');
    $sifre         = $_POST['sifre'] ?? '';

    if (empty($kullanici_adi) || empty($sifre)) {
        $error = 'Lütfen tüm alanları doldurun.';
    } else {
        $db   = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT * FROM admin_users WHERE kullanici_adi = ?");
        $stmt->execute([$kullanici_adi]);
        $user = $stmt->fetch();

        if ($user && password_verify($sifre, $user['sifre'])) {
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_name'] = $user['ad_soyad'];
            $db->prepare("UPDATE admin_users SET son_giris = NOW() WHERE id = ?")->execute([$user['id']]);
            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Kullanıcı adı veya şifre hatalı.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Giriş — <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background: var(--gradient-dark); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
        .login-card {
            width:100%; max-width:440px;
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: var(--radius-2xl); padding:50px 44px;
            box-shadow: var(--shadow-2xl);
        }
        .login-logo { text-align:center; margin-bottom:36px; }
        .login-logo .logo-icon { width:64px; height:64px; margin:0 auto 14px; }
        .login-logo h2 { color:var(--white); font-size:1.5rem; font-weight:800; }
        .login-logo span { color:rgba(255,255,255,0.55); font-size:0.88rem; }
        .login-card .form-group label { color:rgba(255,255,255,0.8); }
        .login-card .input-wrapper input {
            background: rgba(255,255,255,0.07); border-color:rgba(255,255,255,0.12); color:var(--white);
        }
        .login-card .input-wrapper input:focus { border-color:var(--primary); }
        .login-card .input-wrapper input::placeholder { color:rgba(255,255,255,0.35); }
        .login-card .input-wrapper i { color:rgba(255,255,255,0.4); }
        .login-error {
            background: rgba(255,68,68,0.1); border:1px solid rgba(255,68,68,0.25);
            color:#ff8f8f; padding:12px 18px; border-radius:var(--radius-md);
            font-size:0.88rem; margin-bottom:20px; display:flex; align-items:center; gap:10px;
        }
        .login-back { display:block; text-align:center; margin-top:20px; color:rgba(255,255,255,0.5); font-size:0.85rem; transition:var(--transition-fast); }
        .login-back:hover { color:var(--primary); }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo">
        <div class="logo-icon">
            <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 2C13 2 6 8 6 16C6 22 9 27 10.5 32C12 37 12.5 38 16 38C19.5 38 19.5 32 20 32C20.5 32 20.5 38 24 38C27.5 38 28 37 29.5 32C31 27 34 22 34 16C34 8 27 2 20 2Z" fill="url(#g)"/>
                <defs><linearGradient id="g" x1="6" y1="2" x2="34" y2="38" gradientUnits="userSpaceOnUse"><stop stop-color="#00D9FF"/><stop offset="1" stop-color="#6C5CE7"/></linearGradient></defs>
            </svg>
        </div>
        <h2>Admin Girişi</h2>
        <span><?= SITE_NAME ?></span>
    </div>

    <?php if ($error): ?>
    <div class="login-error"><i class="fas fa-exclamation-triangle"></i><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="form-group">
            <label>Kullanıcı Adı</label>
            <div class="input-wrapper">
                <i class="fas fa-user"></i>
                <input type="text" name="kullanici_adi" value="<?= htmlspecialchars($_POST['kullanici_adi'] ?? '') ?>" placeholder="Kullanıcı adınız" required autofocus>
            </div>
        </div>
        <div class="form-group" style="margin-bottom:28px;">
            <label>Şifre</label>
            <div class="input-wrapper">
                <i class="fas fa-lock"></i>
                <input type="password" name="sifre" placeholder="Şifreniz" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">
            <i class="fas fa-sign-in-alt"></i> Giriş Yap
        </button>
    </form>
    <a href="<?= SITE_URL ?>" class="login-back">
        <i class="fas fa-arrow-left"></i> Siteye Geri Dön
    </a>
</div>
</body>
</html>
