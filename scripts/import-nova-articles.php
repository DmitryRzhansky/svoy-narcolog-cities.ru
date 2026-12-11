<?php
declare(strict_types=1);

/**
 * One-off import: converts Nova Markdown articles to blog HTML.
 * Run: php scripts/import-nova-articles.php
 */

$root = dirname(__DIR__);
$nova = 'C:/Users/User/Desktop/Нова';
$blogImages = $root . '/assets/images/blog';

$citation = static function (int $n): string {
    return '<sup><a class="blog-citation" href="#source-' . $n . '" aria-label="Источник ' . $n . '">[' . $n . ']</a></sup>';
};

$footnoteToCitations = static function (string $text) use ($citation): string {
    return preg_replace_callback('/\[\^(\d+)\]/', static fn($m) => $citation((int) $m[1]), $text) ?? $text;
};

$mdToParagraphs = static function (string $md) use ($footnoteToCitations): string {
    $lines = preg_split('/\r\n|\n|\r/', $md) ?: [];
    $html = '';
    $inUl = false;
    $flushUl = static function () use (&$html, &$inUl): void {
        if ($inUl) {
            $html .= '</ul>';
            $inUl = false;
        }
    };
    foreach ($lines as $line) {
        $trim = trim($line);
        if ($trim === '' || str_starts_with($trim, '---') || str_starts_with($trim, 'H1:')
            || str_starts_with($trim, 'Title:') || str_starts_with($trim, 'Description:')
            || str_starts_with($trim, '**ALT:**') || str_starts_with($trim, '**Имя файла:**')
            || str_starts_with($trim, '![[') || str_starts_with($trim, '# ') || str_starts_with($trim, '## Словарь')
            || str_starts_with($trim, '|Термин|') || str_starts_with($trim, '|---|')) {
            continue;
        }
        if (preg_match('/^\[\^(\d+)\]:/u', $trim) === 1 || str_starts_with($trim, '## Источники')) {
            break;
        }
        if (preg_match('/^## (.+)$/u', $trim, $m) === 1) {
            $flushUl();
            $id = preg_replace('/[^\pL\pN]+/u', '-', mb_strtolower($m[1]));
            $id = trim($id, '-') ?: 'section';
            $html .= '<h2 id="' . htmlspecialchars($id, ENT_QUOTES | ENT_SUBSTITUTE) . '">'
                . htmlspecialchars($m[1], ENT_QUOTES | ENT_SUBSTITUTE) . '</h2>';
            continue;
        }
        if (preg_match('/^### (.+)$/u', $trim, $m) === 1) {
            $flushUl();
            $html .= '<h3>' . htmlspecialchars($m[1], ENT_QUOTES | ENT_SUBSTITUTE) . '</h3>';
            continue;
        }
        if (preg_match('/^- (.+)$/u', $trim, $m) === 1) {
            if (!$inUl) {
                $html .= '<ul>';
                $inUl = true;
            }
            $item = $footnoteToCitations($m[1]);
            $item = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $item) ?? $item;
            $html .= '<li>' . $item . '</li>';
            continue;
        }
        $flushUl();
        $p = $footnoteToCitations($trim);
        $p = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $p) ?? $p;
        $html .= '<p>' . $p . '</p>';
    }
    $flushUl();
    return $html;
};

$parseSources = static function (string $md): array {
    $byNum = [];
    if (!preg_match('/## Источники\s*(.+?)(?:\n## |\z)/su', $md, $block)) {
        return [];
    }
    if (preg_match_all('/\[\^(\d+)\]:\s*(.+?)(?=\n\[\^|\z)/su', $block[1], $matches, PREG_SET_ORDER)) {
        foreach ($matches as $m) {
            $num = (int) $m[1];
            $body = trim(preg_replace('/\s+/u', ' ', $m[2]) ?? $m[2]);
            if (!preg_match('~\[([^\]]+)\]\((https?://[^\)]+)\)~', $body, $link)) {
                continue;
            }
            $title = trim(substr($body, 0, (int) strpos($body, '[')));
            if ($title === '') {
                $title = $link[1];
            }
            $extra = [];
            if (preg_match_all('~\[([^\]]+)\]\((https?://[^\)]+)\)~', $body, $all, PREG_SET_ORDER) > 1) {
                foreach (array_slice($all, 1) as $item) {
                    $extra[] = ['title' => $item[1], 'url' => $item[2]];
                }
            }
            $byNum[$num] = ['title' => rtrim($title), 'url' => $link[2], 'links' => $extra];
        }
    }
    return $byNum;
};

