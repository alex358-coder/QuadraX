<?php
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../../config/bootstrap.php';

admin_require_api();

$pdo = Database::pdo();
$rows = $pdo->query("SELECT id, code, name_en FROM departments WHERE is_active = 1 ORDER BY name_en")->fetchAll();

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => true, 'data' => ['departments' => $rows]]);