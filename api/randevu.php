<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$ad_soyad = sanitize($_POST['ad_soyad'] ?? '');
$telefon  = sanitize($_POST['telefon']  ?? '');
$email    = sanitize($_POST['email']    ?? '');
$tarih    = sanitize($_POST['tarih']    ?? '');
$saat     = sanitize($_POST['saat']     ?? '');
$hizmet   = sanitize($_POST['hizmet']   ?? '');
$notlar   = sanitize($_POST['notlar']   ?? '');

// Validation
if (empty($ad_soyad) || strlen($ad_soyad) < 3) {
    echo json_encode(['success' => false, 'message' => 'Ad soyad en az 3 karakter olmalıdır.']);
    exit;
}

if (empty($telefon) || !validatePhone($telefon)) {
    echo json_encode(['success' => false, 'message' => 'Geçerli bir telefon numarası giriniz.']);
    exit;
}

if (!empty($email) && !validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Geçerli bir e-posta adresi giriniz.']);
    exit;
}

if (empty($tarih) || strtotime($tarih) < strtotime(date('Y-m-d'))) {
    echo json_encode(['success' => false, 'message' => 'Geçerli bir randevu tarihi seçiniz.']);
    exit;
}

if (empty($saat)) {
    echo json_encode(['success' => false, 'message' => 'Randevu saati seçiniz.']);
    exit;
}

if (empty($hizmet)) {
    echo json_encode(['success' => false, 'message' => 'Lütfen bir tedavi seçiniz.']);
    exit;
}

// Check duplicate
$db = (new Database())->getConnection();

$check = $db->prepare("SELECT id FROM randevular WHERE telefon = ? AND tarih = ? AND durum != 'iptal'");
$check->execute([$telefon, $tarih]);
if ($check->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Bu tarih için zaten bir randevunuz mevcut.']);
    exit;
}

// Insert
$stmt = $db->prepare("
    INSERT INTO randevular (ad_soyad, telefon, email, tarih, saat, hizmet, notlar)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

try {
    $stmt->execute([$ad_soyad, $telefon, $email, $tarih, $saat, $hizmet, $notlar]);
    echo json_encode(['success' => true, 'message' => 'Randevunuz başarıyla oluşturuldu.']);
} catch (PDOException $e) {
    error_log('Randevu hatası: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Randevu oluşturulurken bir hata oluştu.']);
}
?>
