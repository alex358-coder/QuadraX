<?php
declare(strict_types=1);
ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../../config/bootstrap.php';

$officer = admin_require_api();
if (!admin_is_head($officer)) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Head Officer only']);
    exit;
}

$pdo = Database::pdo();

$OPEN        = ['registered'];
$IN_PROGRESS = ['under_review', 'assigned'];
$RESOLVED    = ['resolved', 'resolved_pending_confirmation', 'closed'];

$in = static fn(array $v) => "'" . implode("','", array_map('addslashes', $v)) . "'";
$inOpen = $in($OPEN);
$inProg = $in($IN_PROGRESS);
$inRes  = $in($RESOLVED);

/* POST (create) — unchanged */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw  = file_get_contents('php://input');
    $body = json_decode($raw ?: '{}', true) ?: [];
    $action = trim((string)($body['action'] ?? ''));

    if ($action === 'create') {
        $name     = trim((string)($body['full_name'] ?? ''));
        $mobile   = trim((string)($body['mobile_number'] ?? ''));
        $password = (string)($body['password'] ?? '');
        $desig    = trim((string)($body['designation'] ?? ''));
        $deptId   = (int)($body['department_id'] ?? 0);
        $role     = in_array($body['role'] ?? '', ['department','head','admin'], true) ? $body['role'] : 'department';
        $district = trim((string)($body['district'] ?? ''));
        $taluka   = trim((string)($body['taluka'] ?? ''));

        if ($name === '' || $mobile === '' || $password === '' || $deptId <= 0) {
            http_response_code(422);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Name, mobile, password and department are required']);
            exit;
        }
        if (strlen($mobile) !== 10) {
            http_response_code(422);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Mobile must be 10 digits']);
            exit;
        }
        $chk = $pdo->prepare("SELECT id FROM officers WHERE mobile_number = :m LIMIT 1");
        $chk->execute([':m' => $mobile]);
        if ($chk->fetch()) {
            http_response_code(409);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Mobile number already exists']);
            exit;
        }
        $pdo->prepare(
            "INSERT INTO officers
                (department_id, full_name, designation, role, mobile_number,
                 password_plain, district, taluka, is_active,
                 can_override_department, can_manage_officers)
             VALUES (:dep,:n,:d,:r,:m,:p,:dis,:tal,1,:ov,:mg)"
        )->execute([
            ':dep' => $deptId, ':n' => $name, ':d' => $desig !== '' ? $desig : 'Officer',
            ':r' => $role, ':m' => $mobile, ':p' => $password,
            ':dis' => $district, ':tal' => $taluka,
            ':ov' => $role === 'head' ? 1 : 0, ':mg' => $role === 'head' ? 1 : 0,
        ]);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true, 'data' => ['id' => (int)$pdo->lastInsertId()]]);
        exit;
    }

    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Unknown action']);
    exit;
}

/* Detect optional columns in officers (production may lack some) */
$cols = [];
try {
    foreach ($pdo->query("SHOW COLUMNS FROM officers")->fetchAll() as $r) {
        $cols[$r['Field']] = true;
    }
} catch (Throwable $e) {}

$selEmail    = isset($cols['email'])        ? "o.email,"        : "NULL AS email,";
$selDistrict = isset($cols['district'])     ? "o.district,"     : "NULL AS district,";
$selTaluka   = isset($cols['taluka'])       ? "o.taluka,"       : "NULL AS taluka,";
$selLastLogin= isset($cols['last_login_at'])? "o.last_login_at,": "NULL AS last_login_at,";

$sql = "SELECT o.id, o.full_name, o.designation, o.role, o.mobile_number,
               $selEmail $selDistrict $selTaluka $selLastLogin
               o.is_active, d.name_en AS department_name, o.department_id,
               (SELECT COUNT(*) FROM complaints c WHERE c.department_id = o.department_id AND c.status IN ($inOpen)) AS open_count,
               (SELECT COUNT(*) FROM complaints c WHERE c.department_id = o.department_id AND c.status IN ($inProg)) AS in_progress_count,
               (SELECT COUNT(*) FROM complaints c WHERE c.department_id = o.department_id AND c.status IN ($inRes))  AS resolved_count
        FROM officers o
        LEFT JOIN departments d ON d.id = o.department_id
        ORDER BY o.is_active DESC, o.role ASC, o.full_name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll();

$items = [];
foreach ($rows as $r) {
    $items[] = [
        'id' => (int)$r['id'],
        'full_name' => $r['full_name'],
        'designation' => $r['designation'],
        'role' => $r['role'] ?? 'department',
        'mobile_number' => $r['mobile_number'],
        'email' => $r['email'],
        'district' => $r['district'],
        'taluka' => $r['taluka'],
        'department_id' => (int)$r['department_id'],
        'department_name' => $r['department_name'],
        'is_active' => (bool)$r['is_active'],
        'last_login_at' => $r['last_login_at'],
        'open_count' => (int)$r['open_count'],
        'in_progress_count' => (int)$r['in_progress_count'],
        'resolved_count' => (int)$r['resolved_count'],
    ];
}

/* Departments */
$hasDeptActive = isset($cols['__dummy']) ? false : false;
try { $hasDeptActive = (bool)$pdo->query("SHOW COLUMNS FROM departments LIKE 'is_active'")->fetch(); } catch (Throwable $e) {}
$deptWhere = $hasDeptActive ? "WHERE d.is_active = 1" : "";
$offActive = $hasDeptActive ? "AND o2.is_active = 1" : "";

$deptSql = "SELECT d.id, d.code, d.name_en,
              (SELECT COUNT(*) FROM complaints c WHERE c.department_id = d.id AND c.status IN ($inOpen)) AS open_count,
              (SELECT COUNT(*) FROM complaints c WHERE c.department_id = d.id AND c.status IN ($inProg)) AS in_progress_count,
              (SELECT COUNT(*) FROM complaints c WHERE c.department_id = d.id AND c.status IN ($inRes))  AS resolved_count,
              (SELECT COUNT(*) FROM complaints c WHERE c.department_id = d.id) AS total_count,
              (SELECT COUNT(*) FROM officers o2 WHERE o2.department_id = d.id $offActive) AS officer_count
            FROM departments d
            $deptWhere
            ORDER BY d.name_en";

$depts = $pdo->query($deptSql)->fetchAll();

$deptItems = [];
foreach ($depts as $d) {
    $deptItems[] = [
        'id' => (int)$d['id'],
        'code' => $d['code'],
        'name_en' => $d['name_en'],
        'open_count' => (int)$d['open_count'],
        'in_progress_count' => (int)$d['in_progress_count'],
        'resolved_count' => (int)$d['resolved_count'],
        'total_count' => (int)$d['total_count'],
        'officer_count' => (int)$d['officer_count'],
    ];
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'success' => true,
    'data' => [
        'officers' => $items,
        'departments' => $deptItems,
    ],
]);