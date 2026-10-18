# -*- coding: utf-8 -*-
"""Check configured redirects on production."""
from __future__ import annotations

import ssl
import urllib.error
import urllib.request

BASE = "https://svoy-narcolog.ru"

CASES = [
    # www -> non-www
    ("https://www.svoy-narcolog.ru/", f"{BASE}/"),
    ("https://www.svoy-narcolog.ru/uslugi/", f"{BASE}/uslugi/"),
    # legacy Laravel
    (f"{BASE}/vyvod-iz-zapoya", f"{BASE}/uslugi/vyvod-iz-zapoya/"),
    (f"{BASE}/vyvod-iz-zapoya/", f"{BASE}/uslugi/vyvod-iz-zapoya/"),
    (f"{BASE}/narkolog-na-dom", f"{BASE}/uslugi/vyzov-narkologa/"),
    (f"{BASE}/narkolog-na-dom/", f"{BASE}/uslugi/vyzov-narkologa/"),
    (f"{BASE}/kapelnica-ot-zapoya-i-pohmelya", f"{BASE}/uslugi/kapelnitsa-ot-zapoya/"),
    (f"{BASE}/kapelnica-ot-zapoya-i-pohmelya/", f"{BASE}/uslugi/kapelnitsa-ot-zapoya/"),
    (f"{BASE}/kapelnica-na-domu", f"{BASE}/uslugi/kapelnitsa-ot-zapoya/"),
    (f"{BASE}/kapelnica-na-domu/", f"{BASE}/uslugi/kapelnitsa-ot-zapoya/"),
    (f"{BASE}/kodirovanie-ot-alkogolizma", f"{BASE}/uslugi/kodirovanie-ot-alkogolya/"),
    (f"{BASE}/kodirovanie-ot-alkogolizma/", f"{BASE}/uslugi/kodirovanie-ot-alkogolya/"),
    (f"{BASE}/privacy-policy", f"{BASE}/politika-konfidencialnosti/"),
    (f"{BASE}/privacy-policy/", f"{BASE}/politika-konfidencialnosti/"),
    (f"{BASE}/successful", f"{BASE}/"),
    (f"{BASE}/successful/", f"{BASE}/"),
    # city -> oblast
    (f"{BASE}/uslugi/vyzov-narkologa/shuya", f"{BASE}/uslugi/vyzov-narkologa/oblast/shuya/"),
    (f"{BASE}/uslugi/vyzov-narkologa/shuya/", f"{BASE}/uslugi/vyzov-narkologa/oblast/shuya/"),
    (f"{BASE}/uslugi/kapelnitsa-ot-zapoya/kineshma/", f"{BASE}/uslugi/kapelnitsa-ot-zapoya/oblast/kineshma/"),
    (f"{BASE}/uslugi/vyvod-iz-zapoya/kokhma/", f"{BASE}/uslugi/vyvod-iz-zapoya/oblast/kokhma/"),
    (f"{BASE}/uslugi/kodirovanie-ot-alkogolya/furmanov/", f"{BASE}/uslugi/kodirovanie-ot-alkogolya/oblast/furmanov/"),
    (f"{BASE}/uslugi/vyzov-narkologa/privolzhsk/", f"{BASE}/uslugi/vyzov-narkologa/oblast/privolzhsk/"),
    # trailing slash for directories
    (f"{BASE}/uslugi", f"{BASE}/uslugi/"),
    (f"{BASE}/vrachi", f"{BASE}/vrachi/"),
    # targets should be 200
    (f"{BASE}/uslugi/vyzov-narkologa/oblast/shuya/", None),
    (f"{BASE}/uslugi/kapelnitsa-ot-zapoya/oblast/kineshma/", None),
    (f"{BASE}/uslugi/vyvod-iz-zapoya/", None),
    (f"{BASE}/uslugi/kodirovanie-ot-alkogolya/oblast/", None),
]


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


ctx = ssl.create_default_context()
opener = urllib.request.build_opener(NoRedirect, urllib.request.HTTPSHandler(context=ctx))


def fetch(url: str):
    req = urllib.request.Request(url, method="GET", headers={"User-Agent": "redirect-check/1.0"})
    try:
        with opener.open(req, timeout=25) as resp:
            return resp.status, resp.geturl(), dict(resp.headers)
    except urllib.error.HTTPError as e:
        loc = e.headers.get("Location")
        return e.code, loc, dict(e.headers)
    except Exception as e:
        return None, str(e), {}


ok = 0
fail = 0
print(f"{'STATUS':<8} {'RESULT':<6} FROM -> TO/NOTE")
print("-" * 100)

for src, expected in CASES:
    code, loc, headers = fetch(src)
    if expected is None:
        # expect 200
        good = code == 200
        note = f"expect 200, got {code}"
        if good:
            ok += 1
            mark = "OK"
        else:
            fail += 1
            mark = "FAIL"
        print(f"{code!s:<8} {mark:<6} {src} | {note}")
        continue

    # redirect chain: first hop Location
    if code in (301, 302, 303, 307, 308) and loc:
        # normalize absolute
        if loc.startswith("/"):
            loc_abs = BASE + loc
        else:
            loc_abs = loc
        # sometimes multiple hops needed (no slash -> slash -> oblast)
        final = loc_abs
        hops = [f"{code}->{loc_abs}"]
        # follow up to 5 hops manually
        cur = loc_abs
        for _ in range(5):
            c2, l2, _ = fetch(cur)
            if c2 == 200:
                hops.append("200")
                final = cur
                break
            if c2 in (301, 302, 303, 307, 308) and l2:
                if l2.startswith("/"):
                    l2 = BASE + l2
                hops.append(f"{c2}->{l2}")
                cur = l2
                final = l2
            else:
                hops.append(f"{c2}")
                break

        good = final.rstrip("/") == expected.rstrip("/") or final == expected
        # also accept if first hop already expected
        if loc_abs.rstrip("/") == expected.rstrip("/") or loc_abs == expected:
            good = True
        if good:
            ok += 1
            mark = "OK"
        else:
            fail += 1
            mark = "FAIL"
        print(f"{code!s:<8} {mark:<6} {src}")
        print(f"         expect: {expected}")
        print(f"         hops:   {' | '.join(hops)}")
    else:
        fail += 1
        print(f"{code!s:<8} FAIL   {src}")
        print(f"         expect redirect to {expected}, got code={code} loc={loc}")

print("-" * 100)
print(f"DONE ok={ok} fail={fail} total={ok+fail}")
