<?php
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../../config/bootstrap.php';

$officer = admin_require_api();
$pdo = Database::pdo();
$isHead = admin_is_head($officer);

$status = trim((string)($_GET['status'] ?? ''));
$search = trim((string)($_GET['q'] ?? ''));
$deptId = isset($_GET['department_id']) ? (int)$_GET['department_id'] : 0;

$where = [];
$params = [];

if (!$isHead) {
    $where[] = 'c.department_id = :dep';
    $params[':dep'] = $officer['department_id'];
} elseif ($deptId > 0) {
    $where[] = 'c.department_id = :dep';
    $params[':dep'] = $deptId;
}

if ($status !== '' && $status !== 'all') {
    $where[] = 'c.status = :status';
    $params[':status'] = $status;
}

if ($search !== '') {
    $where[] = '(c.complaint_number LIKE :q OR c.title LIKE :q OR c.description_original LIKE :q)';
    $params[':q'] = '%' . $search . '%';
}

$whereSql = empty($where) ? '' : (' WHERE ' . implode(' AND ', $where));

$sql = "SELECT
            c.complaint_number, c.title,
            COALESCE(c.ai_formatted_description, c.description_original) AS description,
            c.status, c.priority, c.location_text, c.created_at,
            cat.name_en AS category_name,
            dep.name_en AS department_name,
            o.full_name AS officer_name
        FROM complaints c
        LEFT JOIN complaint_categories cat ON cat.id = c.category_id
        LEFT JOIN departments dep ON dep.id = c.department_id
        LEFT JOIN officers o ON o.id = c.assigned_officer_id
        $whereSql
        ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$filename = "complaints_export_" . date('Y-m-d_His') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// Add UTF-8 BOM so Excel opens Hindi/Marathi characters correctly
fputs($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Header row
fputcsv($output, [
    'Complaint Number', 'Title', 'Description', 'Category', 
    'Department', 'Assigned Officer', 'Status', 'Priority', 
    'Location', 'Created At'
]);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['complaint_number'],
        $row['title'],
        $row['description'],
        $row['category_name'] ?: 'N/A',
        $row['department_name'] ?: 'N/A',
        $row['officer_name'] ?: 'Unassigned',
        $row['status'],
        $row['priority'],
        $row['location_text'],
        $row['created_at']
    ]);
}

fclose($output);
exit;