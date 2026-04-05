<?php
require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$email = sanitize($_POST['email'] ?? '');

if (empty($email) || !validateEmail($email)) {
    echo json_encode(['success' => false, 'message' => 'Geçerli bir e-posta adresi giriniz.']);
    exit;
}

$db = (new Database())->getConnection();

// Check existing
$check = $db->prepare("SELECT id, aktif FROM newsletter WHERE email = ?");
$check->execute([$email]);
$existing = $check->fetch();

if ($existing) {
    if ($existing['aktif']) {
        echo json_encode(['success' => false, 'message' => 'Bu e-posta zaten kayıtlı.']);
    } else {
        $db->prepare("UPDATE newsletter SET aktif = 1 WHERE email = ?")->execute([$email]);
        echo json_encode(['success' => true, 'message' => 'E-bülten aboneliğiniz yeniden aktif edildi.']);
    }
    exit;
}

$stmt = $db->prepare("INSERT INTO newsletter (email) VALUES (?)");
try {
    $stmt->execute([$email]);
    echo json_encode(['success' => true, 'message' => 'E-bülten aboneliğiniz başarıyla oluşturuldu.']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Bir hata oluştu.']);
}
?>
