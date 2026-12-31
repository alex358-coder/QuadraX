<?php
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../../config/bootstrap.php';

$officer = admin_require_api();
$pdo = Database::pdo();
$isHead = admin_is_head($officer);

$deptId = isset($_GET['department_id'])
    ? (int)$_GET['department_id']
    : 0;

$params = [];
$where = '';

if (!$isHead) {
    $where = " WHERE c.department_id = :dep ";
    $params[':dep'] = (int)$officer['department_id'];
} elseif ($deptId > 0) {
    $where = " WHERE c.department_id = :dep ";
    $params[':dep'] = $deptId;
}

$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN c.status = 'registered'
            THEN 1 ELSE 0 END) AS registered,
        SUM(CASE WHEN c.status = 'under_review'
            THEN 1 ELSE 0 END) AS under_review,
        SUM(CASE WHEN c.status = 'assigned'
            THEN 1 ELSE 0 END) AS assigned,
        SUM(CASE WHEN c.status = 'resolved'
            THEN 1 ELSE 0 END) AS resolved,
        SUM(CASE WHEN c.status = 'resolved_pending_confirmation'
            THEN 1 ELSE 0 END) AS pending_confirmation,
        SUM(CASE WHEN c.status = 'escalated'
            THEN 1 ELSE 0 END) AS escalated,
        SUM(CASE WHEN c.status = 'strict_action_issued'
            THEN 1 ELSE 0 END) AS strict_action,
        SUM(CASE WHEN c.status = 'closed'
            THEN 1 ELSE 0 END) AS closed,
        SUM(CASE WHEN c.needs_officer_review = 1
            AND c.reviewed_at IS NULL
            THEN 1 ELSE 0 END) AS review_pending
     FROM complaints c
     $where"
);

$stmt->execute($params);
$row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

$open = (int)($row['registered'] ?? 0)
      + (int)($row['under_review'] ?? 0)
      + (int)($row['assigned'] ?? 0);

$payload = [
    'role' => $officer['role'],
    'scope' => $isHead ? 'all' : 'department',
    'total' => (int)($row['total'] ?? 0),
    'open' => $open,
    'registered' => (int)($row['registered'] ?? 0),
    'under_review' => (int)($row['under_review'] ?? 0),
    'assigned' => (int)($row['assigned'] ?? 0),
    'resolved' => (int)($row['resolved'] ?? 0),
    'pending_confirmation' => (int)($row['pending_confirmation'] ?? 0),
    'escalated' => (int)($row['escalated'] ?? 0),
    'strict_action' => (int)($row['strict_action'] ?? 0),
    'closed' => (int)($row['closed'] ?? 0),
    'review_pending' => (int)($row['review_pending'] ?? 0),
];

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'success' => true,
    'data' => $payload
], JSON_UNESCAPED_UNICODE);