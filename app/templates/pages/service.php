<?php
if (!defined('SITE_RENDERING') || !isset($serviceContent) || !is_array($serviceContent)) {
    http_response_code(404);
    exit;
}

$serviceEscape = static function ($value): string {
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$serviceList = static function (string $key) use ($serviceContent): array {
    $value = $serviceContent[$key] ?? array();
    return is_array($value) ? array_values($value) : array();
};
$serviceText = static function ($value) use ($serviceEscape): string {
    return nl2br($serviceEscape($value), false);
};
$serviceHrefIsSafe = static function ($value): bool {
    if (!is_string($value) || $value === '' || preg_match('/[\s<>"\']/', $value)) {
        return false;
    }

    if (preg_match('/\A\/(?!\/)/', $value)) {
        return true;
    }

    return preg_match('/\Ahttps:\/\/[^\/]+(?:\/[^\s]*)?\z/i', $value) === 1;
};
$serviceBreadcrumbHrefIsSafe = static function ($value) use ($page): bool {
    if (!is_string($value) || !preg_match('/\A\/(?!\/)[^\s<>"\']*\z/u', $value)) {
        return false;
    }

    $locationKey = $page['content_location'] ?? '';
    $path = parse_url($value, PHP_URL_PATH);
    if (!is_string($locationKey) || !is_string($path)) {
        return false;
    }

    $citySlugs = array('ivanovo', 'shuya', 'kineshma', 'kokhma', 'furmanov', 'privolzhsk');
    $pathSegments = array_map('strtolower', explode('/', trim($path, '/')));
    $linkedCities = array_values(array_intersect($citySlugs, $pathSegments));

    foreach ($linkedCities as $linkedCity) {
        if ($linkedCity !== $locationKey) {
            return false;
        }
    }

    if (in_array($locationKey, $citySlugs, true) && $locationKey !== 'ivanovo'
        && !in_array($locationKey, $linkedCities, true)) {
        return false;
    }

    if ($locationKey === 'oblast' && !in_array('oblast', $pathSegments, true)) {
        return false;
    }

    return true;
};
$serviceInitials = static function ($value): string {
    if (!is_string($value) || trim($value) === ''
        || preg_match_all('/\p{L}+/u', trim($value), $matches) === false) {
        return '';
    }

    $initials = '';
    foreach (array_slice($matches[0], 0, 2) as $word) {
        if (preg_match('/\A\p{L}/u', $word, $initial) === 1) {
            $initials .= $initial[0];
        }
    }

    return $initials;
};

$sections = $serviceList('sections');
$steps = $serviceList('steps');
$prices = $serviceList('prices');
$stats = $serviceList('stats');
$reviews = array_slice($serviceList('reviews'), 0, 10);
$faq = array_slice($serviceList('faq'), 0, 10);
$related = $serviceList('related');
$isOutreach = !empty($serviceContent['is_outreach']);
$locationName = $serviceContent['location_name'] ?? '';
$locationName = is_scalar($locationName) ? (string) $locationName : '';
$locationPrepositional = $serviceContent['location_prepositional'] ?? $locationName;
if (!is_scalar($locationPrepositional) || trim((string) $locationPrepositional) === '') {
    $locationPrepositional = $locationName;
}
$serviceHeadingMarkup = static function ($value) use ($serviceEscape, $locationPrepositional): string {
    if (!is_scalar($value)) {
        return '';
    }
    $text = trim((string) $value);
    if ($text === '') {
        return '';
    }
    $location = trim((string) $locationPrepositional);
    if ($location !== '' && preg_match('/' . preg_quote($location, '/') . '/iu', $text, $match, PREG_OFFSET_CAPTURE) === 1) {
        $offset = $match[0][1];
        $matchedText = $match[0][0];
        return $serviceEscape(substr($text, 0, $offset))
            . '<span class="title-accent">' . $serviceEscape($matchedText) . '</span>'
            . $serviceEscape(substr($text, $offset + strlen($matchedText)));
    }
    if (preg_match('/(\S+)(\s*)$/u', $text, $match, PREG_OFFSET_CAPTURE) === 1) {
        $offset = $match[1][1];
        return $serviceEscape(substr($text, 0, $offset))
            . '<span class="title-accent">' . $serviceEscape($match[1][0]) . '</span>'
            . $serviceEscape($match[2][0] ?? '');
    }
    return $serviceEscape($text);
};
?>
<main id="content" class="service-page">
  <section class="hero hero--service service-page__hero" aria-labelledby="service-page-title">
    <div class="hero__layout">
      <div class="hero__content">
        <nav class="hero__breadcrumbs" aria-label="Хлебные крошки">
          <ol class="hero__breadcrumbs-list">
            <li class="hero__breadcrumbs-item"><a class="hero__breadcrumbs-link" href="/">Главная</a></li>
            <li class="hero__breadcrumbs-item"><a class="hero__breadcrumbs-link" href="/uslugi/">Услуги</a></li>
            <li class="hero__breadcrumbs-item">
              <?php if ($serviceBreadcrumbHrefIsSafe($serviceContent['service_url'] ?? null)): ?>
                <a class="hero__breadcrumbs-link" href="<?= $serviceEscape($serviceContent['service_url']) ?>"><?= $serviceEscape($serviceContent['service_name'] ?? '') ?></a>
              <?php else: ?>
                <span><?= $serviceEscape($serviceContent['service_name'] ?? '') ?></span>
              <?php endif; ?>
            </li>
            <li class="hero__breadcrumbs-item">
              <?php if ($serviceBreadcrumbHrefIsSafe($serviceContent['location_url'] ?? null)): ?>
                <a class="hero__breadcrumbs-link" href="<?= $serviceEscape($serviceContent['location_url']) ?>"><?= $serviceEscape($locationName) ?></a>
              <?php else: ?>
                <span class="hero__breadcrumbs-city"><?= $serviceEscape($locationName) ?></span>
              <?php endif; ?>
            </li>
          </ol>
        </nav>

        <p class="hero__badge">
          <span class="icon icon--pin hero__badge-icon" aria-hidden="true"></span>
          Помощь врача-нарколога
        </p>

        <h1 class="hero__title" id="service-page-title"><?= $serviceHeadingMarkup($serviceContent['h1'] ?? '') ?></h1>
        <p class="hero__lead"><?= $serviceText($serviceContent['lead'] ?? '') ?><span class="hero__lead-call">Звоните: <a class="hero__lead-phone" href="tel:+79936021432">+7&nbsp;(993)&nbsp;602-14-32</a></span></p>

        <ul class="hero__features">
          <li class="hero__feature"><span class="hero__feature-icon"><span class="icon icon--certificate" aria-hidden="true"></span></span><span class="hero__feature-text">Лицензия МЗ РФ</span></li>
          <li class="hero__feature"><span class="hero__feature-icon"><span class="icon icon--stethoscope" aria-hidden="true"></span></span><span class="hero__feature-text">Врачи с опытом от 10 лет</span></li>
          <li class="hero__feature"><span class="hero__feature-icon"><span class="icon icon--shield" aria-hidden="true"></span></span><span class="hero__feature-text">Полная анонимность</span></li>
        </ul>
        <div class="hero__meta">
          <div class="hero__meta-item"><span class="hero__meta-label">Бесплатная консультация</span><a class="hero__meta-value" href="tel:+79936021432">+7 (993) 602-14-32</a></div>
          <?php if (!empty($prices[0]['price'])): ?><div class="hero__meta-item"><span class="hero__meta-label">Стоимость</span><span class="hero__meta-value"><?= $serviceEscape($prices[0]['price']) ?></span></div><?php endif; ?>
        </div>

        <div class="hero__actions">
          <a class="button button--hero" href="tel:+79936021432">
            <span>Позвонить врачу</span>
            <span class="button__arrow"><span class="icon icon--arrow" aria-hidden="true"></span></span>
          </a>
          <a class="button button--hero button--hero-secondary" href="#service-prices-title">
            <span>Стоимость услуг</span>
            <span class="button__arrow"><span class="icon icon--arrow" aria-hidden="true"></span></span>
          </a>
        </div>
      </div>

      <div class="hero__person">
        <img class="hero__photo" src="/assets/images/paramonov-glavnyy-vrach.webp" alt="Парамонов Сергей Владимирович, главный врач" width="433" height="577" fetchpriority="high" decoding="async">
        <article class="doctor-card">
          <img class="doctor-card__photo" src="/assets/images/paramonov-glavnyy-vrach.webp" alt="" width="433" height="577" decoding="async">
          <span class="doctor-card__name">Парамонов Сергей Владимирович</span>
          <p class="doctor-card__line"><span class="icon icon--caret doctor-card__mark" aria-hidden="true"></span>Главный врач</p>
          <p class="doctor-card__line"><span class="icon icon--caret doctor-card__mark" aria-hidden="true"></span>Врач клиники «Свой нарколог»</p>
        </article>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/../components/service-prices.php'; ?>
<?php require __DIR__ . '/../components/service-payment.php'; ?>

<?php if ($isOutreach):
    $dispatchData = [
        'title' => $serviceContent['steps_title'] ?? 'Как вызвать врача на дом',
        'service_name' => $serviceContent['service_name'] ?? '',
        'location_name' => $locationName,
    ];
    require __DIR__ . '/../components/service-dispatch.php';
    $outreachData = [
        'location_key' => $page['content_location'] ?? 'ivanovo',
        'location_name' => $locationName,
        'service_name' => $serviceContent['service_name'] ?? '',
        'travel' => $serviceContent['travel'] ?? '',
    ];
    require __DIR__ . '/../components/service-field-outreach.php';
elseif ($steps): ?>
  <section class="stages service-page__stages" aria-labelledby="service-steps-title">
    <h2 class="stages__title" id="service-steps-title"><?= $serviceHeadingMarkup($serviceContent['steps_title'] ?? 'Этапы лечения') ?></h2>
    <ol class="stages__list">
      <?php foreach ($steps as $stepIndex => $step): ?>
        <?php if (is_array($step)): ?>
        <li class="stages__item">
          <span class="stages__marker" aria-hidden="true"><?= str_pad((string) ($stepIndex + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="stages__item-title"><?= $serviceEscape($step['title'] ?? '') ?></span>
          <p class="stages__item-text"><?= $serviceText($step['text'] ?? '') ?></p>
        </li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ol>
  </section>
<?php endif; ?>

<?php $landingSection = 'licenses'; require __DIR__ . '/../components/landing-shared-sections.php'; ?>
<?php $advantagesData = ['is_outreach' => $isOutreach, 'service_name' => $serviceContent['service_name'] ?? '']; require __DIR__ . '/../components/service-advantages.php'; ?>
<?php require __DIR__ . '/../components/service-related-hub.php'; ?>
<?php $landingSection = 'doctors'; require __DIR__ . '/../components/landing-shared-sections.php'; ?>
<?php $landingSection = 'gallery'; require __DIR__ . '/../components/landing-shared-sections.php'; ?>

<?php if (!$isOutreach && $stats): ?>
  <section class="stats" aria-labelledby="service-stats-title">
    <div class="stats__header">
      <h2 class="stats__title" id="service-stats-title"><span class="title-accent">Клиника</span> в цифрах</h2>
    </div>
    <ul class="stats__panel">
      <?php foreach ($stats as $stat): ?>
        <?php if (is_array($stat)): ?>
        <li class="stats__item">
          <p class="stats__value"><?= $serviceEscape($stat['value'] ?? '') ?></p>
          <p class="stats__label"><?= $serviceEscape($stat['label'] ?? '') ?></p>
          <?php if (!empty($stat['note'])): ?><p class="stats__note"><?= $serviceEscape($stat['note']) ?></p><?php endif; ?>
        </li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>

<?php if ($reviews): ?>
  <section class="reviews" aria-labelledby="service-reviews-title" data-reviews>
    <div class="reviews__header"><h2 class="reviews__title" id="service-reviews-title"><span class="title-accent">Отзывы</span> наших клиентов</h2><div class="reviews__controls"><button class="slider-nav slider-nav--prev" type="button" data-reviews-prev aria-label="Предыдущие отзывы"><span class="icon icon--arrow" aria-hidden="true"></span></button><button class="slider-nav slider-nav--next" type="button" data-reviews-next aria-label="Следующие отзывы"><span class="icon icon--arrow" aria-hidden="true"></span></button></div></div>
    <div class="reviews__viewport">
      <ul class="reviews__track" data-reviews-track aria-label="Отзывы пациентов">
        <?php foreach ($reviews as $review): ?>
          <?php if (is_array($review)):
              $author = $review['author'] ?? '';
              $initials = $serviceInitials(is_scalar($author) ? (string) $author : '');
          ?>
          <li class="reviews__item">
            <article class="review-card">
              <?php $avatar = $review['avatar'] ?? ''; if (is_string($avatar) && str_starts_with($avatar, '/assets/') && is_file(dirname(__DIR__, 3) . $avatar)): ?>
              <img class="review-card__avatar" src="<?= $serviceEscape($avatar) ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
              <?php else: ?><span class="review-card__avatar service-page__avatar" aria-hidden="true"><?= $serviceEscape($initials) ?></span><?php endif; ?>
              <p class="review-card__name"><?= $serviceEscape($author) ?></p>
              <?php if (!empty($review['date']) || !empty($review['source'])): ?><p class="review-card__meta"><span><?= $serviceEscape($review['date'] ?? '') ?><?= !empty($review['date']) && !empty($review['source']) ? ' · ' : '' ?></span><?php $sourceIcon = $review['source_icon'] ?? ''; if (is_string($sourceIcon) && str_starts_with($sourceIcon, '/assets/') && is_file(dirname(__DIR__, 3) . $sourceIcon)): ?><img class="review-card__source-icon" src="<?= $serviceEscape($sourceIcon) ?>" alt="" width="14" height="14" loading="lazy" decoding="async"><?php endif; ?><span><?= $serviceEscape($review['source'] ?? '') ?></span></p><?php endif; ?>
              <?php $rating = max(0, min(5, (int) ($review['rating'] ?? 0))); if ($rating): ?><div class="review-card__stars" aria-label="Оценка <?= $rating ?> из 5"><?php for ($star = 0; $star < $rating; $star++): ?><img class="review-card__star" src="/assets/icons/star.svg" alt="" width="16" height="16"><?php endfor; ?></div><?php endif; ?>
              <p class="review-card__text"><?= $serviceText($review['text'] ?? '') ?></p>
            </article>
          </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
<?php endif; ?>

  <section class="faq" aria-labelledby="service-faq-title" data-faq>
    <h2 class="faq__title" id="service-faq-title"><?= $serviceHeadingMarkup($serviceContent['faq_title'] ?? 'Частые вопросы о лечении') ?></h2>
    <div class="faq__grid">
      <?php foreach (array_chunk($faq, 5, true) as $faqColumn): ?>
      <div class="faq__col">
        <?php foreach ($faqColumn as $faqIndex => $item): ?>
          <?php if (is_array($item)):
              $faqNumber = $faqIndex + 1;
              $faqButtonId = 'service-faq-button-' . $faqNumber;
              $faqPanelId = 'service-faq-panel-' . $faqNumber;
          ?>
          <article class="faq-item" data-faq-item>
            <span class="faq-item__heading">
              <button class="faq-item__toggle" type="button" id="<?= $faqButtonId ?>" aria-expanded="false" aria-controls="<?= $faqPanelId ?>" data-faq-toggle>
                <span class="faq-item__question"><?= $serviceEscape($item['question'] ?? '') ?></span>
                <span class="faq-item__icons" aria-hidden="true"><span class="icon icon--plus faq-item__icon-plus"></span><span class="icon icon--minus faq-item__icon-minus"></span></span>
              </button>
            </span>
            <div class="faq-item__panel" id="<?= $faqPanelId ?>" role="region" aria-labelledby="<?= $faqButtonId ?>" aria-hidden="true" data-faq-panel>
              <div class="faq-item__panel-inner"><div class="faq-item__content"><p class="faq-item__answer"><?= $serviceText($item['answer'] ?? '') ?></p><div class="faq-item__author"><img class="faq-item__photo" src="/assets/images/paramonov-glavnyy-vrach.webp" alt="Парамонов Сергей Владимирович" width="433" height="577" loading="lazy" decoding="async"><div class="faq-item__author-body"><p class="faq-item__author-label">Врач-консультант</p><p class="faq-item__author-name">Парамонов Сергей Владимирович</p><p class="faq-item__author-role">главный врач</p></div></div></div></div>
            </div>
          </article>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

<?php $landingSection = 'contact'; require __DIR__ . '/../components/landing-shared-sections.php'; ?>
<?php $landingSection = 'reviewer'; require __DIR__ . '/../components/landing-shared-sections.php'; ?>
</main>
