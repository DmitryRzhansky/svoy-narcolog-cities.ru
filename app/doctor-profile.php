<?php
declare(strict_types=1);
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require_once __DIR__ . '/blog/BlogController.php';

$doctor = $doctors[$slug];
$base = BlogCatalog::BASE;
$url = $base . $currentRoute;
$name = $doctor['name'];
$title = $name . ' — ' . $doctor['role'] . ' | Свой нарколог';
$description = $name . ', ' . $doctor['role'] . ' клиники «Свой нарколог» в Иванове. '
    . $doctor['experience'] . '. Образование и связь с клиникой.';
$photo = $base . $doctor['photo'];
[$width, $height] = getimagesize(dirname(__DIR__) . $doctor['photo']);
$page = array_replace($page, [
    'id' => 'specialist', 'title' => $title, 'og_title' => $title, 'twitter_title' => $title,
    'description' => $description, 'og_description' => $description, 'twitter_description' => $description,
    'canonical' => $url, 'og_url' => $url, 'og_type' => 'profile', 'image' => $photo,
    'image_alt' => $name, 'image_width' => $width, 'image_height' => $height, 'image_type' => 'image/webp',
    'stylesheet_href' => '/assets/css/main.css', 'icon_href' => '/assets/images/logo-mark.png',
    'body_attributes' => ' class="page-plain page-specialist"',
]);
$publications = $works = [];
$person = ['@type' => 'Person', '@id' => $url . '#person', 'url' => $url, 'name' => $name,
    'jobTitle' => $doctor['role'], 'image' => $photo, 'worksFor' => ['@id' => $base . '/#organization']];
foreach ((new BlogCatalog(__DIR__ . '/data/blog'))->all() as $post) {
    if ($post['status'] !== 'published') continue;
    foreach (['author' => 'Автор', 'reviewer' => 'Рецензент'] as $key => $label) {
        if (($post[$key]['slug'] ?? '') === $slug) {
            $publications[] = ['post' => $post, 'label' => $label];
            $works[] = $key === 'author'
                ? ['@type' => 'BlogPosting', '@id' => $base . $post['url'] . '#article', 'headline' => $post['title'], 'url' => $base . $post['url'], 'author' => ['@id' => $person['@id']]]
                : ['@type' => 'MedicalWebPage', '@id' => $base . $post['url'], 'name' => $post['title'], 'reviewedBy' => ['@id' => $person['@id']]];
        }
    }
}
$crumbs = ['Главная' => '/', 'Специалисты клиники' => '/vrachi/', $name => $currentRoute];
$trail = [];
foreach ($crumbs as $label => $path) {
    $trail[] = ['@type' => 'ListItem', 'position' => count($trail) + 1, 'name' => $label, 'item' => $base . $path];
}
$profileJsonLd = json_encode(['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'ProfilePage', '@id' => $url, 'url' => $url, 'name' => $name, 'inLanguage' => 'ru-RU',
        'mainEntity' => ['@id' => $person['@id']], 'breadcrumb' => ['@id' => $url . '#breadcrumbs']],
    $person, ...$works,
    ['@type' => 'Organization', '@id' => $base . '/#organization', 'name' => 'Свой нарколог', 'url' => $base . '/'],
    ['@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumbs', 'itemListElement' => $trail],
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
$bodyTemplate = __DIR__ . '/templates/pages/specialist.php';
require __DIR__ . '/templates/layout.php';
