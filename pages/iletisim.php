<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$db = $database->getConnection();
$hizmetler = getHizmetler($db);

$page_title = "İletişim";
include '../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="section-tag page-hero-tag"><i class="fas fa-map-marker-alt"></i> İletişim</span>
        <h1>Bize <span class="gradient-text">Ulaşın</span></h1>
        <p>Randevu almak veya bilgi edinmek için formu doldurun ya da bizi arayın.</p>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Ana Sayfa</a>
            <i class="fas fa-chevron-right"></i>
            <span>İletişim</span>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="section" style="padding-bottom:0;">
    <div class="container">
        <div class="contact-info-cards">
            <div class="contact-info-card" data-aos="fade-up" data-aos-delay="0">
                <div class="cic-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h3>Adresimiz</h3>
                <p><?= SITE_ADDRESS ?></p>
                <a href="https://maps.google.com" target="_blank" class="cic-link">
                    Haritada Gör <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
            <div class="contact-info-card" data-aos="fade-up" data-aos-delay="100">
                <div class="cic-icon" style="--c:#00C851;"><i class="fas fa-phone-alt"></i></div>
                <h3>Telefon</h3>
                <p><a href="tel:+905551234567"><?= SITE_PHONE ?></a></p>
                <a href="https://wa.me/905551234567" target="_blank" class="cic-link">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
            </div>
            <div class="contact-info-card" data-aos="fade-up" data-aos-delay="200">
                <div class="cic-icon" style="--c:#6C5CE7;"><i class="fas fa-envelope"></i></div>
                <h3>E-posta</h3>
                <p><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
                <span class="cic-link">24 saat içinde yanıt</span>
            </div>
            <div class="contact-info-card" data-aos="fade-up" data-aos-delay="300">
                <div class="cic-icon" style="--c:#FFB800;"><i class="fas fa-clock"></i></div>
                <h3>Çalışma Saatleri</h3>
                <p>Pzt–Cum: 09:00 – 19:00<br>Cumartesi: 09:00 – 17:00</p>
                <span class="cic-link">Pazar: Kapalı</span>
            </div>
        </div>
    </div>
</section>

