<?php

declare(strict_types=1);

$root = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uslugi';
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);

$updated = 0;

foreach ($iterator as $file) {
    if ($file->getFilename() !== 'index.html') {
        continue;
    }

    $path = $file->getPathname();
    $html = file_get_contents($path);
    if ($html === false) {
        continue;
    }

  $next = preg_replace(
      '~(src|href)="(?:\.\./)+assets/~',
      '$1="/assets/',
      $html
  ) ?? $html;

  $next = preg_replace(
      '~src="(?:\.\./)+assets/js/main\.js~',
      'src="/assets/js/main.js',
      $next
  ) ?? $next;

  $next = preg_replace(
      '~\n\s*<script type="module" src="/assets/js/main\.js[^"]*"></script>\s*\n\s*<script type="module" src="/assets/js/main\.js[^"]*"></script>~',
      "\n    <script type=\"module\" src=\"/assets/js/main.js?v=consult-form-20261127-1\"></script>",
      $next,
      1
  ) ?? $next;

    if ($next !== $html) {
        file_put_contents($path, $next);
        $updated++;
    }
}

echo "Updated {$updated} landing HTML files.\n";