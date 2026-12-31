<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['POST']);
$citizen = Auth::require_citizen();

if (empty($_FILES['image'])) ApiResponse::error('image file is required', 422);
$file = $_FILES['image'];
if ($file['error'] !== UPLOAD_ERR_OK) ApiResponse::error('Upload failed', 422);
if ($file['size'] > (int)env('MAX_IMAGE_SIZE_BYTES')) ApiResponse::error('Image too large', 413);

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);
if (!in_array($mime, (array)env('ALLOWED_IMAGE_MIME'), true)) {
    ApiResponse::error('Unsupported image type', 415);
}
$ext = match ($mime) {
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    default => 'jpg',
};

$dir = env('UPLOAD_BASE_PATH') . '/profile_images';
if (!is_dir($dir) && !@mkdir($dir, 0755, true)) ApiResponse::error('Upload directory unavailable', 500);

$name = 'citizen_' . $citizen['id'] . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
$dest = $dir . '/' . $name;
if (!move_uploaded_file($file['tmp_name'], $dest)) ApiResponse::error('Failed to save image', 500);

$url = rtrim((string)env('UPLOAD_BASE_URL'), '/') . '/profile_images/' . $name;
Database::pdo()->prepare("UPDATE citizens SET profile_image = :u WHERE id = :id")
    ->execute([':u' => $url, ':id' => $citizen['id']]);

ApiResponse::success(['profile_image' => $url], 'Profile image updated');