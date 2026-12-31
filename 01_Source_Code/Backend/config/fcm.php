<?php
declare(strict_types=1);

class FcmV1
{
    public static function send_to_tokens(array $tokens, string $title, string $body, array $data = []): array
    {
        $result = ['sent' => 0, 'failed' => 0, 'invalid_tokens' => []];
        if (empty($tokens)) return $result;

        $token = self::access_token();
        if ($token === null) {
            $result['failed'] = count($tokens);
            return $result;
        }

        $projectId = (string)env('FIREBASE_PROJECT_ID');
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        foreach ($tokens as $deviceToken) {
            $payload = [
                'message' => [
                    'token' => $deviceToken,
                    'notification' => ['title' => $title, 'body' => $body],
                    'data' => array_map('strval', $data),
                    'android' => [
                        'priority' => 'HIGH',
                        'notification' => [
                            'channel_id' => 'loksetu_default',
                            'sound' => 'default',
                        ],
                    ],
                ],
            ];
            $resp = self::post($url, $token, $payload);
            if ($resp['ok']) {
                $result['sent']++;
            } else {
                $result['failed']++;
                if ($resp['invalid']) $result['invalid_tokens'][] = $deviceToken;
            }
        }
        return $result;
    }

    private static function access_token(): ?string
    {
        $path = (string)env('FIREBASE_SERVICE_ACCOUNT_PATH');
        if (!is_file($path)) {
            error_log('[Loksetu] FCM service account file missing: ' . $path);
            return null;
        }
        $sa = json_decode(file_get_contents($path), true);
        if (!is_array($sa) || empty($sa['client_email']) || empty($sa['private_key'])) {
            error_log('[Loksetu] FCM service account JSON invalid');
            return null;
        }

        $now = time();
        $header = base64url_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $claim = base64url_encode(json_encode([
            'iss' => $sa['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]));
        $signingInput = $header . '.' . $claim;
        $key = openssl_pkey_get_private($sa['private_key']);
        if (!$key) {
            error_log('[Loksetu] FCM private key invalid');
            return null;
        }
        openssl_sign($signingInput, $sig, $key, OPENSSL_ALGO_SHA256);
        $jwt = $signingInput . '.' . base64url_encode($sig);

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_POSTFIELDS => http_build_query([
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]),
            CURLOPT_TIMEOUT => 15,
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);
        if ($raw === false) return null;

        $decoded = json_decode($raw, true);
        return $decoded['access_token'] ?? null;
    }

    private static function post(string $url, string $accessToken, array $payload): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $accessToken,
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_TIMEOUT => 20,
        ]);
        $raw = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            error_log('[Loksetu] FCM curl: ' . $err);
            return ['ok' => false, 'invalid' => false];
        }
        $decoded = json_decode($raw, true);
        if ($code === 200) return ['ok' => true, 'invalid' => false];

        $status = $decoded['error']['status'] ?? '';
        $invalid = in_array($status, ['NOT_FOUND', 'INVALID_ARGUMENT'], true);
        error_log('[Loksetu] FCM error: ' . substr($raw, 0, 300));
        return ['ok' => false, 'invalid' => $invalid];
    }
}