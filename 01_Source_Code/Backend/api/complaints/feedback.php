<?php
declare(strict_types=1);
ini_set('display_errors', '0');
error_reporting(E_ALL);
require_once __DIR__ . '/../../config/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$body = json_decode(file_get_contents('php://input') ?: '{}', true) ?: [];

$complaintId = (int)($body['complaint_id'] ?? 0);
$citizenId   = (int)($body['citizen_id'] ?? 0);
$action      = trim((string)($body['action'] ?? ''));

if ($complaintId <= 0 || $citizenId <= 0 || !in_array($action, ['feedback_yes', 'feedback_no'], true)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$pdo = Database::pdo();

try {
    $stmt = $pdo->prepare("SELECT id, status, citizen_id FROM complaints WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $complaintId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row || (int)$row['citizen_id'] !== $citizenId) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Complaint not found for this citizen']);
        exit;
    }

    if ($row['status'] === 'closed' || $row['status'] === 'escalated') {
        echo json_encode([
            'success' => true,
            'message' => 'Feedback already submitted',
            'data' => ['status' => $row['status']],
        ]);
        exit;
    }

    if ($row['status'] !== 'resolved') {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Complaint is not awaiting feedback']);
        exit;
    }

    $newStatus = ($action === 'feedback_yes') ? 'closed' : 'escalated';

    $pdo->beginTransaction();

    $updateFields = ['status = :s', 'updated_at = NOW()'];
    if ($newStatus === 'closed') {
        $colCheck = $pdo->query("SHOW COLUMNS FROM complaints LIKE 'resolved_at'")->fetch(PDO::FETCH_ASSOC);
        if ($colCheck) {
            $updateFields[] = 'resolved_at = NOW()';
        }
    }

    $updateSql = "UPDATE complaints SET " . implode(', ', $updateFields) . " WHERE id = :id";
    $pdo->prepare($updateSql)->execute([':s' => $newStatus, ':id' => $complaintId]);

    $histCols = [];
    foreach ($pdo->query("SHOW COLUMNS FROM complaint_status_history")->fetchAll(PDO::FETCH_ASSOC) as $c) {
        $histCols[$c['Field']] = true;
    }

    $remark = $action === 'feedback_yes'
        ? 'Citizen confirmed resolution'
        : 'Citizen reported not resolved';

    $fields = ['complaint_id', 'status'];
    $values = [':cid', ':st'];
    $bind   = [
        ':cid' => $complaintId,
        ':st'  => $newStatus,
    ];

    if (isset($histCols['remark'])) {
        $fields[] = 'remark';
        $values[] = ':rem';
        $bind[':rem'] = $remark;
    } elseif (isset($histCols['remarks'])) {
        $fields[] = 'remarks';
        $values[] = ':rem';
        $bind[':rem'] = $remark;
    } elseif (isset($histCols['note'])) {
        $fields[] = 'note';
        $values[] = ':rem';
        $bind[':rem'] = $remark;
    } elseif (isset($histCols['comment'])) {
        $fields[] = 'comment';
        $values[] = ':rem';
        $bind[':rem'] = $remark;
    }

    if (isset($histCols['updated_by_type'])) {
        $fields[] = 'updated_by_type';
        $values[] = ':ubt';
        $bind[':ubt'] = 'citizen';
    }
    if (isset($histCols['updated_by_id'])) {
        $fields[] = 'updated_by_id';
        $values[] = ':ubi';
        $bind[':ubi'] = $citizenId;
    }
    if (isset($histCols['changed_by'])) {
        $fields[] = 'changed_by';
        $values[] = ':cb';
        $bind[':cb'] = $citizenId;
    }
    if (isset($histCols['changed_by_type'])) {
        $fields[] = 'changed_by_type';
        $values[] = ':cbt';
        $bind[':cbt'] = 'citizen';
    }
    if (isset($histCols['created_at'])) {
        $fields[] = 'created_at';
        $values[] = 'NOW()';
    }

    $histSql = "INSERT INTO complaint_status_history ("
             . implode(', ', $fields) . ") VALUES ("
             . implode(', ', $values) . ")";

    $pdo->prepare($histSql)->execute($bind);

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Feedback recorded',
        'data' => ['status' => $newStatus],
    ]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[feedback] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Could not record feedback',
        'debug' => $e->getMessage(),
    ]);
}