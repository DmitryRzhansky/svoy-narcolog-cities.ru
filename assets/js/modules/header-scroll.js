const SCROLL_THRESHOLD = 24;

export function initHeaderScroll() {
  const header = document.querySelector("[data-header]");

  if (!header) {
    return;
  }

  const isServicePage = document.querySelector("main.service-page--adapted, main.service-page--outreach");

  // Service route partials used to pin the header in its scrolled state.
  // Let those pages start at the hero state and follow the same scroll behavior as the reference.
  if (isServicePage) {
    header.removeAttribute("data-header-scrolled");
  } else if (header.hasAttribute("data-header-scrolled")) {
    header.classList.add("header--scrolled");
    return;
  }

  const updateScrolledState = () => {
    const isScrolled = window.scrollY > SCROLL_THRESHOLD;
    header.classList.toggle("header--scrolled", isScrolled);
  };

  updateScrolledState();
  window.addEventListener("scroll", updateScrolledState, { passive: true });
}
