<?php
declare(strict_types=1);

require_once __DIR__ . '/fcm_stub.php';

class NotificationService
{
    public static function templates(): array
    {
        return [
            'registered' => [
                'en' => ['title' => 'Complaint Registered', 'message' => 'Your complaint %s has been registered successfully.'],
                'hi' => ['title' => 'शिकायत दर्ज हुई', 'message' => 'आपकी शिकायत %s सफलतापूर्वक दर्ज कर ली गई है।'],
                'mr' => ['title' => 'तक्रार नोंदवली गेली', 'message' => 'आपली तक्रार %s यशस्वीरित्या नोंदवली गेली आहे.'],
            ],
            'under_review' => [
                'en' => ['title' => 'Complaint Under Review', 'message' => 'Your complaint %s is now under review.'],
                'hi' => ['title' => 'शिकायत समीक्षा में', 'message' => 'आपकी शिकायत %s अब समीक्षा में है।'],
                'mr' => ['title' => 'तक्रार पुनरावलोकनात', 'message' => 'आपली तक्रार %s आता पुनरावलोकनात आहे.'],
            ],
            'assigned' => [
                'en' => ['title' => 'Complaint Assigned', 'message' => 'Your complaint %s has been assigned to an officer.'],
                'hi' => ['title' => 'शिकायत सौंपी गई', 'message' => 'आपकी शिकायत %s एक अधिकारी को सौंपी गई है।'],
                'mr' => ['title' => 'तक्रार सोपवली गेली', 'message' => 'आपली तक्रार %s अधिकाऱ्याकडे सोपवली गेली आहे.'],
            ],
            'resolved' => [
                'en' => ['title' => 'Complaint Resolved', 'message' => 'Your complaint %s has been resolved.'],
                'hi' => ['title' => 'शिकायत समाधान', 'message' => 'आपकी शिकायत %s का समाधान हो गया है।'],
                'mr' => ['title' => 'तक्रार निराकरण', 'message' => 'आपली तक्रार %s चे निराकरण झाले आहे.'],
            ],
        ];
    }

    public static function create(
        int $citizenId,
        ?int $complaintId,
        string $complaintNumber,
        string $type,
        string $language
    ): array {
        $templates = self::templates();
        if (!isset($templates[$type])) {
            throw new InvalidArgumentException('Unknown notification type: ' . $type);
        }
        $lang = in_array($language, ['en', 'hi', 'mr'], true) ? $language : 'en';
        $tpl = $templates[$type][$lang] ?? $templates[$type]['en'];

        $title = $tpl['title'];
        $message = sprintf($tpl['message'], $complaintNumber);

        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            "INSERT INTO notifications (citizen_id, complaint_id, type, title, message, language, is_read)
             VALUES (:c, :cid, :t, :ti, :m, :l, 0)"
        );
        $stmt->execute([
            ':c' => $citizenId,
            ':cid' => $complaintId,
            ':t' => $type,
            ':ti' => $title,
            ':m' => $message,
            ':l' => $lang,
        ]);
        $notificationId = (int)$pdo->lastInsertId();

        try {
            FcmStub::send_to_citizen($citizenId, $title, $message, [
                'type' => $type,
                'complaint_id' => $complaintId !== null ? (string)$complaintId : '',
                'complaint_number' => $complaintNumber,
                'notification_id' => (string)$notificationId,
            ]);
        } catch (Throwable $e) {
            error_log('[Loksetu] FCM send failed: ' . $e->getMessage());
        }

        return [
            'id' => $notificationId,
            'title' => $title,
            'message' => $message,
            'language' => $lang,
        ];
    }
}