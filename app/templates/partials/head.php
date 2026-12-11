<?php
if (!defined('SITE_RENDERING')) {
    http_response_code(404);
    exit;
}
$headEscape = static function ($value): string {
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$headPath = parse_url((string) ($page['canonical'] ?? ''), PHP_URL_PATH);
$headIsServiceRoute = is_string($headPath) && str_starts_with($headPath, '/uslugi/');
$headJsonLd = $profileJsonLd ?? $blogJsonLd ?? (is_file($jsonLdFile) ? file_get_contents($jsonLdFile) : false);
if (is_array($serviceBreadcrumbs ?? null) && $serviceBreadcrumbs && is_string($headJsonLd)) {
    $breadcrumbListItems = array();
    foreach ($serviceBreadcrumbs as $breadcrumb) {
        if (!is_array($breadcrumb) || !is_scalar($breadcrumb['name'] ?? null)) { continue; }
        $breadcrumbListItems[] = array(
            '@type' => 'ListItem',
            'position' => count($breadcrumbListItems) + 1,
            'name' => (string) $breadcrumb['name'],
            'item' => is_string($breadcrumb['url'] ?? null)
                ? $breadcrumb['url']
                : (string) ($page['canonical'] ?? ''),
        );
    }
    $breadcrumbListTypeOffset = strpos($headJsonLd, '"@type": "BreadcrumbList"');
    $breadcrumbListKeyOffset = $breadcrumbListTypeOffset === false
        ? false
        : strpos($headJsonLd, '"itemListElement"', $breadcrumbListTypeOffset);
    $breadcrumbArrayStart = $breadcrumbListKeyOffset === false
        ? false
        : strpos($headJsonLd, '[', $breadcrumbListKeyOffset);
    $encodedBreadcrumbItems = $breadcrumbListItems
        ? json_encode(
            $breadcrumbListItems,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
                | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        )
        : false;
    if ($breadcrumbArrayStart !== false && is_string($encodedBreadcrumbItems)) {
        $arrayDepth = 0;
        $insideJsonString = false;
        $escapedJsonCharacter = false;
        $breadcrumbArrayEnd = false;
        for ($scanOffset = $breadcrumbArrayStart; $scanOffset < strlen($headJsonLd); $scanOffset++) {
            $character = $headJsonLd[$scanOffset];
            if ($insideJsonString) {
                if ($escapedJsonCharacter) {
                    $escapedJsonCharacter = false;
                } elseif ($character === '\\') {
                    $escapedJsonCharacter = true;
                } elseif ($character === '"') {
                    $insideJsonString = false;
                }
                continue;
            }
            if ($character === '"') {
                $insideJsonString = true;
            } elseif ($character === '[') {
                $arrayDepth++;
            } elseif ($character === ']') {
                $arrayDepth--;
                if ($arrayDepth === 0) {
                    $breadcrumbArrayEnd = $scanOffset;
                    break;
                }
            }
        }
        if ($breadcrumbArrayEnd !== false) {
            $lineStart = strrpos(substr($headJsonLd, 0, $breadcrumbListKeyOffset), "\n");
            $lineStart = $lineStart === false ? 0 : $lineStart + 1;
            $indentLength = strspn($headJsonLd, " \t", $lineStart);
            $baseIndent = substr($headJsonLd, $lineStart, $indentLength);
            $jsonLines = explode("\n", $encodedBreadcrumbItems);
            foreach ($jsonLines as $lineIndex => $jsonLine) {
                if ($lineIndex === 0) { continue; }
                preg_match('/\A( *)/', $jsonLine, $lineIndentMatch);
                $lineIndent = $lineIndentMatch[1] ?? '';
                $jsonLines[$lineIndex] = $baseIndent
                    . str_repeat(' ', (int) (strlen($lineIndent) / 2))
                    . substr($jsonLine, strlen($lineIndent));
            }
            $replacement = implode("\n", $jsonLines);
            $headJsonLd = substr($headJsonLd, 0, $breadcrumbArrayStart)
                . $replacement
                . substr($headJsonLd, $breadcrumbArrayEnd + 1);
        }
    }
}
if (!empty($outreachFaq) && is_string($headJsonLd)) {
    $schema = json_decode($headJsonLd, true, 512, JSON_THROW_ON_ERROR);
    $schema['@graph'] = array_values(array_filter($schema['@graph'], static fn($node) => ($node['@type'] ?? '') !== 'FAQPage'));
    $schema['@graph'][] = [
        '@type' => 'FAQPage',
        '@id' => $page['canonical'] . '#faq',
        'url' => $page['canonical'] . '#service-faq-title',
        'isPartOf' => ['@id' => $page['canonical'] . '#webpage'],
        'about' => ['@id' => $page['canonical'] . '#service'],
        'mainEntity' => array_map(static fn($item) => [
            '@type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
        ], $outreachFaq),
    ];
    $headJsonLd = json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
}
$headNormalizeAssetHref = static function (string $href): string {
    if ($href === '' || str_starts_with($href, '/')) {
        return $href;
    }
    if (preg_match('#^(?:\.\./)+assets/(.+)$#', $href, $match) === 1) {
        return '/assets/' . $match[1];
    }
    if (str_starts_with($href, 'assets/')) {
        return '/' . $href;
    }

    return $href;
};
$headStylesheet = is_scalar($page['stylesheet_href'] ?? null) ? $headNormalizeAssetHref((string) $page['stylesheet_href']) : '';
if (is_scalar($page['icon_href'] ?? null)) {
    $page['icon_href'] = $headNormalizeAssetHref((string) $page['icon_href']);
}
if ($headStylesheet !== '') {
    $headStylesheet .= (str_contains($headStylesheet, '?') ? '&' : '?') . 'v=global-h2-20261109-1&v=other-dependencies-20261109-1&v=requisites-download-20261110-1&v=home-help-price-wrap-20261111-1&v=locations-sticky-20261111-1&v=stats-icons-20261111-1&v=consult-form-20261127-1';
    if ($headIsServiceRoute) {
        $headStylesheet .= '&v=site-icons-20261108-2&v=clinic-slider-20261109-3&v=hero-bubble-right-20261109-1&v=doctors-heading-20261110-1';
    }
}
?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="yandex-verification" content="e52bf91dcdfc8ce1">
    <meta name="google-site-verification" content="yCi9iWCC5wzStGNC5Ev62zSTNNNmQkoJSesGzlP1YvE">
    <meta name="google-site-verification" content="aCqbwEOm7s7u3tb_JInM-P9Cx8lxqGPysd2LHeRcYpE">
    <title><?= $headEscape($page['title'] ?? '') ?></title>
    <meta name="description" content="<?= $headEscape($page['description'] ?? '') ?>">
    <link rel="canonical" href="<?= $headEscape($page['canonical'] ?? '') ?>">
    <meta property="og:type" content="<?= $headEscape($page['og_type'] ?? 'website') ?>">
    <meta property="og:site_name" content="Свой нарколог">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:title" content="<?= $headEscape($page['og_title'] ?? '') ?>">
    <meta property="og:description" content="<?= $headEscape($page['og_description'] ?? '') ?>">
    <meta property="og:url" content="<?= $headEscape($page['og_url'] ?? '') ?>">
    <meta property="og:image" content="<?= $headEscape($page['image'] ?? 'https://svoy-narcolog.ru/assets/images/logo-mark.png') ?>">
    <meta property="og:image:secure_url" content="<?= $headEscape($page['image'] ?? 'https://svoy-narcolog.ru/assets/images/logo-mark.png') ?>">
    <meta property="og:image:type" content="<?= $headEscape($page['image_type'] ?? 'image/png') ?>">
    <meta property="og:image:width" content="<?= $headEscape($page['image_width'] ?? '354') ?>">
    <meta property="og:image:height" content="<?= $headEscape($page['image_height'] ?? '458') ?>">
    <meta property="og:image:alt" content="<?= $headEscape($page['image_alt'] ?? 'Свой нарколог') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $headEscape($page['twitter_title'] ?? '') ?>">
    <meta name="twitter:description" content="<?= $headEscape($page['twitter_description'] ?? '') ?>">
    <meta name="twitter:image" content="<?= $headEscape($page['image'] ?? 'https://svoy-narcolog.ru/assets/images/logo-mark.png') ?>">
    <meta name="twitter:image:alt" content="<?= $headEscape($page['image_alt'] ?? 'Свой нарколог') ?>">
    <link rel="icon" href="<?= $headEscape($page['icon_href'] ?? '') ?>" type="image/png">
    <link rel="stylesheet" href="<?= $headEscape($headStylesheet) ?>">
<?php if (isset($profileJsonLd)): ?>
    <link rel="stylesheet" href="/assets/css/components/specialist.css">
<?php endif ?>
<?php if (!empty($blogSelections)): ?>
    <link rel="stylesheet" href="/assets/css/blog/blog.css?v=service-blog-20261211-2">
    <link rel="stylesheet" href="/assets/outreach-reference/fonts/phosphor/regular/style.css">
<?php endif ?>
<?php if (isset($blogJsonLd)) { require __DIR__ . '/../blog/head.php'; } ?>
<?php if ($headIsServiceRoute): ?>
    <link rel="stylesheet" href="/assets/css/components/care-guide.css?v=1">
    <link rel="stylesheet" href="/assets/outreach-reference/fonts/phosphor/regular/style.css?v=service-icons-20261106-1">
<?php endif; ?>
    <script type="application/ld+json">
<?php echo is_string($headJsonLd) ? $headJsonLd : ''; echo "\r\n"; ?>
    </script>

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
      (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
      })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=113058828', 'ym');

      ym(113058828, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/113058828" style="position:absolute; left:-9999px;" alt=""></div></noscript>
    <!-- /Yandex.Metrika counter -->
