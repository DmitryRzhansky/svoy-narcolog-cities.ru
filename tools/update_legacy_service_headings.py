#!/usr/bin/env python3
"""Give existing service pages headings that match their service and locality."""

from __future__ import annotations

import json
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
SERVICES = {
    "vyzov-narkologa": (
        "Как вызвать врача-нарколога",
        "Стоимость вызова нарколога",
        "Частые вопросы о вызове нарколога",
    ),
    "kapelnitsa-ot-zapoya": (
        "Как вызвать врача для постановки капельницы",
        "Стоимость капельницы от запоя",
        "Частые вопросы о капельнице от запоя",
    ),
    "vyvod-iz-zapoya": (
        "Как вызвать врача для вывода из запоя",
        "Стоимость вывода из запоя",
        "Частые вопросы о выводе из запоя",
    ),
    "kodirovanie-ot-alkogolya": (
        "Этапы кодирования от алкоголя",
        "Стоимость кодирования от алкоголя",
        "Частые вопросы о кодировании от алкоголя",
    ),
}
LOCALITIES = {
    "": "Иванове",
    "oblast/": "Ивановской области",
    "oblast/shuya/": "Шуе",
    "oblast/kineshma/": "Кинешме",
    "oblast/kokhma/": "Кохме",
    "oblast/furmanov/": "Фурманове",
    "oblast/privolzhsk/": "Приволжске",
}


def main() -> None:
    pages = json.loads((ROOT / "app/data/pages.json").read_text(encoding="utf-8-sig"))
    changed = []
    for url, page in pages.items():
        parts = url.strip("/").split("/")
        if len(parts) < 2 or parts[0] != "uslugi" or parts[1] not in SERVICES or "template_key" in page:
            continue
        base = f"/uslugi/{parts[1]}/"
        locality = LOCALITIES.get(url[len(base):])
        if locality is None:
            raise RuntimeError(f"Unexpected locality: {url}")
        path = ROOT / "app/templates/pages" / (page["id"] + ".php")
        text = path.read_bytes().decode("utf-8")
        for kind, heading in zip(("stages", "prices", "faq"), SERVICES[parts[1]]):
            # Outreach pages use the shared dispatch component, whose heading
            # is assembled from its service and location in the PHP adapter.
            if kind == "stages" and parts[1] != "kodirovanie-ot-alkogolya" and "legacy-service-dispatch.php" in text:
                continue
            pattern = re.compile(r'(<h2\b[^>]*class="' + kind + r'__title"[^>]*>).*?(</h2>)', re.S)
            replacement = f'{heading} в <span class="title-accent">{locality}</span>'
            text, count = pattern.subn(lambda match: match.group(1) + replacement + match.group(2), text)
            if count != 1:
                raise RuntimeError(f"Expected one {kind} heading: {url}")
        changed.append((path, text))
    if len(changed) != 28:
        raise RuntimeError(f"Expected 28 existing service pages, found {len(changed)}")
    for path, text in changed:
        path.write_bytes(text.encode("utf-8"))
    print(f"Updated headings on {len(changed)} existing service pages.")


if __name__ == "__main__":
    main()
