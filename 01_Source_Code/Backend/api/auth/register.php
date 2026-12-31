<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['POST']);
$data = request_data();

$fullName = clean_string($data['full_name'] ?? null, 120);
$mobile   = validate_mobile($data['mobile_number'] ?? null);
$email    = validate_email($data['email'] ?? null);
$password = isset($data['password']) ? (string)$data['password'] : '';
$language = validate_language($data['preferred_language'] ?? null);

if (!$fullName) ApiResponse::error('Full name is required', 422);
if (!$mobile)   ApiResponse::error('Valid mobile number is required', 422);
if (strlen($password) < 4) ApiResponse::error('Password is required', 422);

$pdo = Database::pdo();
$exists = $pdo->prepare("SELECT id FROM citizens WHERE mobile_number = :m LIMIT 1");
$exists->execute([':m' => $mobile]);
if ($exists->fetch()) ApiResponse::error('Mobile number already registered', 409);

if ($email) {
    $e = $pdo->prepare("SELECT id FROM citizens WHERE email = :e LIMIT 1");
    $e->execute([':e' => $email]);
    if ($e->fetch()) ApiResponse::error('Email already registered', 409);
}

$stmt = $pdo->prepare(
    "INSERT INTO citizens (full_name, mobile_number, email, password_plain, auth_provider, preferred_language)
     VALUES (:n, :m, :e, :p, 'mobile', :l)"
);
$stmt->execute([
    ':n' => $fullName,
    ':m' => $mobile,
    ':e' => $email,
    ':p' => $password,
    ':l' => $language,
]);
$id = (int)$pdo->lastInsertId();

ApiResponse::success([
    'citizen' => [
        'id' => $id,
        'full_name' => $fullName,
        'mobile_number' => $mobile,
        'email' => $email,
        'auth_provider' => 'mobile',
        'preferred_language' => $language,
    ],
], 'Registration successful', 201);