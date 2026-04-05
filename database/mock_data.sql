USE dental_clinic;
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET character_set_connection=utf8mb4;

-- Ekip verilerini sil ve yeniden ekle (resimli)
DELETE FROM ekip;
INSERT INTO ekip (ad_soyad, unvan, uzmanlik, biyografi, resim, sosyal_medya, sira) VALUES
(
  'Dr. Ayşe Kaya',
  'Ortodonti Uzmanı',
  'Ortodonti, Şeffaf Plak (Invisalign), Dişeti Tedavisi',
  'Ankara Üniversitesi Diş Hekimliği Fakültesi''nden mezun olan Dr. Ayşe Kaya, İstanbul''da 15 yıldır ortodonti alanında çalışmaktadır. Harvard Dental School''da ileri ortodonti eğitimi alan Dr. Kaya, Invisalign Platinum sertifikalıdır. Binlerce hastasına sağlıklı ve güzel gülüşler kazandırmıştır.',
  '../assets/images/team-1.svg',
  '{"instagram":"#","linkedin":"#"}',
  1
),
(
  'Dr. Mehmet Özkan',
  'İmplantoloji Uzmanı',
  'Dental İmplant, Kemik Greftleme, Sinüs Lifting',
  'İstanbul Üniversitesi mezunu olan Dr. Mehmet Özkan, implant cerrahisi alanında Almanya''da uzmanlaşmıştır. ITI Fellow unvanına sahip olan Dr. Özkan, yıllık 500''ün üzerinde implant operasyonu gerçekleştirmektedir. Nobel Biocare ve Straumann sertifikalı implantolog.',
  '../assets/images/team-2.svg',
  '{"instagram":"#","linkedin":"#"}',
  2
),
(
  'Dr. Selin Demir',
  'Estetik Diş Hekimi',
  'Gülüş Tasarımı, Veneer, Zirkonyum Kaplama, Bleaching',
  'Ege Üniversitesi mezunu Dr. Selin Demir, dijital gülüş tasarımı ve estetik diş hekimliği alanında Avrupa''nın önde gelen kliniklerinde eğitim almıştır. Gerçekleştirdiği Hollywood Smile vakaları sosyal medyada binlerce beğeni almaktadır.',
  '../assets/images/team-3.svg',
  '{"instagram":"#","linkedin":"#"}',
  3
),
(
  'Dr. Can Yıldız',
  'Pedodonti Uzmanı',
  'Çocuk Diş Hekimliği, Koruyucu Diş Hekimliği, Sedasyon',
  'Marmara Üniversitesi Pedodonti bölümünden uzman unvanıyla mezun olan Dr. Can Yıldız, çocuk hastalarda diş korkusunu ortadan kaldıran oyun tabanlı tedavi yöntemleri uygulamaktadır. 0-14 yaş arası tüm diş sağlığı sorunlarında uzman kadromuzla hizmetinizdeyiz.',
  '../assets/images/team-4.svg',
  '{"instagram":"#","linkedin":"#"}',
  4
);

