</main>

<!-- Footer -->
<footer class="footer">
    <!-- Footer Top Wave -->
    <div class="footer-wave">
        <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0 80L60 70C120 60 240 40 360 35C480 30 600 40 720 45C840 50 960 50 1080 45C1200 40 1320 30 1380 25L1440 20V0H1380C1320 0 1200 0 1080 0C960 0 840 0 720 0C600 0 480 0 360 0C240 0 120 0 60 0H0V80Z" fill="#0F0F1E"/>
        </svg>
    </div>

    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand -->
                <div class="footer-brand">
                    <a href="<?= SITE_URL ?>" class="footer-logo">
                        <div class="logo-icon">
                            <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 2C13 2 6 8 6 16C6 22 9 27 10.5 32C12 37 12.5 38 16 38C19.5 38 19.5 32 20 32C20.5 32 20.5 38 24 38C27.5 38 28 37 29.5 32C31 27 34 22 34 16C34 8 27 2 20 2Z" fill="url(#footerLogoGrad)"/>
                                <defs>
                                    <linearGradient id="footerLogoGrad" x1="6" y1="2" x2="34" y2="38" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#00D9FF"/>
                                        <stop offset="1" stop-color="#6C5CE7"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>
                        <span>Dental<strong>Clinic</strong></span>
                    </a>
                    <p class="footer-brand-desc">
                        Premium teknoloji ve uzman kadromuzla 25 yıldır binlerce hastaya kaliteli diş sağlığı hizmetleri sunuyoruz.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-btn" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-btn" title="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-btn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col">
                    <h4 class="footer-title">Hızlı Bağlantılar</h4>
                    <ul class="footer-links">
                        <li><a href="<?= SITE_URL ?>"><i class="fas fa-chevron-right"></i> Ana Sayfa</a></li>
                        <li><a href="<?= SITE_URL ?>pages/hakkimizda.php"><i class="fas fa-chevron-right"></i> Hakkımızda</a></li>
                        <li><a href="<?= SITE_URL ?>pages/hizmetler.php"><i class="fas fa-chevron-right"></i> Hizmetler</a></li>
                        <li><a href="<?= SITE_URL ?>pages/ekibimiz.php"><i class="fas fa-chevron-right"></i> Ekibimiz</a></li>
                        <li><a href="<?= SITE_URL ?>pages/galeri.php"><i class="fas fa-chevron-right"></i> Galeri</a></li>
                        <li><a href="<?= SITE_URL ?>pages/blog.php"><i class="fas fa-chevron-right"></i> Blog</a></li>
                        <li><a href="<?= SITE_URL ?>pages/iletisim.php"><i class="fas fa-chevron-right"></i> İletişim</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="footer-col">
                    <h4 class="footer-title">Hizmetlerimiz</h4>
                    <ul class="footer-links">
                        <li><a href="<?= SITE_URL ?>pages/hizmetler.php#implant"><i class="fas fa-chevron-right"></i> İmplant Tedavisi</a></li>
                        <li><a href="<?= SITE_URL ?>pages/hizmetler.php#beyazlatma"><i class="fas fa-chevron-right"></i> Diş Beyazlatma</a></li>
                        <li><a href="<?= SITE_URL ?>pages/hizmetler.php#ortodonti"><i class="fas fa-chevron-right"></i> Ortodonti</a></li>
                        <li><a href="<?= SITE_URL ?>pages/hizmetler.php#estetik"><i class="fas fa-chevron-right"></i> Estetik Diş Hekimliği</a></li>
                        <li><a href="<?= SITE_URL ?>pages/hizmetler.php#kanal"><i class="fas fa-chevron-right"></i> Kanal Tedavisi</a></li>
                        <li><a href="<?= SITE_URL ?>pages/hizmetler.php#protez"><i class="fas fa-chevron-right"></i> Protez Tedavileri</a></li>
                        <li><a href="<?= SITE_URL ?>pages/hizmetler.php#cocuk"><i class="fas fa-chevron-right"></i> Çocuk Diş Hekimliği</a></li>
                    </ul>
                </div>

                <!-- Contact & Newsletter -->
                <div class="footer-col">
                    <h4 class="footer-title">İletişim</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= SITE_ADDRESS ?></span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <a href="tel:+905551234567"><?= SITE_PHONE ?></a>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>Pzt-Cmt: 09:00 - 19:00</span>
                        </li>
                    </ul>

                    <div class="footer-newsletter">
                        <h5>E-Bülten</h5>
                        <p>Kampanya ve duyurulardan haberdar olun</p>
                        <form class="newsletter-form" id="footerNewsletter">
                            <input type="email" name="email" placeholder="E-posta adresiniz" required>
                            <button type="submit"><i class="fas fa-paper-plane"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-wrapper">
                <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Tüm hakları saklıdır.</p>
                <div class="footer-bottom-links">
                    <a href="#">Gizlilik Politikası</a>
                    <a href="#">KVKK</a>
                    <a href="#">Çerez Politikası</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scroll To Top -->
<button class="scroll-top" id="scrollTop" title="Yukarı Çık">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- WhatsApp Float -->
<a href="https://wa.me/905551234567" class="whatsapp-float" target="_blank" title="WhatsApp ile iletişim">
    <i class="fab fa-whatsapp"></i>
    <span class="whatsapp-text">WhatsApp</span>
</a>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?= SITE_URL ?>assets/js/tooth-3d.js"></script>
<script src="<?= SITE_URL ?>assets/js/animations.js"></script>
<script src="<?= SITE_URL ?>assets/js/main.js"></script>
</body>
</html>
