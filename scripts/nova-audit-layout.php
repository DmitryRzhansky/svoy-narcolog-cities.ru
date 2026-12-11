<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
$slugs = [
    'alkogol-posle-kapelnitsy-ot-zapoya',
    'ploho-posle-kapelnitsy-ot-zapoya',
    'protivopokazaniya-k-kapelnitse-ot-zapoya',
];

$issues = [];

foreach ($slugs as $slug) {
    $h = file_get_contents("$blogDir/$slug/article.html");
    if (!is_string($h)) {
        $issues[$slug][] = 'cannot read';
        continue;
    }
    if (preg_match('#<li><span class="clinical-icon[^>]+></span><strong>#', $h)) {
        $issues[$slug][] = 'clinical-icon inside plain <ul> list item';
    }
    if (str_contains($h, 'nova-panel')) {
        $issues[$slug][] = 'nova-panel remains';
    }
    if (str_contains($h, '|Решение врача|')) {
        $issues[$slug][] = 'markdown table leak';
    }
    if (str_contains($h, 'visit-box--nova--nova') || preg_match('#visit-box visit-box--nova visit-box#', $h)) {
        $issues[$slug][] = 'broken visit-box classes';
    }
    if (preg_match('#</ul></div><p>Если медработник#', $h) && !str_contains($h, 'visit-grounds')) {
        $issues[$slug][] = 'orphan </div> after ul (ploho pattern)';
    }
    if (preg_match('#<div class="urgent-note">(?!.*?</div>)#s', $h) && substr_count($h, '<div class="urgent-note">') > substr_count($h, 'urgent-note"></div>')) {
        // rough: count closing for urgent-note
    }
    $openDiv = substr_count($h, '<div');
    $closeDiv = substr_count($h, '</div>');
    if ($openDiv !== $closeDiv) {
        $issues[$slug][] = "motion div imbalance open=$openDiv close=$closeDiv";
    }
    $openSec = substr_count($h, '<section');
    $closeSec = substr_count($h, '</section>');
    if ($openSec !== $closeSec) {
        $issues[$slug][] = "section imbalance open=$openSec close=$closeSec";
    }
    $proseDirect = []; // checked in browser
}

foreach ($slugs as $slug) {
    echo "$slug\n";
    if (empty($issues[$slug])) {
        echo "  OK\n";
    } else {
        foreach ($issues[$slug] as $i) {
            echo "  ! $i\n";
        }
    }
    echo "\n";
}