<?php
declare(strict_types=1);

require_once __DIR__ . '/fcm.php';

class FcmStub
{
    public static function send_to_citizen(int $citizenId, string $title, string $body, array $data = []): void
    {
        try {
            $pdo = Database::pdo();
            $stmt = $pdo->prepare(
                "SELECT id, fcm_token FROM citizen_fcm_tokens
                 WHERE citizen_id = :cid AND is_active = 1"
            );
            $stmt->execute([':cid' => $citizenId]);
            $rows = $stmt->fetchAll();
            if (empty($rows)) return;

            $tokens = [];
            foreach ($rows as $r) $tokens[] = $r['fcm_token'];

            $result = FcmV1::send_to_tokens($tokens, $title, $body, $data);

            if (!empty($result['invalid_tokens'])) {
                $deactivate = $pdo->prepare(
                    "UPDATE citizen_fcm_tokens SET is_active = 0 WHERE fcm_token = :t"
                );
                foreach ($result['invalid_tokens'] as $bad) {
                    $deactivate->execute([':t' => $bad]);
                }
            }
        } catch (Throwable $e) {
            error_log('[Loksetu] FCM dispatch failed: ' . $e->getMessage());
        }
    }
}