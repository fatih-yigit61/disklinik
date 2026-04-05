<?php
require_once 'config/config.php';
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // Set charset for the connection session
    $db->exec("SET NAMES utf8mb4");

    echo "Veritabanı temizleniyor...<br>";
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");
    $db->exec("TRUNCATE TABLE hizmetler");
    $db->exec("TRUNCATE TABLE ekip");
    $db->exec("TRUNCATE TABLE blog");
    $db->exec("TRUNCATE TABLE galeri");
    $db->exec("TRUNCATE TABLE randevular");
    $db->exec("TRUNCATE TABLE iletisim_mesajlari");
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");

    echo "Hizmetler ekleniyor...<br>";
    $hizmetler = [
        ['İmplant Tedavisi', 'Eksik dişlerin en modern ve kalıcı çözümü.', 'Dental implantlar, titanyumdan üretilen ve çene kemiğine yerleştirilen yapay diş kökleridir. Doğal dişlerinizle aynı konforu ve estetiği sağlar.', 'tooth', 1],
        ['Gülüş Tasarımı', 'Size özel dijital gülüş tasarımı (Hollywood Smile).', 'Yüz hatlarınıza ve dudak yapınıza en uygun gülüşü dijital ortamda tasarlıyor ve porselen lamine veya zirkonyum uygulamalarıyla hayata geçiriyoruz.', 'smile', 2],
        ['Diş Beyazlatma', 'Tek seansta 8 tona kadar daha beyaz dişler.', 'Ofis tipi profesyonel beyazlatma sistemimizle dişlerinize zarar vermeden, kısa sürede ışıltılı bir beyazlık kazandırıyoruz.', 'star', 3],
        ['Ortodonti', 'Şeffaf plak (Invisalign) ve tel tedavileri.', 'Dişlerinizdeki çapraşıklıkları modern ortodontik yöntemlerle düzeltiyoruz. Şeffaf plaklar sayesinde tedavi süresince kimse tedavi olduğunuzu fark etmez.', 'align-center', 4],
        ['Çocuk Diş Hekimliği', 'Çocuklar için korkusuz ve eğlenceli muayene.', 'Pedodonti uzmanımız eşliğinde çocuklarımızın diş sağlığını koruyucu uygulamalarla (florür, fissür örtücü) güvence altına alıyoruz.', 'child', 5],
        ['Kanal Tedavisi', 'Ağrısız ve modern endodontik çözümler.', 'İleri teknoloji cihazlarımızla kanal tedavilerini ağrısız ve genellikle tek seansta tamamlayarak dişinizi kurtarıyoruz.', 'shield-alt', 6]
    ];

    $stmt = $db->prepare("INSERT INTO hizmetler (baslik, aciklama, detay, icon, sira) VALUES (?, ?, ?, ?, ?)");
    foreach ($hizmetler as $h) {
        $stmt->execute($h);
    }

    echo "Ekip ekleniyor...<br>";
    $ekip = [
        ['Dr. Ayşe Kaya', 'Ortodonti Uzmanı', 'Şeffaf Plak, Ortodontik Cerrahi', 'Ankara Üniversitesi mezunu olan Dr. Ayşe Kaya, 15 yıllık tecrübesiyle binlerce hastasına sağlıklı gülüşler kazandırmıştır.', 'assets/images/team-1.png', 1],
        ['Dr. Mehmet Özkan', 'İmploloji Uzmanı', 'Çene Cerrahisi, Dental İmplant', 'İstanbul Üniversitesi Diş Hekimliği Fakültesi mezunudur. İmplant cerrahisi alanındaki uluslararası çalışmalarıyla tanınmaktadır.', 'assets/images/team-2.png', 2],
        ['Dr. Selin Yılmaz', 'Estetik Diş Hekimi', 'Gülüş Tasarımı, Lamina Veneer', 'Hacettepe Üniversitesi mezunudur. Estetik diş hekimliği ve gülüş tasarımı konusunda uzmanlaşmıştır.', 'assets/images/team-3.png', 3],
        ['Dr. Can Aksoy', 'Pedodonti Uzmanı', 'Çocuk Diş Hekimliği, Koruyucu Tedavi', 'Çocukların diş doktoru korkusunu yenmeleri ve sağlıklı ağız yapısına sahip olmaları için çalışmaktadır.', 'assets/images/team-4.png', 4]
    ];

    $stmt = $db->prepare("INSERT INTO ekip (ad_soyad, unvan, uzmanlik, biyografi, resim, sira) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($ekip as $e) {
        $stmt->execute($e);
    }

    echo "Blog yazıları ekleniyor...<br>";
    $blog = [
        ['İmplant Sonrası Bakım Nasıl Olmalı?', 'İmplant tedavisi sonrası iyileşme sürecini hızlandıracak altın öneriler.', 'İmplant operasyonu sonrası ilk 24 saat çok önemlidir. Ağız hijyenine dikkat etmek ve hekiminizin önerdiği ilaçları düzenli kullanmak başarının anahtarıdır...', 'assets/images/blog-1.png', 'implant', 'implant-sonrasi-bakim', date('Y-m-d H:i:s')],
        ['Diş Beyazlatma Kalıcı Mıdır?', 'Diş beyazlatma işleminin ömrü ne kadardır ve nasıl uzatılır?', 'Profesyonel diş beyazlatma etkisi, beslenme alışkanlıklarınıza bağlı olarak 1-3 yıl arasında sürer. Çay, kahve ve sigara tüketimi bu süreyi kısaltabilir...', 'assets/images/treatments/beyazlatma-after.png', 'estetik', 'dis-beyazlatma-kalici-midir', date('Y-m-d H:i:s')]
    ];

    $stmt = $db->prepare("INSERT INTO blog (baslik, ozet, icerik, resim, kategori, slug, yayinlanma_tarihi) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($blog as $b) {
        $stmt->execute($b);
    }

    echo "Hizmetler ekleniyor...<br>";
    $hizmetler = [
        ['İmplant Tedavisi', 'Doğal dişlerinizin yerini alacak en sağlam ve kalıcı çözüm.', 'İmplant tedavisi, kaza veya diş çekimi sonucu kaybedilen dişlerin yerine, çene kemiğine yerleştirilen titanyum vidalar ile yapılan bir işlemdir. Uzman cerrahlarımız tarafından en modern teknolojiyle uygulanır.', 'tooth', 'assets/images/services/service-implant.png', 1, 15000],
        ['Diş Beyazlatma', 'Hayalinizdeki bembeyaz gülüşe tek seansta kavuşun.', 'Profesyonel diş beyazlatma sistemlerimizle, kahve, çay ve sigara lekelerinden arınmış, doğal ve çarpıcı bir beyazlığa sadece 45 dakikada kavuşabilirsiniz.', 'star', 'assets/images/services/service-whitening.png', 2, 4500],
        ['Ortodonti', 'Şeffaf plaklar ve estetik tellerle düzgün sıralanmış dişler.', 'Geleneksel metal tellerin yanı sıra Invisalign gibi şeffaf plak sistemleriyle, hayatınızı zorlaştırmadan dişlerinizi hizalıyoruz.', 'align-center', 'assets/images/services/service-ortho.png', 3, 25000],
        ['Estetik Diş Hekimliği', 'Gülüş tasarımı ve porselen lamine uygulamaları.', 'Veneer ve lamine uygulamalarıyla dişlerinizdeki şekil ve renk bozukluklarını düzeltiyor, size en uygun gülüş tasarımını dijital olarak planlıyoruz.', 'smile', 'assets/images/treatments/veneer-after.png', 4, 8000],
        ['Kanal Tedavisi', 'Kendi dişlerinizi korumak için en hassas yaklaşım.', 'Diş çekimini son çare olarak görüyoruz. Mikroskobik kanal tedavisi ile enfekte olmuş dişlerinizi kurtararak daha uzun yıllar kullanmanızı sağlıyoruz.', 'shield-alt', 'assets/images/clinic-hallway.png', 5, 3500],
        ['Çocuk Diş Hekimliği', 'Çocuklar için diş hekimliğini eğlenceli bir deneyime dönüştürüyoruz.', 'Pedodonti uzmanlarımızla çocuklarınızın ağız ve diş sağlığını korurken, onlara ömür boyu sürecek doğru bakım alışkanlıklarını kazandırıyoruz.', 'child', 'assets/images/clinic-consultation.png', 6, 2000]
    ];
    $stmt = $db->prepare("INSERT INTO hizmetler (baslik, aciklama, detay, icon, resim, sira, fiyat) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($hizmetler as $h) {
        $stmt->execute($h);
    }

    echo "Galeri ekleniyor...<br>";
    $galeri = [
        ['İmplant Sonrası Dönüşüm', 'Büyük değişim.', 'assets/images/treatments/implant-before.png', 'oncesi-sonrasi', 1, 'assets/images/treatments/implant-after.png'],
        ['Gülüş Tasarımı', 'Veneer uygulaması.', 'assets/images/treatments/veneer-before.png', 'oncesi-sonrasi', 2, 'assets/images/treatments/veneer-after.png'],
        ['Ortodonti Başarısı', 'Hizalanmış dişler.', 'assets/images/treatments/ortho-before.png', 'oncesi-sonrasi', 3, 'assets/images/treatments/ortho-after.png'],
        ['Beyazlatma Sonucu', 'Bembeyaz dişler.', 'assets/images/treatments/beyazlatma-before.png', 'oncesi-sonrasi', 4, 'assets/images/treatments/beyazlatma-after.png'],
        ['Modern Kliniğimiz', 'Resepsiyon alanı.', 'assets/images/clinic-about.png', 'klinik', 5, NULL],
        ['Tedavi Odası', 'Hijyenik ve konforlu.', 'assets/images/clinic-consultation.png', 'klinik', 6, NULL],
        ['Teknolojimiz', 'Dijital görüntüleme.', 'assets/images/blog-1.png', 'klinik', 7, NULL],
        ['Mutlu Hastamız', 'Gülümseyen anlar.', 'assets/images/gallery-1.png', 'hasta', 8, NULL]
    ];
    $stmt = $db->prepare("INSERT INTO galeri (baslik, aciklama, once_resim, kategori, sira, sonra_resim) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($galeri as $g) {
        $stmt->execute($g);
    }

    echo "Seeding başarıyla tamamlandı! <br>";
    echo "<a href='index.php'>Ana Sayfaya Dön</a>";

} catch (Exception $e) {
    echo "Hata: " . $e->getMessage();
}
?>
