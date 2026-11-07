<?php
if (!defined('SITE_RENDERING') || empty($legacyLandingContextReady) || empty($serviceContent) || !is_array($serviceContent)) {
    return;
}

require __DIR__ . '/reference-service-page.php';
