<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$ad_soyad = sanitize($_POST['ad_soyad'] ?? '');
$email    = sanitize($_POST['email']    ?? '');
$telefon  = sanitize($_POST['telefon']  ?? '');
$konu     = sanitize($_POST['konu']     ?? '');
$mesaj    = sanitize($_POST['mesaj']    ?? '');

if (empty($ad_soyad) || strlen($ad_soyad) < 2) {
    echo json_encode(['success' => false, 'message' => 'Ad soyad zorunludur.']);
    exit;
}

if (empty($email) || !validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Geçerli bir e-posta adresi giriniz.']);
    exit;
}

if (empty($mesaj) || strlen($mesaj) < 10) {
    echo json_encode(['success' => false, 'message' => 'Mesaj en az 10 karakter olmalıdır.']);
    exit;
}

$db   = (new Database())->getConnection();
$stmt = $db->prepare("
    INSERT INTO iletisim_mesajlari (ad_soyad, email, telefon, konu, mesaj)
    VALUES (?, ?, ?, ?, ?)
");

try {
    $stmt->execute([$ad_soyad, $email, $telefon, $konu, $mesaj]);
    echo json_encode(['success' => true, 'message' => 'Mesajınız başarıyla gönderildi.']);
} catch (PDOException $e) {
    error_log('İletişim hatası: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Mesaj gönderilirken hata oluştu.']);
}
?>
