<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['POST']);
$citizen = Auth::require_citizen();
$data = request_data();

$fields = [
    'full_name'   => clean_string($data['full_name'] ?? null, 120),
    'email'       => validate_email($data['email'] ?? null),
    'address'     => clean_string($data['address'] ?? null, 255),
    'village'     => clean_string($data['village'] ?? null, 120),
    'taluka'      => clean_string($data['taluka'] ?? null, 120),
    'district'    => clean_string($data['district'] ?? null, 120),
    'state'       => clean_string($data['state'] ?? null, 120),
    'pincode'     => validate_pincode($data['pincode'] ?? null),
    'date_of_birth' => validate_date($data['date_of_birth'] ?? null),
];

$updates = [];
$params = [':id' => $citizen['id']];
foreach ($fields as $col => $val) {
    if ($val !== null) {
        $updates[] = "$col = :$col";
        $params[":$col"] = $val;
    }
}
if (empty($updates)) ApiResponse::error('No valid fields to update', 422);

$pdo = Database::pdo();
if (isset($params[':email'])) {
    $chk = $pdo->prepare("SELECT id FROM citizens WHERE email = :e AND id <> :id LIMIT 1");
    $chk->execute([':e' => $params[':email'], ':id' => $citizen['id']]);
    if ($chk->fetch()) ApiResponse::error('Email already in use', 409);
}

$sql = "UPDATE citizens SET " . implode(', ', $updates) . " WHERE id = :id";
$pdo->prepare($sql)->execute($params);

$stmt = $pdo->prepare(
    "SELECT id, full_name, mobile_number, email, auth_provider, profile_image,
            address, village, taluka, district, state, pincode, date_of_birth,
            preferred_language, account_status
     FROM citizens WHERE id = :id"
);
$stmt->execute([':id' => $citizen['id']]);
ApiResponse::success($stmt->fetch(), 'Profile updated');