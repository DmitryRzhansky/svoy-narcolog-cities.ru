<?php
declare(strict_types=1);

foreach (['BlogCatalog', 'BlogBody', 'BlogMedia', 'BlogSeo', 'BlogViews'] as $class) {
    require_once __DIR__ . "/$class.php";
}

final class BlogController
{
    public function __construct(private BlogCatalog $catalog) {}

    // A false result uses the site's 404. Null means the response was sent here.
    public function resolve(string $path): array|false|null
    {
        if ($path === '/blog/sitemap.xml') {
            $this->sitemap();
            return null;
        }
        if (preg_match('~^/blog/([a-z0-9-]+)/media/(.+)$~D', $path, $m)) {
            if (!$this->catalog->find($m[1])) {
                return false;
            }
            BlogMedia::serve($m[1], rawurldecode($m[2]));
            return null;
        }
        if (preg_match('~^/blog/([a-z0-9-]+)/pamyatka/?$~D', $path, $m)) {
            $a = $this->catalog->find($m[1]);
            $planner = $a ? $this->catalog->planner($a) : null;
            if (!$planner) {
                return false;
            }
            header('Cache-Control: no-store');
            return str_ends_with($path, '/') ? $planner : $this->redirect($path . '/');
        }
        if ($path === '/blog' || preg_match('~^/blog/[a-z0-9-]+$~D', $path)) {
            return $this->redirect($path . '/');
        }
        if ($path === '/blog/' || preg_match('~^/blog/page-([1-9][0-9]*)/$~D', $path, $m)) {
            $page = $path === '/blog/' ? 1 : (int) $m[1];
            if ($page === 1 && $path !== '/blog/') {
                return $this->redirect('/blog/');
            }
            $all = $this->catalog->all();
            $pages = max(1, (int) ceil(count($all) / BlogCatalog::SIZE));
            if ($page > $pages) {
                return false;
            }
            return [
                'article' => null, 'page' => $page, 'pages' => $pages,
                'heading' => BlogCatalog::TITLE . ($page > 1 ? " — страница $page" : ''),
                'intro' => BlogCatalog::INTRO,
                'articles' => array_slice($all, ($page - 1) * BlogCatalog::SIZE, BlogCatalog::SIZE),
            ];
        }
        if (!preg_match('~^/blog/([a-z0-9-]+)/$~D', $path, $m) || !($a = $this->catalog->find($m[1]))) {
            return false;
        }
        header('Cache-Control: no-store');
        return $this->catalog->body($a) + [
            'article' => $a, 'page' => 1, 'glossary' => $this->catalog->glossary(),
            'views' => BlogViews::count($a['slug'], ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET'),
        ];
    }

    private function redirect(string $url): ?array
    {
        $query = $_SERVER['QUERY_STRING'] ?? '';
        header('Location: ' . $url . ($query === '' ? '' : '?' . $query), true, 301);
        return null;
    }

    private function sitemap(): void
    {
        $paths = ['/blog/' => true];
        foreach ($this->catalog->all() as $i => $article) {
            if ($article['status'] === 'published') {
                $paths[BlogCatalog::archive(1 + intdiv($i, BlogCatalog::SIZE))] = true;
                $paths[$article['url']] = true;
            }
        }
        header('Content-Type: application/xml; charset=utf-8');
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach (array_keys($paths) as $path) {
            echo '<url><loc>', BlogCatalog::BASE, $path, '</loc></url>';
        }
        echo '</urlset>';
    }
}
