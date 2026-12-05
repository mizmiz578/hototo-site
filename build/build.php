<?php
// 使い方: php build/build.php   （CNAME があればドメイン直下、なければ /hototo-site 配下として書き出す）
$root = dirname(__DIR__);
if (getenv('BASE') === false) putenv('BASE=' . (is_file("$root/CNAME") ? '' : '/hototo-site'));
require __DIR__ . '/wp-shim.php';
// functions.php から必要な関数だけ読む（note-rss.php は読み込まない）
$fn = file_get_contents("$THEME_DIR/functions.php");
$fn = preg_replace('/require_once .*note-rss\.php.*;/', '', $fn);
eval('?>' . $fn);

$pages = [
  ['tpl' => 'front-page.php', 'out' => 'index.html', 'title' => 'hototo ｜ ローカルにアジャストして、実装する。', 'desc' => '山梨の農業生産法人 株式会社ホトト。食と農、ものづくり・建築、教育・人材、テクノロジー。地域にアジャストして、現場で実装するローカル・ソリューション・カンパニー。', 'body' => 'home'],
  ['tpl' => 'page-about.php', 'out' => 'hototo/index.html', 'title' => 'hototoについて ｜ hototo', 'desc' => '株式会社ホトトについて。', 'body' => 'page'],
];
foreach ($pages as $p) {
  $GLOBALS['PAGE_TITLE'] = $p['title']; $GLOBALS['PAGE_DESC'] = $p['desc']; $GLOBALS['BODY_CLASS'] = $p['body'];
  ob_start(); include "$THEME_DIR/{$p['tpl']}"; $html = ob_get_clean();
  @mkdir(dirname("$root/{$p['out']}"), 0777, true);
  file_put_contents("$root/{$p['out']}", $html);
  echo "書き出し: {$p['out']} (" . strlen($html) . " bytes)\n";
}
// テーマの CSS・JS・画像を公開フォルダへコピー
exec("rm -rf " . escapeshellarg("$root/assets/theme") . " && mkdir -p " . escapeshellarg("$root/assets/theme") . " && cp -r " . escapeshellarg("$THEME_DIR/assets") . " " . escapeshellarg("$THEME_DIR/style.css") . " " . escapeshellarg("$root/assets/theme/"));
echo "assets/theme にコピーしました\n";
