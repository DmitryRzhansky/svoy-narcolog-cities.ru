const initReferenceReviewTabs = () => {
  document.querySelectorAll('[data-review-tab]').forEach((firstTab) => {
    const root = firstTab.closest('.reviews');
    if (!root || root.dataset.referenceReviewTabs === 'true') return;

    const tabs = [...root.querySelectorAll('[data-review-tab]')];
    const panels = [...root.querySelectorAll('[data-reviews-panel]')];
    if (!tabs.length || !panels.length) return;
    root.dataset.referenceReviewTabs = 'true';

    const select = (tab, focus = false) => {
      const selectedId = tab.dataset.reviewTab;
      tabs.forEach((item) => {
        const selected = item === tab;
        item.setAttribute('aria-selected', String(selected));
        item.tabIndex = selected ? 0 : -1;
      });
      panels.forEach((panel) => { panel.hidden = panel.dataset.reviewsPanel !== selectedId; });
      if (focus) tab.focus();
    };

    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => select(tab));
      tab.addEventListener('keydown', (event) => {
        let next = null;
        if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
        if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
        if (event.key === 'Home') next = 0;
        if (event.key === 'End') next = tabs.length - 1;
        if (next !== null) { event.preventDefault(); select(tabs[next], true); }
      });
    });

    select(tabs.find((tab) => tab.getAttribute('aria-selected') === 'true') || tabs[0]);

    // The shared site slider already wires the first reviews panel; add controls for the remaining tabs.
    panels.slice(1).forEach((panel) => {
      const track = panel.querySelector('[data-reviews-track]');
      if (!track) return;
      const move = (direction) => {
        const card = track.firstElementChild;
        const styles = getComputedStyle(track);
        const gap = Number.parseFloat(styles.columnGap || styles.gap) || 16;
        const step = card ? card.getBoundingClientRect().width + gap : track.clientWidth * 0.8;
        track.scrollBy({ left: direction * step, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
      };
      panel.querySelectorAll('[data-reviews-prev]').forEach((button) => button.addEventListener('click', () => move(-1)));
      panel.querySelectorAll('[data-reviews-next]').forEach((button) => button.addEventListener('click', () => move(1)));
    });
  });
};

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initReferenceReviewTabs, { once: true });
else initReferenceReviewTabs();
