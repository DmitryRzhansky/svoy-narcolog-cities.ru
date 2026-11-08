<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<section class="service-payment service-payment--outreach" aria-labelledby="service-payment-title">
  <div class="service-payment__inner">
    <div class="service-payment__layout">
      <div class="service-payment__content">
        <div class="service-payment__heading">
          <h2 class="service-payment__title" id="service-payment-title"><?= $serviceHeadingMarkup('Оплата и документы') ?></h2>
          <p class="service-payment__lead">Оплатить услуги можно удобным для вас способом. Врач заранее объяснит план помощи и согласует стоимость.</p>
        </div>
        <ul class="service-payment__methods" aria-label="Способы оплаты">
          <li class="service-payment__method"><span class="service-payment__method-icon" aria-hidden="true"><span class="icon icon--phone"></span></span><span>СБП</span></li>
          <li class="service-payment__method"><span class="service-payment__method-icon" aria-hidden="true"><span class="icon icon--certificate"></span></span><span>Банковской картой</span></li>
          <li class="service-payment__method"><span class="service-payment__method-icon" aria-hidden="true"><span class="icon icon--check-circle"></span></span><span>По QR-коду</span></li>
        </ul>
      </div>
      <figure class="service-payment__qr">
        <div class="service-payment__qr-frame">
          <img class="service-payment__qr-code" src="/assets/icons/payment/site-qr.svg" alt="QR-код для оплаты" width="320" height="320" decoding="async">
          <span class="service-payment__qr-logo"><img src="/assets/icons/payment/sbp.svg" alt="Система быстрых платежей" width="88" height="44" decoding="async"></span>
        </div>
        <figcaption>Отсканируйте QR-код для оплаты</figcaption>
      </figure>
    </div>
    <ul class="service-payment__notes">
      <li class="service-payment__note">
        <span class="service-payment__note-icon" aria-hidden="true"><span class="icon icon--list"></span></span>
        <span data-heading-level="3" class="service-payment__note-title">Оформляем договор до начала лечения</span>
        <p>В договоре указаны данные клиники, согласованные услуги, стоимость и порядок оплаты.</p>
      </li>
      <li class="service-payment__note">
        <span class="service-payment__note-icon" aria-hidden="true"><span class="icon icon--check-circle"></span></span>
        <span data-heading-level="3" class="service-payment__note-title">Заранее сообщаем стоимость</span>
        <p>После осмотра врач объяснит, какая помощь нужна и сколько она будет стоить. Дополнительные платные процедуры согласуются до их проведения.</p>
      </li>
      <li class="service-payment__note">
        <span class="service-payment__note-icon" aria-hidden="true"><span class="icon icon--certificate"></span></span>
        <span data-heading-level="3" class="service-payment__note-title">Вы получите документы об обращении</span>
        <p>После оплаты у вас останется экземпляр договора и документ об оплате. Медицинскую выписку можно запросить отдельно.</p>
      </li>
    </ul>
  </div>
</section>
