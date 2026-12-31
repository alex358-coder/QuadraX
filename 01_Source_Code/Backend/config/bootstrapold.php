<?php
declare(strict_types=1);

define('LOKSETU_ROOT', dirname(__DIR__));
define('LOKSETU_SECRETS', dirname(dirname(dirname(__DIR__))) . '/loksetu_secrets');

require_once LOKSETU_ROOT . '/config/response.php';
require_once LOKSETU_ROOT . '/config/helpers.php';
require_once LOKSETU_ROOT . '/config/database.php';
require_once LOKSETU_ROOT . '/config/auth.php';

$envFile = LOKSETU_SECRETS . '/env.php';
if (!is_file($envFile)) {
    ApiResponse::error('Server configuration missing', 500);
}
$GLOBALS['LOKSETU_ENV'] = require $envFile;

date_default_timezone_set('Asia/Kolkata');
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

function env(string $key, $default = null) {
    return $GLOBALS['LOKSETU_ENV'][$key] ?? $default;
}