<?php

declare(strict_types=1);

final class PageRenderer
{
    private $root;
    private $pages;
    private $servicePageCatalog = array();

    public function __construct(string $root)
    {
        $this->root = rtrim($root, DIRECTORY_SEPARATOR);
        $dataPath = $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'pages.json';
        $json = @file_get_contents($dataPath);
        if ($json === false) {
            throw new RuntimeException('Unable to read page data.');
        }

        $pages = json_decode($json, true);
        if (!is_array($pages)) {
            throw new RuntimeException('Page data is invalid.');
        }

        $this->pages = $pages;

        $contentRoot = $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
            . 'data' . DIRECTORY_SEPARATOR . 'service_pages' . DIRECTORY_SEPARATOR;
        $contentCache = array();
        foreach ($this->pages as $route => $record) {
            if (!is_array($record) || ($record['template_key'] ?? null) !== 'service') {
                continue;
            }
            $contentFile = $record['content_file'] ?? '';
            $contentLocation = $record['content_location'] ?? '';
            if (!is_string($contentFile) || !is_string($contentLocation)) {
                continue;
            }
            if (!array_key_exists($contentFile, $contentCache)) {
                $contentJson = @file_get_contents($contentRoot . $contentFile);
                $contentCache[$contentFile] = $contentJson === false ? array() : json_decode($contentJson, true);
            }
            $locationContent = is_array($contentCache[$contentFile])
                ? ($contentCache[$contentFile][$contentLocation] ?? null)
                : null;
            if (!is_array($locationContent)) {
                continue;
            }
            $this->servicePageCatalog[$route] = array(
                'is_outreach' => !empty($locationContent['is_outreach']),
                'category' => is_scalar($locationContent['category'] ?? null) ? (string) $locationContent['category'] : '',
                'service_name' => is_scalar($locationContent['service_name'] ?? null) ? (string) $locationContent['service_name'] : '',
            );
        }
    }

