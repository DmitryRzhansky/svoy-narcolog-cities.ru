<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<section class="gallery" aria-labelledby="clinic-photos-title">
        <h2 class="gallery__title" id="clinic-photos-title">
          Фотографии <span class="title-accent">нашей клиники</span>
        </h2>
        <ul class="gallery__grid">
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="/assets/images/clinic/dver-s-vyveskoy-svoy-narkolog.webp"
              data-lightbox-alt="Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
              data-lightbox-caption="Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
              aria-label="Открыть фото: Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
            >
              <img
                class="gallery__image"
                src="/assets/images/clinic/dver-s-vyveskoy-svoy-narkolog.webp"
                alt="Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
                width="720"
                height="1280"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="/assets/images/clinic/koridor-kliniki-golubye-steny.webp"
              data-lightbox-alt="Светлый коридор клиники с голубыми стенами и указателем на полу"
              data-lightbox-caption="Светлый коридор клиники с голубыми стенами и указателем на полу"
              aria-label="Открыть фото: Светлый коридор клиники с голубыми стенами и указателем на полу"
            >
              <img
                class="gallery__image"
                src="/assets/images/clinic/koridor-kliniki-golubye-steny.webp"
                alt="Светлый коридор клиники с голубыми стенами и указателем на полу"
                width="720"
                height="1280"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="/assets/images/clinic/palata-statsionara-obshchiy-vid.webp"
              data-lightbox-alt="Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
              data-lightbox-caption="Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
              aria-label="Открыть фото: Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
            >
              <img
                class="gallery__image"
                src="/assets/images/clinic/palata-statsionara-obshchiy-vid.webp"
                alt="Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
                width="1280"
                height="960"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="/assets/images/clinic/palata-krovat-shtativ-shkafy.webp"
              data-lightbox-alt="Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
              data-lightbox-caption="Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
              aria-label="Открыть фото: Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
            >
              <img
                class="gallery__image"
                src="/assets/images/clinic/palata-krovat-shtativ-shkafy.webp"
                alt="Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
                width="1280"
                height="960"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="/assets/images/clinic/priem-pacienta-u-vracha.webp"
              data-lightbox-alt="Приём пациента: врач и пациент сидят за столом во время консультации"
              data-lightbox-caption="Приём пациента: врач и пациент сидят за столом во время консультации"
              aria-label="Открыть фото: Приём пациента: врач и пациент сидят за столом во время консультации"
            >
              <img
                class="gallery__image"
                src="/assets/images/clinic/priem-pacienta-u-vracha.webp"
                alt="Приём пациента: врач и пациент сидят за столом во время консультации"
                width="1280"
                height="960"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="/assets/images/clinic/procedurnaya-s-medikamentami.webp"
              data-lightbox-alt="Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
              data-lightbox-caption="Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
              aria-label="Открыть фото: Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
            >
              <img
                class="gallery__image"
                src="/assets/images/clinic/procedurnaya-s-medikamentami.webp"
                alt="Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
                width="1280"
                height="960"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
        </ul>
      </section>
<div class="lightbox" data-lightbox hidden>
  <div class="lightbox__dialog" role="dialog" aria-modal="true" aria-label="Просмотр фотографии или документа" data-lightbox-dialog>
    <button class="lightbox__close" type="button" aria-label="Закрыть" data-lightbox-close>
      <img class="lightbox__close-icon" src="/assets/icons/x.svg" alt="" width="18" height="18">
    </button>
    <img class="lightbox__image" alt="" width="1200" height="1600" data-lightbox-image>
    <p class="lightbox__caption" data-lightbox-caption hidden></p>
  </div>
</div>
