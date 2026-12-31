<?php
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../../config/bootstrap.php';

$officer = admin_require_api();
$pdo = Database::pdo();
$isHead = admin_is_head($officer);

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = min(50, max(10, (int)($_GET['per_page'] ?? 20)));
$offset = ($page - 1) * $perPage;

$search = trim((string)($_GET['q'] ?? ''));
$deptId = isset($_GET['department_id'])
    ? (int)$_GET['department_id']
    : 0;

$where = [];
$params = [];

// Strict action = status 'assigned' AND deadline (created_at + 15 days) has passed
$where[] = "c.status = 'assigned'";
$where[] = "c.created_at <= DATE_SUB(NOW(), INTERVAL 15 DAY)";

if (!$isHead) {
    $where[] = 'c.department_id = :dep';
    $params[':dep'] = (int)$officer['department_id'];
} elseif ($deptId > 0) {
    $where[] = 'c.department_id = :dep';
    $params[':dep'] = $deptId;
}

if ($search !== '') {
    $where[] = '(
        c.complaint_number LIKE :q_number
        OR c.title LIKE :q_title
        OR c.description_original LIKE :q_description
    )';
    $params[':q_number'] = '%' . $search . '%';
    $params[':q_title'] = '%' . $search . '%';
    $params[':q_description'] = '%' . $search . '%';
}

$whereSql = ' WHERE ' . implode(' AND ', $where);

$countStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM complaints c $whereSql"
);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();

$sql = "SELECT
            c.id,
            c.complaint_number,
            c.title,
            c.status,
            c.created_at,
            c.updated_at,
            dep.name_en AS department_name
        FROM complaints c
        LEFT JOIN departments dep
            ON dep.id = c.department_id
        $whereSql
        ORDER BY c.created_at ASC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$items = [];
foreach ($rows as $r) {
    $deadline = null;
    $daysOverdue = null;
    if (!empty($r['created_at'])) {
        try {
            $created = new DateTime($r['created_at']);
            $deadlineDt = (clone $created)->modify('+15 days');
            $deadline = $deadlineDt->format('Y-m-d H:i:s');

            $today = new DateTime('today');
            $dlDay = new DateTime($deadlineDt->format('Y-m-d'));
            $diff = (int)$today->diff($dlDay)->format('%r%a');
            // diff is negative when deadline is in the past
            $daysOverdue = $diff < 0 ? abs($diff) : 0;
        } catch (Exception $e) {
            // leave null
        }
    }

    $items[] = [
        'id' => (int)$r['id'],
        'complaint_number' => $r['complaint_number'],
        'title' => $r['title'],
        'status' => $r['status'],
        'created_at' => $r['created_at'],
        'updated_at' => $r['updated_at'],
        'deadline' => $deadline,
        'days_overdue' => $daysOverdue,
        'department' => $r['department_name'],
    ];
}

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'success' => true,
    'data' => [
        'items' => $items,
        'page' => $page,
        'per_page' => $perPage,
        'total' => $total,
        'total_pages' => (int)ceil($total / $perPage),
    ],
], JSON_UNESCAPED_UNICODE);