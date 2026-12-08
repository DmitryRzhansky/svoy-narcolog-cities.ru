(() => {
  const all = (root, selector) => [...root.querySelectorAll(selector)];
  const node = (tag, text = "", className = "") => {
    const item = document.createElement(tag);
    item.className = className;
    item.textContent = text;
    return item;
  };
  const button = (title, handler) => {
    const item = node("button", title);
    item.type = "button";
    item.addEventListener("click", handler);
    return item;
  };

  function printNotes(sections) {
    document.querySelector(".blog-note-print")?.remove();
    const sheet = node("article", "", "blog-note-print ym-hide-content");
    for (const rows of sections) {
      const page = node("section");
      page.append(node("small", "Свой нарколог · Памятка к консультации"));
      for (const { title, value } of rows) {
        if (value === undefined) page.append(node("h2", title));
        else {
          const entry = node("div");
          entry.append(node("strong", title), node("p", value));
          page.append(entry);
        }
      }
      sheet.append(page);
    }
    document.body.append(sheet);
    const cleanup = () => sheet.remove();
    window.addEventListener("afterprint", cleanup, { once: true });
    window.print();
  }

  function setup(roots) {
    const mode = roots[0].dataset.note;
    const pair = mode === "pair";
    if (pair && roots.length !== 2) return;
    let revision = 0;
    const feedback = [];

    function changed() {
      revision++;
      for (const { status, manual } of feedback) {
        status.textContent = "";
        manual.value = "";
        manual.hidden = true;
      }
    }

    function entries(blank = false) {
      return roots.map(root => all(root, "[data-note-title], legend, label").map(item => {
        const field = item.querySelector("textarea, input");
        const title = item.textContent.trim();
        if (!field) return { title };
        if (field.type === "checkbox") return { title: `[${!blank && field.checked ? "x" : " "}] ${title}` };
        return { title, value: blank ? "" : field.value.trim() };
      }));
    }

    function text() {
      let rows = entries().flat();
      if (mode === "card" && rows.some(row => row.value)) rows = rows.filter(row => row.value !== "");
      return rows.map(({ title, value }) => value === undefined ? title : `${title}: ${value || "…"}`).join("\n\n");
    }

    roots.forEach((root, index) => {
      root.addEventListener("input", changed);
      const controls = node("div", "", "blog-note__controls");
      const status = node("p");
      status.setAttribute("role", "status");
      const manual = node("textarea", "", "ym-disable-keys");
      manual.setAttribute("aria-label", "Текст для ручного копирования");
      manual.rows = 8;
      manual.readOnly = true;
      manual.hidden = true;
      manual.autocomplete = "off";
      manual.spellcheck = false;
      feedback.push({ status, manual });
      controls.append(button(pair ? "Скопировать обе части" : "Скопировать", async () => {
        changed();
        const current = revision;
        const content = text();
        try {
          await navigator.clipboard.writeText(content);
          if (revision === current) status.textContent = "Скопировано.";
        } catch {
          if (revision !== current) return;
          status.textContent = "Скопируйте выделенный текст вручную.";
          manual.value = content;
          manual.hidden = false;
          manual.focus();
          manual.select();
        }
      }));
      if (mode !== "card") {
        controls.append(button(pair ? "Распечатать обе части" : "Распечатать", () => printNotes(entries())));
      }
      if (pair) {
        root.tabIndex = -1;
        const jump = node("a", index ? "Вернуться к первой части" : "Перейти ко второй части");
        jump.href = "#" + roots[1 - index].id;
        controls.append(jump);
      }
      if (mode === "planner") {
        const resetCards = medicines(root, changed);
        controls.append(
          button("Печать пустого шаблона", () => printNotes(entries(true))),
          button("Скачать TXT", () => {
            const link = document.createElement("a");
            link.href = URL.createObjectURL(new Blob(["\uFEFF", text()], { type: "text/plain;charset=utf-8" }));
            link.download = "pamyatka.txt";
            link.click();
            setTimeout(() => URL.revokeObjectURL(link.href), 30000);
          }),
          button("Очистить всё", () => {
            if (!window.confirm("Удалить записи и отметки на странице? Восстановить их не получится.")) return;
            resetCards();
            all(root, "textarea").forEach(field => { field.value = ""; });
            all(root, "input[type=checkbox]").forEach(box => { box.checked = false; });
            root.querySelector("[data-checklist]")?.dispatchEvent(new Event("change"));
            changed();
            status.textContent = "Записи очищены. Скачанные файлы и буфер обмена остались у вас.";
          })
        );
      }
      root.append(controls, status, manual);
    });
  }

  function medicines(root, changed) {
    const list = root.querySelector("[data-medicines]");
    if (!list?.firstElementChild) return () => {};
    const template = list.firstElementChild.cloneNode(true);
    function renumber() {
      [...list.children].forEach((card, i) => {
        card.querySelector("legend").textContent = `Препарат ${i + 1}`;
        const remove = card.querySelector("button");
        remove.hidden = list.children.length === 1;
        remove.setAttribute("aria-label", `Удалить карточку препарата ${i + 1}`);
      });
      changed();
    }
    function add() {
      const card = template.cloneNode(true);
      all(card, "textarea").forEach(field => { field.value = ""; });
      card.append(button("Удалить карточку", () => {
        if (all(card, "textarea").some(field => field.value) && !window.confirm("Удалить карточку вместе с записями?")) return;
        const next = card.nextElementSibling || card.previousElementSibling;
        card.remove();
        renumber();
        next.querySelector("textarea").focus();
      }));
      list.append(card);
      renumber();
      return card;
    }
    function reset() {
      list.replaceChildren();
      add();
      add();
    }
    reset();
    list.after(button("Добавить препарат", () => add().querySelector("textarea").focus()));
    return reset;
  }

  const pairs = new Map();
  for (const root of all(document, ".blog-note[data-note]")) {
    if (root.dataset.note !== "pair") setup([root]);
    else {
      const key = root.dataset.group;
      if (!pairs.has(key)) pairs.set(key, []);
      pairs.get(key).push(root);
    }
  }
  pairs.forEach(setup);

  for (const list of all(document, "[data-checklist]")) {
    const boxes = all(list, 'input[type="checkbox"]');
    const output = list.querySelector("output");
    if (!boxes.length || !output) continue;
    const update = () => {
      output.textContent = `Готово ${boxes.filter(box => box.checked).length} из ${boxes.length}`;
    };
    list.addEventListener("change", update);
    window.addEventListener("pageshow", update);
    update();
  }
})();
