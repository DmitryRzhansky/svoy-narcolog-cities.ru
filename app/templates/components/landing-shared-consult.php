<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<section class="consult-banner" aria-labelledby="consult-banner-title">
        <div class="consult-banner__card">
          <div class="consult-banner__content">
            <p class="consult-banner__badge">
              <span class="icon icon--clock-countdown consult-banner__badge-icon" aria-hidden="true"></span>
              Круглосуточно на связи
            </p>
            <span class="consult-banner__title" id="consult-banner-title">
              <span class="consult-banner__title-line">Оставьте заявку на</span>
              <span class="consult-banner__title-line title-accent">бесплатную консультацию</span>
            </span>
            <button
              class="button button--consult"
              type="button"
              data-modal-open="consult"
            >
              <span>Получить консультацию</span>
              <span class="button__arrow">
                <span class="icon icon--arrow" aria-hidden="true"></span>
              </span>
            </button>
          </div>

          <div class="consult-banner__media">
            <img
              class="consult-banner__photo"
              src="/assets/images/cta/doctor-glasses.webp"
              alt="Парамонов Сергей Владимирович, главный врач клиники"
              width="556"
              height="525"
              loading="lazy"
              decoding="async"
            >
          </div>

          <div class="consult-banner__lines" aria-hidden="true">
            <img
              class="consult-banner__lines-img"
              src="/assets/images/cta/lines.png"
              alt=""
              width="1200"
              height="200"
              loading="lazy"
              decoding="async"
            >
          </div>
        </div>
      </section>
