(() => {
  if (!window.Chart) return;
  for (const figure of document.querySelectorAll("[data-blog-chart]")) {
    const details = figure.querySelector("details");
    const plot = figure.querySelector("[data-chart-plot]");
    const canvas = plot?.querySelector("canvas");
    if (!details || !canvas?.getContext("2d")) continue;
    const rows = [...details.querySelectorAll("tbody tr")];
    const labels = rows.map(row => row.cells[0]?.textContent.trim());
    const values = rows.map(row => {
      const value = row.cells[1]?.textContent.trim().replace(/\s|%/g, "").replace(",", ".");
      return value ? Number(value) : NaN;
    });
    if (!values.length || !labels.every(Boolean) || !values.every(Number.isFinite)) continue;

    const style = getComputedStyle(figure);
    const number = new Intl.NumberFormat("ru-RU", { maximumFractionDigits: 3 });
    const format = value => [number.format(value), figure.dataset.unit].filter(Boolean).join(" ");
    plot.hidden = false;
    plot.style.height = Math.max(220, 64 * values.length) + "px";
    new window.Chart(canvas, {
      type: "bar",
      data: {
        labels,
        datasets: [{
          data: values,
          backgroundColor: style.getPropertyValue("--color-hero").trim(),
          borderRadius: 5,
          maxBarThickness: 28,
        }],
      },
      options: {
        indexAxis: "y",
        maintainAspectRatio: false,
        animation: false,
        color: style.color,
        font: { family: style.fontFamily },
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: item => format(item.parsed.x) } },
        },
        scales: {
          x: { beginAtZero: true, ticks: { callback: format } },
          y: {
            grid: { display: false },
            ticks: {
              autoSkip: false,
              callback: i => labels[i].match(/.{1,17}(?:\s+|$)|\S+/g),
            },
          },
        },
      },
    });
    details.open = false;
    let wasOpen = false;
    window.addEventListener("beforeprint", () => {
      wasOpen = details.open;
      details.open = true;
    });
    window.addEventListener("afterprint", () => { details.open = wasOpen; });
  }
})();
