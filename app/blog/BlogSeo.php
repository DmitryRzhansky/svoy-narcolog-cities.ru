<?php
declare(strict_types=1);

final class BlogSeo
{
    public static function page(array $basePage, array $blog, string $path): array
    {
        $a = $blog['article'];
        $url = BlogCatalog::BASE . $path;
        $suffix = $blog['page'] > 1 ? ' — страница ' . $blog['page'] : '';
        $title = ($a ? ($a['meta_title'] ?? $a['title']) : 'Блог клиники' . $suffix) . ' | Свой нарколог';
        $description = $a['description'] ?? ($blog['intro'] . ($suffix ? ' Страница ' . $blog['page'] . '.' : ''));
        $published = $a ? $a['status'] === 'published' : (bool) array_filter(
            $blog['articles'], static fn($item) => $item['status'] === 'published'
        );
        if (!empty($blog['planner'])) {
            $title = $blog['heading'] . ' | Свой нарколог';
            $description = 'Подготовьте вопросы к консультации и сохраните памятку для себя.';
            $published = false;
        }
        return array_replace($basePage, [
            'title' => $title, 'og_title' => $title, 'twitter_title' => $title,
            'description' => $description, 'og_description' => $description, 'twitter_description' => $description,
            'canonical' => $url, 'og_url' => $url, 'og_type' => $a ? 'article' : 'website',
            'image' => BlogCatalog::BASE . ($a['cover'] ?? BlogCatalog::BANNER),
            'image_alt' => $a['cover_alt'] ?? BlogCatalog::TITLE,
            'image_width' => $a['cover_width'] ?? 1600, 'image_height' => $a['cover_height'] ?? 900,
            'image_type' => 'image/webp', 'noindex' => !$published && ($a || $blog['page'] > 1), 'stylesheet_href' => '/assets/css/main.css',
            'icon_href' => '/assets/images/logo-mark.png',
            'body_attributes' => ' class="page-plain page-blog"',
        ]);
    }

    private static function doctor(array $doctor): array
    {
        return ['@type' => 'Person', '@id' => BlogCatalog::BASE . $doctor['url'] . '#person', 'name' => $doctor['name'], 'jobTitle' => $doctor['role'],
            'url' => BlogCatalog::BASE . $doctor['url'], 'image' => BlogCatalog::BASE . $doctor['photo']];
    }

    public static function schema(array $page, array $blog): string
    {
        $base = BlogCatalog::BASE;
        $a = $blog['article'];
        $crumbs = [['Главная', '/'], ['Блог', '/blog/']];
        if ($a || $blog['page'] > 1) {
            $crumbs[] = [$a['title'] ?? $blog['heading'], $a['url'] ?? substr($page['canonical'], strlen($base))];
            if (!empty($blog['planner'])) {
                $crumbs[] = [$blog['heading'], $a['url'] . 'pamyatka/'];
            }
        }
        $trail = [];
        foreach ($crumbs as [$name, $path]) {
            $trail[] = ['@type' => 'ListItem', 'position' => count($trail) + 1, 'name' => $name, 'item' => $base . $path];
        }
        $url = $page['canonical'];
        $node = ['@type' => $a ? 'MedicalWebPage' : 'CollectionPage', '@id' => $url, 'url' => $url,
            'name' => $blog['heading'] ?? $a['title'], 'description' => $page['description'],
            'inLanguage' => 'ru-RU', 'breadcrumb' => ['@id' => $url . '#breadcrumbs']];
        $publisher = ['@type' => 'Organization', '@id' => $base . '/#organization',
            'name' => 'Свой нарколог', 'url' => $base . '/', 'logo' => $base . '/assets/images/logo-mark.png'];
        $series = ['@type' => 'Blog', '@id' => $base . '/blog/#blog', 'url' => $base . '/blog/',
            'name' => BlogCatalog::TITLE, 'inLanguage' => 'ru-RU', 'publisher' => ['@id' => $publisher['@id']]];
        $node['isPartOf'] = ['@id' => $series['@id']];
        $graph = [$publisher, ['@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumbs', 'itemListElement' => $trail]];
        $people = [];
        $items = [];
        foreach ($a ? [$a] : $blog['articles'] as $entry) {
            if ($entry['status'] !== 'published' || $page['noindex']) {
                continue;
            }
            $link = $base . $entry['url'];
            $ref = ['@id' => $link . '#article'];
            $post = $ref + [
                '@type' => 'BlogPosting', 'url' => $link, 'headline' => $entry['title'],
                'description' => $entry['description'], 'inLanguage' => 'ru-RU',
                'mainEntityOfPage' => ['@id' => $link], 'isPartOf' => ['@id' => $series['@id']],
                'publisher' => ['@id' => $publisher['@id']],
                'image' => ['@type' => 'ImageObject', '@id' => $link . '#cover',
                    'url' => $base . $entry['cover'], 'caption' => $entry['cover_alt'] ?? ''],
                'datePublished' => $entry['published_at'],
                'dateModified' => $entry['updated_at'] ?: $entry['published_at'],
            ];
            if ($entry['author']) {
                $person = self::doctor($entry['author']);
                $people[$person['@id']] = $person;
                $post['author'] = ['@id' => $person['@id']];
            }
            if ($a) {
                $node['mainEntity'] = $ref;
                $node['primaryImageOfPage'] = ['@id' => $link . '#cover'];
                $post['timeRequired'] = 'PT' . $blog['minutes'] . 'M';
                $post['citation'] = array_column($entry['sources'], 'url');
                if ($entry['reviewer']) {
                    $person = self::doctor($entry['reviewer']);
                    $people[$person['@id']] = $person;
                    $node['reviewedBy'] = ['@id' => $person['@id']];
                }
                if ($entry['faq']) {
                    $faq = ['@type' => 'FAQPage', '@id' => $link . '#blog-faq',
                        'url' => $link . '#blog-faq', 'name' => $entry['faq_title'],
                        'inLanguage' => 'ru-RU', 'isPartOf' => $ref];
                    foreach ($entry['faq'] as $i => $item) {
                        $html = preg_replace('~<sup\b[^>]*>.*?</sup>|<[^>]+>~isu', ' ', $item['answer']);
                        $text = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $answer = ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/u', ' ', $text))];
                        if (isset($post['author'])) {
                            $answer['author'] = $post['author'];
                        }
                        $faq['mainEntity'][] = ['@type' => 'Question', '@id' => $link . '#faq-' . ($i + 1),
                            'name' => $item['question'], 'acceptedAnswer' => $answer];
                    }
                    $post['hasPart'] = ['@id' => $faq['@id']];
                    $graph[] = $faq;
                }
            } else {
                $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1,
                    'name' => $entry['title'], 'url' => $link, 'item' => $ref];
            }
            $graph[] = $post;
        }
        if ($items) {
            $node['mainEntity'] = ['@type' => 'ItemList', '@id' => $url . '#articles',
                'name' => $blog['heading'], 'numberOfItems' => count($items), 'itemListElement' => $items];
        }
        $graph = array_merge([$node, $series], $graph, array_values($people));
        return json_encode(['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
    }
}
