<?php
declare(strict_types=1);

class DeepSeekClient
{
    public static function analyze(string $text, string $language, array $categories): array
    {
        $categoryLines = [];
        foreach ($categories as $c) {
            $categoryLines[] = sprintf(
                '- code=%s | en=%s | hi=%s | mr=%s',
                $c['code'], $c['name_en'], $c['name_hi'] ?? '', $c['name_mr'] ?? ''
            );
        }
        $categoryList = implode("\n", $categoryLines);

        $systemPrompt = <<<PROMPT
You are a strict JSON formatter for an Indian government grievance system.
Return ONLY valid JSON. No markdown. No explanations. No extra keys.

Exact schema:
{
  "title": "short title in input language, 4-8 words, max 60 characters",
  "description_formatted": "cleaned complaint in input language, 1-2 short sentences, max 220 characters",
  "description_en": "English version of the same description, 1-2 short sentences, max 220 characters",
  "location": "extracted place/landmark/area from the complaint, or empty string if none",
  "language": "en|hi|mr",
  "summary": "one line in input language, max 100 characters",
  "category_code": "one code from the list below",
  "priority": "low|medium|high|urgent",
  "confidence": 0.0
}

Hard rules:
- description_formatted: max 220 characters. One or two sentences. No greetings, no storytelling, no repetition.
- description_en: max 220 characters, direct English translation.
- summary: max 100 characters, one short line.
- title: max 60 characters.
- location: only extract if the citizen mentions a place, road, ward, landmark or area. Do not invent. Empty string if absent.
- category_code: must exactly match one code from the list.
- priority: urgent if life-threatening, high if serious, medium if standard, low if minor.
- confidence: 0 to 1.

Categories:
{$categoryList}
PROMPT;

        $userPrompt = "Language: {$language}\nComplaint:\n{$text}\n\nReturn the JSON only.";

        $payload = [
            'model' => (string)env('DEEPSEEK_MODEL', 'deepseek-chat'),
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
            'response_format' => ['type' => 'json_object'],
            'temperature' => 0.1,
            'max_tokens' => 500,
            'stream' => false,
        ];

        $maxRetries = max(1, (int)env('DEEPSEEK_MAX_RETRIES', 2));
        $lastError = null;

        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            $response = self::post($payload);
            if ($response === null) {
                $lastError = 'request_failed';
                continue;
            }
            if (isset($response['error'])) {
                $lastError = 'api_error';
                error_log('[Loksetu] DeepSeek error: ' . json_encode($response['error']));
                if (($response['error']['code'] ?? '') === 'rate_limit_exceeded') {
                    usleep(800000);
                    continue;
                }
                break;
            }
            $content = $response['choices'][0]['message']['content'] ?? null;
            if (!is_string($content) || $content === '') {
                $lastError = 'empty_content';
                continue;
            }
            $parsed = self::parse_json($content);
            if ($parsed === null) {
                $lastError = 'invalid_json';
                continue;
            }
            return ['ok' => true, 'data' => $parsed, 'raw' => $response];
        }

        return ['ok' => false, 'error' => $lastError ?? 'unknown'];
    }

    private static function post(array $payload): ?array
    {
        $url = (string)env('DEEPSEEK_API_URL');
        $apiKey = (string)env('DEEPSEEK_API_KEY');
        $timeout = (int)env('DEEPSEEK_TIMEOUT_SECONDS', 20);
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE);

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $apiKey,
                ],
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_CONNECTTIMEOUT => 8,
            ]);
            $raw = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);
            if ($raw === false) {
                error_log('[Loksetu] DeepSeek curl error: ' . $err);
                return null;
            }
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : null;
        }

        $ctx = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\nAuthorization: Bearer {$apiKey}\r\n",
                'content' => $body,
                'timeout' => $timeout,
                'ignore_errors' => true,
            ],
        ]);
        $raw = @file_get_contents($url, false, $ctx);
        if ($raw === false) return null;
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }

    private static function parse_json(string $content): ?array
    {
        $trimmed = trim($content);
        if (str_starts_with($trimmed, '```')) {
            $trimmed = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $trimmed);
            $trimmed = trim((string)$trimmed);
        }
        $decoded = json_decode($trimmed, true);
        return is_array($decoded) ? $decoded : null;
    }
}