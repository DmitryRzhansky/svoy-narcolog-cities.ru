<?php

declare(strict_types=1);

/**
 * @return array<int, array{title: string, intro: string, articles: list<array<string, mixed>>}>
 */
function blogBuildServicePickSections(array $serviceContent, BlogCatalog $catalog): array
{
    $rawSections = $serviceContent['blog_pick_sections'] ?? null;
    if (!is_array($rawSections) || $rawSections === []) {
        return [];
    }

    $built = [];
    foreach ($rawSections as $rawSection) {
        if (!is_array($rawSection)) {
            continue;
        }
        $title = is_scalar($rawSection['title'] ?? null) ? trim((string) $rawSection['title']) : '';
        if ($title === '') {
            continue;
        }
        $intro = is_scalar($rawSection['intro'] ?? null) ? trim((string) $rawSection['intro']) : '';
        $items = is_array($rawSection['items'] ?? null) ? $rawSection['items'] : [];
        $articles = [];

        foreach ($items as $item) {
            if (is_string($item) && $item !== '') {
                $slug = $item;
                $overrideTitle = '';
                $overrideDescription = '';
            } elseif (is_array($item) && is_string($item['slug'] ?? null) && $item['slug'] !== '') {
                $slug = $item['slug'];
                $overrideTitle = is_scalar($item['title'] ?? null) ? trim((string) $item['title']) : '';
                $overrideDescription = is_scalar($item['description'] ?? null) ? trim((string) $item['description']) : '';
            } else {
                continue;
            }

            $article = $catalog->find($slug);
            if (!is_array($article)) {
                continue;
            }
            if ($overrideTitle !== '') {
                $article['title'] = $overrideTitle;
            }
            if ($overrideDescription !== '') {
                $article['description'] = $overrideDescription;
            }
            $articles[] = $article;
        }

        if ($articles === []) {
            continue;
        }

        $built[] = [
            'title' => $title,
            'intro' => $intro,
            'articles' => $articles,
        ];
    }

    return $built;
}