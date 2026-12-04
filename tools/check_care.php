<?php
declare(strict_types=1);
define('SITE_RENDERING',true);
$root=dirname(__DIR__);
require $root.'/app/PageRenderer.php';
set_error_handler(static function($severity,$message,$file,$line) {
    if (error_reporting() & $severity) throw new ErrorException($message,0,$severity,$file,$line);
    return false;
});
$renderer=new PageRenderer($root);
$_SERVER['HTTP_HOST']='svoy-narcolog.ru';
$_SERVER['HTTPS']='on';
$_SERVER['SCRIPT_NAME']='/index.php';
$counts=[]; $failures=0;
foreach(json_decode(file_get_contents($root.'/app/data/pages.json'),true) as $route=>$page){
    if(!preg_match('~^/uslugi/(.+?)(?:/oblast(?:/[^/]+)?)?/$~',$route,$m))continue;
    $data=json_decode(file_get_contents($root.'/app/data/care/'.str_replace('/','__',$m[1]).'.json'),true,512,JSON_THROW_ON_ERROR);
    $_SERVER['REQUEST_URI']=$route;
    ob_start();
    $renderer->render($route);
    $html=ob_get_clean();
    $issues=[];
    foreach(['service-signs'=>true,'home-visit'=>isset($data['visit']),'rehab-programs'=>isset($data['program']),'inpatient-stay'=>isset($data['ward'])] as $id=>$expected){
        $n=substr_count($html,'id="'.$id.'"');
        if($n!==(int)$expected)$issues[]=$id;
        $counts[$id]=($counts[$id]??0)+$n;
    }
    if(!str_contains($html,'care-guide.css') || !str_contains($html,'id="home-help-pricing-title"'))$issues[]='style or anchor';
    if(!preg_match('~</section>\s*<section class="cg" id="service-signs"~',$html))$issues[]='hero placement';
    if(isset($data['visit'])||isset($data['program'])||isset($data['ward'])){
        if(!preg_match('~</section>\s*<section class="cg cg-tint"~',$html))$issues[]='price placement';
    }
    preg_match_all('~<section class="cg[^"]*"[^>]*>.*?</section>~s',$html,$blocks);
    foreach($blocks[0] as $block){
        preg_match_all('~<img [^>]*src="([^"]+)"~',$block,$images);
        foreach($images[1] as $src)if(!is_file($root.$src))$issues[]=$src;
    }
    if (str_starts_with($m[1], 'kapelnitsa')) {
        $expectedCards = $m[1] === 'kapelnitsa/ot-pokhmelya' ? 1 : 3;
        preg_match_all('~<dl class="home-help-card__details">(.*?)</dl>~s', $html, $cards);
        if (count($cards[1]) !== $expectedCards) $issues[] = 'drip tariff count';
        foreach ($cards[1] as $card) {
            if (substr_count($card, '<dd>') !== 4 || !str_contains($card, 'Кому не подходит')) $issues[] = 'drip tariff details';
        }
    }
    if($issues){echo $route.' '.implode(', ',$issues)."\n";$failures++;}
}
echo json_encode($counts)."\n";
exit($failures?1:0);
