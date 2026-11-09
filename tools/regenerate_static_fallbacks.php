<?php

declare(strict_types=1);

define('SITE_RENDERING', true);
require dirname(__DIR__) . '/app/PageRenderer.php';

$root = dirname(__DIR__);
$pagesPath = $root . '/app/data/pages.json';
$pages = json_decode((string) file_get_contents($pagesPath), true);
if (!is_array($pages)) {
    throw new RuntimeException('Page registry is invalid.');
}

$renderer = new PageRenderer($root);
$_SERVER['HTTP_HOST'] = 'svoy-narcolog.ru';
$_SERVER['HTTPS'] = 'on';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$renderedCount = 0;

foreach ($pages as $route => $page) {
    if (!is_array($page)) {
        continue;
    }
    $fallback = $page['fallback'] ?? null;
    if (!is_string($fallback) || $fallback === '' || str_starts_with($fallback, '/')
        || preg_match('~(?:^|[\\/])\.\.(?:[\\/]|$)~', $fallback) === 1) {
        throw new RuntimeException('Invalid fallback path for ' . $route);
    }

    $_SERVER['REQUEST_URI'] = $route;
    http_response_code(200);
    ob_start();
    $renderer->render((string) $route);
    $html = ob_get_clean();
    if (!is_string($html) || preg_match('~<!doctype\s+html~i', $html) !== 1) {
        throw new RuntimeException('Unable to render ' . $route);
    }
    $trimmedHtml = preg_replace('~[ \t]+(?=\r?$)~m', '', $html);
    if (is_string($trimmedHtml)) {
        $html = $trimmedHtml;
    }

    $destination = $root . DIRECTORY_SEPARATOR . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $fallback);
    $directory = dirname($destination);
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Unable to create fallback directory for ' . $route);
    }
    $written = false;
    for ($attempt = 0; $attempt < 10; $attempt++) {
        if (@file_put_contents($destination, $html, LOCK_EX) !== false) {
            $written = true;
            break;
        }
        usleep(200000);
    }
    if (!$written) {
        throw new RuntimeException('Unable to write fallback for ' . $route);
    }
    $renderedCount++;
}

fwrite(STDOUT, 'Regenerated ' . $renderedCount . " static fallbacks.\n");
