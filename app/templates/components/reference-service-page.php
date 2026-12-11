<?php
if (!defined('SITE_RENDERING') || !isset($serviceContent) || !is_array($serviceContent)) {
    return;
}

$referenceRoot = dirname(__DIR__, 3);
$referenceFile = __DIR__ . '/../reference/narkolog-na-dom-v-ivanovo.html';
$referenceDocument = is_file($referenceFile) ? file_get_contents($referenceFile) : false;
if (!is_string($referenceDocument)
    || preg_match('~<main\b[^>]*>(.*?)</main>~si', $referenceDocument, $referenceMatch) !== 1) {
    echo '<main id="content" class="service-page service-page--outreach"><p>Материал временно недоступен.</p></main>';
    return;
}

$referenceEscape = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$referenceText = static function ($value) use ($referenceEscape): string {
    return nl2br($referenceEscape($value), false);
};
$referenceMarkup = $referenceMatch[1];
$referenceToday = new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow'));
$referenceMonthNames = array('января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря');
$referenceUpdateDate = $referenceToday->format('j') . ' ' . $referenceMonthNames[(int) $referenceToday->format('n') - 1] . ' ' . $referenceToday->format('Y');
$referenceUpdateTime = '<time class="landing-reviewer__value" datetime="' . $referenceToday->format('Y-m-d') . '">' . $referenceEscape($referenceUpdateDate) . '</time>';
$referenceMarkup = preg_replace('~<time\b(?=[^>]*\bclass="[^"]*\blanding-reviewer__value\b[^"]*")[^>]*>.*?</time>~si', $referenceUpdateTime, $referenceMarkup, 1) ?? $referenceMarkup;
$referenceOriginalMarkup = $referenceMarkup;
$clinicServiceFieldToken = '<!--clinic-service-field-slot-->';
$isOutreach = !empty($serviceContent['is_outreach']) || !empty($isOutreach ?? false);
$serviceMode = is_scalar($serviceContent['service_mode'] ?? null) ? trim((string) $serviceContent['service_mode']) : '';
$isInpatient = $serviceMode === 'inpatient';
if ($isInpatient) {
    $inpatientHeroFeatures = array(
        array('icon' => 'icon icon--eye ph ph-eye', 'title' => 'КРУГЛОСУТОЧНОЕ НАБЛЮДЕНИЕ', 'description' => 'медицинского персонала'),
        array('icon' => 'icon icon--stethoscope ph ph-stethoscope', 'title' => 'ЛЕЧЕНИЕ ПО СОСТОЯНИЮ', 'description' => 'назначения после осмотра врача'),
        array('icon' => 'icon icon--notes ph ph-notepad', 'title' => 'ПЛАН ПОСЛЕ ВЫПИСКИ', 'description' => 'следующий этап обсуждают заранее'),
    );
    $referenceMarkup = preg_replace_callback('~<li\b(?=[^>]*\bclass="[^"]*\bhero__feature\b[^"]*")[^>]*>.*?</li>~si', static function ($match) use (&$inpatientHeroFeatures, $referenceEscape) {
        $feature = array_shift($inpatientHeroFeatures);
        if (!is_array($feature)) { return ''; }
        $item = preg_replace_callback('~(<i\b[^>]*\bclass=")[^"]*("[^>]*>)~si', static fn($iconMatch) => $iconMatch[1] . $feature['icon'] . $iconMatch[2], $match[0], 1) ?? $match[0];
        $item = preg_replace_callback('~(<strong\b(?=[^>]*\bclass="[^"]*\bhero__feature-title\b[^"]*")[^>]*>).*?(</strong>)~si', static fn($titleMatch) => $titleMatch[1] . $referenceEscape($feature['title']) . $titleMatch[2], $item, 1) ?? $item;
        return preg_replace_callback('~(<span\b(?=[^>]*\bclass="[^"]*\bhero__feature-description\b[^"]*")[^>]*>).*?(</span>)~si', static fn($descriptionMatch) => $descriptionMatch[1] . $referenceEscape($feature['description']) . $descriptionMatch[2], $item, 1) ?? $item;
    }, $referenceMarkup, 3) ?? $referenceMarkup;
}
if (!$isOutreach
    && preg_match('~<section\b(?=[^>]*\bclass="[^"]*\bservice-field-rich\b[^"]*")[^>]*>~si', $referenceMarkup, $fieldSectionMatch, PREG_OFFSET_CAPTURE) === 1) {
    $fieldSectionStart = $fieldSectionMatch[0][1];
    preg_match_all('~</?section\b[^>]*>~si', $referenceMarkup, $sectionTags, PREG_OFFSET_CAPTURE, $fieldSectionStart);
    $sectionDepth = 0;
    foreach ($sectionTags[0] as $sectionTag) {
        $tag = $sectionTag[0];
        $tagOffset = $sectionTag[1];
        if (preg_match('~^</section\b~i', $tag) === 1) {
            $sectionDepth--;
        } else {
            $sectionDepth++;
        }
        if ($sectionDepth === 0) {
            $fieldSectionEnd = $tagOffset + strlen($tag);
            $referenceMarkup = substr($referenceMarkup, 0, $fieldSectionStart) . $clinicServiceFieldToken . substr($referenceMarkup, $fieldSectionEnd);
            break;
        }
    }
}
$serviceName = is_scalar($serviceContent['service_name'] ?? null) ? trim((string) $serviceContent['service_name']) : 'Наркологическая помощь';
$serviceHeading = is_scalar($serviceContent['h1'] ?? null) ? trim((string) $serviceContent['h1']) : '';
$serviceLead = is_scalar($serviceContent['lead'] ?? null) ? trim((string) $serviceContent['lead']) : '';
$locationKey = is_string($page['content_location'] ?? null) ? $page['content_location'] : (string) ($legacyCity['key'] ?? 'ivanovo');
$locationName = is_scalar($serviceContent['location_name'] ?? null) ? trim((string) $serviceContent['location_name']) : 'Иваново';
$locationPrepositional = is_scalar($serviceContent['location_prepositional'] ?? null) ? trim((string) $serviceContent['location_prepositional']) : $locationName;
$serviceSlug = is_scalar($serviceContent['source_slug'] ?? null)
    ? trim((string) $serviceContent['source_slug'])
    : (is_array($legacyMatch ?? null) && is_scalar($legacyMatch[1] ?? null) ? (string) $legacyMatch[1] : '');
$isCodingPage = $serviceSlug === 'kodirovanie-ot-alkogolya';
$isReferenceOutreach = $isOutreach && in_array($serviceSlug, array('vyzov-narkologa', 'kapelnitsa', 'kapelnitsa-ot-zapoya', 'kapelnitsa-ot-pohmelya', 'vyvod-iz-zapoya'), true);
$isAlcoholTreatmentOverview = !$isOutreach && $serviceSlug === 'lechenie-alkogolizma';
if ($isAlcoholTreatmentOverview) {
    $clinicHeroFeatures = array(
        array('icon' => 'icon icon--stethoscope ph ph-stethoscope', 'title' => 'ОЦЕНКА СОСТОЯНИЯ', 'description' => 'до выбора лечебной тактики'),
        array('icon' => 'icon icon--notes ph ph-notepad', 'title' => 'ПЛАН ЛЕЧЕНИЯ', 'description' => 'с учётом показаний и истории пациента'),
        array('icon' => 'icon icon--eye ph ph-eye', 'title' => 'НАБЛЮДЕНИЕ В ДИНАМИКЕ', 'description' => 'план корректируют по состоянию'),
    );
    $referenceMarkup = preg_replace_callback('~<li\b(?=[^>]*\bclass="[^"]*\bhero__feature\b[^"]*")[^>]*>.*?</li>~si', static function ($match) use (&$clinicHeroFeatures, $referenceEscape) {
        $feature = array_shift($clinicHeroFeatures);
        if (!is_array($feature)) { return ''; }
        $item = preg_replace_callback('~(<i\b[^>]*\bclass=")[^"]*("[^>]*>)~si', static fn($iconMatch) => $iconMatch[1] . $feature['icon'] . $iconMatch[2], $match[0], 1) ?? $match[0];
        $item = preg_replace_callback('~(<strong\b(?=[^>]*\bclass="[^"]*\bhero__feature-title\b[^"]*")[^>]*>).*?(</strong>)~si', static fn($titleMatch) => $titleMatch[1] . $referenceEscape($feature['title']) . $titleMatch[2], $item, 1) ?? $item;
        return preg_replace_callback('~(<span\b(?=[^>]*\bclass="[^"]*\bhero__feature-description\b[^"]*")[^>]*>).*?(</span>)~si', static fn($descriptionMatch) => $descriptionMatch[1] . $referenceEscape($feature['description']) . $descriptionMatch[2], $item, 1) ?? $item;
    }, $referenceMarkup, 3) ?? $referenceMarkup;
}
if (!$isOutreach && !$isInpatient && !$isAlcoholTreatmentOverview) {
    $clinicHeroFeatures = array(
        array('icon' => 'icon ph ph-stethoscope', 'title' => 'ОСМОТР ВРАЧА', 'description' => 'перед выбором медицинской тактики'),
        array('icon' => 'icon ph ph-clipboard-text', 'title' => 'ИНДИВИДУАЛЬНЫЙ ПЛАН', 'description' => 'с учётом состояния пациента'),
        array('icon' => 'icon ph ph-arrow-right', 'title' => 'ПРОДОЛЖЕНИЕ ЛЕЧЕНИЯ', 'description' => 'следующий этап согласуют заранее'),
    );
    $referenceMarkup = preg_replace_callback('~<li\b(?=[^>]*\bclass="[^"]*\bhero__feature\b[^"]*")[^>]*>.*?</li>~si', static function ($match) use (&$clinicHeroFeatures, $referenceEscape) {
        $feature = array_shift($clinicHeroFeatures);
        if (!is_array($feature)) { return ''; }
        $item = preg_replace_callback('~(<i\b[^>]*\bclass=")[^"]*("[^>]*>)~si', static fn($iconMatch) => $iconMatch[1] . $feature['icon'] . $iconMatch[2], $match[0], 1) ?? $match[0];
        $item = preg_replace_callback('~(<strong\b(?=[^>]*\bclass="[^"]*\bhero__feature-title\b[^"]*")[^>]*>).*?(</strong>)~si', static fn($titleMatch) => $titleMatch[1] . $referenceEscape($feature['title']) . $titleMatch[2], $item, 1) ?? $item;
        return preg_replace_callback('~(<span\b(?=[^>]*\bclass="[^"]*\bhero__feature-description\b[^"]*")[^>]*>).*?(</span>)~si', static fn($descriptionMatch) => $descriptionMatch[1] . $referenceEscape($feature['description']) . $descriptionMatch[2], $item, 1) ?? $item;
    }, $referenceMarkup, 3) ?? $referenceMarkup;
}
$heroFeatureItems = is_array($serviceContent['hero_features'] ?? null)
    ? array_values(array_filter($serviceContent['hero_features'], 'is_array'))
    : array();
