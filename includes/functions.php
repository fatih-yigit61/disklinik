<?php
function getHizmetler($db, $limit = null) {
    $sql = "SELECT * FROM hizmetler WHERE aktif = 1 ORDER BY sira ASC";
    if ($limit) $sql .= " LIMIT " . (int)$limit;
    $stmt = $db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getEkip($db) {
    $stmt = $db->prepare("SELECT * FROM ekip WHERE aktif = 1 ORDER BY sira ASC");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getBlogYazilari($db, $limit = null, $kategori = null) {
    $sql = "SELECT * FROM blog WHERE yayinlanma_tarihi <= NOW()";
    $params = [];
    if ($kategori) {
        $sql .= " AND kategori = ?";
        $params[] = $kategori;
    }
    $sql .= " ORDER BY yayinlanma_tarihi DESC";
    if ($limit) $sql .= " LIMIT " . (int)$limit;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getGaleri($db, $kategori = null) {
    $sql = "SELECT * FROM galeri WHERE aktif = 1";
    $params = [];
    if ($kategori) {
        $sql .= " AND kategori = ?";
        $params[] = $kategori;
    }
    $sql .= " ORDER BY sira ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getRandevuSayisi($db, $durum = null) {
    $sql = "SELECT COUNT(*) as sayi FROM randevular";
    $params = [];
    if ($durum) {
        $sql .= " WHERE durum = ?";
        $params[] = $durum;
    }
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch()['sayi'];
}

function getMesajSayisi($db) {
    $stmt = $db->prepare("SELECT COUNT(*) as sayi FROM iletisim_mesajlari WHERE okundu = 0");
    $stmt->execute();
    return $stmt->fetch()['sayi'];
}

function formatDate($date) {
    $months = ['', 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran',
               'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    $ts = strtotime($date);
    return date('d', $ts) . ' ' . $months[date('n', $ts)] . ' ' . date('Y', $ts);
}

function slugify($text) {
    $search  = ['ç','ğ','ı','İ','ö','ş','ü','Ç','Ğ','Ö','Ş','Ü',' '];
    $replace = ['c','g','i','i','o','s','u','c','g','o','s','u','-'];
    $text = str_replace($search, $replace, $text);
    $text = strtolower(preg_replace('/[^a-z0-9\-]/', '', $text));
    return trim($text, '-');
}
?>
