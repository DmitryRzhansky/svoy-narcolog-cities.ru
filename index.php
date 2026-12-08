<?php

declare(strict_types=1);

// PHP's built-in server sends requests through this router script. Let real
// public assets bypass PHP so local previews behave like Apache with -f rules.
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (PHP_SAPI === 'cli-server' && in_array($requestPath, ['/robots.txt', '/sitemap.xml'], true)) {
    return false;
}
if (is_string($requestPath) && str_starts_with($requestPath, '/assets/')) {
    $assetRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'assets');
    $assetPath = realpath(__DIR__ . DIRECTORY_SEPARATOR . ltrim(rawurldecode($requestPath), '/\\'));
    $publicExtensions = '/\.(?:css|js|mjs|map|svg|png|jpe?g|webp|gif|ico|woff2?|ttf|eot|docx)$/i';

    if (
        $assetRoot !== false
        && $assetPath !== false
        && is_file($assetPath)
        && str_starts_with($assetPath, $assetRoot . DIRECTORY_SEPARATOR)
        && preg_match($publicExtensions, $assetPath) === 1
    ) {
        return false;
    }
}

if ($requestPath === '/send.php' && is_file(__DIR__ . '/send.php')) {
    return false;
}

define('SITE_RENDERING', true);

require __DIR__ . '/app/PageRenderer.php';

try {
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $requestPath = parse_url($requestUri, PHP_URL_PATH);
    if (!is_string($requestPath)) {
        $requestPath = '/';
    }

    if (preg_match('~\A/uslugi/kapelnitsa-ot-zapoya(?:/(.*))?\z~', $requestPath, $legacyKapelnitsaMatch) === 1) {
        $legacyKapelnitsaSuffix = trim((string) ($legacyKapelnitsaMatch[1] ?? ''), '/');
        if (in_array($legacyKapelnitsaSuffix, ['shuya', 'kineshma', 'kokhma', 'furmanov', 'privolzhsk'], true)) {
            $legacyKapelnitsaSuffix = 'oblast/' . $legacyKapelnitsaSuffix;
        }
        $targetPath = '/uslugi/kapelnitsa/ot-zapoya/'
            . ($legacyKapelnitsaSuffix !== '' ? $legacyKapelnitsaSuffix . '/' : '');
        $queryString = trim((string) ($_SERVER['QUERY_STRING'] ?? ''));
        if ($queryString !== '') { $targetPath .= '?' . $queryString; }
        header('Location: ' . $targetPath, true, 301);
        exit;
    }

    if (preg_match('/(?:^|\/)index\.html\z/i', $requestPath)) {
        $requestPath = substr($requestPath, 0, -strlen('index.html'));
        if ($requestPath === '') {
            $requestPath = '/';
        } elseif (substr($requestPath, -1) !== '/') {
            $requestPath .= '/';
        }
    }

    $renderer = new PageRenderer(__DIR__);
    $renderer->render($requestPath);
} catch (Throwable $error) {
    error_log('[page-renderer] ' . $error->getMessage());
    http_response_code(500);
    echo 'Internal Server Error';
}
