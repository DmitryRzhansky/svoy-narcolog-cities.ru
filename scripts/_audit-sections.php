<?php
$slugs = ['alkogol-posle-kapelnitsy-ot-zapoya', 'ploho-posle-kapelnitsy-ot-zapoya', 'protivopokazaniya-k-kapelnitse-ot-zapoya'];
foreach ($slugs as $slug) {
    echo "== $slug ==\n";
    $h = file_get_contents(__DIR__ . "/../app/data/blog/$slug/article.html");
    preg_match_all('#<h2[^>]*id="([^"]+)"[^>]*>([^<]+)</h2>#u', $h, $m, PREG_SET_ORDER);
    foreach ($m as $i => $row) {
        $start = strpos($h, $row[0]);
        $next = isset($m[$i + 1]) ? strpos($h, $m[$i + 1][0]) : strpos($h, '<aside class="nova-series"');
        if ($next === false) {
            $next = strlen($h);
        }
        $chunk = substr($h, $start, $next - $start);
        $p = substr_count($chunk, '<p>');
        $panels = str_contains($chunk, 'nova-panel-stack') ? 'panels' : '-';
        echo "  [$p p][$panels] {$row[2]}\n";
    }
    echo "  prep-list: " . (str_contains($h, 'prep-list--check') ? 'check' : 'plain') . "\n";
    echo "  series cover: " . (str_contains($h, 'nova-series__cover') ? 'yes' : 'no') . "\n\n";
}