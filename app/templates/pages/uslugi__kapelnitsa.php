<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<?php
require __DIR__ . '/../components/legacy-service-context.php';
if (!empty($isOutreach)) {
    require __DIR__ . '/../components/outreach-reference-page.php';
    return;
}
?>
<main id="content" class="service-page service-page--adapted">
  <section class="hero hero--service">
    <h1 class="hero__title">Капельница от алкоголя в Иваново</h1>
    <p class="hero__lead">Страница временно недоступна. Позвоните, чтобы обсудить вызов врача.</p>
    <a class="button button--hero" href="tel:+79881421432">Вызвать врача</a>
  </section>
</main>
