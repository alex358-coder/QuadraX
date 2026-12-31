<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../config/notifications.php';

require_method(['POST']);
$citizen = Auth::require_citizen();
$data = request_data();

$title = clean_string($data['title'] ?? null, 200);
$description = clean_string($data['description'] ?? null, 5000);
$categoryId = isset($data['category_id']) ? (int)$data['category_id'] : 0;
$locationText = clean_string($data['location_text'] ?? null, 500);
$latitude = isset($data['latitude']) && $data['latitude'] !== '' ? (float)$data['latitude'] : null;
$longitude = isset($data['longitude']) && $data['longitude'] !== '' ? (float)$data['longitude'] : null;
$descriptionEn = clean_string($data['description_en'] ?? null, 5000);

if (!$title) ApiResponse::error('Title is required', 422);
if (!$description) ApiResponse::error('Description is required', 422);
if ($categoryId <= 0) ApiResponse::error('Valid category_id is required', 422);

$pdo = Database::pdo();

$cat = $pdo->prepare("SELECT id, default_department_id FROM complaint_categories WHERE id = :id AND is_active = 1 LIMIT 1");
$cat->execute([':id' => $categoryId]);
$category = $cat->fetch();
if (!$category) ApiResponse::error('Invalid category', 422);

// Default fallback from category
$departmentId = $category['default_department_id'] !== null ? (int)$category['default_department_id'] : null;

// --- Use AI-suggested department if provided ---
$aiDeptRaw = $data['ai_department'] ?? $data['suggested_department'] ?? $data['ai_suggested_department'] ?? null;
if ($aiDeptRaw !== null && trim((string)$aiDeptRaw) !== '') {
    $aiDept = trim((string)$aiDeptRaw);
    $deptStmt = $pdo->prepare(
        "SELECT id FROM departments
         WHERE is_active = 1
           AND (UPPER(code) = UPPER(:c) OR name_en = :n)
         LIMIT 1"
    );
    $deptStmt->execute([':c' => $aiDept, ':n' => $aiDept]);
    $matchedDept = $deptStmt->fetch();
    if ($matchedDept) {
        $departmentId = (int)$matchedDept['id'];
    }
}

// Final fallback to General Administration (code = OTHER) if still null
if ($departmentId === null) {
    $fallback = $pdo->prepare("SELECT id FROM departments WHERE code = 'OTHER' AND is_active = 1 LIMIT 1");
    $fallback->execute();
    $fallbackRow = $fallback->fetch();
    if ($fallbackRow) {
        $departmentId = (int)$fallbackRow['id'];
    }
}

// --- FIXED: Robust attachment_ids parsing ---
$rawIds = $data['attachment_ids']
        ?? $data['uploaded_attachment_ids']
        ?? $data['uploadedAttachmentIds']
        ?? [];

if (is_string($rawIds)) {
    // Could be JSON-encoded string or comma-separated
    $trimmed = trim($rawIds);
    if ($trimmed !== '' && ($trimmed[0] === '[' || $trimmed[0] === '{')) {
        $decoded = json_decode($trimmed, true);
        if (is_array($decoded)) $rawIds = $decoded;
    } else {
        $rawIds = explode(',', $trimmed);
    }
}

$attachmentIds = [];
if (is_array($rawIds)) {
    foreach ($rawIds as $aid) {
        $n = (int)$aid;
        if ($n > 0) $attachmentIds[] = $n;
    }
}
$attachmentIds = array_values(array_unique($attachmentIds));

error_log('[register] citizen=' . $citizen['id']
    . ' attachment_ids=' . json_encode($attachmentIds)
    . ' raw_keys=' . json_encode(array_keys($data)));
// ------------------------------------------------------

try {
    Database::begin();

    $complaintNumber = generate_complaint_number($pdo);

    $initialStatus = ($departmentId !== null) ? 'assigned' : 'registered';

    $stmt = $pdo->prepare(
        "INSERT INTO complaints
            (complaint_number, citizen_id, title, description_original, description_en,
             category_id, department_id, ai_suggested_department_id,
             location_text, latitude, longitude, status)
         VALUES
            (:num, :cit, :t, :d, :de, :cat, :dep, :aidep, :loc, :lat, :lng, :status)"
    );
    $stmt->execute([
        ':num' => $complaintNumber,
        ':cit' => $citizen['id'],
        ':t' => $title,
        ':d' => $description,
        ':de' => $descriptionEn,
        ':cat' => $categoryId,
        ':dep' => $departmentId,
        ':aidep' => $departmentId,
        ':loc' => $locationText,
        ':lat' => $latitude,
        ':lng' => $longitude,
        ':status' => $initialStatus,
    ]);
    $complaintId = (int)$pdo->lastInsertId();

    $pdo->prepare(
        "INSERT INTO complaint_status_history (complaint_id, status, remark, updated_by_type, updated_by_id)
         VALUES (:cid, :st, :r, 'citizen', :uid)"
    )->execute([
        ':cid' => $complaintId,
        ':st' => $initialStatus,
        ':r' => $initialStatus === 'assigned'
            ? 'Complaint registered and auto-assigned to department'
            : 'Complaint registered by citizen',
        ':uid' => $citizen['id'],
    ]);

    // --- FIXED: Link attachments robustly ---
    if (!empty($attachmentIds)) {
        $placeholders = implode(',', array_fill(0, count($attachmentIds), '?'));
        $upd = $pdo->prepare(
            "UPDATE complaint_attachments
             SET complaint_id = ?
             WHERE id IN ($placeholders)
               AND (complaint_id IS NULL OR complaint_id = 0)"
        );
        $upd->execute(array_merge([$complaintId], $attachmentIds));
        error_log('[register] linked attachments=' . $upd->rowCount()
            . ' complaint_id=' . $complaintId
            . ' ids=' . json_encode($attachmentIds));
    } else {
        error_log('[register] no attachment_ids for complaint_id=' . $complaintId);
    }

    $notification = NotificationService::create(
        (int)$citizen['id'],
        $complaintId,
        $complaintNumber,
        $initialStatus,
        (string)$citizen['preferred_language']
    );

    Database::commit();
} catch (Throwable $e) {
    Database::rollback();
    error_log('[Loksetu] register complaint failed: ' . $e->getMessage());
    ApiResponse::error('Could not register complaint', 500);
}

ApiResponse::success([
    'complaint' => [
        'id' => $complaintId,
        'complaint_number' => $complaintNumber,
        'title' => $title,
        'description_original' => $description,
        'description_en' => $descriptionEn,
        'category_id' => $categoryId,
        'department_id' => $departmentId,
        'location_text' => $locationText,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'status' => $initialStatus,
    ],
    'notification' => $notification,
], 'Complaint registered', 201);