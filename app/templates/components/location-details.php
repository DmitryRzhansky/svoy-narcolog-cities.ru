<?php
if (!defined('SITE_RENDERING')) {
    http_response_code(404);
    exit;
}
?>
<div class="locations__details">
  <section aria-labelledby="locations-directions-title" class="locations__directions">
    <span data-heading-level="3" class="locations__details-title" id="locations-directions-title">Как добраться</span>
    <dl class="locations__directions-list">
      <div class="locations__direction">
        <dt><i aria-hidden="true" class="icon icon--car"></i>На автомобиле</dt>
        <dd>От площади Ленина двигайтесь по ул. Громобоя в сторону ул. Жиделёва. У дома 21 въезд на территорию комплекса — со стороны ул. Жиделёва; после въезда проедьте во двор к парковке.</dd>
      </div>
      <div class="locations__direction">
        <dt><i aria-hidden="true" class="icon icon--bus"></i>Общественный транспорт</dt>
        <dd>Автобусы № 1, 2, 13, 29 и 31 — до остановки «Площадь Ленина», затем около 330 м пешком до ул. Жиделёва, 21, лит. А.</dd>
      </div>
      <div class="locations__direction">
        <dt><i aria-hidden="true" class="icon icon--parking"></i>Парковка</dt>
        <dd>Бесплатная, до 15 мест. Ориентировочный размер одного места — 2,5 × 5 м.</dd>
      </div>
    </dl>
  </section>
  <aside aria-labelledby="locations-payment-title" class="locations__payment">
    <span data-heading-level="3" class="locations__details-title" id="locations-payment-title"><i aria-hidden="true" class="icon icon--receipt"></i>Реквизиты для оплаты</span>
    <a aria-label="Скачать реквизиты в формате Word" class="locations__pdf" href="/assets/docs/requisites.docx" download><i aria-hidden="true" class="icon icon--download"></i>Скачать</a>
  </aside>
</div>
<section aria-labelledby="locations-accessibility-title" class="locations__accessibility">
  <span data-heading-level="3" class="locations__details-title" id="locations-accessibility-title">Доступность</span>
  <ul class="locations__accessibility-list">
    <li><i aria-hidden="true" class="icon icon--wheelchair"></i>Есть пандус для маломобильных посетителей.</li>
    <li><i aria-hidden="true" class="icon icon--bell"></i>У входа установлена кнопка вызова персонала.</li>
  </ul>
</section>