-- Blog yazılarını güncelle (resimli + zengin içerik)
DELETE FROM blog;
INSERT INTO blog (baslik, ozet, icerik, resim, kategori, slug, yayinlanma_tarihi, goruntulenme) VALUES
(
  'Diş İmplantı Hakkında Bilmeniz Gereken Her Şey',
  'Diş implantları, eksik dişlerin en kalıcı ve estetik çözümüdür. Peki implant ne zaman gereklidir, süreci nasıl işler?',
  '<h2>Diş İmplantı Nedir?</h2><p>Dental implant, kaybedilen dişin kök kısmını taklit eden titanyumdan yapılmış bir vida sistemidir. Çene kemiğine yerleştirilen bu vida zamanla kemiğe kaynaşarak (osseointegrasyon) doğal dişle aynı işlevi görür.</p><h2>Kimler İmplant Yaptırabilir?</h2><p>Genel sağlık durumu iyi olan, çene kemiği yeterli gelişime sahip 18 yaş üstü bireyler implant yaptırabilir. Diyabet, osteoporoz gibi sistemik hastalıklar detaylı değerlendirme gerektirir.</p><h2>Tedavi Süreci Nasıl İşler?</h2><p>İmplant tedavisi genellikle 3 aşamadan oluşur: Cerrahi yerleştirme, osseointegrasyon beklenme süresi (3-6 ay) ve üst yapı (kron) uygulaması. Modern tekniklerle bazı vakalarda tek seansta geçici diş takılabilmektedir.</p><h2>Kaç Yıl Dayanır?</h2><p>Düzenli bakım ve kontrol ile implantlar ömür boyu kullanılabilir. Araştırmalar 20+ yıl sonrasında dahi %95 üzerinde başarı oranı bildirmektedir.</p>',
  '../assets/images/blog-1.svg',
  'implant',
  'dis-implanti-hakkinda-her-sey',
  DATE_SUB(NOW(), INTERVAL 5 DAY),
  342
),
(
  'Profesyonel Diş Beyazlatma: Evde ve Klinikte Fark Nedir?',
  'Beyaz dişler için doğru yöntemi seçmek önemli. Klinik beyazlatma ile evde uygulanan ürünler arasındaki temel farkları anlattık.',
  '<h2>Klinik Beyazlatma (Ofis Tipi)</h2><p>Yüksek konsantrasyonlu hidrojen peroksit jeli ve özel ışık sistemi ile gerçekleştirilen klinik beyazlatma, tek seansta 8 tona kadar beyazlatma sağlayabilmektedir. İşlem yaklaşık 60-90 dakika sürer.</p><h2>Ev Tipi Beyazlatma</h2><p>Diş hekiminizin hazırladığı kişiye özel plaklar ve daha düşük konsantrasyonlu jeller ile 2-4 haftalık ev uygulaması yapılır. Sonuçlar klinik yöntemle benzer olmakla birlikte daha uzun sürede elde edilir.</p><h2>Kalıcılık Ne Kadar?</h2><p>Klinik beyazlatma etkisi kahve, çay ve sigara tüketimine bağlı olarak 1-3 yıl arasında sürer. Yılda bir uygulanan touch-up seanslarıyla etki uzatılabilir.</p><h2>Kimler Yaptırmamalı?</h2><p>Hamileler, emziren anneler, 18 yaş altı bireyler ve aşırı dişeti çekilmesi olan hastalar beyazlatma yaptırmamalıdır.</p>',
  '../assets/images/blog-2.svg',
  'estetik',
  'profesyonel-dis-beyazlatma',
  DATE_SUB(NOW(), INTERVAL 12 DAY),
  218
),
(
  'Çocuklarda Diş Sağlığı: Ebeveynlere Kapsamlı Rehber',
  'Çocukluk çağında atılan sağlıklı temeller, ömür boyu güçlü dişlerin garantisidir. İşte dikkat etmeniz gereken her şey.',
  '<h2>İlk Diş Ne Zaman Çıkar?</h2><p>Bebeklerde ilk süt dişleri genellikle 6-10. aylarda çıkmaya başlar. 2-3 yaş arasında 20 süt dişinin tamamlanması beklenir. Bu dönemde diş fırçalamanın alışkanlık haline getirilmesi kritik önem taşır.</p><h2>Süt Dişleri Neden Önemli?</h2><p>Süt dişleri sadece çiğneme için değil, konuşma gelişimi ve kalıcı dişlere yer tutması açısından da hayati önem taşır. Erken çekilen süt dişleri ileride ortodontik sorunlara yol açabilir.</p><h2>Diş Çürüğünü Nasıl Önlerim?</h2><p>Günde 2 kez diş fırçalama, 2 yaş sonrası diş ipi kullanımı, şekerli gıdaları sınırlama ve 6 ayda bir diş hekimi kontrolü en etkili koruyucu önlemlerdir. Fissür örtücü uygulaması çürük riskini %80 azaltır.</p><h2>Ne Zaman İlk Ziyaret?</h2><p>İlk diş hekimi ziyareti ilk dişin çıkmasıyla birlikte, en geç 1 yaşında gerçekleştirilmelidir.</p>',
  '../assets/images/blog-3.svg',
  'cocuk',
  'cocuklarda-dis-sagligi-rehber',
  DATE_SUB(NOW(), INTERVAL 20 DAY),
  156
);

