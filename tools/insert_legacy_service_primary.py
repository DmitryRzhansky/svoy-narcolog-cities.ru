from __future__ import annotations

import re
from pathlib import Path


ROOT = Path(__file__).resolve().parents[1]
PAGE_DIR = ROOT / "app" / "templates" / "pages"
EXTRAS_MARKER = "legacy-service-extras.php"
PRIMARY_MARKER = "legacy-service-primary.php"
PRIMARY_INCLUDE = "<?php require __DIR__ . '/../components/legacy-service-primary.php'; ?>"
DISPATCH_INCLUDE = "<?php require __DIR__ . '/../components/legacy-service-dispatch.php'; ?>"
PRICE_SECTION = re.compile(r'<section\s+class="prices\b[\s\S]*?</section>', re.IGNORECASE)


def main() -> None:
    targets = [path for path in PAGE_DIR.glob("uslugi__*.php") if EXTRAS_MARKER in path.read_text(encoding="utf-8-sig")]
    updated = 0
    stages = 0

    for path in targets:
        raw = path.read_bytes()
        has_bom = raw.startswith(b"\xef\xbb\xbf")
        text = raw.decode("utf-8-sig")
        newline = "\r\n" if "\r\n" in text else "\n"

        if PRIMARY_MARKER not in text:
            match = PRICE_SECTION.search(text)
            if match is None:
                raise RuntimeError(f"Не найдена секция цены: {path}")
            insert_at = match.end()
            text = text[:insert_at] + newline + PRIMARY_INCLUDE + newline + text[insert_at:]
            updated += 1

        if DISPATCH_INCLUDE in text:
            text = text.replace(DISPATCH_INCLUDE, "", 1)
            primary_at = text.find(PRIMARY_INCLUDE)
            if primary_at >= 0:
                text = text[:primary_at] + DISPATCH_INCLUDE + newline + text[primary_at:]
            else:
                match = PRICE_SECTION.search(text)
                if match is None:
                    raise RuntimeError(f"Не найдена секция цены для блока выезда: {path}")
                insert_at = match.end()
                text = text[:insert_at] + newline + DISPATCH_INCLUDE + newline + text[insert_at:]

        if 'class="stages service-page__stages"' not in text:
            changed, count = re.subn(r'<section\s+class="stages"', '<section class="stages service-page__stages"', text, count=1)
            if count:
                text = changed
                stages += 1

        path.write_bytes((b"\xef\xbb\xbf" if has_bom else b"") + text.encode("utf-8"))

    if len(targets) != 28:
        raise RuntimeError(f"Ожидалось 28 старых посадочных, найдено {len(targets)}")
    print(f"Старых страниц: {len(targets)}; блоки цены/контекста вставлены: {updated}; вертикальная timeline включена: {stages}.")


if __name__ == "__main__":
    main()
