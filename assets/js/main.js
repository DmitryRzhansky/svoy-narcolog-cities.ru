import { initDropdowns } from "./modules/dropdown.js";
import { initFaq } from "./modules/faq.js";
import { initFloatBar } from "./modules/float-bar.js";
import { initHeaderScroll } from "./modules/header-scroll.js";
import { initLightbox } from "./modules/lightbox.js";
import { initMenu } from "./modules/menu.js";
import { initPricesTabs } from "./modules/prices-tabs.js?v=outreach-pricing-20261102-1";
import { initCasesSlider } from "./modules/cases-slider.js";
import { initReviewsSlider } from "./modules/reviews-slider.js";
import { initSlider } from "./modules/slider.js";
import { initServicesMegaMenu } from "./modules/services-mega-menu.js";

function initApp() {
  initMenu();
  initHeaderScroll();
  initDropdowns();
  initServicesMegaMenu();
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
