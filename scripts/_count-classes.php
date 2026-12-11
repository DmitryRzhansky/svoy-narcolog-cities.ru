<?php
foreach (['alkogol-posle-kapelnitsy-ot-zapoya', 'ploho-posle-kapelnitsy-ot-zapoya', 'protivopokazaniya-k-kapelnitse-ot-zapoya'] as $slug) {
    $h = file_get_contents(__DIR__ . "/../app/data/blog/$slug/article.html");
    echo "$slug\n";
    echo '  nova-panel: ' . substr_count($h, 'nova-panel') . "\n";
    echo '  nova-pull: ' . substr_count($h, 'nova-pull') . "\n";
    echo '  nova-chapter: ' . substr_count($h, 'nova-chapter') . "\n";
    preg_match_all('#<p class="([^"]+)#', $h, $m);
    $counts = array_count_values($m[1] ?? []);
    arsort($counts);
    foreach ($counts as $c => $n) {
        echo "  p.$c: $n\n";
    }
    echo "\n";
}