    public function render(string $requestPath)
    {
        if (preg_match('~^/vrachi/([a-z0-9-]+)/?$~D', $requestPath, $match)) {
            $slug = $match[1];
            $doctors = json_decode(file_get_contents(__DIR__ . '/data/blog/doctors.json'), true, 512, JSON_THROW_ON_ERROR);
            if (!isset($doctors[$slug])) {
                $this->renderNotFound();
                return;
            }
            if (!str_ends_with($requestPath, '/')) {
                $query = $_SERVER['QUERY_STRING'] ?? '';
                header('Location: ' . $requestPath . '/' . ($query !== '' ? '?' . $query : ''), true, 301);
                return;
            }
            $currentRoute = $requestPath;
            $page = $this->pages['/faq/'];
            $pagePartials = $this->partials($page);
            $servicePageCatalog = $this->servicePageCatalog;
            $pageRegistry = $this->pages;
            require __DIR__ . '/doctor-profile.php';
            return;
        }
        if ($requestPath === '/blog' || str_starts_with($requestPath, '/blog/')) {
            $this->renderBlog($requestPath);
            return;
        }
        if (!isset($this->pages[$requestPath]) || !is_array($this->pages[$requestPath])) {
            $this->renderNotFound();
            return;
        }

        $page = $this->pages[$requestPath];
        $templateKey = null;
        if (array_key_exists('template_key', $page)) {
            $templateKey = $page['template_key'];
            if (!is_string($templateKey) || !in_array($templateKey, array('service'), true)) {
                throw new RuntimeException('Invalid page template key.');
            }
            $templateName = $templateKey;
        } else {
            $pageId = $page['id'] ?? '';
            if (!is_string($pageId) || !preg_match('/\A[a-z0-9_-]+\z/', $pageId)) {
                throw new RuntimeException('Invalid page identifier.');
            }
            $templateName = $pageId;
        }

        $bodyTemplate = $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
            . 'templates' . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . $templateName . '.php';
        if (!is_file($bodyTemplate)) {
            throw new RuntimeException('Page template is missing.');
        }

        if ($templateKey === 'service') {
            $contentFile = $page['content_file'] ?? '';
            if (!is_string($contentFile) || !preg_match('/\A[a-z0-9][a-z0-9._-]*\.json\z/i', $contentFile)) {
                throw new RuntimeException('Invalid service content filename.');
            }

            $contentLocation = $page['content_location'] ?? '';
            if (!is_string($contentLocation) || trim($contentLocation) === '') {
                throw new RuntimeException('Invalid service content location.');
            }

            $contentPath = $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
                . 'data' . DIRECTORY_SEPARATOR . 'service_pages' . DIRECTORY_SEPARATOR . $contentFile;
            if (!is_file($contentPath)) {
                throw new RuntimeException('Service content file is missing.');
            }

            $contentJson = file_get_contents($contentPath);
            $contentPages = $contentJson === false ? null : json_decode($contentJson, true);
            if (!is_array($contentPages) || !array_key_exists($contentLocation, $contentPages)
                || !is_array($contentPages[$contentLocation])) {
                throw new RuntimeException('Service content location is missing or invalid.');
            }

            $serviceContent = $contentPages[$contentLocation];
            $faqItems = $serviceContent['faq'] ?? null;
            if (!is_array($faqItems) || count($faqItems) !== 10) {
                throw new RuntimeException('Service content must contain exactly 10 FAQs.');
            }
            foreach ($faqItems as $faqItem) {
                if (!is_array($faqItem) || !isset($faqItem['question'], $faqItem['answer'])
                    || !is_scalar($faqItem['question']) || !is_scalar($faqItem['answer'])) {
                    throw new RuntimeException('Service FAQ entries must include text questions and answers.');
                }
            }

            $reviewItems = $serviceContent['reviews'] ?? array();
            if (!is_array($reviewItems) || (count($reviewItems) > 0 && count($reviewItems) !== 10)) {
                throw new RuntimeException('Service content must contain exactly 10 reviews when reviews are provided.');
            }
            foreach ($reviewItems as $reviewItem) {
                if (!is_array($reviewItem) || !isset($reviewItem['author'], $reviewItem['text'])
                    || !is_scalar($reviewItem['author']) || !is_scalar($reviewItem['text'])) {
                    throw new RuntimeException('Service review entries must include text authors and review content.');
                }
            }
        }

        $blogSelections = [];
        if ($requestPath === '/vrachi/'
            || preg_match('~\A/uslugi/kapelnitsa/ot-zapoya(?:/oblast/[a-z]+)?/\z~', $requestPath) === 1) {
            require_once __DIR__ . '/blog/BlogController.php';
            $blogSelections = (new BlogCatalog(__DIR__ . '/data/blog'))->selections($requestPath);
        }
        $currentRoute = $requestPath;
        $servicePageCatalog = $this->servicePageCatalog;
        $pageRegistry = $this->pages;
        if ($templateKey !== 'service'
            && preg_match('~\A/uslugi/(?:vyzov-narkologa|vyvod-iz-zapoya|kodirovanie-ot-alkogolya|kapelnitsa(?:/ot-zapoya|/ot-pokhmelya)?)(?:/|\z)~', $requestPath) === 1) {
            require $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
                . 'templates' . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . 'legacy-service-context.php';
        }
        if ($templateName === 'uslugi__kapelnitsa' && empty($legacyLandingContextReady)) {
            $locationKey = is_string($page['content_location'] ?? null) ? $page['content_location'] : 'ivanovo';
            $locationNames = array(
                'ivanovo' => 'Иваново',
                'oblast' => 'Ивановская область',
                'shuya' => 'Шуя',
                'kineshma' => 'Кинешма',
                'kokhma' => 'Кохма',
                'furmanov' => 'Фурманов',
                'privolzhsk' => 'Приволжск',
            );
            $serviceContent = array(
                'source_slug' => 'kapelnitsa',
                'service_name' => 'Капельница от алкоголя',
                'location_key' => $locationKey,
                'location_name' => $locationNames[$locationKey] ?? 'Иваново',
            );
        }
        $serviceBreadcrumbs = is_array($serviceContent ?? null)
            ? $this->buildServiceBreadcrumbs($requestPath, $page, $serviceContent)
            : array();

        $pagePartials = $this->partials($page);

        $jsonLdFileName = $page['json_ld_file'] ?? '';
        if (!is_string($jsonLdFileName) || !preg_match('/\A[a-z0-9_-]+\.json\z/', $jsonLdFileName)) {
            throw new RuntimeException('Invalid JSON-LD file identifier.');
        }
        $jsonLdFile = $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
            . 'data' . DIRECTORY_SEPARATOR . 'jsonld' . DIRECTORY_SEPARATOR . $jsonLdFileName;
        if (!is_file($jsonLdFile)) {
            throw new RuntimeException('JSON-LD data is missing.');
        }

        ob_start();
        require $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
            . 'templates' . DIRECTORY_SEPARATOR . 'layout.php';
        $renderedHtml = ob_get_clean();
        echo $this->normalizeH2Headings(is_string($renderedHtml) ? $renderedHtml : '');
    }

