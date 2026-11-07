<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require __DIR__ . '/legacy-service-context.php';
if (empty($legacyLandingContextReady)) { return; }

$advantagesData = ['is_outreach' => $isOutreach, 'service_name' => $serviceContent['service_name']];
require __DIR__ . '/service-advantages.php';
require __DIR__ . '/service-related-hub.php';
if ($isOutreach) {
    require __DIR__ . '/legacy-service-payment.php';
} else {
    require __DIR__ . '/service-payment.php';
}
