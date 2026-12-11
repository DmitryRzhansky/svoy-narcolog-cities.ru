<?php
declare(strict_types=1);

/** Снимает авто-панели (--auto) с ploho/protiv — остаётся обычный текст. */

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

foreach (['ploho-posle-kapelnitsy-ot-zapoya' => 'flow', 'protivopokazaniya-k-kapelnitse-ot-zapoya' => 'flow'] as $slug => $mode) {
    $path = "$blogDir/$slug/article.html";
    $html = file_get_contents($path);
    if (!is_string($html)) {
        throw new RuntimeException("Cannot read $path");
    }
    for ($i = 0; $i < 80; $i++) {
        $html = preg_replace(
            '#<div class="nova-panel nova-panel--auto">\s*(<p[^>]*>.*?</p>)\s*</div>#su',
            '$1',
            $html
        ) ?? $html;
    }
    $html = preg_replace(
        '#<div class="nova-panel-stack">(\s*(?:<p[^>]*>.*?</p>\s*)+)</div>#su',
        '$1',
        $html
    ) ?? $html;
    $html = preg_replace('#<div class="nova-panel-stack">\s*</div>#u', '', $html) ?? $html;

    $html = preg_replace(
        '#<div class="nova-kapelnitsa(?:\s+nova-kapelnitsa--\w+)?">#',
        '<div class="nova-kapelnitsa nova-kapelnitsa--' . $mode . '">',
        $html,
        1
    ) ?? $html;
    $html = preg_replace(
        '#<aside class="visit-box(?! visit-box--nova)([^"]*)"#',
        '<aside class="visit-box visit-box--nova$1"',
        $html
    ) ?? $html;

    file_put_contents($path, $html);
    BlogBody::build($html, (new BlogCatalog($blogDir))->find($slug));
    echo "Unwrapped $slug\n";
}

$alkPath = "$blogDir/alkogol-posle-kapelnitsy-ot-zapoya/article.html";
$alk = file_get_contents($alkPath);
if (is_string($alk)) {
    $alk = str_replace('<div class="nova-kapelnitsa">', '<div class="nova-kapelnitsa nova-kapelnitsa--rich">', $alk);
    for ($i = 0; $i < 40; $i++) {
        $next = preg_replace(
            '#<div class="nova-panel(?:\s+nova-panel--[a-z0-9-]+)?">\s*(.*?)\s*</div>#su',
            '$1',
            $alk
        );
        if ($next === null || $next === $alk) {
            break;
        }
        $alk = $next;
    }
    $alk = preg_replace(
        '#<div class="nova-panel-stack[^"]*"[^>]*>(.*?)</div>#su',
        '$1',
        $alk
    ) ?? $alk;
    $alk = preg_replace(
        '#<aside class="visit-box(?! visit-box--nova)([^"]*)"#',
        '<aside class="visit-box visit-box--nova$1"',
        $alk
    ) ?? $alk;
    file_put_contents($alkPath, $alk);
    BlogBody::build($alk, (new BlogCatalog($blogDir))->find('alkogol-posle-kapelnitsy-ot-zapoya'));
    echo "Tagged alkogol rich\n";
}

echo "Done unwrap\n";