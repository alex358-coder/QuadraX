<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../config/deepseek.php';

require_method(['POST']);
$citizen = Auth::require_citizen();
$data = request_data();

$rawInput = clean_string($data['raw_input'] ?? null, 5000);
if (!$rawInput) ApiResponse::error('raw_input is required', 422);

$language = validate_language($data['language'] ?? $citizen['preferred_language'] ?? 'en');
$locationText = clean_string($data['location_text'] ?? null, 500);
$latitude = isset($data['latitude']) && $data['latitude'] !== '' ? (float)$data['latitude'] : null;
$longitude = isset($data['longitude']) && $data['longitude'] !== '' ? (float)$data['longitude'] : null;
$manualCategoryId = isset($data['category_id']) && (int)$data['category_id'] > 0 ? (int)$data['category_id'] : null;

$pdo = Database::pdo();

$catStmt = $pdo->prepare(
    "SELECT id, code, name_en, name_hi, name_mr, default_department_id
     FROM complaint_categories WHERE is_active = 1 ORDER BY sort_order ASC"
);
$catStmt->execute();
$categories = $catStmt->fetchAll();

$codeToCategory = [];
foreach ($categories as $c) {
    $codeToCategory[$c['code']] = $c;
}

$aiStatus = 'success';
$needsReview = 0;
$aiTitle = null;
$aiDescFormatted = null;
$aiDescEn = null;
$aiSummary = null;
$aiLocation = null;
$aiPriority = 'medium';
$aiCategoryId = null;
$aiDepartmentId = null;
$aiCategoryCode = null;
$aiConfidence = null;
$aiRaw = null;
$aiLanguage = $language;

$result = DeepSeekClient::analyze($rawInput, $language, $categories);

