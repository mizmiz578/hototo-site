<?php
// 使い方: php build/build.php
// CNAME ファイルがあればドメイン直下（hototo.jp）、なければ /hototo-site 配下として書き出す
$root = dirname(__DIR__);
if (getenv('BASE') === false) putenv('BASE=' . (is_file("$root/CNAME") ? '' : '/hototo-site'));
require __DIR__ . '/wp-shim.php';
require __DIR__ . '/seo.php';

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

function render($tpl, $out, $title, $desc, $body, $loop = [], $ld = [], $og = '') {
    global $root, $THEME_DIR, $SITEMAP;
    $GLOBALS['JSONLD'] = $ld; $GLOBALS['OG_IMAGE'] = $og ?: ($loop[0]['thumb'] ?? ''); $GLOBALS['NOINDEX'] = ($out === '/404/');
    if ($out !== '/404/') $SITEMAP[$out] = $out === '/' ? '1.0' : ($body === 'single' ? '0.5' : '0.8');
    $GLOBALS['PAGE_TITLE'] = $title; $GLOBALS['PAGE_DESC'] = $desc; $GLOBALS['BODY_CLASS'] = $body;
    $GLOBALS['LOOP'] = $loop; $GLOBALS['CUR'] = null; $GLOBALS['OUT_PATH'] = $out;
    ob_start(); include "$THEME_DIR/$tpl"; $html = fix_urls(ob_get_clean());
    // 本文中の説明のない写真に、ページ名から説明（alt）を入れる
    if (in_array($tpl, ['page.php', 'single.php'])) {
        $alt = esc_attr(preg_replace('/\s*｜.*$/u', '', $title));
        $h2 = preg_replace('/(<img\b[^>]*?)\salt=""/', '$1 alt="' . $alt . '"', $html);
        $h2 = $h2 === null ? $html : preg_replace('/<img\b(?![^>]*\salt=)/', '<img alt="' . $alt . '"', $h2);
        if ($h2 !== null) $html = $h2;
    }
    $html = str_replace(SITE, SITE_REAL, $html);
    $file = "$root/" . trim($out, '/') . '/index.html';
    if (trim($out, '/') === '') $file = "$root/index.html";
    @mkdir(dirname($file), 0777, true);
    file_put_contents($file, $html);
    echo "書き出し: $out\n";
}

$SITEMAP = [];
$desc_site = '山梨県山梨市牧丘町の農業生産法人 株式会社hototo（ホトト）。ぶどう園「ツチと実」、ほうとうの「完熟屋」（甲州・百間・河口湖）、加工場、古民家再生・ものづくり、教育。代表は山梨県立大学 客員教授・『農FIRE』著者の水上篤。正社員・アルバイト・研修生を募集中（未経験・20代歓迎）。';

