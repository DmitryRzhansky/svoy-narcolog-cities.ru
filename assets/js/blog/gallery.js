async function clipboardPng(image) {
  await image.decode();
  const canvas = document.createElement("canvas");
  canvas.width = image.naturalWidth;
  canvas.height = image.naturalHeight;
  canvas.getContext("2d").drawImage(image, 0, 0);
  return new Promise((resolve, reject) => {
    canvas.toBlob(blob => blob ? resolve(blob) : reject(new Error("PNG export failed")), "image/png");
  });
}

function attachPreview(image, open) {
  const target = image.closest("picture") || image;
  let figure = target.closest("figure");
  if (!figure) {
    figure = document.createElement("figure");
    const paragraph = target.parentElement;
    if (paragraph.matches("p") && paragraph.children.length === 1 && !paragraph.textContent.trim()) {
      paragraph.replaceWith(figure);
    } else {
      target.before(figure);
    }
    figure.append(target);
  }

  figure.classList.add("blog-illustration");
  const trigger = document.createElement("button");
  trigger.type = "button";
  trigger.className = "blog-illustration__open";
  trigger.setAttribute("aria-label", `Увеличить. ${image.alt}`);
  trigger.setAttribute("aria-haspopup", "dialog");
  target.before(trigger);
  trigger.append(target);
  trigger.addEventListener("click", open);

  if (!figure.querySelector("figcaption")) {
    const caption = document.createElement("figcaption");
    caption.textContent = image.alt;
    figure.append(caption);
  }
}

function initGallery(dialog, images) {
  const full = dialog.querySelector("[data-full]");
  const status = dialog.querySelector('[role="status"]');
  const prev = dialog.querySelector("[data-prev]");
  const next = dialog.querySelector("[data-next]");
  const scale = dialog.querySelector(".blog-gallery__scale");
  const viewport = dialog.querySelector(".blog-gallery__viewport");
  let index = 0;
  let zoomed = false;

  function setZoom(value) {
    zoomed = value;
    scale.setAttribute("aria-pressed", String(value));
    viewport.tabIndex = value ? 0 : -1;
    viewport.scrollTo(0, 0);
  }

  function show(position) {
    setZoom(false);
    index = (position + images.length) % images.length;
    const image = images[index];
    full.alt = image.alt;
    full.src = image.currentSrc || image.src;
    dialog.querySelector("[data-caption]").textContent = image.alt;
    dialog.querySelector("[data-counter]").textContent = `${index + 1} из ${images.length}`;
    status.textContent = "";
    dialog.scrollTop = 0;
  }

  images.forEach((image, position) => attachPreview(image, () => {
    show(position);
    dialog.showModal();
  }));

  scale.addEventListener("click", () => setZoom(!zoomed));
  prev.hidden = next.hidden = images.length < 2;
  prev.addEventListener("click", () => show(index - 1));
  next.addEventListener("click", () => show(index + 1));
  dialog.querySelector("[data-close]").addEventListener("click", () => dialog.close());
  dialog.addEventListener("keydown", event => {
    if (zoomed && viewport.contains(event.target)) return;
    if (event.key === "ArrowLeft") show(index - 1);
    if (event.key === "ArrowRight") show(index + 1);
  });
  dialog.addEventListener("click", event => {
    if (event.target !== dialog) return;
    const rect = dialog.getBoundingClientRect();
    if (event.clientX < rect.left || event.clientX > rect.right ||
        event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
  });

  let start;
  viewport.addEventListener("touchstart", event => {
    start = !zoomed && event.touches.length === 1 ? event.touches[0] : null;
  }, { passive: true });
  viewport.addEventListener("touchend", event => {
    if (!start) return;
    const dx = event.changedTouches[0].clientX - start.clientX;
    const dy = event.changedTouches[0].clientY - start.clientY;
    if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.5) {
      show(index + (dx < 0 ? 1 : -1));
    }
    start = null;
  });

  full.addEventListener("error", () => {
    status.textContent = "Не удалось загрузить изображение.";
  });
  dialog.querySelector("[data-copy]").addEventListener("click", async () => {
    try {
      // Start the clipboard write during the user gesture, even while PNG encoding runs.
      await navigator.clipboard.write([new ClipboardItem({ "image/png": clipboardPng(full) })]);
      status.textContent = "Изображение скопировано.";
    } catch {
      status.textContent = "Не удалось скопировать. Скачайте изображение на устройство.";
    }
  });
  dialog.querySelector("[data-download]").addEventListener("click", () => {
    if (!full.naturalWidth) {
      status.textContent = "Дождитесь загрузки изображения.";
      return;
    }
    const link = document.createElement("a");
    link.href = full.src;
    link.download = `svoy-narcolog-${index + 1}.webp`;
    link.click();
  });
}

const gallery = document.querySelector("[data-blog-gallery]");
const pictures = [...document.querySelectorAll(".article-prose img[alt]")].filter(image =>
  image.alt.trim() && !image.closest("a, button, [data-no-gallery], .blog-cover") &&
  !/\/(?:icons|doctors|portraits)\/|\/doctor-[^/]+$/i.test(image.src)
);
if (gallery?.showModal && pictures.length) initGallery(gallery, pictures);
