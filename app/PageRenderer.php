<?php

declare(strict_types=1);

final class PageRenderer
{
    private $root;
    private $pages;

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
    }

    public function render(string $requestPath)
    {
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

        $jsonLdFileName = $page['json_ld_file'] ?? '';
        if (!is_string($jsonLdFileName) || !preg_match('/\A[a-z0-9_-]+\.json\z/', $jsonLdFileName)) {
            throw new RuntimeException('Invalid JSON-LD file identifier.');
        }
        $jsonLdFile = $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
            . 'data' . DIRECTORY_SEPARATOR . 'jsonld' . DIRECTORY_SEPARATOR . $jsonLdFileName;
        if (!is_file($jsonLdFile)) {
            throw new RuntimeException('JSON-LD data is missing.');
        }

        require $this->root . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
            . 'templates' . DIRECTORY_SEPARATOR . 'layout.php';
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
