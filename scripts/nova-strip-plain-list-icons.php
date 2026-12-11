<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

$revert = [
    '<li><span class="clinical-icon ic-ambulance" aria-hidden="true"></span><strong>Симптомы</strong> какие симптомы' => '<li>какие симптомы',
    '<li><span class="clinical-icon ic-hospital" aria-hidden="true"></span><strong>Отмена в прошлом</strong> были ли раньше' => '<li>были ли раньше',
    '<li><span class="clinical-icon ic-hospital" aria-hidden="true"></span><strong>Отмена в прошлом</strong> были ли прежде' => '<li>были ли прежде',
];

foreach (
    [
        'protivopokazaniya-k-kapelnitse-ot-zapoya',
        'ploho-posle-kapelnitsy-ot-zapoya',
        'alkogol-posle-kapelnitsy-ot-zapoya',
    ] as $slug
) {
    $path = "$blogDir/$slug/article.html";
    $html = file_get_contents($path);
    if (!is_string($html)) {
        continue;
    }
    if ($slug === 'alkogol-posle-kapelnitsy-ot-zapoya') {
        continue;
    }
    foreach ($revert as $from => $to) {
        $html = str_replace($from, $to, $html);
    }
    file_put_contents($path, $html);
    BlogBody::build($html, (new BlogCatalog($blogDir))->find($slug));
    echo "Stripped plain list icons: $slug\n";
}