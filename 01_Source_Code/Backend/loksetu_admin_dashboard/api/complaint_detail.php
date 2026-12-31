<?php
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../../config/bootstrap.php';

$officer = admin_require_api();
$pdo = Database::pdo();
$isHead = admin_is_head($officer);

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'id is required']);
    exit;
}

$stmt = $pdo->prepare(
    "SELECT c.*,
            cat.code AS category_code, cat.name_en AS category_name_en,
            cat.name_hi AS category_name_hi, cat.name_mr AS category_name_mr,
            cat.icon_name AS category_icon,
            dep.name_en AS department_name,
            o.full_name AS officer_name, o.designation AS officer_designation,
            cz.full_name AS citizen_name, cz.mobile_number AS citizen_mobile,
            cz.village AS citizen_village, cz.taluka AS citizen_taluka,
            cz.district AS citizen_district
     FROM complaints c
     LEFT JOIN complaint_categories cat ON cat.id = c.category_id
     LEFT JOIN departments dep ON dep.id = c.department_id
     LEFT JOIN officers o ON o.id = c.assigned_officer_id
     LEFT JOIN citizens cz ON cz.id = c.citizen_id
     WHERE c.id = :id
     LIMIT 1"
);
$stmt->execute([':id' => $id]);
$c = $stmt->fetch();

if (!$c) {
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Complaint not found']);
    exit;
}

if (!$isHead && (int)$c['department_id'] !== (int)$officer['department_id']) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Not allowed']);
    exit;
}

$attStmt = $pdo->prepare(
    "SELECT id, file_type, file_path, original_name, mime_type, file_size, created_at
     FROM complaint_attachments
     WHERE complaint_id = :id
     ORDER BY id ASC"
);
$attStmt->execute([':id' => $id]);
$attachments = $attStmt->fetchAll();

$hisStmt = $pdo->prepare(
    "SELECT h.id, h.status, h.remark, h.updated_by_type, h.updated_by_id, h.created_at,
            o.full_name AS officer_name
     FROM complaint_status_history h
     LEFT JOIN officers o ON o.id = h.updated_by_id AND h.updated_by_type = 'officer'
     WHERE h.complaint_id = :id
     ORDER BY h.created_at ASC, h.id ASC"
);
$hisStmt->execute([':id' => $id]);
$history = $hisStmt->fetchAll();

$historyOut = [];
foreach ($history as $h) {
    $historyOut[] = [
        'id' => (int)$h['id'],
        'status' => $h['status'],
        'remark' => $h['remark'],
        'updated_by_type' => $h['updated_by_type'],
        'officer_name' => $h['officer_name'],
        'created_at' => $h['created_at'],
    ];
}

$attOut = [];
foreach ($attachments as $a) {
    $attOut[] = [
        'id' => (int)$a['id'],
        'file_type' => $a['file_type'],
        'file_path' => $a['file_path'],
        'original_name' => $a['original_name'],
        'mime_type' => $a['mime_type'],
        'file_size' => (int)$a['file_size'],
    ];
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'success' => true,
    'data' => [
        'id' => (int)$c['id'],
        'complaint_number' => $c['complaint_number'],
        'title' => $c['title'],
        'description_original' => $c['description_original'],
        'description_formatted' => $c['ai_formatted_description'] ?? null,
        'description_en' => $c['description_en'] ?? null,
        'status' => $c['status'],
        'priority' => $c['priority'] ?? 'medium',
        'location_text' => $c['location_text'],
        'created_at' => $c['created_at'],
        'updated_at' => $c['updated_at'],
        'resolved_at' => $c['resolved_at'] ?? null,
        'category' => [
            'code' => $c['category_code'],
            'name_en' => $c['category_name_en'],
            'name_hi' => $c['category_name_hi'],
            'name_mr' => $c['category_name_mr'],
            'icon_name' => $c['category_icon'],
        ],
        'department' => $c['department_name'],
        'officer' => $c['officer_name'] ? [
            'id' => (int)$c['assigned_officer_id'],
            'name' => $c['officer_name'],
            'designation' => $c['officer_designation'],
        ] : null,
        'citizen' => [
            'name' => $c['citizen_name'],
            'mobile' => $c['citizen_mobile'],
            'village' => $c['citizen_village'],
            'taluka' => $c['citizen_taluka'],
            'district' => $c['citizen_district'],
        ],
        'attachments' => $attOut,
        'history' => $historyOut,
    ],
]);