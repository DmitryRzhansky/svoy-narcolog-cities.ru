<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<section class="locations" aria-labelledby="locations-title">
  <div class="locations__intro">
    <h2 class="locations__title" id="locations-title">
      <span class="title-accent">Где</span> мы находимся
    </h2>
    <p class="locations__lead">
      Клиника «Свой нарколог» в Иваново и партнёрская площадка в Ярославле
    </p>
  </div>

  <div class="locations__grid">
    <ul class="locations__cards">
      <li>
        <article class="location-card">
          <span class="location-card__badge">Мы здесь</span>
          <span class="location-card__title">ООО «Свой нарколог»</span>
          <p class="location-card__address">
            <span class="icon icon--pin" aria-hidden="true"></span>
            <span>Иваново, ул. Жиделёва, 21, лит.&nbsp;А</span>
          </p>
        </article>
      </li>
      <li>
        <article class="location-card">
          <span class="location-card__badge location-card__badge--partner">Партнёр</span>
          <span class="location-card__title">ООО «Доверие+»</span>
          <p class="location-card__address">
            <span class="icon icon--pin" aria-hidden="true"></span>
            <span>Ярославль, ул. Свердлова, 25г</span>
          </p>
        </article>
      </li>
    </ul>

    <div class="locations__map">
      <iframe
        class="locations__frame"
        title="Клиника Свой нарколог на карте — Иваново, ул. Жиделёва, 21"
        src="https://yandex.ru/map-widget/v1/?ll=40.9682%2C57.0102&amp;z=16&amp;l=map&amp;pt=40.9682%2C57.0102%2Cpm2rdm"
        width="560"
        height="400"
        allowfullscreen
        loading="lazy"
      ></iframe>
    </div>
  </div>
</section>
