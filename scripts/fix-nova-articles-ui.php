<?php
declare(strict_types=1);

/**
 * Без details/summary: карточки decision-card, рабочие topic-link с иконками.
 * Run: php scripts/fix-nova-articles-ui.php
 */

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

$slugs = [
    'alkogol-posle-kapelnitsy-ot-zapoya',
    'ploho-posle-kapelnitsy-ot-zapoya',
    'protivopokazaniya-k-kapelnitse-ot-zapoya',
];

$topicByTitle = [
    'Плохое состояние после капельницы' => ['href' => '/blog/ploho-posle-kapelnitsy-ot-zapoya/', 'icon' => 'ic-ambulance'],
    'Противопоказания к капельнице' => ['href' => '/blog/protivopokazaniya-k-kapelnitse-ot-zapoya/', 'icon' => 'ic-hospital'],
    'Алкоголь после капельницы' => ['href' => '/blog/alkogol-posle-kapelnitsy-ot-zapoya/', 'icon' => 'ic-drop'],
];

$detailsToCard = static function (string $html): string {
    return preg_replace_callback(
        '#<details[^>]*>\s*<summary>(.*?)</summary>\s*(.*?)\s*</details>#su',
        static function (array $m): string {
            $summaryHtml = $m[1];
            $icon = 'ic-first-aid-kit';
            if (preg_match('#class="clinical-icon\s+([^"]+)"#', $summaryHtml, $ic)) {
                $icon = $ic[1];
            }
            $title = trim(html_entity_decode(strip_tags($summaryHtml), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $body = trim($m[2]);
            if ($body !== '' && !str_starts_with($body, '<p')) {
                $body = '<p>' . $body . '</p>';
            }
            return '<div class="decision-card"><span class="decision-card__icon clinical-icon ' . $icon . '" aria-hidden="true"></span>'
                . '<div class="decision-card__body"><strong>' . htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</strong>'
                . $body . '</div></div>';
        },
        $html
    ) ?? $html;
};

$fixTopicLinks = static function (string $html) use ($topicByTitle): string {
  $html = preg_replace(
    '#<div class="guide"><details[^>]*><summary>[^<]*</summary><p>([^<]*)</p></details></div>#u',
    '<p class="topic-cluster__lede">$1</p>',
    $html
  ) ?? $html;

  return preg_replace_callback(
    '#<a class="topic-link"(?:\s+href="[^"]*")?>(\s*)?(?:<img[^>]*>\s*)?(?:<span class="topic-link__icon[^"]*"></span>\s*)?<span><small>([^<]*)</small>([^<]*)</span>#u',
    static function (array $m) use ($topicByTitle): string {
      $title = trim($m[3]);
      $cfg = $topicByTitle[$title] ?? null;
      if ($cfg === null) {
        return $m[0];
      }
      return '<a class="topic-link" href="' . $cfg['href'] . '"><span class="topic-link__icon clinical-icon ' . $cfg['icon'] . '" aria-hidden="true"></span><span><small>' . $m[2] . '</small>' . $m[3] . '</span>';
    },
    $html
  ) ?? $html;
};

foreach ($slugs as $slug) {
  $path = "$blogDir/$slug/article.html";
  $html = file_get_contents($path);
  if (!is_string($html)) {
    throw new RuntimeException("Cannot read $path");
  }
  $html = $detailsToCard($html);
  $html = $fixTopicLinks($html);
  file_put_contents($path, $html);
  $article = (new BlogCatalog($blogDir))->find($slug);
  BlogBody::build($html, $article);
  echo "Fixed $slug\n";
}

echo "Done UI fix\n";