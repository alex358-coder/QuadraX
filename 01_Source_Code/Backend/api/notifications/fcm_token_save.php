<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['POST']);
$citizen = Auth::require_citizen();
$data = request_data();

$token = clean_string($data['fcm_token'] ?? null, 512);
$deviceId = clean_string($data['device_id'] ?? null, 160);
$platform = in_array($data['platform'] ?? 'android', ['android', 'ios', 'web'], true)
    ? $data['platform'] : 'android';

if (!$token) ApiResponse::error('fcm_token is required', 422);

$pdo = Database::pdo();
$stmt = $pdo->prepare(
    "INSERT INTO citizen_fcm_tokens (citizen_id, fcm_token, device_id, platform, is_active, last_used_at)
     VALUES (:c, :t, :d, :p, 1, NOW())
     ON DUPLICATE KEY UPDATE
        citizen_id = VALUES(citizen_id),
        device_id = VALUES(device_id),
        platform = VALUES(platform),
        is_active = 1,
        last_used_at = NOW()"
);
$stmt->execute([
    ':c' => $citizen['id'],
    ':t' => $token,
    ':d' => $deviceId,
    ':p' => $platform,
]);

ApiResponse::success(['saved' => true], 'FCM token saved');