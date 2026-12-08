<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed'], JSON_UNESCAPED_UNICODE);
    exit;
}


$name = trim((string) ($_POST['name'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$page = trim((string) ($_POST['page'] ?? ''));

$phoneDigits = preg_replace('/\D+/', '', $phone) ?? '';

if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 60) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Укажите корректное имя'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!preg_match('/^(?:7|8)?9\d{9}$/', $phoneDigits)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Укажите корректный телефон'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($message !== '' && mb_strlen($message) > 1000) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Сообщение слишком длинное'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($phoneDigits[0] === '8') {
    $phoneDigits = '7' . substr($phoneDigits, 1);
} elseif ($phoneDigits[0] === '9') {
    $phoneDigits = '7' . $phoneDigits;
}

$formattedPhone = '+7 (' . substr($phoneDigits, 1, 3) . ') '
    . substr($phoneDigits, 4, 3) . '-'
    . substr($phoneDigits, 7, 2) . '-'
    . substr($phoneDigits, 9, 2);

$text = "Новая заявка:\n";
$text .= 'Имя: ' . $name . "\n";
$text .= 'Телефон: ' . $formattedPhone . "\n";

if ($message !== '') {
    $text .= 'Сообщение: ' . $message . "\n";
}

$host = $_SERVER['HTTP_HOST'] ?? 'svoy-narcolog.ru';
$text .= 'Сайт: ' . $host . "\n";

if ($page !== '') {
    $text .= 'Страница: ' . $page . "\n";
}

$telegramConfigPath = getenv('TELEGRAM_CONFIG_PATH');
if (!is_string($telegramConfigPath) || trim($telegramConfigPath) === '') {
    $telegramConfigPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'private' . DIRECTORY_SEPARATOR . 'telegram.php';
}

$telegramConfig = null;
if (is_file($telegramConfigPath)) {
    try {
        $loadedConfig = require $telegramConfigPath;
        if (is_array($loadedConfig)) {
            $telegramConfig = $loadedConfig;
        }
    } catch (Throwable $error) {
        error_log('Telegram configuration could not be loaded.');
    }
}

$telegramToken = is_array($telegramConfig) ? (string) ($telegramConfig['token'] ?? '') : '';
$chatId = is_array($telegramConfig) ? (string) ($telegramConfig['chat_id'] ?? '') : '';
if ($telegramToken === '' || $chatId === '') {
    $telegramToken = (string) (getenv('TELEGRAM_BOT_TOKEN') ?: '');
    $chatId = (string) (getenv('TELEGRAM_CHAT_ID') ?: '');
}

if ($telegramToken === '' || $chatId === '') {
    error_log('Telegram credentials are not configured.');
    http_response_code(502);
    echo json_encode([
        'ok' => false,
        'error' => 'Не удалось отправить заявку. Позвоните нам или напишите в мессенджер.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$payload = http_build_query([
    'chat_id' => $chatId,
    'text' => $text,
]);

$telegramApiBaseUrl = getenv('TELEGRAM_API_BASE_URL');
if (!is_string($telegramApiBaseUrl) || trim($telegramApiBaseUrl) === '') {
    $telegramApiBaseUrl = 'https://api.telegram.org';
}

$url = rtrim($telegramApiBaseUrl, '/') . '/bot' . $telegramToken . '/sendMessage';

if (!function_exists('curl_init')) {
    error_log('Telegram delivery failed: PHP cURL is unavailable.');
    http_response_code(502);
    echo json_encode([
        'ok' => false,
        'error' => 'Не удалось отправить заявку. Позвоните нам или напишите в мессенджер.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$telegramApiHost = (string) (parse_url($telegramApiBaseUrl, PHP_URL_HOST) ?: '');
$telegramApiPort = (int) (parse_url($telegramApiBaseUrl, PHP_URL_PORT) ?: 443);
$telegramApiIp = trim((string) (getenv('TELEGRAM_API_IP') ?: ''));
if ($telegramApiIp === '' && $telegramApiHost === 'api.telegram.org' && $telegramApiPort === 443) {
    // The server's default DNS route to Telegram times out; this API node is reachable.
    $telegramApiIp = '149.154.167.220';
}

$curlOptions = [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 8,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
];
if ($telegramApiHost !== '' && filter_var($telegramApiIp, FILTER_VALIDATE_IP)) {
    $curlOptions[CURLOPT_RESOLVE] = [
        $telegramApiHost . ':' . $telegramApiPort . ':' . $telegramApiIp,
    ];
}

$curlHandle = curl_init($url);
if ($curlHandle === false) {
    error_log('Telegram delivery failed: cURL could not be initialized.');
    http_response_code(502);
    echo json_encode([
        'ok' => false,
        'error' => 'Не удалось отправить заявку. Позвоните нам или напишите в мессенджер.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

curl_setopt_array($curlHandle, $curlOptions);
$responseBody = curl_exec($curlHandle);
$curlError = curl_error($curlHandle);
$httpStatus = (int) curl_getinfo($curlHandle, CURLINFO_HTTP_CODE);
curl_close($curlHandle);

if (!is_string($responseBody)) {
    error_log('Telegram transport failed: ' . ($curlError !== '' ? $curlError : 'no response'));
}
$responseData = is_string($responseBody) ? json_decode($responseBody, true) : null;

if (!is_array($responseData) || empty($responseData['ok'])) {
    error_log('Telegram API rejected the delivery (HTTP ' . $httpStatus . ').');
    http_response_code(502);
    echo json_encode([
        'ok' => false,
        'error' => 'Не удалось отправить заявку. Позвоните нам или напишите в мессенджер.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