$hasEditorialHeroFeatures = count($heroFeatureItems) >= 3;
if ($hasEditorialHeroFeatures) {
    foreach (array_slice($heroFeatureItems, 0, 3) as $heroFeatureItem) {
        if (!is_scalar($heroFeatureItem['title'] ?? null)
            || !is_scalar($heroFeatureItem['description'] ?? null)
            || trim((string) $heroFeatureItem['title']) === ''
            || trim((string) $heroFeatureItem['description']) === '') {
            $hasEditorialHeroFeatures = false;
            break;
        }
    }
}
if ($hasEditorialHeroFeatures) {
    $heroFeatureQueue = array_slice($heroFeatureItems, 0, 3);
    $referenceMarkup = preg_replace_callback(
        '~<li\\b(?=[^>]*\\bclass="[^"]*\\bhero__feature\\b[^"]*")[^>]*>.*?</li>~si',
        static function ($match) use (&$heroFeatureQueue, $referenceEscape) {
            $feature = array_shift($heroFeatureQueue);
            if (!is_array($feature)) { return ''; }
            $item = preg_replace_callback(
                '~(<strong\\b(?=[^>]*\\bclass="[^"]*\\bhero__feature-title\\b[^"]*")[^>]*>).*?(</strong>)~si',
                static fn($titleMatch) => $titleMatch[1] . $referenceEscape($feature['title']) . $titleMatch[2],
                $match[0],
                1
            ) ?? $match[0];
            return preg_replace_callback(
                '~(<span\\b(?=[^>]*\\bclass="[^"]*\\bhero__feature-description\\b[^"]*")[^>]*>).*?(</span>)~si',
                static fn($descriptionMatch) => $descriptionMatch[1] . $referenceEscape($feature['description']) . $descriptionMatch[2],
                $item,
                1
            ) ?? $item;
        },
        $referenceMarkup,
        3
    ) ?? $referenceMarkup;
}
if (!$isOutreach) {
    $referenceMarkup = preg_replace_callback('~(<p\b(?=[^>]*\bclass="[^"]*\bdoctor-card__statement\b[^"]*")[^>]*>).*?(</p>)~si', static fn($match) => $match[1] . '«Каждый план лечения начинается с оценки состояния пациента»' . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
}
$priceItems = is_array($serviceContent['prices'] ?? null) ? array_values($serviceContent['prices']) : array();
$heroPrice = is_scalar($serviceContent['hero_price'] ?? null) ? trim((string) $serviceContent['hero_price']) : '';
$faqItems = is_array($serviceContent['faq'] ?? null) ? array_slice(array_values($serviceContent['faq']), 0, 10) : array();
$reviewItems = is_array($serviceContent['reviews'] ?? null) ? array_slice(array_values($serviceContent['reviews']), 0, 10) : array();

$locationVariants = array(
    'ivanovo' => array('nominative' => 'Иваново', 'prepositional' => 'Иванове', 'in' => 'Иваново', 'from' => 'Иванова'),
    'oblast' => array('nominative' => 'Ивановская область', 'prepositional' => 'Ивановской области', 'in' => 'Ивановскую область', 'from' => 'Ивановской области'),
    'shuya' => array('nominative' => 'Шуя', 'prepositional' => 'Шуе', 'in' => 'Шую', 'from' => 'Шуи'),
    'kineshma' => array('nominative' => 'Кинешма', 'prepositional' => 'Кинешме', 'in' => 'Кинешму', 'from' => 'Кинешмы'),
    'kokhma' => array('nominative' => 'Кохма', 'prepositional' => 'Кохме', 'in' => 'Кохму', 'from' => 'Кохмы'),
    'furmanov' => array('nominative' => 'Фурманов', 'prepositional' => 'Фурманове', 'in' => 'Фурманов', 'from' => 'Фурманова'),
    'privolzhsk' => array('nominative' => 'Приволжск', 'prepositional' => 'Приволжске', 'in' => 'Приволжск', 'from' => 'Приволжска'),
);
$location = $locationVariants[$locationKey] ?? $locationVariants['ivanovo'];
$clinicLocationToken = '___REFERENCE_CLINIC_LOCATION_BLOCK___';
$clinicLocationMarkup = '';

if ($locationKey !== 'ivanovo') {
    $regionalGeography = $locationKey === 'oblast'
        ? 'городах Ивановской области'
        : $location['nominative'] . ' и ближайших населённых пунктах Ивановской области';
    $locationReplacements = array(
        'Иваново и ближайших районах области' => $regionalGeography,
        'Иваново и города области' => $regionalGeography,
        'В черте Иваново:' => $locationKey === 'oblast' ? 'По городам Ивановской области:' : 'В городе ' . $location['nominative'] . ':',
        'Иваново и области' => $locationKey === 'oblast' ? 'Ивановская область' : $location['nominative'] . ' и Ивановская область',
        'из Иваново' => 'из ' . $location['from'],
        'по Иваново' => $locationKey === 'oblast' ? 'по Ивановской области' : 'по городу ' . $location['nominative'],
        'в Иваново' => 'в ' . $location['in'],
        'в Иванове' => 'в ' . $location['prepositional'],
        'Иванове' => $location['prepositional'],
        'Иваново' => $location['nominative'],
    );
    $referenceMarkup = str_replace(array_keys($locationReplacements), array_values($locationReplacements), $referenceMarkup);
}

$referenceMarkup = str_replace('./assets/', '/assets/outreach-reference/', $referenceMarkup);
$referenceMarkup = str_replace('class="service-payment"', 'class="service-payment service-payment--outreach"', $referenceMarkup);
$referenceMarkup = preg_replace('~<figure\b(?=[^>]*\bclass="[^"]*\bservice-payment__qr\b[^"]*")[^>]*>.*?</figure>~si', '', $referenceMarkup, 1) ?? $referenceMarkup;

$highlightLocation = static function (string $title) use ($referenceEscape, $location, $locationName, $locationPrepositional): string {
    foreach (array_unique(array_filter(array($locationPrepositional, $locationName, $location['nominative']))) as $candidate) {
        if ($candidate !== '' && preg_match('/' . preg_quote($candidate, '/') . '/iu', $title, $match, PREG_OFFSET_CAPTURE) === 1) {
            $offset = $match[0][1];
            $matchedText = $match[0][0];
            return $referenceEscape(substr($title, 0, $offset))
                . '<span class="title-accent">' . $referenceEscape($matchedText) . '</span>'
                . $referenceEscape(substr($title, $offset + strlen($matchedText)));
        }
    }
    return $referenceEscape($title);
};
$replaceSectionHeading = static function (string $markup, string $className, string $title) use ($highlightLocation): string {
    $pattern = '~<section\b(?=[^>]*\bclass="[^"]*\b' . preg_quote($className, '~') . '\b[^"]*")[^>]*>.*?</section>~si';
    return preg_replace_callback($pattern, static function ($sectionMatch) use ($title, $highlightLocation) {
        return preg_replace_callback('~(<h2\b[^>]*>).*?(</h2>)~si', static function ($headingMatch) use ($title, $highlightLocation) {
            return $headingMatch[1] . $highlightLocation($title) . $headingMatch[2];
        }, $sectionMatch[0], 1) ?? $sectionMatch[0];
    }, $markup, 1) ?? $markup;
};
$replaceDivContentByClass = static function (string $markup, string $className, string $innerMarkup): string {
    $openPattern = '~<div\b(?=[^>]*\bclass="[^"]*\b' . preg_quote($className, '~') . '\b[^"]*")[^>]*>~si';
    if (preg_match($openPattern, $markup, $openMatch, PREG_OFFSET_CAPTURE) !== 1) { return $markup; }
    $contentStart = $openMatch[0][1] + strlen($openMatch[0][0]);
    if (preg_match_all('~</?div\b[^>]*>~si', $markup, $divTokens, PREG_OFFSET_CAPTURE, $contentStart) === false) { return $markup; }
    $depth = 1;
    foreach ($divTokens[0] as $token) {
        $isClosing = str_starts_with(strtolower($token[0]), '</div');
        $depth += $isClosing ? -1 : 1;
        if ($depth === 0) {
            return substr($markup, 0, $contentStart) . $innerMarkup . substr($markup, $token[1]);
        }
    }
    return $markup;
};
$extractSectionByClass = static function (string $markup, string $className, string $placeholder): array {
    $openPattern = '~<section\b(?=[^>]*\bclass="[^"]*\b' . preg_quote($className, '~') . '\b[^"]*")[^>]*>~si';
    if (preg_match($openPattern, $markup, $openMatch, PREG_OFFSET_CAPTURE) !== 1) { return array($markup, ''); }
    $sectionStart = $openMatch[0][1];
    $contentStart = $sectionStart + strlen($openMatch[0][0]);
    if (preg_match_all('~</?section\b[^>]*>~si', $markup, $sectionTokens, PREG_OFFSET_CAPTURE, $contentStart) === false) { return array($markup, ''); }
    $depth = 1;
    foreach ($sectionTokens[0] as $token) {
        $isClosing = str_starts_with(strtolower($token[0]), '</section');
        $depth += $isClosing ? -1 : 1;
        if ($depth === 0) {
            $sectionEnd = $token[1] + strlen($token[0]);
            $sectionMarkup = substr($markup, $sectionStart, $sectionEnd - $sectionStart);
            $updatedMarkup = substr($markup, 0, $sectionStart) . $placeholder . substr($markup, $sectionEnd);
            return array($updatedMarkup, $sectionMarkup);
        }
    }
    return array($markup, '');
};
[$referenceMarkup] = $extractSectionByClass($referenceMarkup, 'landing-updates', '');
if ($locationKey !== 'ivanovo') {
    [$referenceMarkup, $unusedClinicLocationMarkup] = $extractSectionByClass($referenceMarkup, 'locations', $clinicLocationToken);
    [, $clinicLocationMarkup] = $extractSectionByClass($referenceOriginalMarkup, 'locations', '');
    $clinicLocationMarkup = str_replace('./assets/', '/assets/outreach-reference/', $clinicLocationMarkup);
}

if ($serviceHeading === '') {
    $serviceHeading = $serviceName . ' в ' . $locationPrepositional;
}
if ($isOutreach && in_array($serviceSlug, array('vyzov-narkologa', 'kapelnitsa', 'kapelnitsa-ot-zapoya', 'kapelnitsa-ot-pohmelya', 'vyvod-iz-zapoya'), true)) {
    $locationInPhrase = $locationKey === 'ivanovo' ? $location['nominative'] : $location['prepositional'];
    $outreachTitles = array(
        'vyzov-narkologa' => 'Нарколог на дом в ' . $locationInPhrase,
        'kapelnitsa' => 'Капельница от алкоголя в ' . $locationInPhrase,
        'kapelnitsa-ot-zapoya' => 'Капельница от запоя на дому в ' . $locationInPhrase,
        'kapelnitsa-ot-pohmelya' => 'Капельница от похмелья на дому в ' . $locationInPhrase,
        'vyvod-iz-zapoya' => 'Вывод из запоя на дому в ' . $locationInPhrase,
    );
    $serviceHeading = $outreachTitles[$serviceSlug];
}
$heroHeading = '<h1 class="hero__title" id="hero-title">' . $highlightLocation($serviceHeading) . '</h1>';
$referenceMarkup = preg_replace('~<h1\b[^>]*class="[^"]*\bhero__title\b[^"]*"[^>]*>.*?</h1>~si', $heroHeading, $referenceMarkup, 1) ?? $referenceMarkup;
$breadcrumbItemsMarkup = '';
foreach (is_array($serviceBreadcrumbs ?? null) ? $serviceBreadcrumbs : array() as $breadcrumb) {
    if (!is_array($breadcrumb) || !is_scalar($breadcrumb['name'] ?? null)) { continue; }
    $breadcrumbName = $referenceEscape($breadcrumb['name']);
    $breadcrumbUrl = is_string($breadcrumb['url'] ?? null) ? trim($breadcrumb['url']) : '';
    $breadcrumbType = is_string($breadcrumb['type'] ?? null) ? $breadcrumb['type'] : '';
    if ($breadcrumbUrl !== '') {
        $breadcrumbContent = '<a class="hero__breadcrumbs-link" href="' . $referenceEscape($breadcrumbUrl) . '">' . $breadcrumbName . '</a>';
    } elseif ($breadcrumbType === 'location') {
        $breadcrumbContent = '<span class="hero__breadcrumbs-city">' . $breadcrumbName . '</span>';
    } else {
        $breadcrumbContent = '<span class="hero__breadcrumbs-current">' . $breadcrumbName . '</span>';
    }
    $breadcrumbItemsMarkup .= '<li class="hero__breadcrumbs-item">' . $breadcrumbContent . '</li>';
}
$referenceMarkup = preg_replace_callback(
    '~(<ol\b(?=[^>]*\bclass="[^"]*\bhero__breadcrumbs-list\b[^"]*")[^>]*>).*?(</ol>)~si',
    static fn($match) => $match[1] . $breadcrumbItemsMarkup . $match[2],
    $referenceMarkup,
    1
) ?? $referenceMarkup;
$referenceMarkup = preg_replace_callback('~Обновлены заголовок и описание страницы «[^»]+»~u', static fn($match) => 'Обновлены заголовок и описание страницы «' . $referenceEscape($serviceHeading) . '»', $referenceMarkup, 1) ?? $referenceMarkup;
if ($serviceSlug !== '' && $serviceSlug !== 'vyzov-narkologa') {
    $referenceMarkup = preg_replace('~Актуализирован раздел вопросов и ответов о вызове врача на дом~u', 'Актуализирован раздел вопросов и ответов по услуге «' . $referenceEscape($serviceName) . '»', $referenceMarkup, 1) ?? $referenceMarkup;
}
if ($serviceLead !== '') {
    $heroLead = '<p class="hero__lead">' . $referenceText($serviceLead) . '</p>';
    $referenceMarkup = preg_replace('~<p\b[^>]*class="[^"]*\bhero__lead\b[^"]*"[^>]*>.*?</p>~si', $heroLead, $referenceMarkup, 1) ?? $referenceMarkup;
}

if ($isOutreach && $locationKey !== 'ivanovo') {
    $heroRouteLabel = 'РАСЧЁТ МАРШРУТОВ';
    $heroRouteDescription = $locationKey === 'oblast'
        ? 'до ориентира в каждом городе — ниже'
        : 'до каждой улицы и ориентира — ниже';
    $referenceMarkup = preg_replace_callback(
        '~(<strong\b(?=[^>]*class="[^"]*\bhero__feature-title\b[^"]*")[^>]*>).*?(</strong>)~si',
        static fn($match) => $match[1] . $heroRouteLabel . $match[2],
        $referenceMarkup,
        1
    ) ?? $referenceMarkup;
    $referenceMarkup = preg_replace_callback(
        '~(<span\b(?=[^>]*class="[^"]*\bhero__feature-description\b[^"]*")[^>]*>).*?(</span>)~si',
        static fn($match) => $match[1] . $referenceEscape($heroRouteDescription) . $match[2],
        $referenceMarkup,
        1
    ) ?? $referenceMarkup;
}

// Keep the reference hero layout shared while each service record supplies its own benefits.

$heroCta = is_scalar($serviceContent['hero_cta'] ?? null)
    ? trim((string) $serviceContent['hero_cta'])
    : ($isOutreach ? 'Вызвать нарколога' : ($serviceSlug === 'kodirovanie-ot-alkogolya' ? 'Записаться на приём' : 'Записаться на консультацию'));
if ($heroCta !== '') {
    $referenceMarkup = preg_replace_callback('~(<a\b(?=[^>]*\bclass="[^"]*\bbutton--hero\b[^"]*")[^>]*>\s*<span>).*?(</span>)~si', static fn($match) => $match[1] . $referenceEscape($heroCta) . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
}

if ($heroPrice === '') {
    foreach ($priceItems as $priceItem) {
        if (!is_array($priceItem) || !is_scalar($priceItem['price'] ?? null)) { continue; }
        $priceName = is_scalar($priceItem['name'] ?? null) ? (string) $priceItem['name'] : '';
        if (preg_match('/консультац|осмотр/u', $priceName) === 1 && count($priceItems) > 1) { continue; }
        $heroPrice = trim((string) $priceItem['price']);
        if ($heroPrice !== '') { break; }
    }
}
if ($heroPrice !== '' && (!$isOutreach || !empty($serviceContent['hero_price']))) {
    $metaItems = array();
    if (preg_match_all('~<div\b[^>]*class="[^"]*\bhero__meta-item\b[^"]*"[^>]*>.*?</div>~si', $referenceMarkup, $metaMatches, PREG_OFFSET_CAPTURE) > 1) {
        $secondMeta = $metaMatches[0][1];
        $metaLabel = $isOutreach ? 'ВЫЕЗД' : 'СТОИМОСТЬ';
        $metaReplacement = '<div class="hero__meta-item"><span class="hero__meta-label">' . $metaLabel . '</span><span class="hero__meta-value">' . $referenceEscape($heroPrice) . '</span></div>';
        $referenceMarkup = substr_replace($referenceMarkup, $metaReplacement, $secondMeta[1], strlen($secondMeta[0]));
    }
}

$priceTitle = is_scalar($serviceContent['prices_title'] ?? null) ? trim((string) $serviceContent['prices_title']) : '';
if ($isOutreach && in_array($serviceSlug, array('vyzov-narkologa', 'kapelnitsa', 'kapelnitsa-ot-zapoya', 'kapelnitsa-ot-pohmelya', 'vyvod-iz-zapoya'), true)) {
    $locationInPhrase = $locationKey === 'ivanovo' ? $location['nominative'] : $location['prepositional'];
    $outreachPriceTitles = array(
        'vyzov-narkologa' => 'Стоимость помощи нарколога на дому в ' . $locationInPhrase,
        'kapelnitsa' => 'Стоимость капельницы на дому в ' . $locationInPhrase,
        'kapelnitsa-ot-zapoya' => 'Стоимость капельницы от запоя на дому в ' . $locationInPhrase,
        'kapelnitsa-ot-pohmelya' => 'Стоимость капельницы от похмелья на дому в ' . $locationInPhrase,
        'vyvod-iz-zapoya' => 'Стоимость вывода из запоя на дому в ' . $locationInPhrase,
    );
    $priceTitle = $outreachPriceTitles[$serviceSlug];
}
if ($priceTitle === '') {
    $priceTitle = 'Стоимость ' . mb_strtolower($serviceName, 'UTF-8') . ' в ' . $locationPrepositional;
}
$referenceMarkup = $replaceSectionHeading($referenceMarkup, 'home-help-pricing', $priceTitle);

if ($isOutreach && in_array($serviceSlug, array('kapelnitsa', 'kapelnitsa-ot-zapoya', 'kapelnitsa-ot-pohmelya'), true)) {
    $dripPriceCards = (static function () use ($serviceSlug, $priceItems, $referenceEscape): string {
        ob_start();
        require __DIR__ . '/drip-price-cards.php';
        return ob_get_clean();
    })();
    $referenceMarkup = $replaceDivContentByClass($referenceMarkup, 'home-help-pricing__cards', $dripPriceCards);
    $summary = 'Врач согласует состав капельницы и итоговую стоимость до процедуры. Уточните, входит ли выезд в выбранный тариф.';
    $referenceMarkup = preg_replace(
        '~<p\\b[^>]*class="[^"]*\\bhome-help-pricing__verified\\b[^"]*"[^>]*>.*?</p>~si',
        '<p class="home-help-pricing__verified"><i aria-hidden="true" class="icon ph ph-info"></i><span>' . $referenceEscape($summary) . '</span></p>',
        $referenceMarkup,
        1
    ) ?? $referenceMarkup;
}

if (!$isOutreach || !$isReferenceOutreach) {
    if (!$priceItems) {
        $priceItems = array(array('name' => $serviceName, 'price' => 'Индивидуальный расчёт', 'description' => 'После оценки состояния врач объяснит состав помощи и согласует стоимость до её начала.'));
    }
    $priceCards = '';
    foreach ($priceItems as $priceItem) {
        if (!is_array($priceItem)) { continue; }
        $priceName = is_scalar($priceItem['name'] ?? null) ? trim((string) $priceItem['name']) : $serviceName;
        $priceAmount = is_scalar($priceItem['price'] ?? null) ? trim((string) $priceItem['price']) : 'По согласованию';
        $priceDescription = is_scalar($priceItem['description'] ?? null) ? trim((string) $priceItem['description']) : '';
        if ($priceAmount === 'По согласованию') { $priceAmount = 'Индивидуальный расчёт'; }
        if (count($priceItems) > 1 && preg_match('/консультац|осмотр|при[её]м/iu', $priceName) === 1) { continue; }
        $priceAmountMarkup = preg_match('/^(.*?)\s*(₽)$/u', $priceAmount, $amountMatch) === 1
            ? $referenceEscape(trim($amountMatch[1])) . '<span>₽</span>'
            : $referenceEscape($priceAmount);
        $priceDescription = $priceDescription !== '' ? $priceDescription : 'Врач объяснит состав услуги и возможные дополнительные расходы до её начала.';
        $priceCards .= '<article class="home-help-card"><div class="home-help-card__heading"><span data-heading-level="3" class="home-help-card__title">' . $referenceEscape($priceName) . '</span><p class="home-help-card__price">' . $priceAmountMarkup . '</p></div><dl class="home-help-card__details"><div><dt><i aria-hidden="true" class="home-help-card__detail-icon icon ph ph-list-checks"></i>Что важно знать</dt><dd>' . $referenceEscape($priceDescription) . '</dd></div></dl><a class="home-help-card__order" href="tel:+79881421432">Уточнить стоимость<i aria-hidden="true" class="icon ph ph-arrow-right"></i></a></article>';
    }
    $referenceMarkup = $replaceDivContentByClass($referenceMarkup, 'home-help-pricing__cards', $priceCards);
    if ($isOutreach && !$isReferenceOutreach) {
        $outreachPricingSummary = 'Дополнительные процедуры проводят после осмотра и согласования с пациентом.';
        $referenceMarkup = preg_replace(
            '~<p\\b[^>]*class="[^"]*\\bhome-help-pricing__verified\\b[^"]*"[^>]*>.*?</p>~si',
            '<p class="home-help-pricing__verified"><i aria-hidden="true" class="icon ph ph-info"></i><span>' . $referenceEscape($outreachPricingSummary) . '</span></p>',
            $referenceMarkup,
            1
        ) ?? $referenceMarkup;
    }
}

if (!$isOutreach) {
    $consultPrice = '';
    foreach ($priceItems as $priceItem) {
        if (is_array($priceItem) && preg_match('/консультац|осмотр|при[её]м/iu', (string) ($priceItem['name'] ?? '')) === 1) {
            $consultPrice = is_scalar($priceItem['price'] ?? null) ? trim((string) $priceItem['price']) : '';
            break;
        }
    }
    if ($consultPrice === 'По согласованию') { $consultPrice = 'Индивидуальный расчёт'; }
    $consultPriceMarkup = preg_match('/^(.*?)\s*(₽)$/u', $consultPrice, $consultMatch) === 1
        ? $referenceEscape(trim($consultMatch[1])) . '<span>₽</span>'
        : $referenceEscape($consultPrice !== '' ? $consultPrice : 'Индивидуальный расчёт');
    $referenceMarkup = preg_replace_callback('~(<p\b[^>]*class="[^"]*\bhome-help-consult__price\b[^"]*">).*?(</p>)~si', static fn($match) => $match[1] . $consultPriceMarkup . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
    $referenceMarkup = preg_replace_callback('~(<span\b(?=[^>]*\bclass="[^"]*\bhome-help-consult__title\b[^"]*")[^>]*>).*?(</span>)~si', static fn($match) => $match[1] . 'Консультация врача' . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
    $consultCopy = '<p>Очный приём включает оценку состояния и рекомендации по лечению.</p>'
        . '<p><strong>Дополнительные назначения и процедуры оплачиваются отдельно; их состав и стоимость согласуют до начала.</strong></p>';
    $referenceMarkup = $replaceDivContentByClass($referenceMarkup, 'home-help-consult__copy', $consultCopy);
}

$stepsTitle = is_scalar($serviceContent['steps_title'] ?? null) ? trim((string) $serviceContent['steps_title']) : '';
if ($isInpatient) {
    $stepsTitle = 'Как проходит поступление в стационар в ' . $locationPrepositional;
} elseif ($isAlcoholTreatmentOverview) {
    $stepsTitle = 'Как строится лечение алкогольной зависимости в ' . $locationPrepositional;
} elseif (!$isReferenceOutreach) {
    $stepsTitle = 'Как вызвать врача-нарколога в ' . $locationPrepositional;
} elseif ($isOutreach && in_array($serviceSlug, array('vyzov-narkologa', 'kapelnitsa', 'kapelnitsa-ot-zapoya', 'kapelnitsa-ot-pohmelya', 'vyvod-iz-zapoya'), true)) {
    $stepsTitle = $serviceSlug === 'vyzov-narkologa'
        ? 'Как вызвать врача-нарколога в ' . $locationPrepositional
        : ($serviceSlug === 'kapelnitsa' && $stepsTitle !== ''
            ? $stepsTitle
            : 'Как проходит ' . mb_strtolower($serviceName, 'UTF-8') . ' на дому в ' . $locationPrepositional);
}
if ($stepsTitle === '') {
    $stepsTitle = $isOutreach ? 'Как вызвать врача-нарколога в ' . $locationPrepositional : 'Как проходит ' . mb_strtolower($serviceName, 'UTF-8') . ' в ' . $locationPrepositional;
}
$referenceMarkup = $replaceSectionHeading($referenceMarkup, 'service-dispatch', $stepsTitle);
$dispatchAriaLabel = $isOutreach ? 'Как вызвать врача-нарколога' : 'Как проходит лечение в клинике';
$referenceMarkup = preg_replace_callback('~(<div\b(?=[^>]*\bclass="[^"]*\bservice-dispatch__carousel\b[^"]*")[^>]*>)~si', static function ($match) use ($dispatchAriaLabel) {
    $tag = preg_replace('~\baria-label="[^"]*"~i', 'aria-label="' . $dispatchAriaLabel . '"', $match[1], 1);
    return $tag ?? $match[1];
}, $referenceMarkup, 1) ?? $referenceMarkup;
$statsTitle = 'Статистика обращений пациентов в ' . $locationPrepositional;
$referenceMarkup = $replaceSectionHeading($referenceMarkup, 'stats', $statsTitle);

$faqTopics = require __DIR__ . '/../../data/service_faq_topics.php';
$faqRoute = rtrim(explode('/oblast/', $currentRoute, 2)[0], '/') . '/';
$faqTitle = 'Ответы на вопросы ' . ($faqTopics[$faqRoute] ?? 'об услуге «' . $serviceName . '»');
if ($faqItems) {
    $faqMarkup = '<section aria-labelledby="service-faq-title" class="faq" data-faq><h2 class="faq__title" id="service-faq-title">' . $referenceEscape($faqTitle) . '</h2><div class="faq__grid">';
    foreach (array_chunk($faqItems, 5, true) as $columnIndex => $faqColumn) {
        $faqMarkup .= '<div class="faq__col">';
        foreach ($faqColumn as $faqIndex => $faqItem) {
            if (!is_array($faqItem)) { continue; }
            $number = (int) $faqIndex + 1;
            $buttonId = 'service-faq-button-' . $number;
            $panelId = 'service-faq-panel-' . $number;
            $faqMarkup .= '<article class="faq-item" data-faq-item><span class="faq-item__heading"><button aria-controls="' . $panelId . '" aria-expanded="false" class="faq-item__toggle" data-faq-toggle id="' . $buttonId . '" type="button"><span class="faq-item__question">' . $referenceEscape($faqItem['question'] ?? '') . '</span><span aria-hidden="true" class="faq-item__icons"><span class="icon icon--plus faq-item__icon-plus"></span><span class="icon icon--minus faq-item__icon-minus"></span></span></button></span><div aria-hidden="true" aria-labelledby="' . $buttonId . '" class="faq-item__panel" data-faq-panel id="' . $panelId . '" role="region"><div class="faq-item__panel-inner"><div class="faq-item__content"><p class="faq-item__answer">' . $referenceText($faqItem['answer'] ?? '') . '</p><div class="faq-item__author"><img alt="Парамонов Сергей Владимирович" class="faq-item__photo" decoding="async" height="577" loading="lazy" src="/assets/images/paramonov-glavnyy-vrach.webp" width="433"><div class="faq-item__author-body"><p class="faq-item__author-label">Врач-консультант</p><p class="faq-item__author-name">Парамонов Сергей Владимирович</p><p class="faq-item__author-role">главный врач</p></div></div></div></div></div></article>';
        }
        $faqMarkup .= '</div>';
    }
    $faqMarkup .= '</div></section>';
    $referenceMarkup = preg_replace('~<section\b(?=[^>]*\bclass="[^"]*\bfaq\b)[^>]*>.*?</section>~si', $faqMarkup, $referenceMarkup, 1) ?? $referenceMarkup;
} else {
    // Некоторые посадочные используют готовый блок вопросов из общего шаблона.
    $referenceMarkup = preg_replace_callback(
        '~(<h2\b[^>]*\bid="faq-title"[^>]*>).*?(</h2>)~si',
        static fn($match) => $match[1] . $referenceEscape($faqTitle) . $match[2],
        $referenceMarkup
    ) ?? $referenceMarkup;
}

$reviewsMarkup = is_string($serviceContent['reviews_markup'] ?? null) ? trim($serviceContent['reviews_markup']) : '';
if ($reviewsMarkup !== '' && !str_contains($reviewsMarkup, 'reviews--restored')) {
    $reviewsMarkup = preg_replace('~(<section\b[^>]*\bclass="[^"]*\breviews\b[^"]*)"~si', '$1 reviews--restored"', $reviewsMarkup, 1) ?? $reviewsMarkup;
}
if ($reviewsMarkup === '' && $reviewItems) {
    $reviewCards = '';
    foreach ($reviewItems as $review) {
        if (!is_array($review)) { continue; }
        $author = is_scalar($review['author'] ?? null) ? trim((string) $review['author']) : '';
        $initials = '';
        if ($author !== '' && preg_match_all('/\p{L}+/u', $author, $nameParts) > 0) {
            foreach (array_slice($nameParts[0], 0, 2) as $part) { $initials .= mb_substr($part, 0, 1, 'UTF-8'); }
        }
        $avatar = is_string($review['avatar'] ?? null) && str_starts_with($review['avatar'], '/assets/') && is_file($referenceRoot . $review['avatar']) ? $review['avatar'] : '';
        $sourceIcon = is_string($review['source_icon'] ?? null) && str_starts_with($review['source_icon'], '/assets/') && is_file($referenceRoot . $review['source_icon']) ? $review['source_icon'] : '';
        $rating = max(0, min(5, (int) ($review['rating'] ?? 0)));
        $reviewCards .= '<li class="reviews__item"><article class="review-card">';
        $reviewCards .= $avatar !== ''
            ? '<img alt="" class="review-card__avatar" decoding="async" height="80" loading="lazy" src="' . $referenceEscape($avatar) . '" width="80">'
            : '<span aria-hidden="true" class="review-card__avatar service-page__avatar">' . $referenceEscape($initials) . '</span>';
        $reviewCards .= '<span class="review-card__name">' . $referenceEscape($author) . '</span>';
        if (!empty($review['date']) || !empty($review['source'])) {
            $reviewCards .= '<p class="review-card__meta"><span>' . $referenceEscape($review['date'] ?? '') . '</span>';
            if ($sourceIcon !== '') { $reviewCards .= '<img alt="" class="review-card__source-icon" decoding="async" height="14" loading="lazy" src="' . $referenceEscape($sourceIcon) . '" width="14">'; }
            $reviewCards .= '<span>' . $referenceEscape($review['source'] ?? '') . '</span></p>';
        }
        if ($rating > 0) {
            $reviewCards .= '<div aria-label="Оценка ' . $rating . ' из 5" class="review-card__stars">';
            for ($star = 0; $star < $rating; $star++) { $reviewCards .= '<img alt="" class="review-card__star" height="16" src="/assets/icons/star.svg" width="16">'; }
            $reviewCards .= '</div>';
        }
        $reviewCards .= '<p class="review-card__text">' . $referenceText($review['text'] ?? '') . '</p></article></li>';
    }
    if ($reviewCards !== '') {
        $reviewsMarkup = '<section aria-labelledby="reviews-title" class="reviews reviews--restored" data-reviews><div class="reviews__header"><h2 class="reviews__title" id="reviews-title"><span class="title-accent">Отзывы</span> наших клиентов</h2><div class="reviews__controls"><button aria-label="Предыдущие отзывы" class="slider-nav slider-nav--prev" data-reviews-prev type="button"><span aria-hidden="true" class="icon icon--arrow"></span></button><button aria-label="Следующие отзывы" class="slider-nav slider-nav--next" data-reviews-next type="button"><span aria-hidden="true" class="icon icon--arrow"></span></button></div></div><div class="reviews__viewport"><ul aria-label="Отзывы пациентов" class="reviews__track" data-reviews-track>' . $reviewCards . '</ul></div></section>';
    }
}
[$referenceMarkup, $unusedReferenceReviewsMarkup] = $extractSectionByClass($referenceMarkup, 'reviews', '___SERVICE_REVIEWS_SECTION___');
$referenceMarkup = str_replace('___SERVICE_REVIEWS_SECTION___', $reviewsMarkup, $referenceMarkup);

$extraSections = '';
if (!empty($serviceContent['sections']) && is_array($serviceContent['sections'])) {
    foreach ($serviceContent['sections'] as $sectionIndex => $contentSection) {
        if (!is_array($contentSection)) { continue; }
        $sectionTitle = is_scalar($contentSection['title'] ?? null) ? (string) $contentSection['title'] : $serviceName;
        $sectionIntro = is_scalar($contentSection['intro'] ?? null) ? (string) $contentSection['intro'] : '';
        $sectionTitleMarkup = $referenceEscape($sectionTitle);
        if ($locationPrepositional !== '' && preg_match('/' . preg_quote($locationPrepositional, '/') . '/iu', $sectionTitle, $sectionLocationMatch, PREG_OFFSET_CAPTURE) === 1) {
            $sectionLocationOffset = $sectionLocationMatch[0][1];
            $sectionLocationText = $sectionLocationMatch[0][0];
            $sectionTitleMarkup = $referenceEscape(substr($sectionTitle, 0, $sectionLocationOffset))
                . '<span class="title-accent">' . $referenceEscape($sectionLocationText) . '</span>'
                . $referenceEscape(substr($sectionTitle, $sectionLocationOffset + strlen($sectionLocationText)));
        }
        $sectionCardsMarkup = '';
        $sectionItemCount = 0;
        if (is_array($contentSection['items'] ?? null) && $contentSection['items']) {
            foreach ($contentSection['items'] as $itemIndex => $contentItem) {
                if (!is_array($contentItem)) { continue; }
                $itemTitle = is_scalar($contentItem['title'] ?? null) ? trim((string) $contentItem['title']) : '';
                $itemText = is_scalar($contentItem['text'] ?? null) ? trim((string) $contentItem['text']) : '';
                if ($itemTitle === '' || $itemText === '') { continue; }
                $sectionCardsMarkup .= '<li><div class="service-field-rich__dispatch-step-copy"><span data-heading-level="4">' . $referenceEscape($itemTitle) . '</span><p>' . $referenceEscape($itemText) . '</p></div></li>';
                $sectionItemCount++;
            }
        }
        if ($sectionItemCount === 0) { continue; }
        $sectionId = 'clinic-service-field-title-' . max(0, (int) $sectionIndex);
        $extraSections .= '<section aria-labelledby="' . $sectionId . '" class="service-page__section service-field-rich service-field-rich--clinic"><header class="service-field-rich__header"><h2 class="service-page__title" id="' . $sectionId . '">' . $sectionTitleMarkup . '</h2>';
        if ($sectionIntro !== '') { $extraSections .= '<p>' . $referenceEscape($sectionIntro) . '</p>'; }
        $extraSections .= '</header><div class="service-field-rich__panel"><div class="service-field-rich__dispatch-order"><ol>' . $sectionCardsMarkup . '</ol></div></div></section>';
    }
}
if ($extraSections !== '' && $isOutreach) {
    $referenceMarkup = preg_replace('~(<section\b(?=[^>]*\bclass="[^"]*\bservice-related\b)[^>]*>.*?</section>)~si', '$1' . $extraSections, $referenceMarkup, 1) ?? $referenceMarkup;
} elseif (!$isOutreach && str_contains($referenceMarkup, $clinicServiceFieldToken)) {
    $referenceMarkup = str_replace($clinicServiceFieldToken, $extraSections, $referenceMarkup);
}
if (!$isOutreach && str_contains($referenceMarkup, $clinicServiceFieldToken)) {
    $referenceMarkup = str_replace($clinicServiceFieldToken, '', $referenceMarkup);
}

$serviceSpecificInfoMarkup = '';

$relatedItems = array();
$relatedMarkup = '';
if ($relatedItems) {
    $relatedIntro = is_scalar($serviceContent['related_intro'] ?? null)
        ? trim((string) $serviceContent['related_intro'])
        : 'В зависимости от состояния врач может обсудить дополнительные этапы наркологической помощи.';
    $relatedMarkup = '<section aria-labelledby="service-related-links-title" class="service-related service-related--supplement"><header class="service-related__header"><div><h2 class="service-page__title" id="service-related-links-title">' . $referenceEscape($relatedTitle !== '' ? $relatedTitle : 'Связанные услуги клиники') . '</h2><p class="service-related__intro">' . $referenceEscape($relatedIntro) . '</p></div></header><nav aria-label="Другие услуги клиники"><ul class="service-related__list">';
    foreach ($relatedItems as $item) {
        if (!is_array($item)) { continue; }
        $url = is_string($item['url'] ?? null) ? $item['url'] : '';
        if ($url === '' || preg_match('~\A/(?!/)[^\s<>"\']*\z~u', $url) !== 1) { continue; }
        $relatedMarkup .= '<li class="service-related__item"><a class="service-related__card" href="' . $referenceEscape($url) . '"><span aria-hidden="true" class="service-related__icon-box"><i class="icon ph ph-arrow-up-right"></i></span><span class="service-related__copy"><span class="service-related__name">' . $referenceEscape($item['title'] ?? '') . '</span><span class="service-related__description">' . $referenceEscape($item['description'] ?? '') . '</span></span><span aria-hidden="true" class="service-related__action"><i class="icon ph ph-arrow-right"></i></span></a></li>';
    }
    $relatedMarkup .= '</ul></nav></section>';
    if ($relatedMarkup !== '' && $isReferenceOutreach) {
        $referenceMarkup = preg_replace('~(<section\b(?=[^>]*\bclass="[^"]*\bservice-related\b)[^>]*>.*?</section>)~si', '$1' . $relatedMarkup, $referenceMarkup, 1) ?? $referenceMarkup;
    }
}

if (!$isReferenceOutreach && $relatedMarkup !== '') {
    if ($relatedMarkup !== '') {
        [$referenceMarkup, $sourceRelatedMarkup] = $extractSectionByClass($referenceMarkup, 'service-related', '___NON_OUTREACH_REFERENCE_RELATED___');
        $referenceMarkup = str_replace('___NON_OUTREACH_REFERENCE_RELATED___', $relatedMarkup, $referenceMarkup);
    } else {
        [$referenceMarkup, $sourceRelatedMarkup] = $extractSectionByClass($referenceMarkup, 'service-related', '');
    }
}

if (!$isOutreach) {
    [$referenceMarkup, $unusedServiceAdvantagesMarkup] = $extractSectionByClass($referenceMarkup, 'service-advantages', '');
    $referenceMarkup = preg_replace_callback('~(<h2\b(?=[^>]*\bid="doctors-title")[^>]*>).*?(</h2>)~si', static fn($match) => $match[1] . 'Врачи <span class="title-accent">клиники</span>' . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
}

if (!$isReferenceOutreach) {
    $medicalIntro = 'Информация об услуге «' . $serviceName . '» носит справочный характер и не заменяет консультацию врача. Врач уточняет состояние, историю лечения и запрос пациента, объясняет варианты помощи, их особенности и стоимость до принятия решения.';
    $medicalSubheading = 'Что обсудить с врачом';
    $medicalContraIntro = 'Перед консультацией подготовьте сведения о самочувствии, употреблении алкоголя или других веществ, заболеваниях, принимаемых лекарствах и прежнем лечении. Эти данные помогают врачу оценить ситуацию и объяснить подходящие варианты, возможные риски и дальнейшие шаги.';
    $medicalPoints = array(
        array('Текущее самочувствие:', 'опишите жалобы и изменения состояния, а также сообщите, когда и что человек употреблял, если это относится к обращению. Упомяните сочетание алкоголя, лекарств или других веществ.'),
        array('Заболевания и лекарства:', 'перечислите хронические заболевания, аллергии, принимаемые препараты и известные реакции на лечение. Не прекращайте и не меняйте назначенные лекарства самостоятельно.'),
        array('Предыдущий опыт лечения:', 'расскажите о ранее выбранных методах, их результатах и нежелательных реакциях. Эта информация нужна, чтобы врач мог учесть историю лечения при обсуждении услуги.'),
        array('Решение и дальнейший план:', 'врач разъяснит особенности подходящего варианта, возможные риски, ограничения, альтернативы и стоимость. До начала услуги можно задать вопросы и обсудить план действий.'),
    );
    if ($serviceSlug === 'kodirovanie-ot-alkogolya' || $serviceSlug === 'kodirovanie__raskodirovanie') {
        $medicalIntro = 'Информация о кодировании от алкоголя носит справочный характер и не заменяет консультацию врача-нарколога. До решения о процедуре специалист оценивает состояние и сведения о предыдущем лечении, объясняет доступные методы, их особенности и возможные риски.';
        $medicalSubheading = 'Что врач уточняет перед кодированием';
        $medicalContraIntro = 'Единого варианта, подходящего каждому пациенту, нет. На консультации можно подробно обсудить самочувствие, употребление алкоголя, медицинскую историю, прежний опыт кодирования и вопросы о выбранном методе.';
        $medicalPoints = array(
            array('Метод и препарат:', 'врач объяснит различия между обсуждаемыми вариантами, способ проведения и предполагаемый срок действия. Возможность применения конкретного метода определяется индивидуально после консультации.'),
            array('Самочувствие и употребление алкоголя:', 'сообщите о времени последнего употребления, текущих симптомах и изменениях состояния. Если сначала требуется другая медицинская помощь, врач объяснит последовательность дальнейших действий.'),
            array('Заболевания и прежнее лечение:', 'расскажите об аллергиях, хронических заболеваниях, принимаемых лекарствах, предыдущем кодировании и реакциях на него. Эти сведения учитываются при обсуждении подходящего варианта.'),
            array('Последствия и согласие:', 'до процедуры врач разъясняет особенности выбранного метода, ограничения и возможные реакции при употреблении алкоголя, отвечает на вопросы и обсуждает рекомендации. Решение о процедуре принимает сам пациент после консультации.'),
        );
    }
    $medicalList = '<ul class="landing-legal__contra-list">';
    foreach ($medicalPoints as $point) {
        $medicalList .= '<li><strong>' . $referenceEscape($point[0]) . '</strong> ' . $referenceEscape($point[1]) . '</li>';
    }
    $medicalList .= '</ul>';
    $referenceMarkup = preg_replace_callback('~(<h2\b(?=[^>]*\bid="landing-legal-title")[^>]*>).*?(</h2>)~si', static fn($match) => $match[1] . 'Медицинская <span class="title-accent">информация</span>' . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
    $referenceMarkup = preg_replace_callback('~(<p\b(?=[^>]*\bclass="[^\"]*\blanding-legal__intro\b[^\"]*")[^>]*>).*?(</p>)~si', static fn($match) => $match[1] . $referenceEscape($medicalIntro) . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
    $referenceMarkup = preg_replace_callback('~(<span\b(?=[^>]*\bclass="[^\"]*\blanding-legal__subheading\b[^\"]*")[^>]*>).*?(</span>)~si', static fn($match) => $match[1] . $referenceEscape($medicalSubheading) . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
    $referenceMarkup = preg_replace_callback('~(<p\b(?=[^>]*\bclass="[^\"]*\blanding-legal__contra-intro\b[^\"]*")[^>]*>).*?(</p>)~si', static fn($match) => $match[1] . $referenceEscape($medicalContraIntro) . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
    $referenceMarkup = preg_replace('~<ul\b(?=[^>]*\bclass="[^\"]*\blanding-legal__contra-list\b[^\"]*")[^>]*>.*?</ul>~si', $medicalList, $referenceMarkup, 1) ?? $referenceMarkup;
    $referenceMarkup = str_replace('Дополнены медицинский дисклеймер и раздел противопоказаний', 'Актуализирована медицинская информация и проверены источники', $referenceMarkup);
}

[$referenceMarkup, $unusedCasesMarkup] = $extractSectionByClass($referenceMarkup, 'cases', '');

if (!$isOutreach) {
    [$referenceMarkup, $unusedClinicStatisticsMarkup] = $extractSectionByClass($referenceMarkup, 'stats', '');
}

$statisticsFile = $referenceRoot . '/app/data/outreach_reference.json';
$statisticsData = is_file($statisticsFile) ? json_decode((string) file_get_contents($statisticsFile), true) : array();
$statisticsIcons = array('ph-clock', 'ph-drop', 'ph-moon-stars', 'ph-shield-check');
$statisticsCard = static function (array $stat, string $icon) use ($referenceEscape): string {
    $value = is_scalar($stat['value'] ?? null) ? (string) $stat['value'] : '';
    $label = is_scalar($stat['label'] ?? null) ? (string) $stat['label'] : '';
    $note = is_scalar($stat['note'] ?? null) ? (string) $stat['note'] : '';
    return '<li class="stats__item"><span aria-hidden="true" class="stats__icon"><i class="icon ph ' . $referenceEscape($icon) . '" aria-hidden="true"></i></span><p class="stats__value">' . $referenceEscape($value) . '</p><p class="stats__label">' . $referenceEscape($label) . '</p><p class="stats__note">' . $referenceEscape($note) . '</p></li>';
};
$statisticsCards = '';
if ($locationKey === 'oblast') {
    $statisticsCities = array('shuya' => 'Шуя', 'kineshma' => 'Кинешма', 'kokhma' => 'Кохма', 'furmanov' => 'Фурманов', 'privolzhsk' => 'Приволжск');
    foreach ($statisticsCities as $cityKey => $cityName) {
        $cityStats = is_array($statisticsData[$cityKey]['stats'] ?? null) ? array_values($statisticsData[$cityKey]['stats']) : array();
        if (count($cityStats) < 4) { continue; }
        $calls = is_scalar($cityStats[1]['value'] ?? null) ? (string) $cityStats[1]['value'] : '';
        $night = is_scalar($cityStats[2]['value'] ?? null) ? (string) $cityStats[2]['value'] : '';
        $onSite = is_scalar($cityStats[3]['value'] ?? null) ? (string) $cityStats[3]['value'] : '';
        $cityCard = array(
            'value' => is_scalar($cityStats[0]['value'] ?? null) ? (string) $cityStats[0]['value'] : '',
            'label' => $cityName . ' — среднее время приезда',
            'note' => $calls . ' вызовов за год; ночные обращения — ' . $night . '; помощь оказана на месте — ' . $onSite . '.',
        );
        $statisticsCards .= $statisticsCard($cityCard, 'ph-map-pin');
    }
    $statsLead = 'Городские показатели выездной службы за последние 12 месяцев приведены отдельно. Методика сбора и проверки одинакова для всех городов.';
} else {
    $locationStats = is_array($statisticsData[$locationKey]['stats'] ?? null) ? array_values($statisticsData[$locationKey]['stats']) : array();
    foreach ($locationStats as $index => $stat) {
        if (!is_array($stat)) { continue; }
        $statisticsCards .= $statisticsCard($stat, $statisticsIcons[$index] ?? 'ph-chart-line-up');
    }
    $statsLead = 'Показатели выездной службы за последние 12 месяцев в ' . $locationPrepositional . '. Они общие для выездных услуг; методика сбора и проверки одинакова для всех городов.';
}
if ($statisticsCards !== '') {
    $referenceMarkup = preg_replace('~<ul\b(?=[^>]*\bclass="[^"]*\bstats__panel\b[^"]*")[^>]*>.*?</ul>~si', '<ul class="stats__panel">' . $statisticsCards . '</ul>', $referenceMarkup, 1) ?? $referenceMarkup;
}
$referenceMarkup = preg_replace_callback('~(<p\b(?=[^>]*\bclass="[^"]*\bstats__lead\b[^"]*")[^>]*>).*?(</p>)~si', static fn($match) => $match[1] . $referenceEscape($statsLead) . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;

if ($locationKey !== 'ivanovo' && preg_match('~<ul\b[^>]*class="geography__cities"[^>]*>.*?</ul>~si', $referenceMarkup, $districtListMatch) === 1) {
    $geographyFile = $referenceRoot . '/app/data/outreach_reference.json';
    $geographyData = is_file($geographyFile) ? json_decode((string) file_get_contents($geographyFile), true) : array();
    $districts = is_array($geographyData[$locationKey]['districts'] ?? null) ? $geographyData[$locationKey]['districts'] : array();
    $areaRouteFile = $referenceRoot . '/app/data/service_area_route_estimates.json';
    $areaRouteData = is_file($areaRouteFile) ? json_decode((string) file_get_contents($areaRouteFile), true) : array();
    $referenceFormatRouteTime = require __DIR__ . '/route-estimate-format.php';
    $districtRows = array();
    $usedRepresentativePoints = false;
    if ($locationKey === 'oblast') {
        $cityNames = array('ivanovo' => 'Иваново', 'shuya' => 'Шуя', 'kineshma' => 'Кинешма', 'kokhma' => 'Кохма', 'furmanov' => 'Фурманов', 'privolzhsk' => 'Приволжск');
        $cityTargets = array(
            'shuya' => array('route' => 'пл. Ленина', 'label' => 'пл. Ленина'),
            'kineshma' => array('route' => 'Волжский бульвар', 'label' => 'Волжский бульвар'),
            'kokhma' => array('route' => 'пл. Октябрьская', 'label' => 'пл. Октябрьская'),
            'furmanov' => array('route' => 'сквер у ДК', 'label' => 'ул. Советская, 7'),
            'privolzhsk' => array('route' => 'сквер у администрации', 'label' => 'ул. Революционная, 63'),
        );
        foreach ($cityNames as $key => $name) {
            if ($key === 'ivanovo') {
                $districtRows[] = array($name, 'клиника в городе');
                continue;
            }
            $cityTarget = $cityTargets[$key];
            $route = $areaRouteData['service_areas'][$key][$cityTarget['route']] ?? array();
            $districtRows[] = array($name . ' — ' . $cityTarget['label'], $referenceFormatRouteTime($route) ?? '');
        }
    } else {
        $areaRoutes = is_array($areaRouteData['service_areas'][$locationKey] ?? null)
            ? $areaRouteData['service_areas'][$locationKey]
            : (is_array($areaRouteData['cities'][$locationKey] ?? null) ? $areaRouteData['cities'][$locationKey] : array());
        $districtRoutes = is_array($areaRoutes['destinations'] ?? null) ? $areaRoutes['destinations'] : $areaRoutes;
        foreach ($districts as $district) {
            $district = (string) $district;
            $route = $districtRoutes[$district] ?? null;
            $routeTime = $referenceFormatRouteTime($route) ?? '';
            if (is_array($route)) {
                $pointMethod = strtolower((string) ($route['point_method'] ?? $route['status'] ?? ''));
                if (strpos($pointMethod, 'representative') !== false || strpos($pointMethod, 'fallback') !== false) {
                    $usedRepresentativePoints = true;
                }
            }
            $districtRows[] = array($district, $routeTime);
        }
    }
    $districtMarkup = '<ul class="geography__cities">';
    foreach ($districtRows as $row) {
        $districtMarkup .= '<li><span class="geography__place"><span class="geography__city-icon"><i aria-hidden="true" class="icon icon--pin ph ph-map-pin"></i></span><span class="geography__city-name">' . $referenceEscape($row[0]) . '</span><span class="geography__city-time">' . $referenceEscape($row[1]) . '</span></span></li>';
    }
    $districtMarkup .= '</ul>';
    $referenceMarkup = str_replace($districtListMatch[0], $districtMarkup, $referenceMarkup);
    $routeDateValue = $areaRouteData['calculated_on_utc_date'] ?? $areaRouteData['captured_on_utc_date'] ?? $areaRouteData['captured_date'] ?? null;
    $routeDate = is_scalar($routeDateValue) && trim((string) $routeDateValue) !== ''
        ? ' Дата расчёта: ' . $referenceEscape($routeDateValue) . ' UTC.'
        : '';
    if ($locationKey === 'oblast') {
        $destinationMethod = 'Для каждого города области рассчитан отдельный маршрут до выбранного ориентира: пл. Ленина в Шуе, Волжского бульвара в Кинешме, пл. Октябрьской в Кохме, ул. Советской, 7 в Фурманове и ул. Революционной, 63 в Приволжске. В Иванове находится сама клиника.';
    } else {
        $destinationMethod = 'Для каждой из 12 карточек в ' . $location['prepositional'] . ' рассчитан отдельный маршрут до координат выбранной улицы или объекта. Координаты взяты из OpenStreetMap и адресных картографических источников.';
        if ($usedRepresentativePoints) { $destinationMethod .= ' Для районов без отдельного адресного ориентира выбрана точка на улице или у объекта внутри района.'; }
    }
    $districtNote = '<div class="service-field-rich__districts-note"><p><strong>Как рассчитано:</strong> маршрут построен от ул. Жиделёва, 21 в Иванове сервисом OSRM по автомобильной дорожной сети OpenStreetMap. ' . $destinationMethod . ' Длительность из OSRM округлена до ближайшей минуты.' . $routeDate . '</p><p>Это оценка времени поездки до выбранной точки без учёта текущих пробок, остановок и времени на сбор экипажа.</p></div>';
    $referenceMarkup = preg_replace('~<div\b[^>]*class="[^"]*\bservice-field-rich__districts-note\b[^"]*">.*?</div>~si', $districtNote, $referenceMarkup, 1) ?? $referenceMarkup;
}

if (!$isOutreach) {
    $category = is_scalar($serviceContent['category'] ?? null) ? (string) $serviceContent['category'] : '';
    $careTitle = '';
    $careIntro = '';
    $careSubheading = '';
    $careParagraphs = array();
    $careFacts = array();
    $careImage = '/assets/images/clinic-care-generated/alcohol-inpatient-3d.webp';
    $careImageAlt = 'Стилизованная 3D-иллюстрация палаты клиники';
    $careImageCaption = 'Иллюстрация условий стационарного наблюдения';
    $pathTitle = '';
    $pathIntro = '';
    $pathParagraphs = array();
    $pathImage = '/assets/images/clinic-care-generated/alcohol-inpatient-stages-photo.webp';
    $pathImageAlt = 'Врач обсуждает план лечения с пациентом в стационаре';
    $pathImageCaption = 'Обсуждение медицинского плана в стационаре';
$relatedTitle = '';
    $relatedLinks = array();

    if ($isAlcoholTreatmentOverview) {
        $careTitle = 'Что включает лечение алкогольной зависимости в ' . $locationPrepositional;
        $careIntro = 'План начинается с оценки состояния и истории употребления. После этого врач обсуждает подходящий формат, задачи каждого этапа и ожидаемое наблюдение.';
        $careSubheading = 'Что врачу важно знать на первой консультации';
        $careParagraphs = array(
            'Расскажите, как давно и часто человек употребляет алкоголь, когда это было в последний раз, как проходят запои и что происходило при предыдущих попытках остановиться. Эти сведения помогают оценить текущую ситуацию и не пропустить важные изменения состояния.',
            'Перечислите хронические заболевания, аллергии, лекарства и прежний опыт лечения — включая побочные реакции и периоды срыва. Если какие-то данные неизвестны, так и скажите: не нужно самостоятельно ставить диагноз или подбирать препараты.',
        );
        $careFacts = array(
            array('Текущее самочувствие', 'симптомы сейчас и когда они начались'),
            array('История употребления', 'длительность, последний эпизод, запои и срывы'),
            array('Медицинские сведения', 'заболевания, аллергии и принимаемые препараты'),
            array('Предыдущая помощь', 'что уже пробовали и как пациент отреагировал'),
        );
        $careImage = '/assets/images/clinic-care-generated/alcohol-consultation-3d.webp';
        $careImageAlt = 'Стилизованная 3D-иллюстрация кабинета консультации';
        $careImageCaption = 'Первичная консультация в клинике';
        $pathTitle = 'Как проходит лечение алкогольной зависимости в ' . $locationPrepositional;
        $pathIntro = 'Формат помощи зависит от симптомов и медицинских рисков. Врач объясняет, с чего безопаснее начать и как будет оцениваться результат.';
        $pathImage = '/assets/images/clinic-care-generated/alcohol-treatment-stages-photo.webp';
        $pathImageAlt = 'Врач-мужчина обсуждает лечение с пациентом-мужчиной';
        $pathImageCaption = 'Консультация и выбор формата помощи';
        $pathParagraphs = array(
            array('Консультация и анамнез', 'Врач уточняет жалобы, длительность употребления, предыдущие запои и срывы, заболевания и лекарства. Подготовленные сведения помогают перейти от общего запроса к конкретным вопросам лечения.'),
            array('Выбор формата помощи', 'После оценки состояния обсуждают амбулаторное лечение или стационарное наблюдение. Если пациенту нужна регулярная медицинская оценка в течение суток, врач объяснит, почему рассматривается госпитализация.'),
            array('Согласованный план', 'План может включать медикаментозное лечение, психотерапию и врачебное наблюдение. Кодирование не является обязательным этапом; его обсуждают отдельно, с объяснением ограничений и показаний.'),
            array('Повторная оценка и продолжение', 'На следующих консультациях обсуждают динамику, сложности соблюдения плана и риск нового срыва. Врач может уточнить тактику и согласовать следующий этап помощи.'),
        );
        $relatedLinks = array(
            array('/uslugi/lechenie-alkogolizma/ambulatorno/', 'Амбулаторное лечение алкоголизма', 'Как устроены консультации и наблюдение без госпитализации.'),
            array('/uslugi/lechenie-alkogolizma/v-stacionare/', 'Лечение алкоголизма в стационаре', 'Круглосуточное наблюдение и этапы пребывания в клинике.'),
            array('/uslugi/reabilitaciya/alkogolizm/', 'Реабилитация при алкогольной зависимости', 'Продолжение работы после медицинского этапа.'),
            array('/uslugi/kodirovanie-ot-alkogolya/', 'Кодирование от алкоголя', 'Отдельная процедура, которую обсуждают после консультации.'),
        );
    } elseif ($isInpatient && str_starts_with($serviceSlug, 'lechenie-alkogolizma/')) {
        $careTitle = 'Что происходит в стационаре при лечении алкоголизма в ' . $locationPrepositional;
        $careIntro = 'Стационарный этап предполагает круглосуточное медицинское наблюдение. Врач назначает терапию после оценки состояния и повторно обсуждает план по мере изменения самочувствия.';
        $careSubheading = 'До поступления сообщите врачу';
        $careParagraphs = array(
            'Подготовьте сведения о длительности и последнем эпизоде употребления, симптомах сейчас, хронических заболеваниях и принимаемых лекарствах. Отдельно скажите о прежних судорогах, тяжёлой отмене, госпитализациях и реакции на лечение.',
            'При поступлении врач оценивает состояние и объясняет задачи стационарного этапа. Кодирование не входит в обязательную последовательность: его обсуждают отдельно, если это соответствует запросу пациента и медицинским показаниям.',
        );
        $careFacts = array(
            array('Когда употреблял', 'время последнего алкоголя и длительность эпизода'),
            array('Что беспокоит сейчас', 'симптомы, изменения самочувствия и сна'),
            array('Что важно учесть', 'заболевания, аллергии и лекарства'),
            array('Что было раньше', 'осложнения, госпитализации и прежнее лечение'),
        );
        $pathTitle = 'Поступление, наблюдение и выписка в ' . $locationPrepositional;
        $pathIntro = 'Стационарный этап состоит из оценки состояния, назначений врача и повторного обсуждения дальнейшего маршрута.';
        $pathParagraphs = array(
            array('Обращение и подготовка', 'Уточните условия поступления и сообщите о текущих симптомах, последнем употреблении, лекарствах и сопутствующих заболеваниях. Возьмите медицинские выписки и список препаратов, если они есть.'),
            array('Осмотр при поступлении', 'Врач собирает анамнез, оценивает физическое и психическое состояние, симптомы отмены и возможные риски. После осмотра объясняет план и отвечает на вопросы пациента.'),
            array('Лечение и наблюдение', 'Медицинские назначения определяет врач. Состояние оценивают в динамике; при изменении самочувствия или реакции на терапию тактику пересматривают.'),
            array('Решение о следующем этапе', 'Перед выпиской обсуждают состояние пациента, рекомендации, повторные консультации и дальнейшее лечение зависимости. Стационарный этап не заменяет план продолжения помощи.'),
        );
        $careImage = '/assets/images/clinic-care-generated/alcohol-inpatient-3d.webp';
        $careImageAlt = 'Стилизованная 3D-иллюстрация палаты стационара';
        $careImageCaption = 'Условия стационарного наблюдения';
        $pathImage = '/assets/images/clinic-care-generated/alcohol-inpatient-stages-photo.webp';
        $pathImageAlt = 'Врач-мужчина обсуждает план лечения с пациентом-мужчиной в стационаре';
        $pathImageCaption = 'Обсуждение состояния во время стационарного этапа';
        $relatedLinks = array(
            array('/uslugi/lechenie-alkogolizma/', 'Лечение алкогольной зависимости', 'Общий план помощи и варианты формата.'),
            array('/uslugi/lechenie-alkogolizma/ambulatorno/', 'Амбулаторный этап', 'Консультации и наблюдение после выписки.'),
            array('/uslugi/reabilitaciya/alkogolizm/', 'Реабилитация', 'Дальнейшая поддержка после медицинского этапа.'),
        );
    } elseif ($isInpatient && str_starts_with($serviceSlug, 'snyatie-lomki/')) {
        $careTitle = 'Что происходит при снятии ломки в стационаре в ' . $locationPrepositional;
        $careIntro = 'Симптомы наркотической отмены оценивает врач. В стационаре состояние наблюдают круглосуточно, а назначения корректируют по самочувствию и реакции пациента.';
        $careSubheading = 'Какие сведения подготовить';
        $careParagraphs = array(
            'Сообщите, какое вещество употреблялось и когда это было в последний раз, какие симптомы появились и когда они начались. Перечислите уже принятые лекарства, хронические заболевания и аллергии.',
            'Расскажите о прежних осложнениях и лечении. Не давайте пациенту новые препараты без назначения: врачу важно знать, что уже принято и как менялось состояние.',
        );
        $careFacts = array(
            array('Вещество и время', 'что употреблялось и когда был последний приём'),
            array('Симптомы', 'что изменилось и как давно это началось'),
            array('Лекарства', 'что пациент принял до осмотра'),
            array('Медицинская история', 'заболевания, аллергии и прежние осложнения'),
        );
        $pathTitle = 'Как проходит стационарное снятие ломки в ' . $locationPrepositional;
        $pathIntro = 'Задача этого этапа — оценивать симптомы отмены и состояние пациента, а затем обсудить продолжение лечения зависимости.';
        $pathParagraphs = array(
            array('Перед поступлением', 'Запишите время последнего употребления, симптомы и названия лекарств, которые уже приняты. Сообщите об аллергиях, хронических заболеваниях и прежних осложнениях.'),
            array('Осмотр врача', 'Специалист оценивает физическое и психическое состояние, симптомы отмены и возможные риски. Тактика определяется по результатам осмотра.'),
            array('Терапия под наблюдением', 'Лечение назначает врач и корректирует по реакции пациента. Команда повторно оценивает динамику и решает, нужно ли продолжать стационарное наблюдение.'),
            array('План после купирования симптомов', 'Перед выпиской обсуждают следующий этап лечения зависимости, амбулаторные консультации или реабилитационную поддержку. Снятие ломки само по себе не завершает лечение.'),
        );
        $careImage = '/assets/images/clinic-care-generated/withdrawal-observation-3d.webp';
        $careImageAlt = 'Стилизованная 3D-иллюстрация комнаты медицинского наблюдения';
        $careImageCaption = 'Медицинское наблюдение при симптомах отмены';
        $pathImage = '/assets/images/clinic-care-generated/withdrawal-stages-photo.webp';
        $pathImageAlt = 'Врач-мужчина разговаривает с пациентом-мужчиной в палате';
        $pathImageCaption = 'Оценка состояния во время стационарного этапа';
        $relatedLinks = array(
            array('/uslugi/lechenie-narkomanii/', 'Лечение наркотической зависимости', 'Варианты продолжения помощи после купирования острых симптомов.'),
            array('/uslugi/lechenie-narkomanii/ambulatorno/', 'Амбулаторное лечение', 'Консультации и наблюдение после стационарного этапа.'),
            array('/uslugi/reabilitaciya/narkomaniya/', 'Реабилитация', 'Поддержка на следующем этапе лечения.'),
        );
    } elseif ($isInpatient) {
        $careTitle = 'Что происходит при лечении наркомании в стационаре в ' . $locationPrepositional;
        $careIntro = 'Стационар помогает организовать круглосуточное наблюдение, когда врачу важно оценивать физическое и психическое состояние, сон и поведение пациента.';
        $careSubheading = 'Что сообщить при поступлении';
        $careParagraphs = array(
            'Назовите вещество и время последнего употребления, опишите симптомы, изменения сна и поведения. Перечислите лекарства, сопутствующие заболевания, аллергии и предыдущие попытки лечения.',
            'Если точные сведения неизвестны, сообщите об этом. Врач оценивает ситуацию по имеющейся информации и объясняет задачи наблюдения и лечения.' ,
        );
        $careFacts = array(
            array('Последнее употребление', 'вещество и время, если это известно'),
            array('Изменения состояния', 'симптомы, сон и поведение'),
            array('Что принимает пациент', 'лекарства, хронические заболевания и аллергии'),
            array('Предыдущий опыт', 'попытки лечения и известные реакции'),
        );
        $pathTitle = 'Как проходит лечение наркомании в стационаре в ' . $locationPrepositional;
        $pathIntro = 'Команда оценивает динамику и определяет, когда можно завершить стационарный этап и как продолжить лечение.';
        $pathParagraphs = array(
            array('Сбор информации', 'До поступления подготовьте сведения о веществе, времени последнего употребления, текущих симптомах и принимаемых лекарствах. Это поможет врачу быстрее собрать анамнез.'),
            array('Осмотр и план наблюдения', 'Врач оценивает физическое и психическое состояние, симптомы отмены и сопутствующие заболевания. Специалист объясняет условия наблюдения и задачи медицинской помощи.'),
            array('Лечение и повторная оценка', 'Назначения выбирает врач после осмотра. Самочувствие, сон и поведение оценивают в динамике; при необходимости план корректируют.'),
            array('План после стационара', 'Перед выпиской обсуждают дальнейшее лечение, амбулаторные консультации или реабилитационную поддержку. Команда объясняет, какой следующий контакт потребуется.'),
        );
        $careImage = '/assets/images/clinic-care-generated/addiction-inpatient-3d.webp';
        $careImageAlt = 'Стилизованная 3D-иллюстрация консультации врача и пациента';
        $careImageCaption = 'Индивидуальное обсуждение плана помощи';
        $pathImage = '/assets/images/clinic-care-generated/addiction-inpatient-stages-photo.webp';
        $pathImageAlt = 'Врач-мужчина обсуждает лечение с пациентом-мужчиной';
        $pathImageCaption = 'Консультация при поступлении в стационар';
        $relatedLinks = array(
            array('/uslugi/lechenie-narkomanii/', 'Лечение наркотической зависимости', 'Общий план помощи и варианты лечения.'),
            array('/uslugi/lechenie-narkomanii/ambulatorno/', 'Амбулаторный этап', 'Продолжение консультаций и наблюдения после выписки.'),
            array('/uslugi/reabilitaciya/narkomaniya/', 'Реабилитация', 'Поддержка после медицинского этапа.'),
        );
    } else {
        if ($category === 'rehabilitation') {
            $careTitle = 'Что согласовать до начала программы «' . $serviceName . '» в ' . $locationPrepositional;
        } elseif ($category === 'other_dependencies') {
            $careTitle = 'Что оценит нарколог при токсикомании или зависимости от лекарств в ' . $locationPrepositional;
        } elseif ($category === 'medication_dependence') {
            $careTitle = 'Что оценит врач при услуге «' . $serviceName . '» в ' . $locationPrepositional;
        } elseif ($category === 'withdrawal' || str_starts_with($serviceSlug, 'snyatie-lomki/')) {
            $careTitle = 'Как врач оценивает состояние при услуге «' . $serviceName . '» в ' . $locationPrepositional;
        } elseif ($category === 'alcohol_treatment' || str_contains($serviceSlug, 'kodirovanie')) {
            $careTitle = 'Что врач учитывает перед услугой «' . $serviceName . '» в ' . $locationPrepositional;
        } elseif ($category === 'drug_treatment' || $category === 'toxicomania') {
            $careTitle = 'Какие этапы помощи доступны при лечении наркотической зависимости в ' . $locationPrepositional;
        } else {
            $careTitle = 'Как проходит ' . mb_strtolower($serviceName, 'UTF-8') . ' в клинике в ' . $locationPrepositional;
        }
        $careIntro = $serviceLead !== ''
            ? $serviceLead
            : 'Содержание помощи и условия её проведения врач определяет после оценки состояния пациента и обсуждения запроса.';
        $careSubheading = '';
        $careParagraphs = array();
        $careFacts = array();
        $careContext = is_scalar($serviceContent['related_intro'] ?? null) ? trim((string) $serviceContent['related_intro']) : '';
        if ($careContext !== '' && $careContext !== $careIntro) { $careParagraphs[] = $careContext; }

        $pathTitle = is_scalar($serviceContent['steps_title'] ?? null) ? trim((string) $serviceContent['steps_title']) : '';
        if ($category === 'drug_treatment' || $category === 'toxicomania') {
            $pathTitle = 'Как проходит лечение наркотической зависимости в ' . $locationPrepositional;
        } elseif ($category === 'rehabilitation') {
            $pathTitle = 'Как проходит программа реабилитации в ' . $locationPrepositional;
        } elseif ($category === 'withdrawal') {
            $pathTitle = 'Как проходит медицинская помощь при синдроме отмены в ' . $locationPrepositional;
        } elseif ($category === 'alcohol_treatment') {
            $pathTitle = 'Как проходит лечение алкогольной зависимости в ' . $locationPrepositional;
        } elseif ($pathTitle === '' || preg_match('~вызвать врача|на дому|домашн~ui', $pathTitle) === 1) {
            $pathTitle = 'Как проходит ' . mb_strtolower($serviceName, 'UTF-8') . ' в клинике в ' . $locationPrepositional;
        }
        $pathIntro = '';
        $pathParagraphs = array();
        foreach (array_slice(array_values(array_filter(is_array($serviceContent['steps'] ?? null) ? $serviceContent['steps'] : array(), 'is_array')), 0, 6) as $step) {
            $stepTitle = is_scalar($step['title'] ?? null) ? trim((string) $step['title']) : '';
            $stepCopy = is_scalar($step['text'] ?? null) ? trim((string) $step['text']) : '';
            if ($stepTitle !== '' && $stepCopy !== '') { $pathParagraphs[] = array($stepTitle, $stepCopy); }
        }

        if ($category === 'drug_treatment' || $category === 'toxicomania') {
            $pathParagraphs = array(
                array('Сведения к первой консультации', 'Врач уточняет, что употреблял пациент, когда это было в последний раз и что изменилось в самочувствии.', array(
                    'Назовите вещество и примерную частоту употребления; если точных данных нет, так и скажите.',
                    'Опишите текущие симптомы и когда они начались, включая изменения сна, настроения и поведения.',
                    'Перечислите принимаемые лекарства, хронические заболевания и аллергии.',
                    'Расскажите о прошлых попытках лечения, осложнениях и реакциях на препараты, если они были.',
                )),
                array('Оценка состояния и рисков', 'На очной консультации врач оценивает состояние пациента и решает, какой уровень помощи рассматривать.', array(
                    'Специалист собирает анамнез и уточняет сочетание наркотических веществ с алкоголем или лекарствами.',
                    'Обсуждаются признаки отмены, сопутствующие заболевания и факторы, которые могут повлиять на безопасность лечения.',
                    'Если выявлены признаки острого состояния, врач объясняет, почему плановый формат может не подойти.',
                    'Объём обследования определяют по жалобам и результатам осмотра.',
                )),
                array('Выбор формата лечения', 'После оценки врач объясняет возможный план и согласует с пациентом следующий шаг.', array(
                    'Обсуждают амбулаторный формат и стационарное наблюдение, если для него есть медицинские показания.',
                    'Врач поясняет задачи каждого предлагаемого этапа и ограничения выбранного формата.',
                    'Назначения делает врач после осмотра; самостоятельно подбирать препараты или менять их приём не следует.',
                    'Состав услуги и её стоимость согласуют до начала лечения.',
                )),
                array('Продолжение после стабилизации', 'Купирование острых симптомов само по себе не завершает лечение зависимости.', array(
                    'План может включать повторные консультации и дальнейшее лечение зависимости.',
                    'Реабилитационную поддержку обсуждают отдельно и с учётом ситуации пациента.',
                    'Следующий этап не назначают автоматически: врач объясняет варианты, пациент принимает решение.',
                    'Перед завершением встречи уточните, когда связаться повторно и при каких изменениях состояния нужна срочная помощь.',
                )),
            );
        } elseif ($category === 'rehabilitation') {
            $pathParagraphs = array(
                array('Запрос и текущие задачи', 'На первой встрече обсуждают, что важно изменить после медицинского этапа, какой поддержки не хватает и какие ограничения нужно учитывать.'),
                array('Подходящая программа', 'Специалист объясняет цели, формат занятий, участие близких и условия программы. Содержание и длительность согласуют до начала.'),
                array('Работа по согласованному плану', 'Во время программы пациент проходит предусмотренные консультации и занятия. Состав помощи зависит от выбранного формата и индивидуальных задач.'),
                array('Оценка изменений и дальнейшая поддержка', 'По ходу программы обсуждают достигнутые изменения и трудности. Перед завершением согласуют, к кому обращаться за поддержкой дальше.'),
            );
        } elseif ($category === 'medication_dependence') {
            $pathParagraphs = array(
                array('Фактический приём препарата', 'Врач уточняет название и дозировку лекарства, как долго и по какой схеме его принимают, а также что менялось в последнее время.'),
                array('Назначение и риски', 'Обсуждают, кем назначен препарат, какие симптомы возникают при пропуске или снижении дозы, какие лекарства принимаются параллельно и есть ли хронические заболевания.'),
                array('Безопасный медицинский план', 'Врач объясняет возможные варианты действий с учётом назначения и состояния. Не меняйте дозу и не отменяйте препарат самостоятельно.'),
                array('Наблюдение и повторная связь', 'Специалист согласует, какие изменения состояния отслеживать и когда связаться повторно. При новых или резко усилившихся симптомах нужно сообщить врачу.'),
            );
        } elseif ($category === 'withdrawal') {
            $pathParagraphs = array(
                array('Симптомы и время их появления', 'Сообщите, что употреблял пациент, когда это было в последний раз и какие изменения самочувствия появились после прекращения.'),
                array('Оценка тяжести состояния', 'Врач уточняет сопутствующие заболевания, принятые препараты и прежние осложнения, затем определяет подходящий формат медицинской помощи.'),
                array('Терапия по результатам осмотра', 'Лечение назначает врач с учётом состояния и реакции пациента. При необходимости специалист рекомендует наблюдение в клинике.'),
                array('Что делать после улучшения', 'После купирования острых симптомов обсуждают лечение самой зависимости и дальнейшее наблюдение; снятие симптомов не заменяет продолжения помощи.'),
            );
        } elseif ($category === 'alcohol_treatment') {
            $pathParagraphs = array(
                array('Последний эпизод и история употребления', 'Врач уточняет, когда пациент употреблял алкоголь в последний раз, как часто повторяются эпизоды и что происходило при прежних попытках остановиться.'),
                array('Оценка состояния и ограничений', 'На консультации обсуждают самочувствие, хронические заболевания, принимаемые лекарства и осложнения. Это помогает определить, какой формат помощи рассматривать.'),
                array('Согласованный вариант лечения', 'Врач объясняет, какие медицинские и поддерживающие методы подходят по ситуации. Кодирование не является обязательным этапом и обсуждается отдельно.'),
                array('План после первичной помощи', 'Обсуждают повторные консультации и дальнейшую поддержку. Решение о следующем этапе принимают с учётом состояния и согласия пациента.'),
            );
        }

        if (str_starts_with($serviceSlug, 'snyatie-lomki/') || str_contains($serviceSlug, 'detoksikaciya')) {
            $careImage = '/assets/images/clinic-care-generated/withdrawal-observation-3d.webp';
            $careImageAlt = 'Стилизованная 3D-иллюстрация кабинета медицинского наблюдения';
            $careImageCaption = 'Оценка состояния перед выбором формата помощи';
            $pathImage = '/assets/images/clinic-care-generated/withdrawal-stages-photo.webp';
            $pathImageAlt = 'Врач-мужчина обсуждает медицинскую помощь с пациентом-мужчиной';
            $pathImageCaption = 'Обсуждение последовательности медицинской помощи';
        } elseif ($category === 'alcohol_treatment' || str_contains($serviceSlug, 'kodirovanie')) {
            $careImage = '/assets/images/clinic-care-generated/alcohol-consultation-3d.webp';
            $careImageAlt = 'Стилизованная 3D-иллюстрация консультации врача и пациента';
            $careImageCaption = 'Разбор запроса и медицинских ограничений';
            $pathImage = '/assets/images/clinic-care-generated/alcohol-treatment-stages-photo.webp';
            $pathImageAlt = 'Врач-мужчина обсуждает лечение с пациентом-мужчиной';
            $pathImageCaption = 'Обсуждение этапов и дальнейшего наблюдения';
        } else {
            $careImage = '/assets/images/clinic-care-generated/addiction-clinic-consultation-3d.webp';
            $careImageAlt = 'Стилизованная 3D-иллюстрация консультации врача и пациента';
            $careImageCaption = 'Обсуждение индивидуального плана помощи';
            $pathImage = '/assets/images/clinic-care-generated/addiction-clinic-treatment-photo.webp';
            $pathImageAlt = 'Врач-мужчина консультирует пациента-мужчину в клинике';
            $pathImageCaption = 'Врач уточняет детали плана лечения';
        }
    }

    // Pull related links from this service's data, then require an actual, non-outreach service route.
    if ($isInpatient) {
        $relatedTitle = 'После выписки: куда обратиться дальше в ' . $locationPrepositional;
    } elseif ($category === 'drug_treatment' || $category === 'toxicomania') {
        $relatedTitle = 'После первичного осмотра: следующие направления помощи в ' . $locationPrepositional;
    } elseif ($category === 'alcohol_treatment') {
        $relatedTitle = 'После стабилизации: как продолжить лечение в ' . $locationPrepositional;
    } elseif ($category === 'withdrawal') {
        $relatedTitle = 'После снятия острых симптомов: что дальше в ' . $locationPrepositional;
    } elseif ($category === 'rehabilitation') {
        $relatedTitle = 'Поддержка до и после программы в ' . $locationPrepositional;
    } elseif ($category === 'other_dependencies') {
        $relatedTitle = 'Услуги при химических зависимостях в ' . $locationPrepositional;
    } else {
        $relatedTitle = 'Куда обратиться после консультации в ' . $locationPrepositional;
    }
    $relatedLinks = array();
    $serviceRelatedItems = is_array($serviceContent['related'] ?? null) ? $serviceContent['related'] : array();
    $validServiceRoutes = is_array($servicePageCatalog ?? null) ? $servicePageCatalog : array();
    foreach ($serviceRelatedItems as $relatedItem) {
        if (!is_array($relatedItem)) { continue; }
        $url = is_string($relatedItem['url'] ?? null) ? trim($relatedItem['url']) : '';
        if ($url === '' || $url === ($currentRoute ?? '') || !isset($validServiceRoutes[$url])
            || preg_match('~/(?:na-domu|na-dom)/~u', $url) === 1
            || !empty($validServiceRoutes[$url]['is_outreach']) || ($relatedItem['category'] ?? '') === 'outreach') {
            continue;
        }
        $relatedLinks[] = array(
            $url,
            is_scalar($relatedItem['title'] ?? null) ? trim((string) $relatedItem['title']) : (string) ($validServiceRoutes[$url]['service_name'] ?? ''),
            is_scalar($relatedItem['description'] ?? null) ? trim((string) $relatedItem['description']) : '',
        );
        if (count($relatedLinks) >= 10) { break; }
    }

    // Keep the two original outreach sections and their styles; adapt only copy, links and imagery for clinic care.
    $referenceMarkup = $replaceSectionHeading($referenceMarkup, 'service-dispatch', $pathTitle);
    $referenceMarkup = $replaceSectionHeading($referenceMarkup, 'service-related', $relatedTitle);

    $clinicSteps = array_slice(array_values(array_filter($pathParagraphs, 'is_array')), 0, 4);
    $clinicStageImages = array_values(array_unique(array_filter(array(
        $pathImage,
        '/assets/images/clinic-care-generated/alcohol-treatment-stages-photo.webp',
        '/assets/images/clinic-care-generated/alcohol-inpatient-stages-photo.webp',
        '/assets/images/clinic-care-generated/withdrawal-stages-photo.webp',
        '/assets/images/clinic-care-generated/addiction-inpatient-stages-photo.webp',
        '/assets/images/clinic-care-generated/addiction-clinic-treatment-photo.webp',
    ), static fn($imagePath) => is_string($imagePath) && is_file($referenceRoot . $imagePath))));
    $clinicSlideClasses = array('address', 'patient', 'dispatch', 'prepare');
    $clinicSlideIndex = 0;
    $referenceMarkup = preg_replace_callback('~<article\b(?=[^>]*\bclass="[^"]*\bservice-dispatch__slide\b[^"]*")[^>]*>.*?</article>~si', static function ($match) use (&$clinicSlideIndex, $clinicSteps, $clinicStageImages, $clinicSlideClasses, $referenceEscape) {
        if (!isset($clinicSteps[$clinicSlideIndex])) { return ''; }
        $step = $clinicSteps[$clinicSlideIndex];
        $number = $clinicSlideIndex + 1;
        $class = $clinicSlideClasses[$clinicSlideIndex] ?? 'address';
        $stepTitle = is_scalar($step[0] ?? null) ? trim((string) $step[0]) : 'Медицинская оценка';
        $stepCopy = is_scalar($step[1] ?? null) ? trim((string) $step[1]) : '';
        $details = is_array($step[2] ?? null) ? array_values(array_filter(array_map('trim', $step[2]))) : (preg_split('~(?<=[.!?])\s+~u', $stepCopy, -1, PREG_SPLIT_NO_EMPTY) ?: array($stepCopy));
        $details = array_slice(array_values(array_filter(array_map('trim', $details))), 0, 3);
        $detailsMarkup = '';
        foreach ($details as $detail) { $detailsMarkup .= '<li>' . $referenceEscape($detail) . '</li>'; }
        $imagePath = $clinicStageImages[$clinicSlideIndex] ?? ($clinicStageImages[0] ?? '');
        $imageMarkup = $imagePath !== '' ? '<img alt="" class="service-dispatch__image" decoding="async" height="900" loading="lazy" src="' . $referenceEscape($imagePath) . '" width="1600"/>' : '';
        $slide = '<article aria-label="Шаг ' . $number . ' из ' . count($clinicSteps) . '" class="service-dispatch__slide service-dispatch__slide--' . $class . '" data-dispatch-slide="">'
            . $imageMarkup . '<div class="service-dispatch__slide-content"><p class="service-dispatch__number">Шаг ' . str_pad((string) $number, 2, '0', STR_PAD_LEFT) . ' <span>из ' . count($clinicSteps) . '</span></p>'
            . '<p class="service-dispatch__slide-title">' . $referenceEscape($stepTitle) . '</p><ul class="service-dispatch__details">' . $detailsMarkup . '</ul>';
        if ($number === count($clinicSteps)) {
            $slide .= '<aside class="service-dispatch__urgent"><strong><i aria-hidden="true" class="icon service-dispatch__urgent-icon ph ph-first-aid"></i>Когда нужна скорая помощь?</strong><p>При потере сознания, судорогах, нарушении дыхания, сильной боли в груди или резкой спутанности сознания сразу вызывайте скорую: <a href="tel:103">103</a> или <a href="tel:112">112</a>.</p></aside>';
        }
        $clinicSlideIndex++;
        return $slide . '</div></article>';
    }, $referenceMarkup, 4) ?? $referenceMarkup;

    $relatedCardsMarkup = '';
    $relatedCardIcons = array('ph-stethoscope', 'ph-plus', 'ph-drop', 'ph-hospital');
    foreach ($relatedLinks as $linkIndex => $relatedLink) {
        $url = is_string($relatedLink[0] ?? null) ? trim($relatedLink[0]) : '';
        if ($url === '' || !isset($validServiceRoutes[$url]) || !empty($validServiceRoutes[$url]['is_outreach'])
            || preg_match('~\A/uslugi/(?!/)[^\s<>"\']*\z~u', $url) !== 1) { continue; }
        $linkTitle = is_scalar($relatedLink[1] ?? null) ? trim((string) $relatedLink[1]) : '';
        $linkDescription = is_scalar($relatedLink[2] ?? null) ? trim((string) $relatedLink[2]) : '';
        if ($linkTitle === '') { continue; }
        $icon = $relatedCardIcons[$linkIndex] ?? 'ph-stethoscope';
        $relatedCardsMarkup .= '<li class="service-related__item"><article class="service-related__card">'
            . '<span aria-hidden="true" class="service-related__icon-box"><i class="icon ph ' . $icon . '"></i></span><div class="service-related__copy">'
            . '<span data-heading-level="3" class="service-related__name"><a class="service-related__title-link" href="' . $referenceEscape($url) . '">' . $referenceEscape($linkTitle) . '<i aria-hidden="true" class="icon ph ph-paperclip"></i></a></span>'
            . '<p class="service-related__description">' . $referenceEscape($linkDescription) . '</p></div></article></li>';
    }
    $referenceMarkup = preg_replace_callback('~(<ul\b(?=[^>]*\bclass="[^"]*\bservice-related__list\b[^"]*")[^>]*>).*?(</ul>)~si', static fn($match) => $match[1] . $relatedCardsMarkup . $match[2], $referenceMarkup, 1) ?? $referenceMarkup;
    $referenceMarkup = preg_replace_callback('~<img\b(?=[^>]*\bclass="[^"]*\bservice-related__portrait\b[^"]*")[^>]*>~si', static function ($match) use ($careImage, $careImageAlt, $referenceEscape) {
        $image = preg_replace('~\bsrc="[^"]*"~i', 'src="' . $referenceEscape($careImage) . '"', $match[0], 1) ?? $match[0];
        return preg_replace('~\balt="[^"]*"~i', 'alt="' . $referenceEscape($careImageAlt) . '"', $image, 1) ?? $image;
    }, $referenceMarkup, 1) ?? $referenceMarkup;

}

if ($isOutreach) {
    $outreachRelatedItems = is_array($serviceContent['related'] ?? null)
        ? $serviceContent['related']
        : (is_array($related ?? null) ? $related : array());
    $outreachRelatedTitle = is_scalar($serviceContent['related_title'] ?? null)
        ? trim((string) $serviceContent['related_title'])
        : 'Другие услуги помощи в ' . $locationPrepositional;
    $outreachRelatedIntro = is_scalar($serviceContent['related_intro'] ?? null)
        ? trim((string) $serviceContent['related_intro'])
        : '';
    $referenceMarkup = $replaceSectionHeading($referenceMarkup, 'service-related', $outreachRelatedTitle);
    if ($outreachRelatedIntro !== '') {
        $referenceMarkup = preg_replace_callback('~(<p\b(?=[^>]*\bclass="[^"]*\bservice-related__intro\b[^"]*")[^>]*>).*?(</p>)~si', static function ($match) use ($outreachRelatedIntro, $referenceEscape) {
            return $match[1] . $referenceEscape($outreachRelatedIntro) . $match[2];
        }, $referenceMarkup, 1) ?? $referenceMarkup;
    }

    $expectedLocationSuffix = $locationKey === 'ivanovo'
        ? ''
        : ($locationKey === 'oblast' ? 'oblast/' : 'oblast/' . $locationKey . '/');
    $outreachRelatedCards = '';
    $outreachRelatedCount = 0;
    $outreachRelatedIcons = array('ph-stethoscope', 'ph-plus', 'ph-drop', 'ph-hospital');
    $knownRoutes = is_array($servicePageCatalog ?? null) ? $servicePageCatalog : array();
    $registeredRoutes = is_array($pageRegistry ?? null) ? $pageRegistry : array();
    foreach ($outreachRelatedItems as $itemIndex => $item) {
        if (!is_array($item)) { continue; }
        $rawUrl = is_string($item['url'] ?? null) ? trim($item['url']) : '';
        if ($rawUrl === '') { continue; }
        $host = parse_url($rawUrl, PHP_URL_HOST);
        if (is_string($host) && !in_array(strtolower($host), array('svoy-narcolog.ru', 'www.svoy-narcolog.ru'), true)) { continue; }
        $url = parse_url($rawUrl, PHP_URL_PATH);
        if (!is_string($url)) { continue; }
        $url = rtrim($url, '/') . '/';
        if (!str_starts_with($url, '/uslugi/') || in_array($url, array('/uslugi/', '/uslugi/kapelnitsa/'), true) || $url === ($currentRoute ?? '')) { continue; }

        $pageInfo = is_array($registeredRoutes[$url] ?? null) ? $registeredRoutes[$url] : array();
        $pageId = is_scalar($pageInfo['id'] ?? null) ? (string) $pageInfo['id'] : '';
        $isRegisteredService = isset($knownRoutes[$url])
            || (str_starts_with($pageId, 'uslugi__') && $url !== '/uslugi/kapelnitsa/');
        if (!$isRegisteredService) { continue; }
        if ($expectedLocationSuffix === '') {
            if (preg_match('~/oblast(?:/|$)~u', $url) === 1) { continue; }
        } elseif (!str_ends_with($url, '/' . $expectedLocationSuffix)) {
            continue;
        }

        $title = is_scalar($item['title'] ?? null) ? trim((string) $item['title']) : '';
        $description = is_scalar($item['description'] ?? null) ? trim((string) $item['description']) : '';
        if ($title === '') { continue; }
        $icon = $outreachRelatedIcons[$outreachRelatedCount % count($outreachRelatedIcons)] ?? 'ph-stethoscope';
        $outreachRelatedCards .= '<li class="service-related__item"><article class="service-related__card">'
            . '<span aria-hidden="true" class="service-related__icon-box"><i class="icon ph ' . $icon . '"></i></span><div class="service-related__copy">'
            . '<span data-heading-level="3" class="service-related__name"><a class="service-related__title-link" href="' . $referenceEscape($url) . '">' . $referenceEscape($title) . '<i aria-hidden="true" class="icon ph ph-paperclip"></i></a></span>'
            . '<p class="service-related__description">' . $referenceEscape($description) . '</p></div></article></li>';
        $outreachRelatedCount++;
        if ($outreachRelatedCount >= 4) { break; }
    }
    if ($outreachRelatedCards !== '') {
        $referenceMarkup = preg_replace_callback('~(<section\b(?=[^>]*\bclass="[^"]*\bservice-related\b[^"]*")[^>]*>).*?</section>~si', static function ($match) use ($outreachRelatedCards) {
            return preg_replace_callback('~(<ul\b(?=[^>]*\bclass="[^"]*\bservice-related__list\b[^"]*")[^>]*>).*?(</ul>)~si', static fn($listMatch) => $listMatch[1] . $outreachRelatedCards . $listMatch[2], $match[0], 1) ?? $match[0];
        }, $referenceMarkup, 1) ?? $referenceMarkup;
    }
}

if ($clinicLocationMarkup !== '') {
    $referenceMarkup = str_replace($clinicLocationToken, $clinicLocationMarkup, $referenceMarkup);
}

echo '<link rel="stylesheet" href="/assets/outreach-reference/css/main.css?v=reference-service-copy-20261106-1&v=global-h2-20261109-1&v=clinic-slider-20261109-3&v=requisites-download-20261110-1&v=home-help-price-wrap-20261111-1&v=locations-sticky-20261111-1&v=stats-icons-20261111-1">' . "\n";
echo '<link rel="stylesheet" href="/assets/outreach-reference/fonts/phosphor/regular/style.css">' . "\n";
echo '<link rel="stylesheet" href="/assets/outreach-reference/styles.css?v=service-reviews-restored-20261107-1&v=global-h2-20261109-1">' . "\n";
// Both legacy and catalog landings use this markup. Keep the original sections intact.
$renderCare = require __DIR__ . '/care-guide.php';
[$careSigns, $careDetails] = $renderCare($currentRoute);
foreach (['hero--service' => $careSigns, 'home-help-pricing' => $careDetails] as $anchor => $addition) {
    if ($addition === '') continue;
    $slot = '<!--care-' . $anchor . '-->';
    [$markup, $section] = $extractSectionByClass($referenceMarkup, $anchor, $slot);
    if ($section !== '') $referenceMarkup = str_replace($slot, $section . $addition, $markup);
}
$blogEmbedMarkup = '';
if (is_array($serviceContent ?? null)) {
    $blogPickSections = is_array($serviceContent['blog_pick_sections'] ?? null) ? $serviceContent['blog_pick_sections'] : [];
    $hasCatalogServicePicks = !empty($blogSelections['service']);
    if ($blogPickSections || $hasCatalogServicePicks) {
        if (!class_exists(BlogCatalog::class, false)) {
            require_once dirname(__DIR__, 2) . '/blog/BlogController.php';
        }
        require_once __DIR__ . '/../blog/service-picks.php';
        $blogPickCatalog = new BlogCatalog(dirname(__DIR__, 2) . '/data/blog');
        if ($blogPickSections) {
            $blogServiceSections = blogBuildServicePickSections($serviceContent, $blogPickCatalog);
            ob_start();
            require __DIR__ . '/../blog/related-service-sections.php';
            $blogEmbedMarkup = (string) ob_get_clean();
        } else {
            $pickSlugs = is_array($serviceContent['blog_pick_slugs'] ?? null) ? $serviceContent['blog_pick_slugs'] : [];
            if ($pickSlugs) {
                $picked = [];
                foreach ($pickSlugs as $pickSlug) {
                    if (!is_string($pickSlug) || $pickSlug === '') {
                        continue;
                    }
                    $pickedArticle = $blogPickCatalog->find($pickSlug);
                    if (is_array($pickedArticle)) {
                        $picked[] = $pickedArticle;
                    }
                }
            } else {
                $picked = $blogSelections['service'];
            }
            if ($picked) {
                $blogSelections['service'] = $picked;
                if (is_scalar($serviceContent['blog_pick_title'] ?? null) && trim((string) $serviceContent['blog_pick_title']) !== '') {
                    $blogSelections['service_title'] = trim((string) $serviceContent['blog_pick_title']);
                }
                if (is_scalar($serviceContent['blog_pick_intro'] ?? null) && trim((string) $serviceContent['blog_pick_intro']) !== '') {
                    $blogSelections['service_intro'] = trim((string) $serviceContent['blog_pick_intro']);
                }
                ob_start();
                require __DIR__ . '/../blog/related.php';
                $blogEmbedMarkup = (string) ob_get_clean();
            }
        }
        if ($blogEmbedMarkup !== '') {
            echo '<link rel="stylesheet" href="/assets/css/blog/blog.css?v=service-blog-20261211-2">' . "\n";
            $referenceWithBlog = preg_replace(
                '~(<section\b(?=[^>]*\bclass="[^"]*\bservice-related\b)(?![^>]*\bservice-related--supplement\b)[^>]*>.*?</section>\s*)~si',
                '$1' . $blogEmbedMarkup,
                $referenceMarkup,
                1
            );
            if (is_string($referenceWithBlog) && $referenceWithBlog !== $referenceMarkup) {
                $referenceMarkup = $referenceWithBlog;
            } else {
                $referenceMarkup = preg_replace(
                    '~(<section\b(?=[^>]*\bclass="[^"]*\bfaq\b)[^>]*>)~i',
                    $blogEmbedMarkup . '$1',
                    $referenceMarkup,
                    1
                ) ?? $referenceMarkup;
            }
        }
    }
}

$mainClass = $isOutreach ? 'service-page service-page--outreach' : 'service-page service-page--adapted';
echo '<main id="content" class="' . $referenceEscape($mainClass) . '">' . "\n" . $referenceMarkup . "\n</main>\n";
echo "\n<script type=\"module\" src=\"/assets/js/modules/service-outreach-rich.js?v=clinic-slider-20261109-3\"></script>\n";
echo "<script type=\"module\" src=\"/assets/js/modules/outreach-reference-review-tabs.js?v=reference-service-copy-20261106-1\"></script>\n";
