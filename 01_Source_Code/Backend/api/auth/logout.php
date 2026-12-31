<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['POST']);
$data = request_data();

$citizenId = Auth::citizen_id_from_request($data);
$fcmToken = clean_string($data['fcm_token'] ?? null, 512);

if ($citizenId && $fcmToken) {
    Database::pdo()->prepare(
        "UPDATE citizen_fcm_tokens SET is_active = 0 WHERE citizen_id = :id AND fcm_token = :t"
    )->execute([':id' => $citizenId, ':t' => $fcmToken]);
}

ApiResponse::success(['logged_out' => true], 'Logged out');