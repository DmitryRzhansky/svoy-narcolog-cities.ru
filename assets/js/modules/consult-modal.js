import { bindConsultForm, setStatus } from "./consult-form.js";

export function initConsultModal() {
  const modal = document.querySelector('[data-modal="consult"]');

  if (!modal) {
    return;
  }

  const dialog = modal.querySelector("[data-modal-dialog]");
  const openButtons = Array.from(
    document.querySelectorAll(
      '[data-modal-open="consult"], a.button--consult, a.header__cta'
    )
  );
  const closeButtons = Array.from(modal.querySelectorAll("[data-modal-close]"));
  const form = modal.querySelector("[data-consult-form]");
  const firstField = modal.querySelector("#consult-name");
  if (!dialog || !openButtons.length) {
    return;
  }

  const statusNode = bindConsultForm(form);
  let lastTrigger = null;

  function openModal(trigger) {
    lastTrigger = trigger || null;
    modal.hidden = false;
    document.body.classList.add("modal-open");
    setStatus(statusNode, null, "");

    if (firstField) {
      firstField.focus();
    } else {
      const closeButton = modal.querySelector("[data-modal-close]");

      if (closeButton) {
        closeButton.focus();
      }
    }
  }

  function closeModal() {
    modal.hidden = true;
    document.body.classList.remove("modal-open");

    if (lastTrigger) {
      lastTrigger.focus();
      lastTrigger = null;
    }
  }

  openButtons.forEach((button) => {
    button.addEventListener("click", (event) => {
      // Keep the tel: href as a no-JavaScript fallback; with JS, open the form.
      event.preventDefault();
      openModal(button);
    });
  });

  closeButtons.forEach((button) => {
    button.addEventListener("click", closeModal);
  });

  modal.addEventListener("click", (event) => {
    if (event.target === modal) {
      closeModal();
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !modal.hidden) {
      closeModal();
    }
  });
}
