import { initConsultModal } from "./modules/consult-modal.js?v=consult-form-20261127-1";
import { initDropdowns } from "./modules/dropdown.js?v=consult-form-20261127-1";
import { initFaq } from "./modules/faq.js?v=consult-form-20261127-1";
import { initFloatBar } from "./modules/float-bar.js?v=consult-form-20261127-1";
import { initHeaderScroll } from "./modules/header-scroll.js?v=consult-form-20261127-1";
import { initLightbox } from "./modules/lightbox.js?v=consult-form-20261127-1";
import { initMenu } from "./modules/menu.js?v=consult-form-20261127-1";
import { initPricesTabs } from "./modules/prices-tabs.js?v=consult-form-20261127-1";
import { initCasesSlider } from "./modules/cases-slider.js?v=consult-form-20261127-1";
import { initReviewsSlider } from "./modules/reviews-slider.js?v=consult-form-20261127-1";
import { initSlider } from "./modules/slider.js?v=consult-form-20261127-1";
import { initServicesMegaMenu } from "./modules/services-mega-menu.js?v=consult-form-20261127-1";

function initApp() {
  initMenu();
  initHeaderScroll();
  initDropdowns();
  initServicesMegaMenu();
  initConsultModal();
  initSlider();
  initPricesTabs();
  initReviewsSlider();
  initCasesSlider();
  initLightbox();
  initFaq();
  initFloatBar();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initApp);
} else {
  initApp();
}
