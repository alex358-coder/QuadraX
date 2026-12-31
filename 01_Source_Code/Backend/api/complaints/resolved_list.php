<?php
declare(strict_types=1);
ini_set('display_errors', '0');
error_reporting(E_ALL);
require_once __DIR__ . '/../../config/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$citizenId = (int)($_GET['citizen_id'] ?? 0);
if ($citizenId <= 0) {
    echo json_encode(['success' => false, 'message' => 'citizen_id required']);
    exit;
}

$pdo = Database::pdo();

try {
    $cols = [];
    foreach ($pdo->query("SHOW COLUMNS FROM complaints")->fetchAll(PDO::FETCH_ASSOC) as $c) {
        $cols[$c['Field']] = true;
    }

    $select = ['id', 'complaint_number', 'title', 'status', 'created_at'];

    if (isset($cols['title_mr'])) $select[] = 'title_mr';
    if (isset($cols['title_hi'])) $select[] = 'title_hi';
    if (isset($cols['title_en'])) $select[] = 'title_en';
    if (isset($cols['location_text'])) $select[] = 'location_text';
    if (isset($cols['resolved_at'])) $select[] = 'resolved_at';
    else $select[] = 'updated_at AS resolved_at';

    $sql = "SELECT " . implode(', ', $select) . "
            FROM complaints
            WHERE citizen_id = :cid
              AND status = 'resolved'
            ORDER BY resolved_at DESC, id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cid' => $citizenId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as &$r) {
        if (!isset($r['title_mr'])) $r['title_mr'] = '';
        if (!isset($r['title_hi'])) $r['title_hi'] = '';
        if (!isset($r['title_en'])) $r['title_en'] = '';
        if (!isset($r['location_text'])) $r['location_text'] = '';
        if (!isset($r['resolved_at'])) $r['resolved_at'] = $r['created_at'] ?? null;
    }
    unset($r);

    echo json_encode([
        'success' => true,
        'total' => count($rows),
        'data' => $rows,
    ]);
} catch (Throwable $e) {
    error_log('[feedback_history] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Query failed', 'debug' => $e->getMessage()]);
}