if (!$result['ok']) {
    $aiStatus = 'fallback';
    $needsReview = 1;
    $aiTitle = clamp_ai_text(mb_substr($rawInput, 0, 60), 60);
    $aiDescFormatted = clamp_ai_text($rawInput, 220);
    $aiDescEn = $language === 'en' ? $aiDescFormatted : null;
    $aiSummary = clamp_ai_text(mb_substr($rawInput, 0, 100), 100);
    $aiLocation = $locationText;
    if ($manualCategoryId !== null) {
        $aiCategoryId = $manualCategoryId;
    }
} else {
    $d = $result['data'];
    $aiRaw = json_encode($d, JSON_UNESCAPED_UNICODE);

    $aiTitle = clamp_ai_text($d['title'] ?? null, 60);
    $aiDescFormatted = clamp_ai_text($d['description_formatted'] ?? null, 220);
    $aiDescEn = clamp_ai_text($d['description_en'] ?? null, 220);
    $aiSummary = clamp_ai_text($d['summary'] ?? null, 100);

    $locFromAi = clean_string($d['location'] ?? null, 200);
    $aiLocation = $locationText !== null ? $locationText : $locFromAi;

    $detectedLang = isset($d['language']) && in_array($d['language'], ['en', 'hi', 'mr'], true)
        ? $d['language'] : $language;
    $aiLanguage = $detectedLang;

    $priority = isset($d['priority']) ? strtolower((string)$d['priority']) : 'medium';
    $aiPriority = in_array($priority, ['low', 'medium', 'high', 'urgent'], true) ? $priority : 'medium';

    $confidence = isset($d['confidence']) ? (float)$d['confidence'] : 0.0;
    $aiConfidence = max(0.0, min(1.0, $confidence));

    $code = isset($d['category_code']) ? (string)$d['category_code'] : '';
    $codeNorm = strtoupper(trim($code));

    if ($codeNorm !== '' && isset($codeToCategory[$codeNorm])) {
        $aiCategoryCode = $codeNorm;
        $aiCategoryId = (int)$codeToCategory[$codeNorm]['id'];
        $aiDepartmentId = $codeToCategory[$codeNorm]['default_department_id'] !== null
            ? (int)$codeToCategory[$codeNorm]['default_department_id'] : null;
    }

    if ($aiCategoryId === null && $code !== '') {
        $lower = mb_strtolower(trim($code));
        foreach ($categories as $c) {
            $names = [
                mb_strtolower((string)$c['name_en']),
                mb_strtolower((string)($c['name_hi'] ?? '')),
                mb_strtolower((string)($c['name_mr'] ?? '')),
                mb_strtolower((string)$c['code']),
            ];
            if (in_array($lower, $names, true)) {
                $aiCategoryCode = $c['code'];
                $aiCategoryId = (int)$c['id'];
                $aiDepartmentId = $c['default_department_id'] !== null
                    ? (int)$c['default_department_id'] : null;
                break;
            }
        }
    }

    if ($aiCategoryId === null) {
        $guessCode = guess_category_from_text($rawInput, $categories);
        if ($guessCode !== null && isset($codeToCategory[$guessCode])) {
            $aiCategoryCode = $guessCode;
            $aiCategoryId = (int)$codeToCategory[$guessCode]['id'];
            $aiDepartmentId = $codeToCategory[$guessCode]['default_department_id'] !== null
                ? (int)$codeToCategory[$guessCode]['default_department_id'] : null;
            $needsReview = 1;
        }
    }

    if ($aiCategoryId === null && isset($codeToCategory['OTHER'])) {
        $aiCategoryCode = 'OTHER';
        $aiCategoryId = (int)$codeToCategory['OTHER']['id'];
        $aiDepartmentId = $codeToCategory['OTHER']['default_department_id'] !== null
            ? (int)$codeToCategory['OTHER']['default_department_id'] : null;
        $needsReview = 1;
    }

    if ($aiCategoryId === null && !empty($categories)) {
        $first = $categories[0];
        $aiCategoryCode = $first['code'];
        $aiCategoryId = (int)$first['id'];
        $aiDepartmentId = $first['default_department_id'] !== null
            ? (int)$first['default_department_id'] : null;
        $needsReview = 1;
    }

    if ($aiCategoryId !== null && $manualCategoryId !== null && $manualCategoryId !== $aiCategoryId) {
        foreach ($categories as $c) {
            if ((int)$c['id'] === $manualCategoryId) {
                $aiCategoryId = $manualCategoryId;
                $aiCategoryCode = $c['code'];
                $aiDepartmentId = $c['default_department_id'] !== null
                    ? (int)$c['default_department_id'] : null;
                break;
            }
        }
    }

    $threshold = (float)env('AI_CONFIDENCE_REVIEW_THRESHOLD', 0.65);
    if ($aiConfidence !== null && $aiConfidence < $threshold) {
        $needsReview = 1;
    }

    if (!$aiTitle || !$aiDescFormatted) {
        $aiStatus = 'fallback';
        $needsReview = 1;
        $aiTitle = $aiTitle ?: clamp_ai_text(mb_substr($rawInput, 0, 60), 60);
        $aiDescFormatted = $aiDescFormatted ?: clamp_ai_text($rawInput, 220);
    }
}

if ($aiCategoryId === null && !empty($categories)) {
    $first = $categories[0];
    $aiCategoryCode = $first['code'];
    $aiCategoryId = (int)$first['id'];
    $aiDepartmentId = $first['default_department_id'] !== null
        ? (int)$first['default_department_id'] : null;
    $needsReview = 1;
}

$token = generate_uuid();
$ttl = max(5, (int)env('AI_PREVIEW_TTL_MINUTES', 30));
$expiresAt = date('Y-m-d H:i:s', time() + $ttl * 60);

$pdo->prepare(
    "INSERT INTO complaint_ai_previews
        (citizen_id, preview_token, raw_input, input_language, ai_title, ai_description_formatted,
         ai_description_en, ai_summary, ai_priority, ai_category_id, ai_department_id, ai_category_code,
         ai_confidence, needs_officer_review, ai_raw_response, ai_status, expires_at)
     VALUES
        (:c, :t, :ri, :il, :ti, :df, :de, :su, :pr, :ci, :di, :cc, :cf, :nr, :rr, :st, :ex)"
)->execute([
    ':c' => $citizen['id'],
    ':t' => $token,
    ':ri' => $rawInput,
    ':il' => $language,
    ':ti' => $aiTitle,
    ':df' => $aiDescFormatted,
    ':de' => $aiDescEn,
    ':su' => $aiSummary,
    ':pr' => $aiPriority,
    ':ci' => $aiCategoryId,
    ':di' => $aiDepartmentId,
    ':cc' => $aiCategoryCode,
    ':cf' => $aiConfidence,
    ':nr' => $needsReview,
    ':rr' => $aiRaw,
    ':st' => $aiStatus,
    ':ex' => $expiresAt,
]);

