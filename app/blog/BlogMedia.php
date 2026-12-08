<?php

declare(strict_types=1);

final class BlogMedia
{
    private const ROOT = __DIR__ . '/../../assets/images';
    private const PREFIX = '/assets/images/';
    private const LOGO = self::ROOT . '/logo-mark.webp';

    public static function url(string $slug, string $src): string
    {
        $path = explode('?', $src, 2)[0];
        if (strpos($path, self::PREFIX) !== 0) {
            return $src;
        }

        $relative = rawurldecode(substr($path, strlen(self::PREFIX)));
        if (!self::validPath($slug, $relative)) {
            return $src;
        }
        return '/blog/' . $slug . '/media/' . implode('/', array_map('rawurlencode', explode('/', $relative)));
    }

    private static function validPath(string $slug, string $path): bool
    {
        return (bool) preg_match('/\A[a-z0-9][a-z0-9_-]{0,159}\z/', $slug)
            && (bool) preg_match('~\A(?:[\pL\pN_-][\pL\pN._ -]*/)*[\pL\pN_-][\pL\pN._ -]*\.(?:webp|jpe?g|png)\z~iu', $path);
    }

    public static function serve(string $slug, string $path): void
    {
        $root = realpath(self::ROOT);
        $file = self::validPath($slug, $path) ? realpath(self::ROOT . '/' . $path) : false;
        if (!$root || !$file || strpos($file, $root . DIRECTORY_SEPARATOR) !== 0 || !is_file($file)) {
            http_response_code(404);
            return;
        }

        $info = @getimagesize($file);
        $decoders = [IMAGETYPE_WEBP => 'imagecreatefromwebp', IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng'];
        if (!$info || !isset($decoders[$info[2]]) || $info[0] * $info[1] > 16000000 || max($info[0], $info[1]) > 8192) {
            http_response_code(404);
            return;
        }
        if (!function_exists($decoders[$info[2]]) || !function_exists('imagewebp') || !is_file(self::LOGO)) {
            http_response_code(503);
            return;
        }

        $address = BlogCatalog::BASE . '/blog/' . $slug . '/';
        $etag = '"' . hash('sha256', implode('|', [
            $address, $file, filemtime($file), filesize($file), filemtime(self::LOGO), filemtime(__FILE__),
        ])) . '"';
        header('Cache-Control: public, max-age=86400');
        header('ETag: ' . $etag);
        header('X-Content-Type-Options: nosniff');
        if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
            http_response_code(304);
            return;
        }

        $image = @$decoders[$info[2]]($file);
        $logo = @imagecreatefromwebp(self::LOGO);
        if (!$image || !$logo) {
            header('Cache-Control: no-store');
            http_response_code(500);
            return;
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);
        self::stamp($image, $logo, $address);
        header('Content-Type: image/webp');
        imagewebp($image, null, 92);
    }

    private static function stamp($image, $logo, string $address): void
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $size = max(12, (int) round(min($width * 0.053, $height * 0.11)));
        $pad = max(2, (int) round($size * 0.2));
        $logoWidth = max(1, (int) round($size * imagesx($logo) / imagesy($logo)));
        $label = self::label($address, $size);
        $labelWidth = max(1, min(imagesx($label), $width - $logoWidth - 5 * $pad));
        $labelHeight = max(1, (int) round(imagesy($label) * $labelWidth / imagesx($label)));
        $right = $logoWidth + $labelWidth + 4 * $pad;
        $bottom = $size + 3 * $pad;
        $white = imagecolorallocatealpha($image, 255, 255, 255, 22);
        imagefilledrectangle($image, $pad, $pad, $right, $bottom, $white);
        imagecopyresampled($image, $logo, 2 * $pad, 2 * $pad, 0, 0, $logoWidth, $size, imagesx($logo), imagesy($logo));
        imagecopyresampled(
            $image, $label, $logoWidth + 3 * $pad, 2 * $pad + (int) (($size - $labelHeight) / 2),
            0, 0, $labelWidth, $labelHeight, imagesx($label), imagesy($label)
        );
    }

    private static function label(string $address, int $size)
    {
        $points = max(9, (int) round($size * 0.22));
        $font = null;
        if (function_exists('imagettfbbox')) {
            foreach (['/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf', '/usr/share/fonts/dejavu/DejaVuSans.ttf', 'C:/Windows/Fonts/arial.ttf'] as $candidate) {
                if (@is_file($candidate)) {
                    $font = $candidate;
                    break;
                }
            }
        }

        // GD's built-in ASCII font also works on shared hosting without system fonts.
        $box = $font ? imagettfbbox($points, 0, $font, $address) : false;
        $width = $box ? $box[2] - $box[0] + 4 : imagefontwidth(5) * strlen($address);
        $height = $box ? $box[1] - $box[7] + 4 : imagefontheight(5);
        $label = imagecreatetruecolor($width, $height);
        imagealphablending($label, false);
        imagefill($label, 0, 0, imagecolorallocatealpha($label, 255, 255, 255, 127));
        $ink = imagecolorallocate($label, 23, 58, 81);
        if ($box) {
            imagettftext($label, $points, 0, 2 - $box[0], 2 - $box[7], $ink, $font, $address);
        } else {
            imagestring($label, 5, 0, 0, $address, $ink);
        }
        return $label;
    }
}