$renumberCitations = static function (string $html, array $byNum): array {
    if (!preg_match_all('/href="#source-(\d+)"/', $html, $used, PREG_SET_ORDER)) {
        return [$html, []];
    }
    $nums = [];
    foreach ($used as $u) {
        $nums[(int) $u[1]] = true;
    }
    $keys = array_keys($nums);
    sort($keys, SORT_NUMERIC);
    $map = [];
    $sources = [];
  $next = 1;
    foreach ($keys as $old) {
        if (!isset($byNum[$old])) {
            throw new RuntimeException("Missing footnote definition [^$old] in sources");
        }
        $map[$old] = $next;
        $sources[] = $byNum[$old];
        $next++;
    }
    $html = preg_replace_callback('/href="#source-(\d+)"/', static function ($m) use ($map) {
        $old = (int) $m[1];
        $new = $map[$old] ?? $old;
        return 'href="#source-' . $new . '"';
    }, $html) ?? $html;
    $html = preg_replace_callback('/aria-label="Источник (\d+)"/', static function ($m) use ($map) {
        $old = (int) $m[1];
        $new = $map[$old] ?? $old;
        return 'aria-label="Источник ' . $new . '"';
    }, $html) ?? $html;
    $html = preg_replace_callback('/>\[(\d+)\]</', static function ($m) use ($map) {
        $old = (int) $m[1];
        $new = $map[$old] ?? $old;
        return '>[' . $new . ']<';
    }, $html) ?? $html;
    return [$html, $sources];
};

$articles = [
  'alkogol-posle-kapelnitsy-ot-zapoya' => [
    'file' => 'Статья 1.md',
    'cover_alt' => 'Врач предупреждает об опасности употребления алкоголя после капельницы от запоя.',
    'meta_title' => 'Алкоголь после капельницы от запоя: ограничения и последствия',
    'description' => 'Универсального безопасного срока после капельницы от запоя нет. Почему пиво и вино тоже могут быть опасны, что делать после повторного употребления и когда вызвать скорую.',
    'day_order' => 4,
    'faq' => [
      ['question' => 'Можно ли через сутки выпить бокал пива?', 'answer' => '<p>Безопасного срока для всех нет. Даже небольшая порция алкоголя может быть опасна на фоне лекарств или при зависимости. Уточните ограничения у врача, который проводил лечение.</p>'],
      ['question' => 'Помогает ли капельница «защитить» от опьянения?', 'answer' => '<p>Нет. Инфузия не отменяет действие новой порции спиртного и не ускоряет выведение этанола в изученных условиях.</p>'],
    ],
  ],
  'ploho-posle-kapelnitsy-ot-zapoya' => [
    'file' => 'Статья 2.md',
    'cover_alt' => 'Врач осматривает пациента при ухудшении самочувствия после капельницы от запоя.',
    'meta_title' => 'Плохо после капельницы от запоя: сколько длится и когда нужна помощь',
    'description' => 'Почему после капельницы от запоя может стать хуже, в том числе на следующий день. Сколько может длиться недомогание, что означают сонливость и изменения давления, когда вызывать скорую.',
    'day_order' => 5,
    'faq' => [
      ['question' => 'Нормально ли, если на второй день снова дрожат руки?', 'answer' => '<p>Симптомы отмены могут возвращаться или усиливаться. Это не повод ждать без врача: сообщите специалисту и при опасных признаках вызывайте скорую.</p>'],
      ['question' => 'Обязательно ли ставить вторую капельницу?', 'answer' => '<p>Нет. Повторный осмотр нужен, чтобы выяснить причину жалоб; врач решает, какая помощь показана дальше.</p>'],
    ],
  ],
  'protivopokazaniya-k-kapelnitse-ot-zapoya' => [
    'file' => 'Статья 3.md',
    'cover_alt' => 'Врач оценивает противопоказания к капельнице от запоя с учётом состояния сердца, почек и лёгких.',
    'meta_title' => 'Когда капельница от запоя опасна: противопоказания и риски',
    'description' => 'При каких заболеваниях и состояниях капельница от запоя может навредить, как врач оценивает риски и когда вместо домашней инфузии нужна скорая помощь или стационар.',
    'day_order' => 6,
    'faq' => [
      ['question' => 'Можно ли ставить капельницу при диабете?', 'answer' => '<p>Диабет сам по себе не запрещает все инфузии. Врач учитывает уровень глюкозы и подбирает состав раствора по показаниям.</p>'],
      ['question' => 'Если в прошлый раз перенёс хорошо, значит ли это, что сейчас тоже безопасно?', 'answer' => '<p>Нет. Тяжесть отмены, работа сердца и почек и принимаемые лекарства могли измениться — врач оценивает состояние заново.</p>'],
    ],
  ],
];

