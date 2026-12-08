<?php
declare(strict_types=1);

final class BlogBody
{
    public static function build(string $html, array $article): array
    {
        // Only version-controlled HTML enters this renderer. Never evaluate it as PHP.
        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->loadHTML('<!doctype html><html><head><meta charset="utf-8"></head><body>'
            . $html . '</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($doc);
        $body = $doc->getElementsByTagName('body')->item(0);
        if ($xpath->query('//h1 | //script | //style')->length) {
            throw new InvalidArgumentException('Use H2/H3 and separate article assets');
        }
        $ids = ['blog-faq' => true, 'blog-summary' => true, 'blog-sources' => true];
        foreach ($xpath->query('//*[@id]') as $node) {
            $id = $node->getAttribute('id');
            if ($id === '' || isset($ids[$id]) || preg_match('/\s/', $id)) {
                throw new InvalidArgumentException("Invalid article id: $id");
            }
            $ids[$id] = true;
        }
        $toc = [];
        $section = $sub = 0;
        foreach ($xpath->query('//h2 | //h3') as $heading) {
            $level = $heading->tagName === 'h2' ? 2 : 3;
            $title = trim(preg_replace('/\s+/u', ' ', $heading->textContent));
            if ($title === '' || ($level === 3 && !$section)) {
                throw new InvalidArgumentException('Invalid heading hierarchy');
            }
            if ($level === 2) {
                $section++;
                $sub = 0;
            } else {
                $sub++;
            }
            $number = $level === 2 ? "$section." : "$section.$sub.";
            $id = $heading->getAttribute('id');
            if (!$id) {
                $stem = 'section-' . trim(preg_replace('/[^\pL\pN]+/u', '-', mb_strtolower($title)), '-');
                $id = $stem;
                for ($i = 2; isset($ids[$id]); $i++) {
                    $id = "$stem-$i";
                }
                $ids[$id] = true;
                $heading->setAttribute('id', $id);
            }
            $toc[] = compact('id', 'title', 'level', 'number');
        }
        $text = $body->textContent;
        if ($article['faq']) {
            $toc[] = ['id' => 'blog-faq', 'title' => $article['faq_title'],
                'level' => 2, 'number' => (++$section) . '.'];
            foreach ($article['faq'] as $item) {
                $text .= ' ' . $item['question'] . ' ' . strip_tags($item['answer']);
            }
        }
        foreach ($xpath->query('//img') as $image) {
            foreach (['src', 'data-full-src'] as $attr) {
                if ($image->hasAttribute($attr)) {
                    $image->setAttribute($attr, BlogMedia::url($article['slug'], $image->getAttribute($attr)));
                }
            }
        }
        $markup = '';
        foreach ($body->childNodes as $node) {
            $markup .= $doc->saveHTML($node);
        }
        $words = preg_match_all('/[\pL\pN]+(?:-[\pL\pN]+)*/u', $text);
        return ['body' => $markup, 'toc' => $toc, 'minutes' => max(1, (int) ceil($words / 200))];
    }
}
