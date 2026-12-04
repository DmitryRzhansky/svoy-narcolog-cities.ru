<?php
// Render inside a function so the shared landing template keeps its own variables.
return static function (string $route): array {
    $slug = explode('/oblast', substr($route, strlen('/uslugi/')), 2)[0];
    $slug = trim($slug, '/');
    if (!preg_match('~^[a-z0-9/-]+$~D', $slug)) return ['', ''];
    $file = dirname(__DIR__, 2) . '/data/care/' . str_replace('/', '__', $slug) . '.json';
    if (!is_file($file)) return ['', ''];
    $s = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
    $e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $icon = static fn($path) => '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="'.$path.'"/></svg>';
    $plus = '<span class="cg-toggle">'.$icon('M5 12h14M12 5v14').'</span>';
    $link = static fn($name,$url) => '<a class="cg-source" href="'.$e($url).'" target="_blank" rel="noopener noreferrer">'.$e($name).$icon('M6 18 18 6M7 6h11v11').'</a>';
    $img = static fn($name,$alt='',$dir='care') => '<img loading="lazy" decoding="async" src="/assets/images/'.$dir.'/'.$e($name).'" alt="'.$e($alt).'">';
    $fact = static function($f) use ($e,$link) { ?>
        <div class="cg-fact"><b><?= $e($f['value']) ?></b><div><strong><?= $e($f['title']) ?></strong><p><?= $e($f['text']) ?></p><?= $link($f['label'],$f['source']) ?></div></div>
    <?php };
    $visit=$s['visit']??null;
    $program=$s['program']??null;
    $ward=$s['ward']??null;
    $emergency=str_ends_with($slug,'/alkogolnyj-delirij');
    ob_start(); ?>
<section class="cg" id="service-signs" aria-labelledby="cg-signs">
 <div class="cg-wrap">
  <?php if ($emergency): ?><p class="cg-alert"><strong>При подозрении на делирий звоните 103 или 112 сразу.</strong> Не ждите планового визита нарколога.</p><?php endif ?>
  <div class="cg-cover"><div><h2 id="cg-signs"><?= $e($s['title']) ?></h2><p><?= $e($s['lead']) ?></p>
   <div class="cg-nav"><a href="#home-help-pricing-title">Стоимость <?= $icon('M12 4v16m-6-6 6 6 6-6') ?></a>
   <?php foreach (['home-visit'=>[$visit,$emergency?'Экстренная помощь':'Показания и ограничения'],'rehab-programs'=>[$program,'Программы'],'inpatient-stay'=>[$ward,'Условия в стационаре']] as $id=>[$show,$label]): if ($show): ?><a href="#<?= $id ?>"><?= $label ?> <?= $icon('M12 4v16m-6-6 6 6 6-6') ?></a><?php endif; endforeach ?></div>
  </div><?= $img($s['image']) ?></div>
  <div class="cg-grid"><?php foreach ($s['items'] as $i=>[$title,$text]): ?><div class="cg-card"><span class="cg-num"><?= sprintf('%02d',$i+1) ?></span><strong><?= $e($title) ?></strong><p><?= $e($text) ?></p></div><?php endforeach ?></div>
  <div class="cg-note"><strong><?= $e($s['case'][0]) ?></strong><p><?= $e($s['case'][1]) ?></p><p><?= $e($s['note']) ?></p></div>
  <?php $fact($s['fact']); ?>
 </div>
</section>
<?php $signs=ob_get_clean(); ob_start();
if ($visit): ?>
<section class="cg cg-tint" id="home-visit" aria-labelledby="cg-visit"><div class="cg-wrap">
 <div class="cg-cover"><div><h2 id="cg-visit"><?= $emergency ? 'Когда нужна экстренная помощь' : 'Показания и противопоказания '.$e($visit['title']) ?></h2><p><?= $e($visit['lead']) ?></p></div><?= $emergency ? $img('service-signs-emergency.webp') : $img('visit.webp') ?></div>
 <p class="cg-alert"><?= $e($visit['urgent']) ?></p>
 <div class="cg-pair"><?php foreach ($visit['columns'] as $i=>$col): ?><div class="cg-panel <?= $i?'cg-caution':'' ?>"><strong><?= $e($col['title']) ?></strong>
 <?php foreach ($col['items'] as [$label,$text]): ?><div class="cg-point"><?= $icon(($i||$emergency)?'M12 8v5m0 3h.01M12 3 2 20h20L12 3Z':'M5 12l5 5L20 7') ?><div><b><?= $e($label) ?></b> <?= $e($text) ?></div></div><?php endforeach ?></div><?php endforeach ?></div>
 <div class="cg-note"><strong><?= $e($visit['decision'][0]) ?></strong><p><?= $e($visit['decision'][1]) ?></p><p><?= $e($visit['note']) ?></p></div>
 <?php foreach ($visit['facts'] as $f) $fact($f); ?>
 <?php if (!$emergency && $slug!=='kodirovanie-ot-alkogolya'): ?>
 <details><summary><span>Как подготовиться к осмотру и что записать после него</span><?= $plus ?></summary><div class="cg-body">
 <strong>До приезда</strong><p>Если уже вызвали скорую, следуйте указаниям диспетчера. Попросите кого-то встретить бригаду, откройте подъезд и оставайтесь рядом, если это безопасно. Подготовьте упаковки лекарств, сведения об аллергии и предыдущие выписки, если они под рукой.</p>
 <strong>При осмотре</strong><p>Разделите то, что видели сами, и то, что знаете со слов пациента. Если время последнего приёма неизвестно, назовите момент, когда в последний раз видели человека в обычном состоянии. Покажите записи давления и пульса, если они есть.</p>
 <strong>Если врач разрешил остаться дома</strong><p>Попросите письменные назначения, время следующего контакта и список признаков ухудшения. Уточните, какие обычные лекарства можно продолжить и кто побудет рядом. При потере сознания, судорогах или нарушении дыхания сразу звоните 112.</p>
 </div></details>
 <?php endif ?>
 <div class="cg-links"><?php foreach ($visit['refs'] as [$name,$url]) echo $link($name,$url); ?></div>
</div></section>
<?php endif;
if ($program): require __DIR__.'/care-program.php'; endif;
if ($ward): require __DIR__.'/care-ward.php'; endif;
return [$signs,ob_get_clean()];
};
