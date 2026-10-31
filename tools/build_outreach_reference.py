#!/usr/bin/env python3
"""Extract existing city-specific service coverage and draft statistics."""

import json
from pathlib import Path

from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parents[1]
SOURCE = ROOT / "uslugi" / "kapelnitsa-ot-zapoya"
LOCATIONS = {
    "ivanovo": "",
    "oblast": "oblast",
    "shuya": "oblast/shuya",
    "kineshma": "oblast/kineshma",
    "kokhma": "oblast/kokhma",
    "furmanov": "oblast/furmanov",
    "privolzhsk": "oblast/privolzhsk",
}


def text_of(node, selector):
    item = node.select_one(selector)
    return item.get_text(" ", strip=True) if item else ""


data = {}
for location, relative in LOCATIONS.items():
    source = SOURCE / relative / "index.html"
    soup = BeautifulSoup(source.read_text(encoding="utf-8-sig"), "html.parser")
    stats = []
    for item in soup.select(".stats__panel .stats__item"):
        stats.append({
            "value": text_of(item, ".stats__value"),
            "label": text_of(item, ".stats__label"),
            "note": text_of(item, ".stats__note"),
        })
    districts = [node.get_text(" ", strip=True) for node in soup.select(
        ".geography--districts .geography__city-name"
    )]
    data[location] = {"districts": list(dict.fromkeys(districts)), "stats": stats,
                      "source": source.relative_to(ROOT).as_posix()}

output = ROOT / "app" / "data" / "outreach_reference.json"
output.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
