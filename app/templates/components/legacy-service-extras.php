<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require __DIR__ . '/legacy-service-context.php';
if (empty($legacyLandingContextReady)) { return; }

require __DIR__ . '/privacy-section.php';
$landingSection = 'reviewer';
require __DIR__ . '/landing-shared-sections.php';
