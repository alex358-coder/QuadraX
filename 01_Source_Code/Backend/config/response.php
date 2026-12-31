<?php
declare(strict_types=1);

class ApiResponse
{
    public static function send(array $payload, int $httpCode = 200): void
    {
        http_response_code($httpCode);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function success($data = null, string $message = 'OK', int $httpCode = 200): void
    {
        self::send([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $httpCode);
    }

    public static function error(string $message, int $httpCode = 400, $errors = null): void
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];
        if ($errors !== null) {
            $payload['errors'] = $errors;
        }
        self::send($payload, $httpCode);
    }
}

set_exception_handler(function (Throwable $e) {
    error_log('[Loksetu] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    ApiResponse::error('Internal server error', 500);
});