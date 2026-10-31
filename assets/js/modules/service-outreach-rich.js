function initDispatchSliders() {
  document.querySelectorAll("[data-dispatch-carousel]").forEach((carousel) => {
    const slides = [...carousel.querySelectorAll("[data-dispatch-slide]")];
    const controls = carousel.querySelector("[data-dispatch-controls]");
    const previous = carousel.querySelector("[data-dispatch-prev]");
    const next = carousel.querySelector("[data-dispatch-next]");
    const status = carousel.querySelector("[data-dispatch-status]");
    if (slides.length < 2 || !controls || !previous || !next) return;

    let current = 0;
    const show = (index) => {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, position) => {
        const active = position === current;
        slide.hidden = !active;
        slide.setAttribute("aria-hidden", String(!active));
      });
      if (status) status.textContent = `${current + 1} / ${slides.length}`;
    };
    previous.addEventListener("click", () => show(current - 1));
    next.addEventListener("click", () => show(current + 1));
    carousel.addEventListener("keydown", (event) => {
      if (event.key === "ArrowLeft") { event.preventDefault(); show(current - 1); }
      if (event.key === "ArrowRight") { event.preventDefault(); show(current + 1); }
    });
    show(0);
    controls.hidden = false;
  });
}

function initOutreachTabs() {
  document.querySelectorAll("[data-outreach-tabs]").forEach((group) => {
    const owned = (selector) => [...group.querySelectorAll(selector)].filter((item) => item.closest("[data-outreach-tabs]") === group);
    const tabs = owned("[data-outreach-tab]");
    const panels = owned("[data-outreach-panel]");
    if (!tabs.length || !panels.length) return;

    const select = (tab, focus = false) => {
      const value = tab.dataset.outreachTab;
      tabs.forEach((item) => {
        const selected = item === tab;
        item.setAttribute("aria-selected", String(selected));
        item.tabIndex = selected ? 0 : -1;
      });
      panels.forEach((panel) => { panel.hidden = panel.dataset.outreachPanel !== value; });
      if (focus) tab.focus();
    };
    tabs.forEach((tab, index) => {
      tab.addEventListener("click", () => select(tab));
      tab.addEventListener("keydown", (event) => {
        let next = null;
        if (event.key === "ArrowRight") next = (index + 1) % tabs.length;
        if (event.key === "ArrowLeft") next = (index - 1 + tabs.length) % tabs.length;
        if (event.key === "Home") next = 0;
        if (event.key === "End") next = tabs.length - 1;
        if (next !== null) { event.preventDefault(); select(tabs[next], true); }
      });
    });
    select(tabs.find((tab) => tab.getAttribute("aria-selected") === "true") || tabs[0]);
  });
}

function initServiceOutreach() {
  initDispatchSliders();
  initOutreachTabs();
}

if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", initServiceOutreach);
else initServiceOutreach();
