<dialog class="blog-gallery" data-blog-gallery aria-label="Иллюстрации статьи">
  <div class="blog-gallery__toolbar">
    <button type="button" data-prev aria-label="Предыдущее изображение"></button>
    <span data-counter aria-live="polite"></span>
    <button type="button" data-next aria-label="Следующее изображение"></button>
    <button type="button" data-close autofocus aria-label="Закрыть">
      <img src="/assets/icons/x.svg" width="22" height="22" alt="">
    </button>
  </div>
  <figure>
    <div class="blog-gallery__viewport">
      <button class="blog-gallery__scale" type="button" aria-pressed="false" aria-label="Увеличенный масштаб">
        <img data-full alt="" decoding="async">
      </button>
    </div>
    <figcaption data-caption></figcaption>
  </figure>
  <div class="blog-gallery__actions">
    <button type="button" data-copy>Скопировать изображение</button>
    <button type="button" data-download>
      <img src="/assets/icons/download.svg" width="20" height="20" alt="">
      Скачать
    </button>
  </div>
  <p class="blog-gallery__status" role="status"></p>
</dialog>
