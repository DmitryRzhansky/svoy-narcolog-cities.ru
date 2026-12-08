(() => {
  const toc = document.querySelector(".blog-toc details");
  if (toc) {
    const wide = matchMedia("(min-width: 64.001rem)");
    const list = toc.querySelector("nav");
    const entries = [...list.querySelectorAll("a")].map(link => ({
      link,
      heading: document.getElementById(decodeURIComponent(link.hash.slice(1))),
    })).filter(entry => entry.heading);

    let active;
    let queued = false;
    function reveal() {
      if (!active || !toc.open || !wide.matches) return;
      const item = active.getBoundingClientRect();
      const box = list.getBoundingClientRect();
      if (item.top < box.top || item.bottom > box.bottom) {
        list.scrollTop += item.top - box.top - (box.height - item.height) / 2;
      }
    }
    function update() {
      queued = false;
      const offset = parseFloat(getComputedStyle(toc.parentElement).top) || 110;
      let current = entries[0]?.link;
      for (const { heading, link } of entries) {
        if (heading.getBoundingClientRect().top > offset + 24) break;
        current = link;
      }
      if (current === active) return;
      active?.removeAttribute("aria-current");
      active = current;
      active?.setAttribute("aria-current", "location");
      reveal();
    }
    function schedule() {
      if (queued) return;
      queued = true;
      requestAnimationFrame(update);
    }
    function setLayout() {
      toc.open = wide.matches;
      schedule();
    }
    wide.addEventListener("change", setLayout);
    toc.addEventListener("toggle", reveal);
    window.addEventListener("scroll", schedule, { passive: true });
    window.addEventListener("resize", schedule);
    window.addEventListener("load", schedule);
    setLayout();
  }

  const dictionary = JSON.parse(document.getElementById("blog-glossary")?.textContent || "{}");
  const terms = document.querySelectorAll("[data-blog-term]");
  if (!terms.length) return;

  const tip = document.createElement("div");
  tip.id = "blog-term-definition";
  tip.className = "blog-tooltip";
  tip.setAttribute("role", "tooltip");
  tip.hidden = true;
  document.body.append(tip);
  let trigger;
  let hideTimer;

  function position() {
    if (!trigger) return;
    const rect = trigger.getBoundingClientRect();
    const left = rect.left + (rect.width - tip.offsetWidth) / 2;
    const below = rect.bottom + 8;
    const above = rect.top - tip.offsetHeight - 8;
    const top = below + tip.offsetHeight <= innerHeight - 12 ? below : above;
    tip.style.left = Math.max(12, Math.min(left, innerWidth - tip.offsetWidth - 12)) + "px";
    tip.style.top = Math.max(12, Math.min(top, innerHeight - tip.offsetHeight - 12)) + "px";
  }
  function hide() {
    clearTimeout(hideTimer);
    trigger?.removeAttribute("aria-describedby");
    trigger = null;
    tip.hidden = true;
  }
  function delayHide() {
    hideTimer = setTimeout(hide, 140);
  }
  function show(button, definition) {
    hide();
    trigger = button;
    tip.textContent = definition;
    tip.hidden = false;
    button.setAttribute("aria-describedby", tip.id);
    position();
  }

  for (const term of terms) {
    const definition = dictionary[term.dataset.blogTerm];
    if (typeof definition !== "string") continue;
    const button = document.createElement("button");
    button.type = "button";
    button.className = "blog-term";
    button.dataset.blogTerm = term.dataset.blogTerm;
    button.textContent = term.textContent;
    term.replaceWith(button);
    button.addEventListener("pointerenter", event => {
      if (event.pointerType === "mouse") show(button, definition);
    });
    button.addEventListener("pointerleave", event => {
      if (event.pointerType === "mouse" && document.activeElement !== button) delayHide();
    });
    button.addEventListener("focus", () => show(button, definition));
    button.addEventListener("click", () => show(button, definition));
    button.addEventListener("blur", hide);
  }
  tip.addEventListener("pointerenter", () => clearTimeout(hideTimer));
  tip.addEventListener("pointerleave", delayHide);
  document.addEventListener("pointerdown", event => {
    if (!trigger?.contains(event.target) && !tip.contains(event.target)) hide();
  });
  document.addEventListener("keydown", event => {
    if (event.key === "Escape") hide();
  });
  window.addEventListener("scroll", () => {
    if (!trigger) return;
    const rect = trigger.getBoundingClientRect();
    if (rect.bottom < 0 || rect.top > innerHeight) hide();
    else position();
  }, { passive: true });
  window.addEventListener("resize", position);
})();
