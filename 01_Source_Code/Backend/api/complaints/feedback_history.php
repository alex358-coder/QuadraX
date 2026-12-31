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
    $stmt = $pdo->prepare("SELECT * FROM complaints WHERE citizen_id = :cid");
    $stmt->execute([':cid' => $citizenId]);
    $all = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $rows = [];
    foreach ($all as $r) {
        $st = strtolower((string)($r['status'] ?? ''));
        if ($st !== 'closed' && $st !== 'escalated') continue;

        $rows[] = [
            'id' => isset($r['id']) ? (int)$r['id'] : 0,
            'complaint_number' => $r['complaint_number'] ?? '',
            'title' => $r['title'] ?? '',
            'title_mr' => $r['title_mr'] ?? '',
            'title_hi' => $r['title_hi'] ?? '',
            'title_en' => $r['title_en'] ?? '',
            'location_text' => $r['location_text'] ?? '',
            'created_at' => $r['created_at'] ?? null,
            'resolved_at' => $r['resolved_at'] ?? ($r['updated_at'] ?? ($r['created_at'] ?? null)),
            'status' => $r['status'] ?? '',
        ];
    }

    usort($rows, function ($a, $b) {
        $ta = strtotime((string)($a['resolved_at'] ?? '')) ?: 0;
        $tb = strtotime((string)($b['resolved_at'] ?? '')) ?: 0;
        if ($ta === $tb) return ($b['id'] <=> $a['id']);
        return $tb <=> $ta;
    });

    echo json_encode([
        'success' => true,
        'total' => count($rows),
        'data' => $rows,
    ]);
} catch (Throwable $e) {
    error_log('[feedback_history] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Query failed',
        'debug' => $e->getMessage(),
    ]);
}