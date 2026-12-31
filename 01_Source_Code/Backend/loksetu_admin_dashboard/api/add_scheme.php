<?php
declare(strict_types=1);
ini_set('display_errors', '0');
error_reporting(E_ALL);
require_once __DIR__ . '/../includes/auth_guard.php';
$officer = admin_require_login();
header('Content-Type: application/json; charset=UTF-8');

$dbHost = 'localhost';
$dbName = 'dail_loksetudb';
$dbUser = 'dail_loksetudb';
$dbPass = 'loksetu';
try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit;
}

$titleEn = trim((string)($_POST['title_en'] ?? ''));
$categoryEn = trim((string)($_POST['category_en'] ?? ''));
$whoEn = trim((string)($_POST['who_can_apply_en'] ?? ''));
$descEn = trim((string)($_POST['description_en'] ?? ''));
$startDate = trim((string)($_POST['start_date'] ?? ''));
$endDate = trim((string)($_POST['end_date'] ?? ''));
$imageUrl = trim((string)($_POST['image_url'] ?? ''));

if ($titleEn === '' || $categoryEn === '' || $whoEn === '' || $startDate === '' || $endDate === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Required fields missing']);
    exit;
}

$uploadedUrl = '';
if (!empty($_FILES['image_file']) && is_array($_FILES['image_file'])) {
    $f = $_FILES['image_file'];
    if ((int)$f['error'] === UPLOAD_ERR_OK && is_uploaded_file($f['tmp_name'])) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $mime = mime_content_type($f['tmp_name']) ?: '';
        if (!isset($allowed[$mime])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Unsupported image type']);
            exit;
        }
        if ((int)$f['size'] > 5 * 1024 * 1024) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Image too large (max 5MB)']);
            exit;
        }
        $ext = $allowed[$mime];
        $dir = __DIR__ . '/../uploads/schemes';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $filename = 'scheme_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $dir . '/' . $filename;
        if (move_uploaded_file($f['tmp_name'], $target)) {
            $uploadedUrl = '/uploads/schemes/' . $filename;
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to save image']);
            exit;
        }
    }
}

if ($uploadedUrl !== '') {
    $imageUrl = $uploadedUrl;
}

$deepseekApiKey = getenv('DEEPSEEK_API_KEY') ?: 'YOUR_DEEPSEEK_API_KEY_HERE';
$deepseekUrl = 'https://api.deepseek.com/chat/completions';

$prompt = "Translate the following Indian government scheme details into clean, structured Hindi and Marathi. Keep the meaning accurate. Return strict JSON only with keys: title_hi, title_mr, category_hi, category_mr, who_can_apply_hi, who_can_apply_mr, description_hi, description_mr.\n\n"
        . "title_en: $titleEn\n"
        . "category_en: $categoryEn\n"
        . "who_can_apply_en: $whoEn\n"
        . "description_en: $descEn";

$payload = json_encode([
    'model' => 'deepseek-chat',
    'messages' => [
        ['role' => 'system', 'content' => 'You are a precise translator for Indian government schemes. Output valid JSON only.'],
        ['role' => 'user', 'content' => $prompt]
    ],
    'temperature' => 0.2,
    'response_format' => ['type' => 'json_object']
]);

$ch = curl_init($deepseekUrl);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $deepseekApiKey
    ],
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_TIMEOUT => 30
]);
$resp = curl_exec($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$translated = null;
if ($resp && $httpCode >= 200 && $httpCode < 300) {
    $json = json_decode($resp, true);
    $content = $json['choices'][0]['message']['content'] ?? null;
    if ($content) {
        $translated = json_decode($content, true);
    }
}

if (!is_array($translated)) {
    $translated = [
        'title_hi' => $titleEn,
        'title_mr' => $titleEn,
        'category_hi' => $categoryEn,
        'category_mr' => $categoryEn,
        'who_can_apply_hi' => $whoEn,
        'who_can_apply_mr' => $whoEn,
        'description_hi' => $descEn,
        'description_mr' => $descEn,
    ];
}

$titleHi = (string)($translated['title_hi'] ?? $titleEn);
$titleMr = (string)($translated['title_mr'] ?? $titleEn);
$catHi = (string)($translated['category_hi'] ?? $categoryEn);
$catMr = (string)($translated['category_mr'] ?? $categoryEn);
$whoHi = (string)($translated['who_can_apply_hi'] ?? $whoEn);
$whoMr = (string)($translated['who_can_apply_mr'] ?? $whoEn);
$descHi = (string)($translated['description_hi'] ?? $descEn);
$descMr = (string)($translated['description_mr'] ?? $descEn);

try {
    $stmt = $pdo->prepare("INSERT INTO schemes 
        (title_en, title_hi, title_mr, category_en, category_hi, category_mr, who_can_apply_en, who_can_apply_hi, who_can_apply_mr, description_en, description_hi, description_mr, start_date, end_date, image_url, created_by)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
        $titleEn, $titleHi, $titleMr,
        $categoryEn, $catHi, $catMr,
        $whoEn, $whoHi, $whoMr,
        $descEn, $descHi, $descMr,
        $startDate, $endDate,
        $imageUrl !== '' ? $imageUrl : null,
        (int)($officer['id'] ?? 0)
    ]);
    echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId(), 'image_url' => $imageUrl]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database insert failed']);
}