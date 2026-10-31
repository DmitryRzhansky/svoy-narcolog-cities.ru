<?php if (!defined('SITE_RENDERING') || empty($prices)) { return; } ?>
<section class="prices" aria-labelledby="service-prices-title" data-prices>
  <h2 class="prices__title" id="service-prices-title"><?= $serviceHeadingMarkup($serviceContent['prices_title'] ?? 'Стоимость лечения') ?></h2>
  <div class="prices__tabs" role="tablist" aria-label="Категории цен">
    <button class="prices__tab prices__tab--active" type="button" role="tab" id="service-prices-tab" aria-selected="true" aria-controls="service-prices-panel" data-prices-tab><span class="icon <?= $isOutreach ? 'icon--house' : 'icon--stethoscope' ?> prices__tab-icon" aria-hidden="true"></span><span><?= $serviceEscape($serviceContent['service_name'] ?? 'Услуги клиники') ?></span></button>
  </div>
  <div class="prices__panel" role="tabpanel" id="service-prices-panel" aria-labelledby="service-prices-tab" data-prices-panel>
    <div class="prices-table-wrap">
      <table class="prices-table">
        <thead><tr><th scope="col">Услуга</th><th scope="col">Описание</th><th scope="col">Цена</th><th scope="col"><span class="visually-hidden">Запись</span></th></tr></thead>
        <tbody>
          <?php foreach ($prices as $price): if (!is_array($price)) { continue; } ?>
          <tr>
            <td><div class="prices-table__service"><img class="prices-table__icon" src="/assets/images/prices/<?= $isOutreach ? 'price-home.webp' : 'price-consult.webp' ?>" alt="" width="96" height="96" loading="lazy" decoding="async"><span class="prices-table__name"><?= $serviceEscape($price['name'] ?? '') ?></span></div></td>
            <td class="prices-table__desc"><?= $serviceEscape($price['description'] ?? '') ?></td>
            <td class="prices-table__price"><?= $serviceEscape($price['price'] ?? '') ?></td>
            <td class="prices-table__action"><a class="button button--price" href="tel:+79936021432">Записаться</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
