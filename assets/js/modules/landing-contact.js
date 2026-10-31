import { initPhoneMask, isValidPhone } from "./phone-mask.js";

const form = document.querySelector("[data-landing-contact]");

if (form) {
  const status = form.querySelector(".landing-contact__status");
  const button = form.querySelector('[type="submit"]');
  initPhoneMask(form);

  const showStatus = (message) => {
    status.textContent = message;
    status.hidden = !message;
  };

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (!form.reportValidity()) return;
    const data = new FormData(form);
    const name = String(data.get("name") || "").trim();
    const phone = String(data.get("phone") || "").trim();
    if (name.length < 2 || !isValidPhone(phone)) {
      showStatus("Укажите имя и корректный телефон.");
      return;
    }

    data.set("name", name);
    data.set("phone", phone);
    data.set("page", window.location.href);
    button.disabled = true;
    showStatus("");
    try {
      const response = await fetch(form.action, { method: "POST", body: data, headers: { Accept: "application/json" } });
      const result = await response.json();
      if (!response.ok || !result.ok) throw new Error(result.error || "Не удалось отправить заявку.");
      form.reset();
      showStatus("Заявка отправлена. Мы свяжемся с вами в ближайшее время.");
    } catch (error) {
      showStatus("Не удалось отправить заявку. Позвоните нам или напишите в мессенджер.");
    } finally {
      button.disabled = false;
    }
  });
}
