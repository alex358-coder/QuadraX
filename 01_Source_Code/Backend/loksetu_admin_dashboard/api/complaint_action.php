<?php
require_once __DIR__ . '/../includes/auth_guard.php';
require_once __DIR__ . '/../../config/bootstrap.php';

$officer = admin_require_api();
$pdo = Database::pdo();
$isHead = admin_is_head($officer);

// Accept both JSON and form-urlencoded input
$body = $_POST;
if (empty($body)) {
    $raw = file_get_contents('php://input');
    $body = json_decode($raw ?: '{}', true) ?: [];
}

$id     = (int)($body['complaint_id'] ?? 0);
$action = trim((string)($body['action'] ?? ''));
$remark = trim((string)($body['remark'] ?? ''));

if ($id <= 0 || $action === '') {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'complaint_id and action are required']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM complaints WHERE id = :id LIMIT 1");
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

$statusMap = [
    'under_review'  => 'under_review',
    'assigned'      => 'assigned',
    'resolved'      => 'resolved',
    'strict_action' => 'strict_action_issued',
    'final_close'   => 'closed',
    'reject'        => 'closed',
];

$headOnly = ['strict_action', 'final_close', 'reject'];

if (!isset($statusMap[$action])) {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Unknown action: ' . $action]);
    exit;
}

if (in_array($action, $headOnly, true) && !$isHead) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Head Officer only']);
    exit;
}

$newStatus = $statusMap[$action];

try {
    Database::begin();

    $update = "UPDATE complaints SET status = :s, updated_at = NOW()";
    $params = [':s' => $newStatus, ':id' => $id];

    if ($action === 'resolved') {
        $update .= ", resolved_at = NOW()";
    }
    if ($action === 'assigned') {
        $update .= ", assigned_officer_id = :ao";
        $params[':ao'] = $officer['id'];
    }
    if ($action === 'final_close' || $action === 'reject') {
        $update .= ", resolved_at = COALESCE(resolved_at, NOW())";
    }
    $update .= " WHERE id = :id";

    $pdo->prepare($update)->execute($params);

    $pdo->prepare(
        "INSERT INTO complaint_status_history
            (complaint_id, status, remark, updated_by_type, updated_by_id)
         VALUES (:cid, :st, :rem, 'officer', :uid)"
    )->execute([
        ':cid' => $id,
        ':st'  => $newStatus,
        ':rem' => $remark !== '' ? $remark : ('Action: ' . $action),
        ':uid' => $officer['id'],
    ]);

    if ($action === 'strict_action') {
        $pdo->prepare(
            "INSERT INTO complaint_status_history
                (complaint_id, status, remark, updated_by_type, updated_by_id)
             VALUES (:cid, 'strict_action_issued', :rem, 'officer', :uid)"
        )->execute([
            ':cid' => $id,
            ':rem' => 'Head Officer strict action: ' . ($remark !== '' ? $remark : 'act now'),
            ':uid' => $officer['id'],
        ]);
    }

    $citizenId = (int)$c['citizen_id'];
    $title = 'Complaint ' . ($c['complaint_number'] ?? ('#' . $id));
    $msg = '';
    $type = 'status_update';

    switch ($action) {
        case 'under_review':
            $msg = 'Your complaint is now under review.';
            break;
        case 'assigned':
            $msg = 'Your complaint has been assigned to ' . $officer['name'] . '.';
            break;
        case 'resolved':
            $msg = 'Your complaint was marked resolved. Please confirm.';
            $type = 'feedback_request';
            break;
        case 'strict_action':
            $msg = 'Head Officer issued strict action on your complaint.';
            $type = 'strict_action';
            break;
        case 'final_close':
            $msg = 'Your complaint has been closed by the Head Officer.';
            $type = 'closed';
            break;
        case 'reject':
            $msg = 'Your complaint has been rejected by the Head Officer.';
            $type = 'closed';
            break;
    }

    if ($msg !== '') {
        $pdo->prepare(
            "INSERT INTO notifications
                (citizen_id, complaint_id, type, title, message, language, is_read)
             VALUES (:c, :cid, :t, :ti, :m, 'en', 0)"
        )->execute([
            ':c'   => $citizenId,
            ':cid' => $id,
            ':t'   => $type,
            ':ti'  => $title,
            ':m'   => $msg,
        ]);
    }

    Database::commit();
} catch (Throwable $e) {
    Database::rollback();
    error_log('[Loksetu admin action] ' . $e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Could not perform action']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => true, 'data' => ['status' => $newStatus]]);