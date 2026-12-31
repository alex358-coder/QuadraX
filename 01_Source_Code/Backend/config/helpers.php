<?php
declare(strict_types=1);

function json_input(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function request_data(): array
{
    $json = json_input();
    return array_merge($_POST, $json);
}

function require_method(array $methods): void
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if (!in_array($method, $methods, true)) {
        ApiResponse::error('Method not allowed', 405);
    }
}

function clean_string($value, int $maxLen = 255): ?string
{
    if ($value === null) return null;
    $s = trim((string)$value);
    if ($s === '') return null;
    if (mb_strlen($s) > $maxLen) $s = mb_substr($s, 0, $maxLen);
    return $s;
}

function validate_mobile(?string $m): ?string
{
    if ($m === null) return null;
    $m = preg_replace('/\D+/', '', $m);
    if (strlen($m) === 12 && str_starts_with($m, '91')) $m = substr($m, 2);
    if (strlen($m) !== 10 || $m[0] < '6' || $m[0] > '9') return null;
    return $m;
}

function validate_email(?string $e): ?string
{
    if ($e === null) return null;
    $e = strtolower(trim($e));
    return filter_var($e, FILTER_VALIDATE_EMAIL) ? $e : null;
}

function validate_language(?string $lang): string
{
    $allowed = ['en', 'hi', 'mr'];
    return in_array($lang, $allowed, true) ? $lang : 'en';
}

function validate_pincode(?string $p): ?string
{
    if ($p === null) return null;
    $p = preg_replace('/\D+/', '', $p);
    return strlen($p) === 6 ? $p : null;
}

function validate_date(?string $d): ?string
{
    if ($d === null) return null;
    $d = trim($d);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) return null;
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return ($dt && $dt->format('Y-m-d') === $d) ? $d : null;
}

function base64url_encode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode(string $data): string
{
    $pad = strlen($data) % 4;
    if ($pad) $data .= str_repeat('=', 4 - $pad);
    return base64_decode(strtr($data, '-_', '+/'), true) ?: '';
}

function generate_complaint_number(PDO $pdo): string
{
    $prefix = 'LKS' . date('Ymd');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM complaints WHERE complaint_number LIKE :p");
    $stmt->execute([':p' => $prefix . '%']);
    $seq = ((int)$stmt->fetchColumn()) + 1;
    return $prefix . str_pad((string)$seq, 5, '0', STR_PAD_LEFT);
}