<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<div class="modal" data-modal="consult" hidden>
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

    <?php $inlineConsult = false; require __DIR__ . '/consult-fields.php'; ?>
  </div>
</div>