    private function renderBlog(string $currentRoute): void
    {
        require_once __DIR__ . '/blog/BlogController.php';
        $controller = new BlogController(new BlogCatalog(__DIR__ . '/data/blog'));
        $blog = $controller->resolve($currentRoute);
        if ($blog === false) {
            $this->renderNotFound();
            return;
        }
        if ($blog === null) {
            return;
        }
        $page = BlogSeo::page($this->pages['/faq/'], $blog, $currentRoute);
        $blogJsonLd = BlogSeo::schema($page, $blog);
        $pagePartials = $this->partials($page);
        $servicePageCatalog = $this->servicePageCatalog;
        $pageRegistry = $this->pages;
        $template = !empty($blog['planner']) ? 'planner' : ($blog['article'] ? 'article' : 'index');
        $bodyTemplate = __DIR__ . '/templates/blog/' . $template . '.php';
        require __DIR__ . '/templates/layout.php';
    }

    private function partials(array $page): array
    {
        $pagePartials = array();
        $partialKinds = array('prefix', 'header', 'before_main', 'after_main', 'footer', 'suffix');
        foreach ($partialKinds as $kind) {
            $variant = $page[$kind . '_variant'] ?? '';
            if (!is_string($variant) || !preg_match('/\A[a-z_]+_[a-f0-9]{12}\z/', $variant)) {
                throw new RuntimeException('Invalid page component identifier.');
            }

            $partialPath = $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
                . 'templates' . DIRECTORY_SEPARATOR . 'partials' . DIRECTORY_SEPARATOR
                . $kind . DIRECTORY_SEPARATOR . $variant . '.php';
            if (!is_file($partialPath)) {
                throw new RuntimeException('Page component is missing.');
            }
            $pagePartials[$kind] = $partialPath;
        }

        return $pagePartials;
    }

