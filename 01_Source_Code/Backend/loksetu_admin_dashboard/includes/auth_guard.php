<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function admin_require_login(): array
{
    if (empty($_SESSION['officer_id'])) {
        header('Location: ../login.php');
        exit;
    }
    return [
        'id'            => (int)$_SESSION['officer_id'],
        'name'          => (string)($_SESSION['officer_name'] ?? 'Officer'),
        'role'          => (string)($_SESSION['officer_role'] ?? 'department'),
        'department_id' => (int)($_SESSION['officer_dept_id'] ?? 0),
        'district'      => (string)($_SESSION['officer_district'] ?? ''),
    ];
}

function admin_require_api(): array
{
    if (empty($_SESSION['officer_id'])) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }
    return [
        'id'            => (int)$_SESSION['officer_id'],
        'name'          => (string)($_SESSION['officer_name'] ?? 'Officer'),
        'role'          => (string)($_SESSION['officer_role'] ?? 'department'),
        'department_id' => (int)($_SESSION['officer_dept_id'] ?? 0),
        'district'      => (string)($_SESSION['officer_district'] ?? ''),
    ];
}

function admin_is_head(array $officer): bool
{
    return in_array($officer['role'], ['head', 'admin'], true);
}