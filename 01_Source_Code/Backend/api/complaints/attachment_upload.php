<?php
require_once __DIR__ . '/../../config/bootstrap.php';

require_method(['POST']);
$citizen = Auth::require_citizen();

if (empty($_FILES['file'])) ApiResponse::error('file is required', 422);
$file = $_FILES['file'];
if ($file['error'] !== UPLOAD_ERR_OK) ApiResponse::error('Upload failed', 422);

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if ($mime === 'application/octet-stream' || $mime === false) {
    $mime = $file['type'] ?? '';
}

if (str_starts_with($mime, 'image/')) {
    $type = 'image';
    $ext = match ($mime) {
        'image/jpeg', 'image/jpg' => 'jpg',
        'image/png'               => 'png',
        'image/webp'              => 'webp',
        'image/gif'               => 'gif',
        'image/heic'              => 'heic',
        'image/heif'              => 'heif',
        'image/bmp'               => 'bmp',
        'image/tiff'              => 'tiff',
        'image/svg+xml'           => 'svg',
        default                   => 'jpg',
    };
} elseif (str_starts_with($mime, 'video/')) {
    $type = 'video';
    $ext = match ($mime) {
        'video/mp4'       => 'mp4',
        'video/3gpp'      => '3gp',
        'video/3gpp2'     => '3g2',
        'video/quicktime' => 'mov',
        'video/webm'      => 'webm',
        'video/x-matroska'=> 'mkv',
        'video/x-msvideo' => 'avi',
        'video/mpeg'      => 'mpeg',
        default           => 'mp4',
    };
} else {
    ApiResponse::error('Unsupported file type: ' . $mime, 415);
}

$dir = rtrim((string)env('UPLOAD_BASE_PATH'), '/') . '/complaints';
if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
    ApiResponse::error('Upload directory unavailable', 500);
}

$name = 'c_' . $citizen['id'] . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
$dest = $dir . '/' . $name;
if (!move_uploaded_file($file['tmp_name'], $dest)) {
    ApiResponse::error('Failed to save file', 500);
}

$url = rtrim((string)env('UPLOAD_BASE_URL'), '/') . '/complaints/' . $name;

$pdo = Database::pdo();
$stmt = $pdo->prepare(
    "INSERT INTO complaint_attachments
        (complaint_id, file_type, file_path, original_name, mime_type, file_size)
     VALUES (NULL, :t, :p, :o, :m, :s)"
);
$stmt->execute([
    ':t' => $type,
    ':p' => $url,
    ':o' => clean_string($file['name'] ?? null, 255),
    ':m' => $mime,
    ':s' => (int)$file['size'],
]);
$attachmentId = (int)$pdo->lastInsertId();

if ($attachmentId <= 0) {
    ApiResponse::error('Failed to save attachment record', 500);
}

ApiResponse::success([
    'attachment_id' => $attachmentId,
    'file_type' => $type,
    'file_path' => $url,
    'mime_type' => $mime,
    'file_size' => (int)$file['size'],
], 'File uploaded', 201);