// 主要ページの検索向けタイトルと説明
$SEO = [
  '/アルバイト・正社員募集/' => ['山梨の農業法人 求人｜正社員・アルバイト・業務委託・職人 募集（未経験・20代歓迎）｜hototo（ホトト）', '山梨の農業生産法人 株式会社hototo（ホトト）の求人。山梨県（山梨市・甲州市・笛吹市・富士河口湖町）で働く仲間を募集。正社員 月給30万円〜、業務委託 月35万〜100万円、職人 月42万円〜、アルバイト 時給1,200円〜。ぶどう園・ほうとう店・加工場・古民家再生の現場です。', array_merge(seo_jobs(), [['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], include __DIR__ . '/../src/hototo-theme/inc/recruit-faq.php')]])],
  '/研修生・インターン募集/' => ['山梨で農業研修・インターン募集｜未経験・寮費無料・15日〜1年、就農・移住の第一歩｜hototo', '山梨のぶどう園・加工場・お店で農業を学ぶ研修生・インターンを募集。15日から1年、寮は無料、研修手当は月3万〜7万円。農業未経験の方がほとんど。1年後に正社員登用あり。', [seo_intern()]],
  '/経営方針-2/' => ['事業内容と考え方｜hototo（ホトト）捨てられたものから、次の風景をつくる', '山梨の中山間地域で、捨てられた機械や古い家、売れない作物を直して使い、農業・食・建築・教育をまたいで仕組みにしてきた株式会社hototo（ホトト）の考え方と事業。ぶどう園「ツチと実」、ほうとう「完熟屋」、加工場、古民家再生、講演。', [seo_person()]],
  '/会社情報/' => ['会社情報｜農業生産法人 株式会社hototo（山梨県山梨市牧丘町）', '株式会社hototo（ホトト）の会社情報。山梨県山梨市牧丘町杣口1010。ぶどう園、ほうとう店「完熟屋」、加工場、建築・古民家再生、教育事業。', [seo_org()]],
  '/お問い合わせ・アクセス/' => ['お問い合わせ・アクセス｜hototo（ホトト）山梨市牧丘町', '株式会社hototo（ホトト）へのお問い合わせ・アクセス。取材・講演のご依頼、見学・牧丘再生ラボ、お取引のご相談はフォームから。', []],
  '/hototo/' => ['hototoについて｜山梨の農業生産法人 ホトトの考え方', '株式会社hototo（ホトト）について。山梨県山梨市牧丘町で、農業・建築・飲食・教育をまたいで、捨てられたものを直し、地域で動く仕組みに変える会社です。', [seo_org(), seo_person()]],
];


// 意味のないURL・古いページの整理（旧URL → 新URL）。旧URLには転送用のページを置く
$RENAME = [
  '/経営方針-2/' => '/philosophy/',
  '/menu/elementor-2308/' => '/menu/hope-for-living/',
  '/menu/elementor-2287/' => '/menu/mizukami-atsushi/',
  '/menu/elementor-1988/' => '/menu/shine-muscat-season/',
  '/ブログ記事/elementor-1949/' => '/ブログ記事/local-is-just-beginning/',
  '/ブログ記事/elementor-627/' => '/ブログ記事/kanjyukuya-kawaguchiko-open/',
  '/menu/menu05/' => '/menu/column/',
];
// 中身が薄い・ほかのページと重なるページは、新しいページへ転送だけする
$MOVED = [
  '/menu/menu04/' => '/mizukami/#media',
  '/メディア・出版/' => '/mizukami/#media',
  '/menu/menu10/' => '/研修生・インターン募集/',
  '/menu/menu02/' => '/hototo/',
  '/menu/menu07/' => '/循環型農業/',
];
foreach (['pages', 'posts'] as $k) foreach ($WP[$k] as $i => $p) {
    if (isset($MOVED[$p['path']])) { unset($WP[$k][$i]); continue; }
    if (isset($RENAME[$p['path']])) $WP[$k][$i]['path'] = $RENAME[$p['path']];
}
$SEO['/philosophy/'] = $SEO['/経営方針-2/'];

// トップ
render('front-page.php', '/', 'hototo（ホトト）｜山梨の農業生産法人 ― ぶどう園・ほうとう・ものづくり', $desc_site, 'home', [],
    [seo_org(), ['@type' => 'WebSite', '@id' => SITE . '/#site', 'url' => SITE . '/', 'name' => SITE_NAME, 'inLanguage' => 'ja', 'publisher' => ['@id' => SITE . '/#org']], seo_person()]);

// 固定ページ（/hototo/ はテーマの専用デザイン page-about.php を使う）
foreach ($WP['pages'] as $p) {
    if ($p['path'] === '/hototo/') {
        [$t, $d, $ld] = $SEO['/hototo/'];
        render('page-about.php', '/hototo/', $t, $d, 'page', [], $ld);
        continue;
    }
    // 新しくデザインし直したページは専用テンプレートを使う
    $custom = ['/アルバイト・正社員募集/' => 'page-recruit.php', '/研修生・インターン募集/' => 'page-intern.php', '/philosophy/' => 'page-policy.php', '/会社情報/' => 'page-company.php'];
    if (isset($custom[$p['path']])) { [$t, $d, $ld] = $SEO[$p['path']]; render($custom[$p['path']], $p['path'], $t, $d, 'page', [], $ld, $p['path'] === '/研修生・インターン募集/' ? '/wp-content/uploads/2021/05/img_8328-768x1024.jpg' : ''); continue; }
    if (trim($p['content']) === '') continue;
    if ($p['path'] === '/お問い合わせ・アクセス/') {
        $p['content'] = '<p><a class="cta-btn contact-btn" href="https://docs.google.com/forms/d/e/1FAIpQLSelZURBNqEjUpeC2rEVk9EZcH2DMYqiTGZFu5hr68k0C4zdHg/viewform" target="_blank" rel="noopener"><span>お問い合わせフォームへ進む</span><i aria-hidden="true">→</i></a></p>' . "\n\n" . $p['content'];
    }
    [$t, $d, $ld] = $SEO[$p['path']] ?? [$p['title'] . '｜hototo（ホトト）山梨', wp_trim_words($p['content'], 60), []];
    render('page.php', $p['path'], $t, $d, 'page', [$p], $ld);
}

// 投稿
foreach ($WP['posts'] as $p) {
    $d = wp_trim_words($p['excerpt'] ?: $p['content'], 60);
    render('single.php', $p['path'], $p['title'] . '｜hototo（ホトト）山梨', $d, 'single', [$p], [[
        '@type' => 'BlogPosting', 'headline' => $p['title'], 'datePublished' => str_replace(' ', 'T', $p['date']) . '+09:00',
        'image' => seo_img($p['thumb']), 'description' => $d, 'mainEntityOfPage' => seo_url($p['path']),
        'author' => ['@id' => SITE . '/#mizukami', '@type' => 'Person', 'name' => '水上篤'], 'publisher' => ['@id' => SITE . '/#org', '@type' => 'Organization', 'name' => '株式会社hototo']]]);
}

// キャリアマップ（WordPress にはないページ）
render('page-career.php', '/career/', 'ホトトで学べること｜20代の農業キャリアマップ（就農・独立・田舎で働く）｜山梨 hototo', '山梨の株式会社hototo（ホトト）で働いて身につくこと（農業・食と加工・お店の運営・建築と修理・仕組みづくり・小さな経営）と、20代からの将来マップ。社員として事業をつくる、業務委託で独立、提携して自分の事業、地元で独立。', 'page');

// 水上篤のプロフィール
render('page-mizukami.php', '/mizukami/', '水上篤（みずかみあつし）プロフィール｜hototo代表・山梨県立大学 客員教授・『農FIRE』著者', '水上篤のプロフィール。1978年山梨県山梨市生まれ。株式会社hototo代表取締役、山梨県立大学 メイカーズ学科 客員教授、著書『農FIRE』。C+A、Rafael Viñoly Architects（NY）を経て帰郷。講演・取材のご依頼、メディア向けプロフィール。', 'page', [], [seo_person()]);

// 農FIREを学ぶ・山梨で働く暮らす（検索から来る人の入口）
render('page-nofire.php', '/nofire/', '農FIREを学ぶ・実践するスクール｜著者 水上篤の現場で見学・研修（山梨）｜hototo', '『資金300万円で農FIRE』の著者・水上篤の現場で、農FIREを学び実践する。半日・1日見学（とらのまき付き）、年間メンバー、農業研修。農業で独立したい、田舎で自由に生きたい、農FIREのスクールや講座を探している方へ。山梨県山梨市。', 'page', [], [
  ['@type' => 'Course', 'name' => '農FIREを学ぶ・実践する（見学・年間メンバー）', 'description' => '『資金300万円で農FIRE』著者・水上篤の現場で、農業で経済的・精神的に自由になる考え方と仕組みを学ぶ。', 'inLanguage' => 'ja',
   'provider' => ['@type' => 'Organization', 'name' => '株式会社hototo', 'sameAs' => SITE . '/'],
   'offers' => [['@type' => 'Offer', 'category' => '見学・半日', 'price' => 8000, 'priceCurrency' => 'JPY'], ['@type' => 'Offer', 'category' => '見学・1日', 'price' => 20000, 'priceCurrency' => 'JPY'], ['@type' => 'Offer', 'category' => '年間メンバー', 'price' => 250000, 'priceCurrency' => 'JPY']],
   'hasCourseInstance' => ['@type' => 'CourseInstance', 'courseMode' => 'onsite', 'location' => ['@type' => 'Place', 'name' => '株式会社hototo', 'address' => HQ], 'instructor' => ['@type' => 'Person', 'name' => '水上篤']]],
], '/wp-content/uploads/book/nofire-cover.jpg');
render('page-iju.php', '/iju/', '山梨で農業の仕事・田舎暮らし｜未経験から研修・正社員・独立へ（寮費無料）｜hototo', '農業の仕事を探している、田舎に住みたい、人生を変えたい方へ。山梨の農業生産法人ホトトで、未経験から始める農業研修（寮費無料）、正社員（月給30万円〜）、業務委託での独立。東京から約2時間。代表 水上篤と一緒に働く。', 'page', [], [seo_intern()]);

// 世界の流れの中のホトト
render('page-trends.php', '/trends/', '世界の最先端を、日本式に山梨で実証する｜世界の流れの中のホトト｜修理する権利・ローカルなものづくり・里山・農FIRE・現代の百姓｜hototo', '直す・地域でつくる・小さく自由に生きる。修理する権利（Right to Repair）・サーキュラーエコノミー、分散型・ローカルなものづくり（Fab City／メイカームーブメント）、再生型農業と里山（Regenerative／SATOYAMA）、FIRE・ポストグロース、ポリワーク・ポートフォリオキャリア。世界の最先端の流れを、山梨のhototo（ホトト）と水上篤が日本式に実証しています。', 'page', [], [seo_person()]);

// 再生ラボ 1日ツアー
render('page-tour.php', '/lab/tour/', '再生ラボ 1日ツアー｜捨てられたものから、仕組みをつくる1日（山梨・定員6名）｜hototo（ホトト）', '『農FIRE』著者・水上篤が自分の車で案内する、山梨の1日ツアー。使われなくなった機械、空き家の古民家、捨てられる果物を直して、つなげて、商売と暮らしを回す現場をめぐります。塩山駅10:00集合、16:00解散。定員6名、参加費28,000円（税込・昼食・『とらのまき』付き）。', 'page', [], [['@context' => 'https://schema.org', '@type' => 'Product', 'name' => '再生ラボ 1日ツアー', 'description' => '水上篤が案内する、捨てられたものを直して使う現場をめぐる1日ツアー（定員6名・塩山駅集合）', 'brand' => ['@type' => 'Organization', 'name' => '株式会社hototo'], 'offers' => ['@type' => 'Offer', 'price' => 28000, 'priceCurrency' => 'JPY', 'availability' => 'https://schema.org/PreOrder', 'url' => SITE . '/lab/tour/']], seo_org()]);

// 中核メンバー募集
render('page-core.php', '/core/', '中核メンバー募集｜事業統括マネージャー（COO候補）・現場監督・社長補佐｜山梨の農業法人 hototo（ホトト）', '山梨の農業生産法人 株式会社hototo（ホトト）が、会社の中核を担う3職種を募集。事業統括マネージャー（COO候補）月額52万円、現場監督（施設・設備管理責任者）月額45万円、社長補佐（仕組み化推進担当）月額40万円。いずれも成果に応じたインセンティブあり。正社員または業務委託。', 'page', [], seo_core_jobs());

// 取材・メディアの方へ
render('page-press.php', '/press/', '取材・メディアの方へ｜山梨の農業法人 hototo（ホトト）・代表 水上篤への取材のご依頼', '山梨の農業生産法人 株式会社hototo（ホトト）と代表 水上篤（『資金300万円で農FIRE』著者・山梨県立大学 客員教授）への取材を受け付けています。テレビ・新聞・雑誌・WEB・ラジオ。写真・動画の貸し出しもご相談ください。', 'page', [], [seo_org(), seo_person()]);

// 英語の紹介ページ
$GLOBALS['LANG'] = 'en';
render('page-en.php', '/en/', 'hototo — Farming, Food and Craft in Yamanashi, Japan | Atsushi Mizukami', 'hototo is a small farming company in Yamanashi, at the foot of Mt. Fuji. Grape picking at Tsuchi to Mi vineyard, hōtō noodles at Kanjukuya near Lake Kawaguchi, restored old Japanese houses, and founder Atsushi Mizukami.', 'page', [], [seo_org(), seo_person()]);
$GLOBALS['LANG'] = 'ja';

// よくある質問
$faq = include "$THEME_DIR/inc/faq-data.php";
$faq_ld = ['@type' => 'FAQPage', 'mainEntity' => []];
foreach ($faq as $items) foreach ($items as [$q, $a]) $faq_ld['mainEntity'][] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
render('page-faq.php', '/faq/', 'よくある質問｜hototo（ホトト）採用・見学・講演について', '株式会社hototo（ホトト）によくある質問。未経験でも働けるか、給与と働き方、研修生の寮、独立、見学の料金と申し込み、会社・団体の見学、講演の依頼について。', 'page', [], [$faq_ld, seo_org()]);

// 見つからないページ（GitHub Pages は 404.html を出す）
render('page.php', '/404/', 'ページが見つかりません｜hototo（ホトト）', 'お探しのページは見つかりませんでした。', 'page',
  [['id' => 0, 'title' => 'ページが見つかりませんでした', 'path' => '/404/', 'date' => '', 'excerpt' => '', 'thumb' => '', 'cats' => [], 'tags' => [], 'parent' => 0,
    'content' => '<p>URLが変わったか、ページがなくなった可能性があります。</p><p><a href="' . home_url('/') . '">トップへ戻る</a> ／ <a href="' . home_url('/lab/') . '">見学・牧丘再生ラボ</a> ／ <a href="' . home_url('/アルバイト・正社員募集/') . '">採用</a></p>']]);
rename("$root/404/index.html", "$root/404.html"); @rmdir("$root/404");

// 見学・再生ラボのページに、インスタの動画を差し込む（data/instagram.txt）
$lab = file_get_contents("$root/lab/index.html");
$ig = hototo_ig_urls();
$igh = $ig ? '<section style="max-width: 1200px; margin: 0 auto; padding: 72px 24px; display: flex; flex-direction: column; gap: 28px"><div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 12px"><div><div style="font-family: \'JetBrains Mono\', monospace; font-size: 13px; color: #ff8a3d; letter-spacing: 0.12em">FIELD FILM ／ 現場の様子</div><h2 style="margin: 8px 0 0; font-size: 32px; font-weight: 900">見に来る前に、少しだけ。</h2></div><a href="https://www.instagram.com/atsushi_mizukami_hototo/" target="_blank" rel="noopener" style="color: #b9b8b2; font-size: 14px">Instagram でもっと見る →</a></div><div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; align-items: start">' . str_replace('class="ig-cell"', 'style="background:#fff;border-radius:8px;overflow:hidden"', hototo_ig_embeds(array_slice($ig, 0, 3))) . '</div></section>' : '';
file_put_contents("$root/lab/index.html", preg_replace('#<!-- IG:START -->.*?<!-- IG:END -->#s', '<!-- IG:START -->' . $igh . '<!-- IG:END -->', $lab));


// 旧URLに転送ページを置き、サイト内のリンクを新URLに書き換える
$ALLMOVE = $RENAME + $MOVED;
foreach ($ALLMOVE as $old => $new) {
    $to = SITE_REAL . $new;
    $f = "$root/" . trim($old, '/') . '/index.html';
    @mkdir(dirname($f), 0777, true);
    file_put_contents($f, '<!doctype html><html lang="ja"><head><meta charset="utf-8"><title>移動しました｜hototo</title>'
      . '<meta name="robots" content="noindex"><link rel="canonical" href="' . htmlspecialchars($to) . '">'
      . '<meta http-equiv="refresh" content="0; url=' . htmlspecialchars($to) . '"><script>location.replace(' . json_encode($to) . ')</script></head>'
      . '<body><p>このページは移動しました。<a href="' . htmlspecialchars($to) . '">新しいページへ</a></p></body></html>');
}
$enc = fn($u) => implode('/', array_map('rawurlencode', explode('/', $u)));
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $f) {
    $fn = (string)$f;
    if (substr($fn, -5) !== '.html' || preg_match('#/(src|build|tools|data|\.git)/#', $fn)) continue;
    $h = file_get_contents($fn); $o = $h;
    if (strpos($h, 'http-equiv="refresh"') !== false) continue;
    foreach ($ALLMOVE as $old => $new) foreach ([SITE_REAL . $old, $old] as $pre) {
        $h = str_replace('href="' . $pre . '"', 'href="' . (strpos($pre, 'http') === 0 ? SITE_REAL : '') . $new . '"', $h);
        $e = (strpos($pre, 'http') === 0 ? SITE_REAL : '') . $enc($old);
        $h = str_ireplace('href="' . $e . '"', 'href="' . (strpos($pre, 'http') === 0 ? SITE_REAL : '') . $new . '"', $h);
    }
    if ($h !== $o) file_put_contents($fn, $h);
}

// サイトマップ（見学・再生ラボは手書きのページなので足す）
$SITEMAP['/lab/'] = '0.9';
seo_sitemap($root, $SITEMAP);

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
