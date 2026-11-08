<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<section class="service-payment" aria-labelledby="service-payment-title">
  <div class="service-payment__inner">
    <div class="service-payment__heading">
      <h2 class="service-payment__title" id="service-payment-title"><?= $serviceHeadingMarkup('Оплата и документы') ?></h2>
      <p class="service-payment__lead">Выберите удобный способ оплаты медицинских услуг.</p>
    </div>
    <ul class="service-payment__methods" aria-label="Способы оплаты">
      <li class="service-payment__method"><span class="service-payment__method-icon" aria-hidden="true"><span class="icon icon--check-circle"></span></span><span>Наличными</span></li>
      <li class="service-payment__method"><span class="service-payment__method-icon" aria-hidden="true"><span class="icon icon--check-circle"></span></span><span>Банковской картой</span></li>
      <li class="service-payment__method"><span class="service-payment__method-icon" aria-hidden="true"><span class="icon icon--check-circle"></span></span><span>Через СБП</span></li>
    </ul>
    <ul class="service-payment__notes">
      <li class="service-payment__note">
        <span data-heading-level="3" class="service-payment__note-title">Договор до начала лечения</span>
        <p>Перед оказанием платной помощи оформляем договор с данными клиники, согласованными услугами, стоимостью и порядком оплаты.</p>
      </li>
      <li class="service-payment__note">
        <span data-heading-level="3" class="service-payment__note-title">Стоимость согласуем заранее</span>
        <p>Врач объяснит план помощи и стоимость. Дополнительные платные процедуры согласовываются до их проведения.</p>
      </li>
      <li class="service-payment__note">
        <span data-heading-level="3" class="service-payment__note-title">Документы об обращении</span>
        <p>Вы получите экземпляр договора и документ об оплате. При необходимости уточните порядок получения медицинской выписки.</p>
      </li>
    </ul>
  </div>
</section>
