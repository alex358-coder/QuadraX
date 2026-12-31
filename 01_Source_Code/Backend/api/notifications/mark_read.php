<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['POST']);
$citizen = Auth::require_citizen();
$data = request_data();

$notificationId = isset($data['notification_id']) ? (int)$data['notification_id'] : 0;
$markAll = !empty($data['all']);

$pdo = Database::pdo();

if ($markAll) {
    $pdo->prepare(
        "UPDATE notifications SET is_read = 1, read_at = NOW()
         WHERE citizen_id = :cid AND is_read = 0"
    )->execute([':cid' => $citizen['id']]);
    ApiResponse::success(['marked_all' => true]);
}

if ($notificationId <= 0) ApiResponse::error('notification_id is required', 422);

$pdo->prepare(
    "UPDATE notifications SET is_read = 1, read_at = NOW()
     WHERE id = :id AND citizen_id = :cid"
)->execute([':id' => $notificationId, ':cid' => $citizen['id']]);

ApiResponse::success(['marked' => $notificationId]);