<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['GET', 'POST']);
$citizen = Auth::require_citizen();

$pdo = Database::pdo();
$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status IN ('registered','under_review','assigned') THEN 1 ELSE 0 END) AS in_progress,
        SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) AS resolved
     FROM complaints
     WHERE citizen_id = :cid"
);
$stmt->execute([':cid' => $citizen['id']]);
$row = $stmt->fetch() ?: [];

ApiResponse::success([
    'total' => (int)($row['total'] ?? 0),
    'in_progress' => (int)($row['in_progress'] ?? 0),
    'resolved' => (int)($row['resolved'] ?? 0),
]);