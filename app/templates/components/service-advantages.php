<?php
if (!defined('SITE_RENDERING')) { return; }
$advEscape = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$advOutreach = !empty($advantagesData['is_outreach']);
$advServiceName = is_scalar($advantagesData['service_name'] ?? null) ? trim((string) $advantagesData['service_name']) : '';

if ($advOutreach) {
    $advHeading = 'Что важно в выездной помощи';
    $advIntro = '';
    $advCards = [
        ['Состав бригады зависит от состояния', 'Диспетчер уточняет жалобы и срочность обращения. Состав направляемых специалистов определяют по описанию ситуации и доступности экипажа.', 'adv-home'],
        ['Врач оценивает состояние на месте', 'Перед медицинскими манипуляциями специалист проводит осмотр и проверяет, безопасно ли продолжать помощь по адресу.', 'adv-assessment'],
        ['Оборудование подбирается под задачу выезда', 'Для оценки состояния используются средства контроля показателей и диагностики по медицинским показаниям. Комплект зависит от направленной бригады.', 'adv-equipment'],
        ['После осмотра обсуждается дальнейший маршрут', 'Пациенту и близким объясняют рекомендации и признаки, при которых нужно обратиться за экстренной помощью или в стационар.', 'adv-plan'],
    ];
} else {
    $advHeading = 'ЧТО ОТЛИЧАЕТ НАШУ КЛИНИКУ';
    $advIntro = '';
    $advCards = [
        ['Врач оценивает состояние перед назначениями', 'Специалист уточняет жалобы, историю лечения, сопутствующие заболевания и принимаемые препараты. Тактику обсуждают после оценки состояния пациента.', 'adv-assessment'],
        ['План помощи подбирается индивидуально', 'Врач объясняет возможные варианты, их задачи и ограничения. Формат и назначения зависят от состояния и медицинских показаний.', 'adv-plan'],
        ['Порядок и стоимость обсуждаются заранее', 'До начала услуги пациенту объясняют порядок действий и стоимость. Дополнительные назначения и их цена согласуются до их выполнения.', 'adv-payment'],
        ['Пациент понимает дальнейшие шаги', 'После консультации врач даёт рекомендации о продолжении лечения и повторном обращении, а также объясняет, когда нужна срочная медицинская помощь.', 'adv-clinic'],
    ];
}
?>
<section class="service-page__section service-advantages" aria-labelledby="service-advantages-title">
  <div class="service-advantages__header">
    <span class="service-advantages__eyebrow"><i class="icon ph ph-shield-check" aria-hidden="true"></i><?= $advEscape($advServiceName !== '' ? $advServiceName : 'Медицинская помощь') ?></span>
    <h2 class="service-page__title" id="service-advantages-title"><?= $serviceHeadingMarkup($advHeading) ?></h2>
    <?php if ($advIntro !== ''): ?><p class="service-advantages__intro"><?= $advEscape($advIntro) ?></p><?php endif; ?>
  </div>
  <ul class="service-advantages__grid">
    <?php foreach ($advCards as [$title, $copy, $imageName]): ?>
    <li class="service-advantages__card">
      <?php $imagePath = '/assets/images/service-illustrations/' . $imageName . '.webp'; if (is_file(dirname(__DIR__, 3) . $imagePath)): ?>
      <img src="<?= $advEscape($imagePath) ?>" alt="" width="480" height="270" loading="lazy" decoding="async">
      <?php endif; ?>
      <div><span data-heading-level="3"><?= $advEscape($title) ?></span><p><?= $advEscape($copy) ?></p></div>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
