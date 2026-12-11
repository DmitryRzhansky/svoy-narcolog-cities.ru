<?php
declare(strict_types=1);

$path = __DIR__ . '/../app/data/blog/ploho-posle-kapelnitsy-ot-zapoya/article.html';
$html = file_get_contents($path);
if ($html === false) {
    fwrite(STDERR, "Cannot read article\n");
    exit(1);
}

$html = str_replace(
    '</li></ul></div><p>Если медработник еще рядом',
    '</li></ul><p>Если медработник еще рядом',
    $html
);

$html = str_replace(
    'после приступа проверьте дыхание.</li></ul><p>Если у человека нарушено сознание',
    'после приступа проверьте дыхание.</li></ul></div><p>Если у человека нарушено сознание',
    $html
);

file_put_contents($path, $html);
echo "Fixed ploho article.html\n";