    private function buildServiceBreadcrumbs(string $requestPath, array $page, array $serviceContent): array
    {
        $serviceCatalogPath = $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
            . 'data' . DIRECTORY_SEPARATOR . 'service_catalog.json';
        $serviceCatalogJson = @file_get_contents($serviceCatalogPath);
        $serviceCatalog = $serviceCatalogJson === false ? array() : json_decode($serviceCatalogJson, true);
        $serviceCatalog = is_array($serviceCatalog) ? $serviceCatalog : array();

        $serviceSlug = is_scalar($serviceContent['source_slug'] ?? null)
            ? trim((string) $serviceContent['source_slug'], '/')
            : '';
        $serviceName = is_scalar($serviceContent['service_name'] ?? null)
            ? trim((string) $serviceContent['service_name'])
            : 'Наркологическая помощь';
        $groupTitle = '';
        $groupUrl = '';
        $groupRootSlug = '';
        $serviceBreadcrumbTitle = '';

        foreach ($serviceCatalog as $group) {
            if (!is_array($group) || !is_array($group['services'] ?? null)) {
                continue;
            }

            $groupUrlCandidate = is_string($group['url'] ?? null) ? trim($group['url']) : '';
            if ($groupUrlCandidate === '') {
                $firstService = $group['services'][0] ?? array();
                $groupUrlCandidate = is_array($firstService) && is_string($firstService['url'] ?? null)
                    ? trim($firstService['url'])
                    : '';
            }
            $groupPath = is_string($groupUrlCandidate) ? parse_url($groupUrlCandidate, PHP_URL_PATH) : false;
            if (!is_string($groupPath) || !str_starts_with($groupPath, '/uslugi/')) {
                continue;
            }
            $candidateRootSlug = trim(substr($groupPath, strlen('/uslugi/')), '/');
            if ($candidateRootSlug === '') {
                continue;
            }

            $matchedService = null;
            foreach ($group['services'] as $serviceEntry) {
                if (is_array($serviceEntry) && is_string($serviceEntry['slug'] ?? null)
                    && trim($serviceEntry['slug'], '/') === $serviceSlug) {
                    $matchedService = $serviceEntry;
                    break;
                }
            }

            if ($serviceSlug !== $candidateRootSlug && $matchedService === null) {
                continue;
            }

            $groupTitle = is_scalar($group['breadcrumb_title'] ?? null)
                ? trim((string) $group['breadcrumb_title'])
                : (is_scalar($group['title'] ?? null) ? trim((string) $group['title']) : '');
            $groupUrl = rtrim($groupPath, '/') . '/';
            $groupRootSlug = $candidateRootSlug;
            $serviceBreadcrumbTitle = is_array($matchedService)
                && is_scalar($matchedService['breadcrumb_title'] ?? null)
                ? trim((string) $matchedService['breadcrumb_title'])
                : '';
            break;
        }

        $canonicalPath = parse_url((string) ($page['canonical'] ?? $requestPath), PHP_URL_PATH);
        $canonicalPath = is_string($canonicalPath) ? $canonicalPath : $requestPath;
        $servicePrefix = '/uslugi/' . ($serviceSlug !== '' ? $serviceSlug . '/' : '');
        $locationSuffix = str_starts_with($canonicalPath, $servicePrefix)
            ? substr($canonicalPath, strlen($servicePrefix))
            : '';
        if ($locationSuffix === '' && preg_match('~/oblast/(?:[^/]+/)?\z~', $canonicalPath, $locationSuffixMatch, PREG_OFFSET_CAPTURE) === 1) {
            $locationSuffix = substr($canonicalPath, $locationSuffixMatch[0][1] + 1);
        }
        $locationKey = is_string($page['content_location'] ?? null)
            ? $page['content_location']
            : (is_string($serviceContent['location_key'] ?? null) ? $serviceContent['location_key'] : 'ivanovo');

        $absoluteUrl = static function (string $path): string {
            return 'https://svoy-narcolog.ru/' . ltrim($path, '/');
        };
        $breadcrumbs = array(
            array('name' => 'Главная', 'url' => 'https://svoy-narcolog.ru/'),
            array('name' => 'Услуги', 'url' => 'https://svoy-narcolog.ru/uslugi/'),
        );

        if ($locationKey === 'oblast') {
            $breadcrumbs[] = array('name' => 'Ивановская область', 'type' => 'location');
        } elseif ($locationKey !== 'ivanovo') {
            $regionPath = preg_replace('~/oblast/[^/]+/\z~', '/oblast/', $canonicalPath);
            if (!is_string($regionPath) || $regionPath === $canonicalPath) {
                $regionPath = '/uslugi/' . $serviceSlug . '/oblast/';
            }
            $breadcrumbs[] = array('name' => 'Ивановская область', 'url' => $absoluteUrl($regionPath));
            $cityName = is_scalar($serviceContent['location_name'] ?? null)
                ? trim((string) $serviceContent['location_name'])
                : $locationKey;
            $breadcrumbs[] = array('name' => $cityName, 'type' => 'location');
        } else {
            $cityName = is_scalar($serviceContent['location_name'] ?? null)
                ? trim((string) $serviceContent['location_name'])
                : 'Иваново';
            $breadcrumbs[] = array('name' => $cityName, 'type' => 'location');
        }

        $isGroupRoot = $groupRootSlug !== '' && $serviceSlug === $groupRootSlug;
        if ($groupTitle !== '' && !$isGroupRoot) {
            $groupPath = $groupUrl . $locationSuffix;
            $groupRouteExists = isset($this->pages[$groupPath]);
            $groupCrumb = array('name' => $groupTitle);
            if ($groupRouteExists) {
                $groupCrumb['url'] = $absoluteUrl($groupPath);
            }
            $breadcrumbs[] = $groupCrumb;
        }

        $currentTitle = $isGroupRoot && $groupTitle !== ''
            ? $groupTitle
            : ($serviceBreadcrumbTitle !== '' ? $serviceBreadcrumbTitle : $serviceName);
        $breadcrumbs[] = array('name' => $currentTitle, 'type' => 'current');

        return $breadcrumbs;
    }

    private function normalizeH2Headings(string $html): string
    {
        $normalized = preg_replace_callback('~(<h2\b[^>]*>)(.*?)(</h2>)~si', static function ($match) {
            $inner = $match[2];
            if (preg_match('~class\s*=\s*["\'][^"\']*\btitle-accent\b~i', $inner) === 1) {
                return $match[0];
            }

            if (preg_match_all('~[^<>]+~u', $inner, $textNodes, PREG_OFFSET_CAPTURE) < 1) {
                return $match[0];
            }
            for ($index = count($textNodes[0]) - 1; $index >= 0; $index--) {
                $textNode = $textNodes[0][$index][0];
                $offset = $textNodes[0][$index][1];
                if (preg_match('~\S~u', $textNode) !== 1
                    || preg_match('~\A(.*?)(\S+)(\s*)\z~us', $textNode, $wordParts) !== 1) {
                    continue;
                }
                $replacement = $wordParts[1] . '<span class="title-accent">' . $wordParts[2] . '</span>' . $wordParts[3];
                $inner = substr($inner, 0, $offset) . $replacement . substr($inner, $offset + strlen($textNode));
                return $match[1] . $inner . $match[3];
            }

            return $match[0];
        }, $html);

        return is_string($normalized) ? $normalized : $html;
    }

    private function renderNotFound()
    {
        http_response_code(404);
        $notFoundPage = $this->root . DIRECTORY_SEPARATOR . '404.html';
        if (is_file($notFoundPage)) {
            readfile($notFoundPage);
            return;
        }

        echo 'Not Found';
    }
}
