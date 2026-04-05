-- ============================================
-- Premium Dental Clinic - Veritabanı Kurulum
-- ============================================

CREATE DATABASE IF NOT EXISTS dental_clinic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dental_clinic;

-- Randevular Tablosu
CREATE TABLE IF NOT EXISTS randevular (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100) NOT NULL,
    telefon VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    tarih DATE NOT NULL,
    saat TIME NOT NULL,
    hizmet VARCHAR(100),
    notlar TEXT,
    durum ENUM('beklemede', 'onaylandi', 'iptal') DEFAULT 'beklemede',
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tarih (tarih),
    INDEX idx_durum (durum)
) ENGINE=InnoDB;

-- Hizmetler Tablosu
CREATE TABLE IF NOT EXISTS hizmetler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    baslik VARCHAR(200) NOT NULL,
    aciklama TEXT,
    detay TEXT,
    fiyat DECIMAL(10,2),
    icon VARCHAR(100),
    resim VARCHAR(255),
    sira INT DEFAULT 0,
    aktif BOOLEAN DEFAULT TRUE,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Ekip Üyeleri
CREATE TABLE IF NOT EXISTS ekip (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100) NOT NULL,
    unvan VARCHAR(100),
    uzmanlik TEXT,
    biyografi TEXT,
    resim VARCHAR(255),
    sosyal_medya JSON,
    sira INT DEFAULT 0,
    aktif BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- Blog/Makaleler
CREATE TABLE IF NOT EXISTS blog (
    id INT AUTO_INCREMENT PRIMARY KEY,
    baslik VARCHAR(255) NOT NULL,
    ozet TEXT,
    icerik TEXT NOT NULL,
    resim VARCHAR(255),
    yazar_id INT,
    kategori VARCHAR(100),
    etiketler VARCHAR(255),
    goruntulenme INT DEFAULT 0,
    slug VARCHAR(255) UNIQUE,
    yayinlanma_tarihi DATETIME,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_kategori (kategori)
) ENGINE=InnoDB;

-- İletişim Mesajları
CREATE TABLE IF NOT EXISTS iletisim_mesajlari (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad_soyad VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefon VARCHAR(20),
    konu VARCHAR(200),
    mesaj TEXT NOT NULL,
    okundu BOOLEAN DEFAULT FALSE,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_okundu (okundu)
) ENGINE=InnoDB;

-- Galeri
CREATE TABLE IF NOT EXISTS galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    baslik VARCHAR(200),
    kategori ENUM('oncesi-sonrasi', 'klinik', 'ekip', 'diger') DEFAULT 'diger',
    once_resim VARCHAR(255),
    sonra_resim VARCHAR(255),
    aciklama TEXT,
    sira INT DEFAULT 0,
    aktif BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- Newsletter Aboneleri
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    aktif BOOLEAN DEFAULT TRUE,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Admin Kullanıcılar
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_adi VARCHAR(50) UNIQUE NOT NULL,
    sifre VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    ad_soyad VARCHAR(100),
    son_giris DATETIME,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Örnek Veriler
-- ============================================

