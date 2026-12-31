<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['POST']);
$data = request_data();

$mobile   = validate_mobile($data['mobile_number'] ?? null);
$password = isset($data['password']) ? (string)$data['password'] : '';

if (!$mobile || $password === '') ApiResponse::error('Mobile number and password are required', 422);

$pdo = Database::pdo();
$stmt = $pdo->prepare(
    "SELECT id, full_name, mobile_number, email, password_plain, auth_provider,
            profile_image, preferred_language, account_status
     FROM citizens WHERE mobile_number = :m LIMIT 1"
);
$stmt->execute([':m' => $mobile]);
$citizen = $stmt->fetch();

if (!$citizen || $citizen['password_plain'] === null || $citizen['password_plain'] !== $password) {
    ApiResponse::error('Invalid credentials', 401);
}
if ($citizen['account_status'] !== 'active') ApiResponse::error('Account not active', 403);

unset($citizen['password_plain']);

ApiResponse::success([
    'citizen' => $citizen,
], 'Login successful');