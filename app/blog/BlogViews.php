<?php
declare(strict_types=1);

final class BlogViews
{
    public static function count(string $slug, bool $increment): ?int
    {
        try {
            $path = getenv('BLOG_VIEWS_DATABASE') ?: dirname(__DIR__) . '/var/blog-views.sqlite3';
            $db = new PDO('sqlite:' . $path, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 2,
            ]);
            $db->exec('CREATE TABLE IF NOT EXISTS article_views (slug TEXT PRIMARY KEY, views INTEGER NOT NULL)');
            $db->beginTransaction();
            if ($increment) {
                $db->prepare('INSERT INTO article_views VALUES (?, 1)
                    ON CONFLICT(slug) DO UPDATE SET views = views + 1')->execute([$slug]);
            }
            $query = $db->prepare('SELECT views FROM article_views WHERE slug = ?');
            $query->execute([$slug]);
            $count = (int) $query->fetchColumn();
            $db->commit();
            return $count;
        } catch (PDOException $error) {
            error_log('Blog views unavailable: ' . $error->getMessage());
            return null;
        }
    }
}