INSERT INTO hizmetler (baslik, aciklama, detay, icon, sira) VALUES
('İmplant Tedavisi', 'Eksik dişleriniz için kalıcı ve estetik çözüm', 'Dental implant, kaybedilen dişin kök kısmını taklit eden, titanyumdan yapılmış bir vida sistemidir. Çene kemiğine yerleştirilen bu vida zamanla kemiğe kaynaşarak doğal dişle aynı işlevi görür.', 'tooth', 1),
('Diş Beyazlatma', 'Profesyonel diş beyazlatma ile gülüşünüze ışıltı', 'Ofis tipi beyazlatma yöntemiyle tek seansta 8 tona kadar beyazlatma sağlanabilmektedir. Uygulanan jel ve ışık sistemi ile güvenli ve etkili sonuçlar elde edilir.', 'star', 2),
('Ortodonti', 'Telsiz ve tel tedavileri ile düzgün dişler', 'Modern ortodonti tedavileri ile hem tel hem de şeffaf plak seçenekleri sunulmaktadır. Tedavi süresi ortalama 12-24 ay arasında değişmektedir.', 'align-center', 3),
('Estetik Diş Hekimliği', 'Hollywood smile ve estetik uygulamalar', 'Porselen kaplama, laminat veneer ve kompozit dolgularla kusursuz bir gülüş tasarımı yapılmaktadır. Dijital gülüş tasarımı ile tedavi öncesi sonucu görebilirsiniz.', 'smile', 4),
('Kanal Tedavisi', 'Ağrısız ve modern kanal tedavisi', 'Modern anestezi yöntemleri ile ağrısız kanal tedavisi uygulanmaktadır. Rotary sistemi ve apex locator cihazlarıyla tek seansta kanal tedavisi tamamlanabilmektedir.', 'shield-alt', 5),
('Protez Tedavileri', 'Sabit ve hareketli protez uygulamaları', 'Tam protez, bölümlü protez, sabit köprü ve zirkonyum kaplama seçenekleriyle eksiksiz dişlerinize kavuşabilirsiniz. Dijital ölçü sistemleriyle hassas üretim sağlanmaktadır.', 'teeth', 6);

INSERT INTO ekip (ad_soyad, unvan, uzmanlik, biyografi, sira) VALUES
('Dr. Ayşe Kaya', 'Diş Hekimi - Ortodonti Uzmanı', 'Ortodonti, Şeffaf Plak Tedavisi', 'Ankara Üniversitesi Diş Hekimliği Fakültesi mezunu olan Dr. Ayşe Kaya, 15 yıllık kariyer süresince binlerce hastaya ortodonti tedavisi uygulamıştır.', 1),
('Dr. Mehmet Özkan', 'Diş Hekimi - İmplantoloji Uzmanı', 'Dental İmplant, Kemik Greftleme', 'İstanbul Üniversitesi mezunu Dr. Mehmet Özkan, implant cerrahisi alanında uluslararası sertifikalara sahip bir uzmandır.', 2),
('Dr. Selin Demir', 'Diş Hekimi - Estetik Diş Hekimliği', 'Gülüş Tasarımı, Veneer, Bleaching', '12 yıllık deneyimi ile Dr. Selin Demir, estetik diş hekimliği alanında yüzlerce başarılı vaka gerçekleştirmiştir.', 3),
('Dr. Can Yıldız', 'Diş Hekimi - Pedodonti Uzmanı', 'Çocuk Diş Hekimliği, Koruyucu Diş Hekimliği', 'Çocuklara özel yaklaşımıyla tanınan Dr. Can Yıldız, oyun temelli tedavi yöntemleriyle çocukların diş hekimine olan korkusunu ortadan kaldırmaktadır.', 4);

INSERT INTO blog (baslik, ozet, icerik, kategori, slug, yayinlanma_tarihi) VALUES
('Diş İmplantı Hakkında Her Şey', 'Diş implantları, eksik dişlerin en kalıcı ve estetik çözümüdür.', '<p>Dental implantlar günümüzün en gelişmiş diş tedavi yöntemlerinden biridir...</p>', 'implant', 'dis-implanti-hakkinda-her-sey', NOW()),
('Beyaz Dişler İçin İpuçları', 'Evde ve profesyonel yöntemlerle dişlerinizi nasıl beyazlatabilirsiniz?', '<p>Dişlerin beyazlığı hem sağlık hem de estetik açıdan önemlidir...</p>', 'estetik', 'beyaz-disler-icin-ipuclari', NOW()),
('Çocuklarda Diş Sağlığı', 'Çocukların diş sağlığını korumak için ebeveynlere öneriler.', '<p>Çocukluk çağında diş sağlığının temelleri atılır...</p>', 'cocuk', 'cocuklarda-dis-sagligi', NOW());

INSERT INTO admin_users (kullanici_adi, sifre, email, ad_soyad) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@dentalclinic.com', 'Admin User');
-- Varsayılan şifre: password