foreach ($articles as $slug => $cfg) {
  $mdPath = $nova . '/' . $cfg['file'];
  if (!is_file($mdPath)) {
    fwrite(STDERR, "Missing $mdPath\n");
    exit(1);
  }
  $md = file_get_contents($mdPath);
  if (!is_string($md)) {
    exit(1);
  }
  if (preg_match('/^H1:\s*(.+)$/m', $md, $h1)) {
    $title = trim($h1[1]);
  } else {
    $title = $cfg['meta_title'];
  }

  $body = $mdToParagraphs($md);
  $lead = '';
  if (preg_match('/<p>(.+?)<\/p>/', $body, $firstP)) {
    $lead = '<p class="article-lead">' . strip_tags($firstP[1], '<sup><a><strong>') . '</p>';
    $body = preg_replace('/<p>' . preg_quote($firstP[1], '/') . '<\/p>/', '', $body, 1) ?? $body;
  }

  $emergency = '<aside class="doctor-advice" data-no-gallery=""><strong>Когда звонить 103 или 112</strong>'
    . '<p>При потере сознания, судорогах, нарушении дыхания, спутанности, галлюцинациях, сильной боли в груди или подозрении на алкогольное отравление не откладывайте вызов скорой.</p>'
    . '<!--article-author--></aside>';

  $visitBox = '<aside class="visit-box"><div><small>Помощь на дому</small>'
    . '<p>Если нужна оценка состояния и инфузия по показаниям, врач может приехать в Иваново и по области.</p></div>'
    . '<a href="/uslugi/kapelnitsa/ot-zapoya/">Капельница от запоя в Иванове<span aria-hidden="true" class="read-arrow"></span></a></aside>';

  $html = $lead . $emergency . $body . $visitBox;

  $html = str_replace(
    'инфузией',
  '<span data-blog-term="infusion">инфузией</span>',
    $html
  );
  $html = preg_replace('/(алкогольн(ый|ого)? делирий|делирий \(белая горячка\)|алкогольный делирий)/u',
    '<span data-blog-term="term-0-11">$1</span>', $html, 1) ?? $html;

  $dir = $root . '/app/data/blog/' . $slug;
  if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
  }
  $byNum = $parseSources($md);
  [$html, $sources] = $renumberCitations($html, $byNum);
  file_put_contents($dir . '/article.html', $html);

  $meta = [
    'title' => $title,
    'meta_title' => $cfg['meta_title'],
    'description' => $cfg['description'],
    'status' => 'published',
    'published_at' => '2026-12-10',
    'updated_at' => '2026-12-11',
    'day_order' => $cfg['day_order'],
    'author' => 'morozov-ruslan',
    'reviewer' => 'paramonov-sergey-vladimirovich',
    'cover' => '/assets/images/blog/' . $slug . '.webp',
    'cover_alt' => $cfg['cover_alt'],
    'cover_width' => 1600,
    'cover_height' => 900,
    'summary' => [
      mb_substr($cfg['description'], 0, 160),
      'Материал ориентирован на семьи в Шуе и Ивановской области: когда ждать улучшения нельзя и куда обратиться.',
      'В тексте — сноски на клинические рекомендации и справочники; схему лечения подбирает врач.',
    ],
    'summary_icons' => ['warning', 'stethoscope', 'book-open'],
    'summary_hide' => true,
    'styles' => ['/assets/css/blog/guide.css'],
    'scripts' => [],
    'sources' => $sources,
    'faq_title' => 'Частые вопросы',
    'faq' => $cfg['faq'],
    'services' => [
      '/uslugi/kapelnitsa/ot-zapoya/',
      '/uslugi/kapelnitsa/ot-zapoya/oblast/shuya/',
    ],
    'specialist' => 'paramonov-sergey-vladimirovich',
  ];
  file_put_contents($dir . '/meta.json', json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
  echo "Wrote $slug (" . count($sources) . " sources)\n";
}

// WebP covers
$map = [
  'alkogol-posle-kapelnitsy-ot-zapoya.webp' => 'Pasted image 20261210165445.png',
  'ploho-posle-kapelnitsy-ot-zapoya.webp' => 'Pasted image 20261210191332.png',
  'protivopokazaniya-k-kapelnitse-ot-zapoya.webp' => 'Pasted image 20261210221257.png',
];
foreach ($map as $webp => $png) {
  $in = $nova . '/' . $png;
  $out = $blogImages . '/' . $webp;
  $img = imagecreatefrompng($in);
  imagepalettetotruecolor($img);
  imagealphablending($img, true);
  imagesavealpha($img, true);
  imagewebp($img, $out, 90);
  imagedestroy($img);
  echo "Image $webp\n";
}

echo "Done.\n";