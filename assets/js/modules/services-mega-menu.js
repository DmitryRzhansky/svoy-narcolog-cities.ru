export function initServicesMegaMenu() {
  document.querySelectorAll("[data-services-mega-menu]").forEach((menu) => {
    const cityButtons = [...menu.querySelectorAll("[data-mega-city-toggle]")];
    const cityPanels = new Map(
      [...menu.querySelectorAll("[data-mega-city-panel]")].map((panel) => [panel.id, panel]),
    );
    const hint = menu.querySelector("[data-mega-city-hint]");

    const showCity = (selectedButton) => {
      const selectedIsOpen = selectedButton?.getAttribute("aria-expanded") === "true";
      const activeButton = selectedIsOpen ? null : selectedButton;

      cityButtons.forEach((button) => {
        const isActive = button === activeButton;
        button.setAttribute("aria-expanded", String(isActive));
        button.classList.toggle("is-active", isActive);

        const panel = cityPanels.get(button.getAttribute("aria-controls"));
        if (panel) {
          panel.hidden = !isActive;
        }
      });

      if (hint) {
        hint.hidden = Boolean(activeButton);
      }
    };

    menu.addEventListener("click", (event) => {
      const selectedButton = event.target.closest("[data-mega-city-toggle]");
      if (selectedButton && menu.contains(selectedButton)) {
        showCity(selectedButton);
      }
    });
  });
}
