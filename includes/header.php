<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Premium Dental Clinic - Uzman kadromuz ve modern teknolojimizle en kaliteli diş sağlığı hizmetleri">
    <meta name="keywords" content="diş hekimi, implant, ortodonti, diş beyazlatma, estetik diş hekimliği">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' | ' : '' ?><?= SITE_NAME ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= SITE_URL ?>assets/images/favicon.svg">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>assets/css/animations.css">
</head>
<body>

<!-- Preloader -->
<div class="preloader" id="preloader">
    <div class="preloader-inner">
        <div class="preloader-tooth">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M50 5C35 5 20 15 20 32C20 44 25 52 28 62C31 72 32 90 38 90C44 90 44 75 50 75C56 75 56 90 62 90C68 90 69 72 72 62C75 52 80 44 80 32C80 15 65 5 50 5Z" fill="url(#toothGrad)" class="tooth-path"/>
                <defs>
                    <linearGradient id="toothGrad" x1="20" y1="5" x2="80" y2="90" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#00D9FF"/>
                        <stop offset="1" stop-color="#6C5CE7"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
        <div class="preloader-text">Premium <span>Dental</span></div>
        <div class="preloader-bar"><div class="preloader-fill"></div></div>
    </div>
</div>

<!-- Navigation -->
<nav class="navbar" id="navbar">
    <div class="container">
        <div class="navbar-wrapper">
            <a href="<?= SITE_URL ?>" class="logo">
                <div class="logo-icon">
                    <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 2C13 2 6 8 6 16C6 22 9 27 10.5 32C12 37 12.5 38 16 38C19.5 38 19.5 32 20 32C20.5 32 20.5 38 24 38C27.5 38 28 37 29.5 32C31 27 34 22 34 16C34 8 27 2 20 2Z" fill="url(#logoGrad)"/>
                        <defs>
                            <linearGradient id="logoGrad" x1="6" y1="2" x2="34" y2="38" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#00D9FF"/>
                                <stop offset="1" stop-color="#6C5CE7"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div class="logo-text">
                    <span>Dental</span><strong>Clinic</strong>
                </div>
            </a>

            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= SITE_URL ?>" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Ana Sayfa</a></li>
                <li><a href="<?= SITE_URL ?>pages/hakkimizda.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'hakkimizda.php' ? 'active' : '' ?>">Hakkımızda</a></li>
                <li class="nav-dropdown">
                    <a href="<?= SITE_URL ?>pages/hizmetler.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'hizmetler.php' ? 'active' : '' ?>">
                        Hizmetler <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="<?= SITE_URL ?>pages/hizmetler.php#implant"><i class="fas fa-tooth"></i> İmplant</a>
                        <a href="<?= SITE_URL ?>pages/hizmetler.php#ortodonti"><i class="fas fa-align-center"></i> Ortodonti</a>
                        <a href="<?= SITE_URL ?>pages/hizmetler.php#estetik"><i class="fas fa-star"></i> Estetik</a>
                        <a href="<?= SITE_URL ?>pages/hizmetler.php#cocuk"><i class="fas fa-child"></i> Çocuk Diş</a>
                    </div>
                </li>
                <li><a href="<?= SITE_URL ?>pages/ekibimiz.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'ekibimiz.php' ? 'active' : '' ?>">Ekibimiz</a></li>
                <li><a href="<?= SITE_URL ?>pages/galeri.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'galeri.php' ? 'active' : '' ?>">Galeri</a></li>
                <li><a href="<?= SITE_URL ?>pages/blog.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : '' ?>">Blog</a></li>
                <li><a href="<?= SITE_URL ?>pages/iletisim.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'iletisim.php' ? 'active' : '' ?>">İletişim</a></li>
            </ul>

            <div class="navbar-actions">
                <a href="tel:+905551234567" class="btn-phone" title="Hemen Ara">
                    <i class="fas fa-phone-alt"></i>
                    <span class="btn-phone-pulse"></span>
                </a>
                <a href="<?= SITE_URL ?>pages/iletisim.php#randevu" class="btn btn-primary btn-sm nav-cta">
                    <i class="fas fa-calendar-check"></i>
                    Randevu Al
                </a>
                <button class="hamburger" id="hamburger" aria-label="Menü">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
</nav>

<main class="main-content">
