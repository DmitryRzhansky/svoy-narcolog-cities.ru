<?php

declare(strict_types=1);

$root = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR . 'partials';
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);

$updated = 0;

foreach ($iterator as $file) {
    if ($file->getExtension() !== 'php') {
        continue;
    }

    $path = $file->getPathname();
    $source = file_get_contents($path);
    if ($source === false) {
        continue;
    }

    $next = preg_replace(
        '~(src|href)="(?:\.\./)+assets/~',
        '$1="/assets/',
        $source
    ) ?? $source;

    $next = preg_replace(
        "~(src|href)='(?:\\.\\./)+assets/~",
        "$1='/assets/",
        $next
    ) ?? $next;

    if ($next !== $source) {
        file_put_contents($path, $next);
        $updated++;
    }
}

echo "Updated {$updated} partial files.\n";