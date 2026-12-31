<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['GET', 'POST']);
$citizen = Auth::require_citizen();

$stmt = Database::pdo()->prepare(
    "SELECT COUNT(*) FROM notifications WHERE citizen_id = :cid AND is_read = 0"
);
$stmt->execute([':cid' => $citizen['id']]);
$count = (int)$stmt->fetchColumn();

ApiResponse::success(['unread_count' => $count]);