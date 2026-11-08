function createPriceElement(tagName, className, text = "") {
  const element = document.createElement(tagName);
  if (className) element.className = className;
  if (text) element.textContent = text;
  return element;
}

function createOutreachPriceCard(row) {
  const name = row.querySelector(".prices-table__name")?.textContent.trim();
  const description = row.querySelector(".prices-table__desc")?.textContent.trim();
  const priceCell = row.querySelector(".prices-table__price");
  if (!name && !priceCell) return null;

  const card = createPriceElement("article", "home-help-card");
  const heading = createPriceElement("div", "home-help-card__heading");
  const priceTitle = createPriceElement("span", "home-help-card__title", name || "Услуга");
  priceTitle.dataset.headingLevel = "3";
  heading.append(priceTitle);

  const price = createPriceElement("p", "home-help-card__price");
  if (priceCell?.innerHTML.trim()) price.innerHTML = priceCell.innerHTML;
  else price.textContent = "Уточнить";
  heading.append(price);
  card.append(heading);

  if (description) {
    const details = createPriceElement("dl", "home-help-card__details home-help-card__details--dynamic");
    const item = createPriceElement("div");
    const label = createPriceElement("dt", "", "Описание");
    const icon = createPriceElement("span", "home-help-card__detail-icon icon icon--info");
    icon.setAttribute("aria-hidden", "true");
    label.prepend(icon);
    item.append(label, createPriceElement("dd", "", description));
    details.append(item);
    card.append(details);
  }

  const sourceLink = row.querySelector(".prices-table__action a");
  const order = createPriceElement("a", "home-help-card__order", sourceLink?.textContent.trim() || "Уточнить по телефону");
  order.href = sourceLink?.getAttribute("href") || "tel:+79936021432";
  const arrow = createPriceElement("span", "icon icon--arrow");
  arrow.setAttribute("aria-hidden", "true");
  order.append(arrow);
  card.append(order);
  return card;
}

