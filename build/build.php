<?php
// 使い方: php build/build.php
// CNAME ファイルがあればドメイン直下（hototo.jp）、なければ /hototo-site 配下として書き出す
$root = dirname(__DIR__);
if (getenv('BASE') === false) putenv('BASE=' . (is_file("$root/CNAME") ? '' : '/hototo-site'));
require __DIR__ . '/wp-shim.php';

// テーマの functions.php から必要な関数だけ読む（note-rss.php は読み込まない）
$fn = file_get_contents("$THEME_DIR/functions.php");
$fn = preg_replace('/require_once .*note-rss\.php.*;/', '', $fn);
eval('?>' . $fn);

// 旧サイトの URL（http://hototo.jp/...）を、このサイトの中の URL に書き換える
function fix_urls($html) {
    $b = $GLOBALS['HB'];
    $html = preg_replace('#https?://(www\.)?hototo\.jp/wp-content/#', "$b/wp-content/", $html);
    $html = preg_replace('~https?://(www\.)?hototo\.jp/?(?=["\'\s#?])~', "$b/", $html);
    $html = preg_replace('#https?://(www\.)?hototo\.jp/#', "$b/", $html);
    // srcset は使わない（縮小版の画像をすべて持ち込まないため）
    $html = preg_replace('/\s(srcset|sizes)="[^"]*"/', '', $html);
    return $html;
}

function render($tpl, $out, $title, $desc, $body, $loop = []) {
    global $root, $THEME_DIR;
    $GLOBALS['PAGE_TITLE'] = $title; $GLOBALS['PAGE_DESC'] = $desc; $GLOBALS['BODY_CLASS'] = $body;
    $GLOBALS['LOOP'] = $loop; $GLOBALS['CUR'] = null; $GLOBALS['OUT_PATH'] = $out;
    ob_start(); include "$THEME_DIR/$tpl"; $html = fix_urls(ob_get_clean());
    $file = "$root/" . trim($out, '/') . '/index.html';
    if (trim($out, '/') === '') $file = "$root/index.html";
    @mkdir(dirname($file), 0777, true);
    file_put_contents($file, $html);
    echo "書き出し: $out\n";
}

$desc_site = '山梨の農業生産法人 株式会社ホトト。食と農、ものづくり・建築、教育・人材、テクノロジー。地域にアジャストして、現場で実装するローカル・ソリューション・カンパニー。';

// トップ
render('front-page.php', '/', 'hototo ｜ ローカルにアジャストして、実装する。', $desc_site, 'home');

// 固定ページ（/hototo/ はテーマの専用デザイン page-about.php を使う）
foreach ($WP['pages'] as $p) {
    if ($p['path'] === '/hototo/') {
        render('page-about.php', '/hototo/', 'hototoについて ｜ hototo', '株式会社ホトトについて。', 'page');
        continue;
    }
    // 新しくデザインし直したページは専用テンプレートを使う
    $custom = ['/アルバイト・正社員募集/' => 'page-recruit.php', '/研修生・インターン募集/' => 'page-intern.php'];
    if (isset($custom[$p['path']])) { render($custom[$p['path']], $p['path'], $p['title'] . ' ｜ hototo', $p['title'] . '。株式会社ホトト（山梨）', 'page'); continue; }
    if (trim($p['content']) === '') continue;
    if ($p['path'] === '/お問い合わせ・アクセス/') {
        $p['content'] = '<p><a class="btn-primary" href="https://docs.google.com/forms/d/e/1FAIpQLSelZURBNqEjUpeC2rEVk9EZcH2DMYqiTGZFu5hr68k0C4zdHg/viewform" target="_blank" rel="noopener" style="display:inline-block;background:#D85A1F;color:#F4EEE0;padding:16px 30px;border-radius:4px;text-decoration:none;font-weight:700">お問い合わせフォームへ進む →</a></p>' . "\n\n" . $p['content'];
    }
    render('page.php', $p['path'], $p['title'] . ' ｜ hototo', wp_trim_words($p['content'], 60), 'page', [$p]);
}

// 投稿
foreach ($WP['posts'] as $p) {
    render('single.php', $p['path'], $p['title'] . ' ｜ hototo', wp_trim_words($p['excerpt'] ?: $p['content'], 60), 'single', [$p]);
}

// テーマの CSS・JS・画像を公開フォルダへコピー
exec('rm -rf ' . escapeshellarg("$root/assets/theme") . ' && mkdir -p ' . escapeshellarg("$root/assets/theme")
   . ' && cp -r ' . escapeshellarg("$THEME_DIR/assets") . ' ' . escapeshellarg("$THEME_DIR/style.css") . ' ' . escapeshellarg("$root/assets/theme/"));

// ページで使っている写真の一覧（wp-content/uploads 以下）を書き出す
$used = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $f) {
    if (substr($f, -10) !== 'index.html' || strpos($f, '/src/') !== false) continue;
    preg_match_all('#/wp-content/(uploads/[^"\'\s)?]+)#', file_get_contents($f), $m);
    foreach ($m[1] as $u) $used[rawurldecode($u)] = 1;
}
ksort($used);
file_put_contents("$root/data/used-images.txt", implode("\n", array_keys($used)) . "\n");
echo 'ページで使っている写真: ' . count($used) . "枚（data/used-images.txt）\n";
