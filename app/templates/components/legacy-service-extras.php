<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require __DIR__ . '/legacy-service-context.php';
if (empty($legacyLandingContextReady)) { return; }

$landingSection = 'contact';
require __DIR__ . '/landing-shared-sections.php';
$landingSection = 'reviewer';
require __DIR__ . '/landing-shared-sections.php';
