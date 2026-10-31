<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<section class="landing-contact" aria-labelledby="landing-contact-title">
  <div class="landing-contact__copy">
    <h2 class="landing-contact__title" id="landing-contact-title">Оставьте заявку на <span class="title-accent">консультацию</span></h2>
    <p>Расскажите, какая помощь нужна. Сотрудник клиники свяжется с вами и уточнит условия обращения.</p>
    <p class="landing-contact__phone">Можно позвонить: <a href="tel:+79936021432">+7 (993) 602-14-32</a></p>
  </div>
  <form class="landing-contact__form" action="/send.php" method="post" data-landing-contact>
    <label class="landing-contact__field" for="landing-contact-name"><span>Ваше имя</span><input id="landing-contact-name" name="name" type="text" autocomplete="name" minlength="2" maxlength="60" placeholder="Как к вам обращаться" required></label>
    <label class="landing-contact__field" for="landing-contact-phone"><span>Телефон</span><input id="landing-contact-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" placeholder="+7 (___) ___-__-__" required></label>
    <label class="landing-contact__field" for="landing-contact-message"><span>Сообщение</span><textarea id="landing-contact-message" name="message" rows="3" maxlength="1000" placeholder="Кратко опишите ситуацию"></textarea></label>
    <label class="landing-contact__consent"><input type="checkbox" name="consent" required><span>Согласен на <a href="/soglasie-na-obrabotku-personalnyh-dannyh/">обработку персональных данных</a> и ознакомлен с <a href="/politika-konfidencialnosti/">политикой конфиденциальности</a>.</span></label>
    <button class="button button--consult-submit" type="submit"><span>Отправить заявку</span><span class="icon icon--send" aria-hidden="true"></span></button>
    <p class="landing-contact__status" role="status" aria-live="polite" hidden></p>
  </form>
</section>
<script type="module" src="/assets/js/modules/landing-contact.js"></script>