-- Galeri verilerini güncelle
DELETE FROM galeri;
INSERT INTO galeri (baslik, kategori, once_resim, sonra_resim, aciklama, sira) VALUES
('İmplant Vakası — Hasta A.K.', 'oncesi-sonrasi', '../assets/images/before.svg', '../assets/images/after.svg', '3 implant + zirkonyum kaplama ile tam gülüş yenileme', 1),
('Veneer Uygulaması — Hasta M.S.', 'oncesi-sonrasi', '../assets/images/before.svg', '../assets/images/after.svg', '10 adet porselen laminat veneer uygulaması', 2),
('Hollywood Smile — Hasta Z.Y.', 'oncesi-sonrasi', '../assets/images/before.svg', '../assets/images/after.svg', 'Tam gülüş tasarımı ve diş beyazlatma kombinasyonu', 3),
('İmplant Tedavisi Detay', 'diger', '../assets/images/gallery-1.svg', NULL, 'Titanyum implant ve zirkonyum kron uygulaması', 4),
('Hollywood Smile', 'diger', '../assets/images/gallery-2.svg', NULL, 'Veneer ve gülüş tasarımı vakası', 5),
('Ortodonti Vakası', 'diger', '../assets/images/gallery-3.svg', NULL, 'Şeffaf plak tedavisi ile diş hizalama', 6),
('Kliniğimiz', 'klinik', '../assets/images/klinik.svg', NULL, 'Modern diş ünitelerimiz ve dijital röntgen sistemimiz', 7),
('Ekipmanlarımız', 'klinik', '../assets/images/gallery-1.svg', NULL, 'CAD/CAM sistemi ile dijital diş üretimi', 8);

-- Randevu örnek verileri
INSERT INTO randevular (ad_soyad, telefon, email, tarih, saat, hizmet, notlar, durum) VALUES
('Zeynep Arslan', '0532 111 22 33', 'zeynep@email.com', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00', 'İmplant Tedavisi', 'Üst çenede 2 diş eksik', 'beklemede'),
('Kerem Şahin', '0544 222 33 44', 'kerem@email.com', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '14:30', 'Diş Beyazlatma', 'Kahve içimi fazla, ciddi sararlık var', 'onaylandi'),
('Fatma Çelik', '0555 333 44 55', '', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '11:00', 'Ortodonti', 'Invisalign hakkında bilgi almak istiyor', 'beklemede'),
('Ahmet Yılmaz', '0533 444 55 66', 'ahmet@email.com', DATE_ADD(CURDATE(), INTERVAL 4 DAY), '09:00', 'Kanal Tedavisi', 'Acil, çok şiddetli ağrı', 'onaylandi'),
('Merve Koc', '0541 555 66 77', '', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '15:00', 'Estetik Diş Hekimliği', 'Veneer fiyat bilgisi', 'beklemede'),
('Burak Demir', '0530 666 77 88', 'burak@email.com', DATE_SUB(CURDATE(), INTERVAL 2 DAY), '10:30', 'Protez Tedavileri', 'Tam protez kontrolü', 'onaylandi');

-- İletişim mesajları örneği
INSERT INTO iletisim_mesajlari (ad_soyad, email, telefon, konu, mesaj, okundu) VALUES
('Ayşe Toprak', 'ayse@email.com', '0532 999 00 11', 'Fiyat Bilgisi', 'Merhaba, implant tedavisi için fiyat öğrenmek istiyorum. Üst çenede 3 dişim eksik.', 0),
('Murat Keskin', 'murat@email.com', '', 'Randevu İptal', 'Yarınki randevumu iptal etmem gerekiyor, tekrar arayacağım.', 0),
('Elif Şen', 'elif@email.com', '0541 777 88 99', 'Genel Bilgi', 'Çocuğum için pedodonti randevusu almak istiyorum, 5 yaşında.', 1);
