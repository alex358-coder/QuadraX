<?php
declare(strict_types=1);

class Auth
{
    public static function citizen_id_from_request(array $data = []): ?int
    {
        if (isset($data['citizen_id']) && (int)$data['citizen_id'] > 0) {
            return (int)$data['citizen_id'];
        }
        if (isset($_POST['citizen_id']) && (int)$_POST['citizen_id'] > 0) {
            return (int)$_POST['citizen_id'];
        }
        if (isset($_GET['citizen_id']) && (int)$_GET['citizen_id'] > 0) {
            return (int)$_GET['citizen_id'];
        }
        $header = $_SERVER['HTTP_X_CITIZEN_ID'] ?? '';
        if ($header !== '' && (int)$header > 0) {
            return (int)$header;
        }
        return null;
    }

    public static function require_citizen(): array
    {
        $citizenId = self::citizen_id_from_request(request_data());
        if (!$citizenId) {
            ApiResponse::error('citizen_id is required', 401);
        }
        $stmt = Database::pdo()->prepare(
            "SELECT id, full_name, mobile_number, email, auth_provider, profile_image,
                    address, village, taluka, district, state, pincode, date_of_birth,
                    preferred_language, account_status
             FROM citizens WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $citizenId]);
        $citizen = $stmt->fetch();
        if (!$citizen) ApiResponse::error('Citizen not found', 401);
        if ($citizen['account_status'] !== 'active') ApiResponse::error('Account not active', 403);
        return $citizen;
    }

    public static function require_officer(): array
    {
        $officerId = null;
        $data = request_data();
        if (isset($data['officer_id']) && (int)$data['officer_id'] > 0) {
            $officerId = (int)$data['officer_id'];
        } elseif (isset($_SERVER['HTTP_X_OFFICER_ID']) && (int)$_SERVER['HTTP_X_OFFICER_ID'] > 0) {
            $officerId = (int)$_SERVER['HTTP_X_OFFICER_ID'];
        }
        if (!$officerId) ApiResponse::error('officer_id is required', 401);
        $stmt = Database::pdo()->prepare(
            "SELECT id, department_id, full_name, designation, mobile_number, email,
                    district, taluka, is_active
             FROM officers WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $officerId]);
        $officer = $stmt->fetch();
        if (!$officer || (int)$officer['is_active'] !== 1) {
            ApiResponse::error('Officer account not active', 403);
        }
        return $officer;
    }
}