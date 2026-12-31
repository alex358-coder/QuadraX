<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['GET']);
Auth::require_citizen();

$pdo = Database::pdo();
$stmt = $pdo->prepare(
    "SELECT c.id, c.code, c.name_en, c.name_hi, c.name_mr, c.icon_name,
            c.default_department_id, d.code AS department_code
     FROM complaint_categories c
     LEFT JOIN departments d ON d.id = c.default_department_id
     WHERE c.is_active = 1
     ORDER BY c.sort_order ASC, c.id ASC"
);
$stmt->execute();
$rows = $stmt->fetchAll();

$categories = array_map(function ($r) {
    return [
        'id' => (int)$r['id'],
        'code' => $r['code'],
        'name_en' => $r['name_en'],
        'name_hi' => $r['name_hi'],
        'name_mr' => $r['name_mr'],
        'icon_name' => $r['icon_name'],
        'default_department_id' => $r['default_department_id'] !== null ? (int)$r['default_department_id'] : null,
        'department_code' => $r['department_code'],
    ];
}, $rows);

ApiResponse::success(['categories' => $categories]);