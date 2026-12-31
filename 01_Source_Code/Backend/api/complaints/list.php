<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['GET', 'POST']);
$citizen = Auth::require_citizen();

$pdo = Database::pdo();

$stmt = $pdo->prepare(
    "SELECT c.id, c.complaint_number, c.title,
            c.description_original, c.description_en,
            c.category_id, c.department_id,
            c.status, c.location_text, c.created_at, c.updated_at, c.resolved_at,
            cat.code AS category_code,
            cat.name_en AS category_name_en,
            cat.name_hi AS category_name_hi,
            cat.name_mr AS category_name_mr,
            cat.icon_name AS category_icon
     FROM complaints c
     LEFT JOIN complaint_categories cat ON cat.id = c.category_id
     WHERE c.citizen_id = :cid
     ORDER BY c.created_at DESC"
);
$stmt->execute([':cid' => $citizen['id']]);
$rows = $stmt->fetchAll();

$items = [];
foreach ($rows as $r) {
    $desc = $r['description_en'];
    if ($desc === null || $desc === '') {
        $desc = $r['description_original'];
    }
    $items[] = [
        'id' => (int)$r['id'],
        'complaint_number' => $r['complaint_number'],
        'title' => $r['title'],
        'description' => $desc,
        'description_original' => $r['description_original'],
        'description_en' => $r['description_en'],
        'status' => $r['status'],
        'category' => [
            'id' => $r['category_id'] !== null ? (int)$r['category_id'] : null,
            'code' => $r['category_code'],
            'name' => [
                'en' => $r['category_name_en'],
                'hi' => $r['category_name_hi'],
                'mr' => $r['category_name_mr'],
            ],
            'icon_name' => $r['category_icon'],
        ],
        'location_text' => $r['location_text'],
        'created_at' => $r['created_at'],
        'updated_at' => $r['updated_at'],
        'resolved_at' => $r['resolved_at'],
    ];
}

ApiResponse::success(['complaints' => $items]);