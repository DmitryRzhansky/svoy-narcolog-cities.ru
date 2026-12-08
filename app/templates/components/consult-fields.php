<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
$fieldPrefix = !empty($inlineConsult) ? 'article-consult' : 'consult';
?>
    <form class="consult-form" action="/send.php" method="post" data-consult-form>
      <div class="consult-form__field">
        <label class="consult-form__label" for="<?= $fieldPrefix ?>-name">
          <span class="icon icon--user consult-form__label-icon" aria-hidden="true"></span>
          Имя
        </label>
        <input
          class="consult-form__input"
          id="<?= $fieldPrefix ?>-name"
          name="name"
          type="text"
          autocomplete="name"
          required
          minlength="2"
          maxlength="60"
          placeholder="Как к вам обращаться"
        >
      </div>

      <div class="consult-form__field">
        <label class="consult-form__label" for="<?= $fieldPrefix ?>-phone">
          <span class="icon icon--phone consult-form__label-icon" aria-hidden="true"></span>
          Телефон
        </label>
        <input
          class="consult-form__input"
          id="<?= $fieldPrefix ?>-phone"
          name="phone"
          type="tel"
          autocomplete="tel"
          inputmode="tel"
          required
          placeholder="+7 (___) ___-__-__"
        >
      </div>

      <div class="consult-form__field">
        <label class="consult-form__label" for="<?= $fieldPrefix ?>-message">
          <span class="icon icon--chat-text consult-form__label-icon" aria-hidden="true"></span>
          Сообщение
        </label>
        <textarea
          class="consult-form__textarea"
          id="<?= $fieldPrefix ?>-message"
          name="message"
          rows="4"
          maxlength="1000"
          placeholder="Кратко опишите ситуацию"
        ></textarea>
      </div>

      <button class="button button--consult-submit" type="submit">
        <span>Отправить заявку</span>
        <span class="icon icon--send" aria-hidden="true"></span>
      </button>

      <p class="consult-form__disclaimer">
        Нажимая кнопку, вы даёте
        <a href="/soglasie-na-obrabotku-personalnyh-dannyh/">согласие на обработку персональных данных</a>
        и принимаете
        <a href="/politika-konfidencialnosti/">политику конфиденциальности</a>
      </p>
    </form>
