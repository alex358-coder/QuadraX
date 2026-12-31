<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['GET', 'POST']);
$citizen = Auth::require_citizen();

$pdo = Database::pdo();
$stmt = $pdo->prepare(
    "SELECT n.id, n.complaint_id, n.type, n.title, n.message, n.language,
            n.is_read, n.read_at, n.created_at,
            c.complaint_number
     FROM notifications n
     LEFT JOIN complaints c ON c.id = n.complaint_id
     WHERE n.citizen_id = :cid
     ORDER BY n.created_at DESC
     LIMIT 200"
);
$stmt->execute([':cid' => $citizen['id']]);
$rows = $stmt->fetchAll();

$items = [];
foreach ($rows as $r) {
    $items[] = [
        'id' => (int)$r['id'],
        'complaint_id' => $r['complaint_id'] !== null ? (int)$r['complaint_id'] : null,
        'complaint_number' => $r['complaint_number'],
        'type' => $r['type'],
        'title' => $r['title'],
        'message' => $r['message'],
        'language' => $r['language'],
        'is_read' => (bool)$r['is_read'],
        'read_at' => $r['read_at'],
        'created_at' => $r['created_at'],
    ];
}

ApiResponse::success(['notifications' => $items]);