$categoryName = null;
if ($aiCategoryId !== null) {
    foreach ($categories as $c) {
        if ((int)$c['id'] === $aiCategoryId) {
            $categoryName = [
                'en' => $c['name_en'],
                'hi' => $c['name_hi'],
                'mr' => $c['name_mr'],
            ];
            break;
        }
    }
}

ApiResponse::success([
    'preview_token' => $token,
    'expires_at' => $expiresAt,
    'ai_status' => $aiStatus,
    'needs_officer_review' => (bool)$needsReview,
    'title' => $aiTitle,
    'description_formatted' => $aiDescFormatted,
    'description_en' => $aiDescEn,
    'summary' => $aiSummary,
    'language' => $aiLanguage,
    'priority' => $aiPriority,
    'category' => $aiCategoryId !== null ? [
        'id' => $aiCategoryId,
        'code' => $aiCategoryCode,
        'name' => $categoryName,
    ] : null,
    'department_id' => $aiDepartmentId,
    'confidence' => $aiConfidence,
    'location_text' => $aiLocation,
    'latitude' => $latitude,
    'longitude' => $longitude,
]);

function generate_uuid(): string
{
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function guess_category_from_text(string $text, array $categories): ?string
{
    $t = mb_strtolower($text);

    $keywordMap = [
        'ROAD_POTHOLES'      => ['road','pothole','gaddha','gaddhe','सड़क','गड्ढा','गड्ढे','रस्ता','खड्डा','खड्डे','मुख्य मार्ग'],
        'WATER_SUPPLY'       => ['water','tap','pipeline','पानी','जल','नल','पाईप','पाणी','नळ'],
        'ELECTRICITY'        => ['electric','power','transformer','wire','बिजली','विद्युत','तार','वीज','वीज बिल'],
        'GARBAGE_SANITATION' => ['garbage','trash','waste','kachra','कचरा','कूड़ा','सफाई','स्वच्छता'],
        'DRAINAGE'           => ['drain','drainage','sewer','gutter','नाली','जल निकासी','गटार','ड्रेनेज'],
        'STREET_LIGHTS'      => ['street light','streetlight','lamp','स्ट्रीट लाइट','पथदिवा','दिवा'],
        'PUBLIC_HEALTH'      => ['health','hospital','disease','mosquito','डेंगू','मलेरिया','स्वास्थ्य','आरोग्य'],
        'GOVERNMENT_SERVICES'=> ['certificate','pension','ration','aadhaar','scheme','प्रमाणपत्र','राशन','योजना'],
    ];

    foreach ($keywordMap as $code => $keywords) {
        foreach ($keywords as $kw) {
            if ($kw !== '' && mb_strpos($t, mb_strtolower($kw)) !== false) {
                foreach ($categories as $c) {
                    if ($c['code'] === $code) return $code;
                }
            }
        }
    }
    return null;
}

function trim_text(string $text, int $maxChars): string
{
    $text = preg_replace('/\s+/u', ' ', trim($text));
    if (mb_strlen($text) <= $maxChars) return $text;
    $cut = mb_substr($text, 0, $maxChars);
    $lastSpace = mb_strrpos($cut, ' ');
    if ($lastSpace !== false && $lastSpace > $maxChars * 0.6) {
        $cut = mb_substr($cut, 0, $lastSpace);
    }
    return rtrim($cut, " ,.;:-") . '…';
}

function normalize_sentence(string $text): string
{
    $text = preg_replace('/\s+/u', ' ', trim($text));
    $text = preg_replace('/^(complaint|problem|issue)\s*[:\-]\s*/iu', '', $text);
    return $text;
}

function clamp_ai_text(?string $value, int $maxChars): ?string
{
    if ($value === null) return null;
    $cleaned = normalize_sentence($value);
    if ($cleaned === '') return null;
    return trim_text($cleaned, $maxChars);
}