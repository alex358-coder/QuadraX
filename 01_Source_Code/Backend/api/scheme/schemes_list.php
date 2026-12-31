<?php
declare(strict_types=1);
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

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

$lang = strtolower(trim((string)($_GET['lang'] ?? 'en')));
if (!in_array($lang, ['en', 'hi', 'mr'], true)) {
    $lang = 'en';
}

$sql = "SELECT 
            id,
            COALESCE(NULLIF(title_$lang, ''), title_en) AS title,
            COALESCE(NULLIF(category_$lang, ''), category_en) AS category,
            COALESCE(NULLIF(who_can_apply_$lang, ''), who_can_apply_en) AS who_can_apply,
            COALESCE(NULLIF(description_$lang, ''), description_en) AS description,
            start_date,
            end_date,
            image_url
        FROM schemes
        WHERE is_active = 1
        ORDER BY id DESC";

try {
    $rows = $pdo->query($sql)->fetchAll();
    $items = [];
    foreach ($rows as $r) {
        $items[] = [
            'id' => (int)$r['id'],
            'title' => (string)($r['title'] ?? ''),
            'category' => (string)($r['category'] ?? ''),
            'who_can_apply' => (string)($r['who_can_apply'] ?? ''),
            'description' => (string)($r['description'] ?? ''),
            'start_date' => (string)($r['start_date'] ?? ''),
            'end_date' => (string)($r['end_date'] ?? ''),
            'image_url' => (string)($r['image_url'] ?? '')
        ];
    }
    echo json_encode([
        'success' => true,
        'message' => 'OK',
        'data' => $items
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Query failed']);
}