<!-- Forms + Map -->
<section class="section" id="randevu">
    <div class="container">
        <div class="contact-main-grid">

            <!-- Randevu Formu -->
            <div data-aos="fade-right">
                <div class="contact-form-card" id="randevuForm">
                    <div class="contact-form-tabs">
                        <button class="ctab active" data-tab="randevu">
                            <i class="fas fa-calendar-check"></i> Randevu Al
                        </button>
                        <button class="ctab" data-tab="iletisim">
                            <i class="fas fa-envelope"></i> Mesaj Gönder
                        </button>
                    </div>

                    <!-- Randevu Tab -->
                    <div class="ctab-content active" id="tab-randevu">
                        <form id="appointmentForm" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                            <div class="form-group">
                                <label>Ad Soyad *</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="ad_soyad" placeholder="Adınız soyadınız" required>
                                </div>
                                <span class="form-error"></span>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Telefon *</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-phone-alt"></i>
                                        <input type="tel" name="telefon" placeholder="05XX XXX XX XX" required>
                                    </div>
                                    <span class="form-error"></span>
                                </div>
                                <div class="form-group">
                                    <label>E-posta</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-envelope"></i>
                                        <input type="email" name="email" placeholder="ornek@mail.com">
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Tarih *</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-calendar"></i>
                                        <input type="date" name="tarih" required min="<?= date('Y-m-d') ?>">
                                    </div>
                                    <span class="form-error"></span>
                                </div>
                                <div class="form-group">
                                    <label>Saat *</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-clock"></i>
                                        <input type="time" name="saat" required min="09:00" max="19:00">
                                    </div>
                                    <span class="form-error"></span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Tedavi *</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-tooth"></i>
                                    <select name="hizmet" required>
                                        <option value="">Tedavi seçiniz</option>
                                        <?php foreach($hizmetler as $h): ?>
                                        <option value="<?= htmlspecialchars($h['baslik']) ?>"><?= htmlspecialchars($h['baslik']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <span class="form-error"></span>
                            </div>
                            <div class="form-group">
                                <label>Notlar</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-comment"></i>
                                    <textarea name="notlar" rows="3" placeholder="Belirtmek istediğiniz herhangi bir şey..."></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">
                                <span class="btn-text"><i class="fas fa-calendar-check"></i> Randevu Oluştur</span>
                                <span class="btn-loader"><i class="fas fa-spinner fa-spin"></i> Gönderiliyor...</span>
                            </button>
                            <div class="form-success" id="formSuccess" style="display:none;">
                                <i class="fas fa-check-circle"></i>
                                <h4>Randevunuz Alındı!</h4>
                                <p>En kısa sürede sizi arayacağız.</p>
                            </div>
                        </form>
                    </div>

                    <!-- İletişim Tab -->
                    <div class="ctab-content" id="tab-iletisim">
                        <form id="contactForm" novalidate>
                            <div class="form-group">
                                <label>Ad Soyad *</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="ad_soyad" placeholder="Adınız soyadınız" required>
                                </div>
                                <span class="form-error"></span>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>E-posta *</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-envelope"></i>
                                        <input type="email" name="email" placeholder="ornek@mail.com" required>
                                    </div>
                                    <span class="form-error"></span>
                                </div>
                                <div class="form-group">
                                    <label>Telefon</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-phone-alt"></i>
                                        <input type="tel" name="telefon" placeholder="05XX XXX XX XX">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Konu</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-tag"></i>
                                    <input type="text" name="konu" placeholder="Mesajınızın konusu">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Mesaj *</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-comment-alt"></i>
                                    <textarea name="mesaj" rows="5" placeholder="Mesajınızı yazın..." required></textarea>
                                </div>
                                <span class="form-error"></span>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">
                                <span class="btn-text"><i class="fas fa-paper-plane"></i> Mesaj Gönder</span>
                                <span class="btn-loader"><i class="fas fa-spinner fa-spin"></i> Gönderiliyor...</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Map & Extra Info -->
            <div data-aos="fade-left">
                <div class="map-wrapper">
                    <div class="map-placeholder">
                        <i class="fas fa-map-marked-alt"></i>
                        <span>Harita Yükleniyor...</span>
                        <small><?= SITE_ADDRESS ?></small>
                    </div>
                    <!-- Replace with actual embed:
                    <iframe src="https://maps.google.com/maps?..." frameborder="0" ...></iframe>
                    -->
                </div>
                <div class="contact-extra">
                    <div class="contact-extra-item">
                        <i class="fas fa-bus"></i>
                        <div>
                            <strong>Toplu Taşıma</strong>
                            <p>Metro M2 Yenikapı - Hacıosman hattı, X durağı (5 dk yürüyüş)</p>
                        </div>
                    </div>
                    <div class="contact-extra-item">
                        <i class="fas fa-car"></i>
                        <div>
                            <strong>Otopark</strong>
                            <p>Klinik yanında ücretsiz otopark mevcuttur</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
.contact-info-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:20px; }
.contact-info-card {
    background:var(--white); border:1.5px solid var(--border); border-radius:var(--radius-xl);
    padding:32px 26px; text-align:center; transition:var(--transition);
}
.contact-info-card:hover { box-shadow:var(--shadow-lg); border-color:var(--primary); transform:translateY(-4px); }
.cic-icon {
    width:64px; height:64px; border-radius:50%;
    background:linear-gradient(135deg,rgba(0,217,255,0.12) 0%,rgba(108,92,231,0.12) 100%);
    display:flex; align-items:center; justify-content:center;
    font-size:1.6rem; color:var(--c,var(--primary));
    margin:0 auto 18px;
    border:2px solid rgba(0,217,255,0.2);
}
.contact-info-card h3 { font-size:1.05rem; font-weight:700; color:var(--dark); margin-bottom:8px; }
.contact-info-card p  { color:var(--text-light); font-size:0.9rem; line-height:1.65; margin-bottom:12px; }
.cic-link { color:var(--primary); font-size:0.85rem; font-weight:600; display:inline-flex; align-items:center; gap:6px; }
.contact-main-grid { display:grid; grid-template-columns:1fr 1fr; gap:48px; align-items:start; }
.contact-form-card { background:var(--white); border-radius:var(--radius-2xl); border:1.5px solid var(--border); overflow:hidden; }
.contact-form-tabs { display:flex; border-bottom:1.5px solid var(--border); }
.ctab {
    flex:1; display:flex; align-items:center; justify-content:center; gap:8px;
    padding:18px; background:none; border:none; font-family:inherit;
    font-size:0.9rem; font-weight:600; color:var(--text-light); cursor:pointer;
    transition:var(--transition-fast); border-bottom:3px solid transparent; margin-bottom:-1.5px;
}
.ctab.active { color:var(--primary); border-bottom-color:var(--primary); }
.ctab-content { display:none; padding:32px; }
.ctab-content.active { display:block; }
.map-wrapper {
    border-radius:var(--radius-xl); overflow:hidden; height:320px; margin-bottom:20px;
    border:1.5px solid var(--border);
}
.map-placeholder {
    width:100%; height:100%;
    background:linear-gradient(135deg,var(--light) 0%,#e8edf5 100%);
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    gap:10px; color:var(--text-muted);
}
.map-placeholder i { font-size:3rem; color:var(--primary); }
.map-placeholder span { font-weight:600; color:var(--dark); }
.map-placeholder small { font-size:0.82rem; max-width:260px; text-align:center; line-height:1.5; }
.map-wrapper iframe { width:100%; height:100%; border:none; }
.contact-extra { display:flex; flex-direction:column; gap:16px; }
.contact-extra-item { display:flex; gap:16px; align-items:flex-start; padding:16px; background:var(--light); border-radius:var(--radius-lg); }
.contact-extra-item i { font-size:1.3rem; color:var(--primary); flex-shrink:0; margin-top:2px; }
.contact-extra-item strong { display:block; color:var(--dark); font-size:0.9rem; margin-bottom:4px; }
.contact-extra-item p { color:var(--text-light); font-size:0.85rem; line-height:1.55; }
@media(max-width:768px){ .contact-main-grid{grid-template-columns:1fr;} }
</style>

<script>
// Tab switching
document.querySelectorAll('.ctab').forEach(tab => {
    tab.addEventListener('click', () => {
        const target = tab.dataset.tab;
        document.querySelectorAll('.ctab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.ctab-content').forEach(c => c.classList.remove('active'));
        tab.classList.add('active');
        document.getElementById('tab-' + target)?.classList.add('active');
    });
});
</script>

<?php include '../includes/footer.php'; ?>
