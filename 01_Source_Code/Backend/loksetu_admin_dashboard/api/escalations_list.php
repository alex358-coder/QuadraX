<?php
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../../config/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $officer = admin_require_api();
    $pdo = Database::pdo();
    $isHead = admin_is_head($officer);

    $page    = max(1, (int)($_GET['page'] ?? 1));
    $perPage = min(50, max(10, (int)($_GET['per_page'] ?? 20)));
    $offset  = ($page - 1) * $perPage;
    $search  = trim((string)($_GET['q'] ?? ''));

    $statuses = ['escalated', 'strict_action_issued'];
    $statusPlaceholders = implode(',', array_fill(0, count($statuses), '?'));

    $where = ["c.status IN ($statusPlaceholders)"];
    $params = $statuses;

    if (!$isHead) {
        $deptId = isset($officer['department_id']) ? (int)$officer['department_id'] : 0;
        if ($deptId <= 0) {
            echo json_encode([
                'success' => true,
                'data' => [
                    'items' => [],
                    'page' => $page,
                    'per_page' => $perPage,
                    'total' => 0,
                    'total_pages' => 0,
                ],
            ]);
            exit;
        }
        $where[] = 'c.department_id = ?';
        $params[] = $deptId;
    }

    if ($search !== '') {
        $where[] = '(c.complaint_number LIKE ? OR c.title LIKE ?)';
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
    }

    $whereSql = ' WHERE ' . implode(' AND ', $where);

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM complaints c $whereSql");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    // FIX: description_formatted → ai_formatted_description
    $sql = "SELECT
                c.id, c.complaint_number, c.title,
                COALESCE(c.ai_formatted_description, c.description_original) AS description,
                c.status, c.priority, c.created_at, c.resolved_at, c.updated_at,
                cat.name_en AS category_name_en,
                cat.code AS category_code,
                dep.name_en AS department_name,
                o.full_name AS officer_name,
                cz.full_name AS citizen_name,
                cz.mobile_number AS citizen_mobile
            FROM complaints c
            LEFT JOIN complaint_categories cat ON cat.id = c.category_id
            LEFT JOIN departments dep ON dep.id = c.department_id
            LEFT JOIN officers o ON o.id = c.assigned_officer_id
            LEFT JOIN citizens cz ON cz.id = c.citizen_id
            $whereSql
            ORDER BY c.updated_at DESC, c.id DESC
            LIMIT ? OFFSET ?";

    $stmt = $pdo->prepare($sql);
    $idx = 1;
    foreach ($params as $p) {
        $stmt->bindValue($idx++, $p);
    }
    $stmt->bindValue($idx++, $perPage, PDO::PARAM_INT);
    $stmt->bindValue($idx,   $offset,  PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $items = [];
    foreach ($rows as $r) {
        $items[] = [
            'id' => (int)$r['id'],
            'complaint_number' => $r['complaint_number'],
            'title' => $r['title'],
            'description' => $r['description'],
            'status' => $r['status'],
            'priority' => $r['priority'] ?? 'medium',
            'created_at' => $r['created_at'],
            'resolved_at' => $r['resolved_at'],
            'updated_at' => $r['updated_at'],
            'category' => [
                'code' => $r['category_code'],
                'name_en' => $r['category_name_en'],
            ],
            'department' => $r['department_name'],
            'officer' => $r['officer_name'],
            'citizen' => [
                'name' => $r['citizen_name'],
                'mobile' => $r['citizen_mobile'],
            ],
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => [
            'items' => $items,
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => (int)ceil($total / max(1, $perPage)),
        ],
    ]);
} catch (Throwable $e) {
    error_log('[escalations] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Query failed',
        'debug' => $e->getMessage(),
    ]);
}