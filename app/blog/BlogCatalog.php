<?php
declare(strict_types=1);

final class BlogCatalog
{
    public const BASE = 'https://svoy-narcolog.ru';
    public const SIZE = 9;
    public const TITLE = 'Блог клиники «Свой нарколог»';
    public const INTRO = 'О зависимости, лечении и поддержке близких. Разбираем вопросы, которые возникают перед обращением к наркологу.';
    public const BANNER = '/assets/images/blog/banner.webp';

    public function __construct(private string $dir) {}

    public static function archive(int $page): string
    {
        return $page === 1 ? '/blog/' : "/blog/page-$page/";
    }

    public function glossary(): array
    {
        return self::json($this->dir . '/glossary.json');
    }

    private static function json(string $file): array
    {
        return json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
    }

    public function planner(array $article): ?array
    {
        $file = $this->dir . '/' . $article['slug'] . '/planner.html';
        if (!is_file($file)) {
            return null;
        }
        $article['styles'] = ['/assets/css/blog/notes.css'];
        $article['scripts'] = ['/assets/js/blog/notes.js'];
        return [
            'planner' => true, 'article' => $article, 'page' => 1,
            'heading' => $article['planner_title'] ?? 'Моя памятка к консультации',
            'body' => file_get_contents($file),
        ];
    }

    public function selections(string $path): array
    {
        $result = [];
        foreach ($this->all() as $article) {
            if ($path === '/vrachi/') {
                $id = $article['author']['slug'] ?? null;
                if ($id && $article['status'] === 'published') {
                    $result[$id][] = $article;
                }
            } elseif (in_array($path, $article['services'] ?? [], true)) {
                $result['service'][] = $article;
            }
        }
        return $result;
    }

    public function all(): array
    {
        $articles = [];
        foreach (glob($this->dir . '/*/meta.json') as $file) {
            $article = $this->find(basename(dirname($file)));
            if ($article !== null) {
                $articles[] = $article;
            }
        }
        usort($articles, static fn($a, $b) =>
            [$b['published_at'], $b['day_order']] <=> [$a['published_at'], $a['day_order']]
            ?: strcmp($a['slug'], $b['slug'])
        );
        return $articles;
    }

    public function find(string $slug): ?array
    {
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug) || str_starts_with($slug, 'page-')) {
            return null;
        }
        $file = $this->dir . "/$slug/meta.json";
        if (!is_file($file)) {
            return null;
        }
        $a = self::json($file);
        $a += [
            'status' => 'draft', 'day_order' => 1, 'author' => null, 'reviewer' => null, 'specialist' => null,
            'faq' => [], 'faq_title' => 'Частые вопросы', 'sources' => [], 'summary_icons' => [],
            'updated_at' => null, 'styles' => [], 'scripts' => [],
        ];
        if ($a['status'] === 'draft') {
            return null;
        }
        if (!in_array($a['status'], ['placeholder', 'published'], true)) {
            throw new InvalidArgumentException("Invalid publication status in $file");
        }
        foreach (['title', 'description', 'published_at', 'cover', 'cover_alt', 'summary'] as $key) {
            if (empty($a[$key])) {
                throw new InvalidArgumentException("Missing $key in $file");
            }
        }
        foreach (['author', 'reviewer', 'specialist'] as $role) {
            if ($a[$role] !== null && !is_string($a[$role])) {
                throw new InvalidArgumentException("Use a doctor key for $role in $file");
            }
            if (is_string($a[$role])) {
                $id = $a[$role];
                $doctor = self::json($this->dir . '/doctors.json')[$id] ?? null;
                if (!$doctor) {
                    throw new InvalidArgumentException("Unknown doctor $id");
                }
                $a[$role] = $doctor + ['slug' => $id, 'url' => '/vrachi/' . $id . '/'];
            }
        }
        $a['slug'] = $slug;
        $a['url'] = "/blog/$slug/";
        $a['summary'] = (array) $a['summary'];
        $a['cover'] = BlogMedia::url($slug, $a['cover']);
        $a['sources'] = array_map([self::class, 'source'], $a['sources']);
        foreach (['styles' => 'css', 'scripts' => 'js'] as $key => $ext) {
            foreach ($a[$key] as $asset) {
                if (!preg_match("~^/assets/$ext/blog/[a-zA-Z0-9/_-]+\\.$ext$~D", $asset)) {
                    throw new InvalidArgumentException("Invalid article asset in $file");
                }
            }
        }
        return $a;
    }

    private static function source(array $source): array
    {
        $host = strtolower((string) parse_url($source['url'], PHP_URL_HOST));
        $host = preg_replace('/^www\./', '', $host);
        if (!preg_match('/^[a-z0-9.-]+$/D', $host) || !preg_match('~^https?://~', $source['url'])) {
            throw new InvalidArgumentException('Invalid source URL');
        }
        $icon = "/assets/icons/legal/$host.png";
        return $source + [
            'host' => $host, 'links' => [],
            'favicon' => is_file(dirname(__DIR__, 2) . $icon) ? $icon : '/assets/icons/paperclip.svg',
        ];
    }

    public function body(array $article): array
    {
        $html = file_get_contents($this->dir . '/' . $article['slug'] . '/article.html');
        return BlogBody::build($html, $article);
    }
}
