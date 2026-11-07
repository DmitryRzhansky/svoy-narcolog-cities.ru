<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }

// The caller chooses the point in the page where each shared block belongs.
$landingSectionFiles = [
    'doctors' => 'landing-shared-doctors.php',
    'licenses' => 'landing-shared-licenses.php',
    'gallery' => 'landing-shared-gallery.php',
    'consult' => 'landing-shared-consult.php',
    'locations' => 'landing-shared-locations.php',
    'reviewer' => 'landing-shared-reviewer.php',
];
$landingSectionKey = is_string($landingSection ?? null) ? $landingSection : '';
if (isset($landingSectionFiles[$landingSectionKey])) {
    require __DIR__ . '/' . $landingSectionFiles[$landingSectionKey];
}
