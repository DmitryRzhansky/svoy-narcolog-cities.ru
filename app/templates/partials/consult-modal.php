<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?><div class="modal" data-modal="consult" hidden>
      <div
        class="modal__dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="consult-modal-title"
        data-modal-dialog
      >
        <button
          class="modal__close"
          type="button"
          aria-label="Закрыть окно"
          data-modal-close
        >
          <span class="icon icon--close" aria-hidden="true"></span>
        </button>

        <span class="visually-hidden" id="consult-modal-title">Заявка на консультацию</span>

        <form class="consult-form" action="#" method="post" data-consult-form>
          <div class="consult-form__field">
            <label class="consult-form__label" for="consult-name">
              <span class="icon icon--user consult-form__label-icon" aria-hidden="true"></span>
              Имя
            </label>
            <input
              class="consult-form__input"
              id="consult-name"
              name="name"
              type="text"
              autocomplete="name"
              required
              placeholder="Как к вам обращаться"
            >
          </div>

          <div class="consult-form__field">
            <label class="consult-form__label" for="consult-phone">
              <span class="icon icon--phone consult-form__label-icon" aria-hidden="true"></span>
              Телефон
            </label>
            <input
              class="consult-form__input"
              id="consult-phone"
              name="phone"
              type="tel"
              autocomplete="tel"
              inputmode="tel"
              required
              placeholder="+7 (___) ___-__-__"
            >
          </div>

          <div class="consult-form__field">
            <label class="consult-form__label" for="consult-message">
              <span class="icon icon--chat-text consult-form__label-icon" aria-hidden="true"></span>
              Сообщение
            </label>
            <textarea
              class="consult-form__textarea"
              id="consult-message"
              name="message"
              rows="4"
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
      </div>
    </div>