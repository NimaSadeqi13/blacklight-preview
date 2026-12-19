<?php
declare(strict_types=1);
// Runtime and build use the same catalog; GitHub displays the exported HTML only.
function esc(string $s): string {return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');}
$root = __DIR__ . '/';
$products = json_decode((string) file_get_contents($root.'products.json'), true, 512, JSON_THROW_ON_ERROR);
$cats = ['sign'=>'تابلو و دکور','accessory'=>'اکسسوری'];
$cards='';
foreach ($products as $p) {
  $id=$p['id']; $cat=$p['category']; $design=$p['art'] ?? '';
  if (!preg_match('/^[a-z0-9-]+$/D',$id) || !isset($cats[$cat])) continue;
  $src=$p['source'] ?? '';
  if (parse_url($src, PHP_URL_SCHEME) !== 'https') $src='';
  $image=$p['image'] ?? '';
  if (preg_match('~^images/[a-zA-Z0-9_.-]+[.](?:png|webp|jpe?g)$~iD',$image) && is_file($root.$image)) {
    $art='<img src="'.esc($image).'" alt="'.esc($p['title']).'" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover">';
  } else {
    $art=in_array($design,['sign','tape','key'],true)?(string)file_get_contents($root.$design.'.svg'):'';
  }
  $cards.='<article class="item" data-id="'.esc($id).'" data-category="'.esc($cat).'" data-source="'.esc($src).'"><div class="art">'.$art.'<span class="flag">نمونه</span></div><div class="body"><small>'.$cats[$cat].'</small><h3>'.esc($p['title']).'</h3><p>'.esc($p['description']).'</p><button type="button">دیدن جزئیات ←</button></div></article>'."\n";
}
echo str_replace('<!--PRODUCTS-->', $cards, (string)file_get_contents($root.'layout.html'));