function enhanceOutreachPrices(root) {
  if (!root.closest("main#content.service-page--outreach") || root.dataset.outreachEnhanced === "true") return;

  const title = root.querySelector(".prices__title");
  const tabs = root.querySelector(".prices__tabs");
  const panels = Array.from(root.querySelectorAll("[data-prices-panel]"));
  if (!title || !tabs || !panels.length) return;

  const cardsByPanel = panels.map((panel) => {
    const rows = Array.from(panel.querySelectorAll(".prices-table tbody tr"));
    const cards = rows.map(createOutreachPriceCard).filter(Boolean);
    return { panel, cards };
  });
  if (!cardsByPanel.some(({ cards }) => cards.length)) return;

  root.dataset.outreachEnhanced = "true";
  root.classList.add("home-help-pricing", "home-help-pricing--dynamic");
  title.classList.remove("prices__title");
  title.classList.add("home-help-pricing__title");

  const verified = createPriceElement("p", "home-help-pricing__verified");
  const verifiedIcon = createPriceElement("span", "icon icon--check-circle");
  verifiedIcon.setAttribute("aria-hidden", "true");
  verified.append(verifiedIcon, document.createTextNode("Стоимость подтвердит врач до начала помощи."));
  title.after(verified);

  const layout = createPriceElement("div", "home-help-pricing__layout");
  const catalog = createPriceElement("div", "home-help-pricing__catalog");
  catalog.append(tabs);
  panels.forEach((panel, index) => {
    const { cards } = cardsByPanel[index];
    if (!cards.length) return;
    const grid = createPriceElement("div", "home-help-pricing__cards");
    grid.append(...cards);
    const table = panel.querySelector(".prices-table-wrap");
    if (table) table.replaceWith(grid);
    else panel.append(grid);
  });
  panels.forEach((panel) => catalog.append(panel));
  layout.append(catalog);

  const consult = createPriceElement("aside", "home-help-consult");
  const eyebrow = createPriceElement("p", "home-help-consult__eyebrow");
  const eyebrowIcon = createPriceElement("span", "icon icon--stethoscope");
  eyebrowIcon.setAttribute("aria-hidden", "true");
  eyebrow.append(eyebrowIcon, document.createTextNode("Выездная помощь"));
  const consultTitle = createPriceElement("span", "home-help-consult__title", "Уточните стоимость и формат выезда");
  consultTitle.dataset.headingLevel = "3";
  const consultCopy = createPriceElement("div", "home-help-consult__copy");
  consultCopy.append(createPriceElement("p", "", "Диспетчер уточнит адрес и состояние пациента, а врач после осмотра объяснит план помощи."));
  const doctor = createPriceElement("img", "home-help-consult__doctor");
  doctor.src = "/assets/images/home-help-doctor-cutout-v2.png";
  doctor.alt = "Врач выездной службы";
  doctor.width = 420;
  doctor.height = 560;
  doctor.loading = "lazy";
  doctor.decoding = "async";
  const consultAction = createPriceElement("a", "home-help-consult__action", "Позвонить диспетчеру");
  consultAction.href = "tel:+79936021432";
  const consultArrow = createPriceElement("span", "icon icon--arrow");
  consultArrow.setAttribute("aria-hidden", "true");
  consultAction.append(consultArrow);
  consult.append(eyebrow, consultTitle, consultCopy, doctor, consultAction);
  layout.append(consult);
  root.append(layout);

  const footer = createPriceElement("div", "home-help-pricing__footer home-help-pricing__footer--dynamic");
  const footerBottom = createPriceElement("div", "home-help-pricing__footer-bottom");
  const assurance = createPriceElement("p", "home-help-pricing__assurance");
  const assuranceIcon = createPriceElement("span", "icon icon--shield");
  assuranceIcon.setAttribute("aria-hidden", "true");
  assurance.append(assuranceIcon, document.createTextNode("Объём платной помощи и её стоимость согласуются до начала процедур."));
  const estimate = createPriceElement("a", "home-help-pricing__estimate", "Уточнить стоимость");
  estimate.href = "tel:+79936021432";
  const actionIcon = createPriceElement("span", "home-help-pricing__action-icon");
  const actionArrow = createPriceElement("span", "icon icon--arrow");
  actionArrow.setAttribute("aria-hidden", "true");
  actionIcon.append(actionArrow);
  estimate.append(actionIcon);
  footerBottom.append(assurance, estimate);
  footer.append(footerBottom);
  root.append(footer);
}

export function initPricesTabs() {
  const root = document.querySelector("[data-prices]");

  if (!root) {
    return;
  }

  const tabs = Array.from(root.querySelectorAll("[data-prices-tab]"));
  const panels = Array.from(root.querySelectorAll("[data-prices-panel]"));

  if (!tabs.length || !panels.length) {
    return;
  }

  enhanceOutreachPrices(root);

  function activateTab(nextTab) {
    tabs.forEach((tab) => {
      const isActive = tab === nextTab;
      const panelId = tab.getAttribute("aria-controls");
      const panel = panelId ? root.querySelector(`#${CSS.escape(panelId)}`) : null;

      tab.classList.toggle("prices__tab--active", isActive);
      tab.setAttribute("aria-selected", String(isActive));
      tab.tabIndex = isActive ? 0 : -1;

      if (panel) {
        panel.hidden = !isActive;
      }
    });
  }

  tabs.forEach((tab, index) => {
    tab.addEventListener("click", () => {
      activateTab(tab);
    });

    tab.addEventListener("keydown", (event) => {
      let nextIndex = index;

      if (event.key === "ArrowRight" || event.key === "ArrowDown") {
        nextIndex = (index + 1) % tabs.length;
      } else if (event.key === "ArrowLeft" || event.key === "ArrowUp") {
        nextIndex = (index - 1 + tabs.length) % tabs.length;
      } else if (event.key === "Home") {
        nextIndex = 0;
      } else if (event.key === "End") {
        nextIndex = tabs.length - 1;
      } else {
        return;
      }

      event.preventDefault();
      tabs[nextIndex].focus();
      activateTab(tabs[nextIndex]);
    });
  });
}
