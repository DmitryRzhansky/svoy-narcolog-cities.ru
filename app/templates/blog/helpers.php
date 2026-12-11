<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }

function blogEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function blogDoctor(array $doctor, bool $linked = true): string
{
    $photo = empty($doctor['photo']) ? '' : '<img src="' . blogEscape($doctor['photo'])
        . '" alt="" width="76" height="76" loading="lazy" decoding="async">';
    $experience = empty($doctor['experience']) ? '' : '<small>' . blogEscape($doctor['experience']) . '</small>';
    $name = '<strong' . ($linked ? ' class="blog-text-link"' : '') . '>' . blogEscape($doctor['name']) . '</strong>';
    $content = $photo . '<span>' . $name . '<small>' . blogEscape($doctor['role']) . '</small>' . $experience . '</span>';
    return $linked
        ? '<a class="blog-person" href="' . blogEscape($doctor['url']) . '">' . $content . '</a>'
        : '<div class="blog-person">' . $content . '</div>';
}

function blogQuote(array $doctor, string $excerpt): string
{
    return '<aside class="article-quote" aria-label="Комментарий врача" data-no-gallery>'
        . '<blockquote>' . $excerpt . '</blockquote>' . blogDoctor($doctor, false) . '</aside>';
}

function blogRenderQuotes(string $html, array $article): string
{
    $result = preg_replace_callback(
        '~<!--\s*quote:(author|reviewer)\s*-->(.*?)<!--\s*/quote\s*-->~s',
        static function (array $match) use ($article): string {
            $doctor = $article[$match[1]] ?? null;
            if (!$doctor || trim($match[2]) === '') {
                throw new InvalidArgumentException('Missing doctor or text for quote:' . $match[1]);
            }
            return blogQuote($doctor, $match[2]);
        },
        $html
    );
    if ($result === null || preg_match('~<!--\s*(?:quote:|/quote\b)~', $result)) {
        throw new InvalidArgumentException('Invalid blog quote markers');
    }
    if (str_contains($result, '<!--article-author-->') && !empty($article['author'])) {
        $result = str_replace('<!--article-author-->', '<footer><small>Автор статьи</small>' . blogDoctor($article['author'], false) . '</footer>', $result);
    }
    return $result;
}

function blogDate(string $value): string
{
    return (new DateTimeImmutable($value))->format('d.m.Y');
}

function blogIcon(string $icon): string
{
    $name = preg_match('/^[a-z0-9-]+$/D', $icon) ? $icon : 'check-circle';
    return '<span class="blog-icon ph ph-' . $name . '" aria-hidden="true"></span>';
}

function blogServiceLandingHeading(string $title): string
{
    if (preg_match('/^(.*\s)(запоя)(\s*)$/iu', $title, $match) === 1) {
        return blogEscape($match[1])
            . '<span class="title-accent">' . blogEscape($match[2]) . '</span>'
            . blogEscape($match[3]);
    }

    return blogEscape($title);
}
