<?php
if (!defined('SITE_RENDERING') || !isset($serviceContent) || !is_array($serviceContent)) {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../components/reference-service-page.php';
