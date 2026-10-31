#!/usr/bin/env python3
"""Reuse the clinic's existing doctors, license, photos and consultation markup."""

from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]
SOURCE = ROOT / 'app/templates/pages/uslugi__kapelnitsa-ot-zapoya__oblast__shuya.php'
OUTPUT = ROOT / 'app/templates/components'
original = SOURCE.read_text(encoding='utf-8-sig')
sections = {
    'doctors': 'doctors',
    'licenses': 'licenses',
    'gallery': 'gallery',
    'consult': 'consult-banner',
}

for key, css_class in sections.items():
    match = re.search(r'<section\s+class="' + re.escape(css_class) + r'"[^>]*>.*?</section>', original, re.S)
    if not match:
        raise RuntimeError(f'Original section not found: {css_class}')
    section = re.sub(r'(?:\.\./)+assets/', '/assets/', match.group(0))
    if key == 'doctors':
        section = re.sub(r'<li class="doctor-profile__meta-item">(?:(?!</li>).)*Дата рождения(?:(?!</li>).)*</li>\s*', '', section, flags=re.S)
        section = section.replace('в наркологии и психиатрии', 'в наркологии')
        section = section.replace('оценка физического и психического статуса пациента', 'оценка состояния пациента')
        section = section.replace('купирование металкогольных психозов на догоспитальном этапе, ', '')
    if key == 'licenses':
        section = re.sub(
            r'<div class="licenses__legal-block">.*?</div>',
            '<div class="licenses__legal-block"><span class="licenses__badge">Партнёр</span>'
            '<p class="licenses__legal"><strong>ООО «Доверие+»</strong><br>'
            'Медицинская лицензия № Л041-01132-76/01205418.<br>'
            '<a href="/litsenziya/">Реквизиты и разрешительные документы</a></p></div>',
            section, count=1, flags=re.S,
        )
    guard = "<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>\n"
    (OUTPUT / f'landing-shared-{key}.php').write_text(guard + section + '\n', encoding='utf-8')

print('Extracted', len(sections), 'original shared sections')
