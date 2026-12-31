<?php
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../../config/bootstrap.php';

$officer = admin_require_api();
$pdo = Database::pdo();
$isHead = admin_is_head($officer);

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = min(50, max(10, (int)($_GET['per_page'] ?? 20)));
$offset = ($page - 1) * $perPage;

$status = trim((string)($_GET['status'] ?? ''));
$search = trim((string)($_GET['q'] ?? ''));
$deptId = isset($_GET['department_id'])
    ? (int)$_GET['department_id']
    : 0;

$where = [];
$params = [];

if (!$isHead) {
    $where[] = 'c.department_id = :dep';
    $params[':dep'] = (int)$officer['department_id'];
} elseif ($deptId > 0) {
    $where[] = 'c.department_id = :dep';
    $params[':dep'] = $deptId;
}

if ($status !== '' && $status !== 'all') {
    $where[] = 'c.status = :status';
    $params[':status'] = $status;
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

$whereSql = empty($where)
    ? ''
    : ' WHERE ' . implode(' AND ', $where);

$countStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM complaints c $whereSql"
);

$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();

$sql = "SELECT
            c.id,
            c.complaint_number,
            c.title,
            COALESCE(
                c.ai_formatted_description,
                c.description_original
            ) AS description,
            c.status,
            c.priority,
            c.created_at,
            c.updated_at,
            c.location_text,
            cat.code AS category_code,
            cat.name_en AS category_name_en,
            cat.name_hi AS category_name_hi,
            cat.name_mr AS category_name_mr,
            cat.icon_name AS category_icon,
            dep.name_en AS department_name,
            c.assigned_officer_id,
            o.full_name AS officer_name
        FROM complaints c
        LEFT JOIN complaint_categories cat
            ON cat.id = c.category_id
        LEFT JOIN departments dep
            ON dep.id = c.department_id
        LEFT JOIN officers o
            ON o.id = c.assigned_officer_id
        $whereSql
        ORDER BY c.created_at DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $k => $v) {
    $stmt->bindValue(
        $k,
        $v,
        is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$items = [];

$complaintIds = [];
foreach ($rows as $r) {
    $complaintIds[] = (int)$r['id'];
}

$attachmentsByComplaint = [];
if (!empty($complaintIds)) {
    $placeholders = implode(',', array_fill(0, count($complaintIds), '?'));
    $attStmt = $pdo->prepare(
        "SELECT
            id,
            complaint_id,
            file_type,
            file_path,
            original_name,
            mime_type,
            file_size
         FROM complaint_attachments
         WHERE complaint_id IN ($placeholders)
         ORDER BY id ASC"
    );
    $attStmt->execute($complaintIds);
    $attRows = $attStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($attRows as $a) {
        $cid = (int)$a['complaint_id'];
        if (!isset($attachmentsByComplaint[$cid])) {
            $attachmentsByComplaint[$cid] = [];
        }
        $attachmentsByComplaint[$cid][] = [
            'id' => (int)$a['id'],
            'file_type' => $a['file_type'],
            'file_path' => $a['file_path'],
            'original_name' => $a['original_name'],
            'mime_type' => $a['mime_type'],
            'file_size' => (int)$a['file_size'],
        ];
    }
}

foreach ($rows as $r) {
    $cid = (int)$r['id'];

    // Deadline = submitted date (created_at) + 15 days
    $deadline = null;
    if (!empty($r['created_at'])) {
        try {
            $deadline = (new DateTime($r['created_at']))
                ->modify('+15 days')
                ->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            $deadline = null;
        }
    }

    $items[] = [
        'id' => $cid,
        'complaint_number' => $r['complaint_number'],
        'title' => $r['title'],
        'description' => $r['description'],
        'status' => $r['status'],
        'priority' => $r['priority'] ?? 'medium',
        'created_at' => $r['created_at'],
        'deadline' => $deadline,
        'updated_at' => $r['updated_at'],
        'location_text' => $r['location_text'],
        'category' => [
            'code' => $r['category_code'],
            'name_en' => $r['category_name_en'],
            'name_hi' => $r['category_name_hi'],
            'name_mr' => $r['category_name_mr'],
            'icon_name' => $r['category_icon'],
        ],
        'department' => $r['department_name'],
        'assigned_officer' => $r['officer_name'],
        'attachments' => $attachmentsByComplaint[$cid] ?? [],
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