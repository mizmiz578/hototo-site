<?php
// WordPress の関数を、静的書き出し用に最小限だけ用意する
define('ABSPATH', __DIR__);
define('HOUR_IN_SECONDS', 3600);
$GLOBALS['HB'] = getenv('BASE') !== false ? getenv('BASE') : '';
$GLOBALS['THEME_DIR'] = dirname(__DIR__) . '/src/hototo-theme';
function add_action(...$a) {} function add_filter(...$a) {} function remove_action(...$a) {}
function add_theme_support(...$a) {} function register_nav_menus(...$a) {} function load_theme_textdomain(...$a) {}
function __($s) { return $s; } function _e($s) { echo $s; } function translate($s) { return $s; }
function esc_url($u) { return htmlspecialchars((string)$u, ENT_QUOTES); }
function esc_html($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function esc_attr($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function wp_kses_post($s) { return $s; }
function home_url($p = '') { return $GLOBALS['HB'] . ($p === '' ? '/' : $p); }
function get_template_directory_uri() { return $GLOBALS['HB'] . '/assets/theme'; }
function get_stylesheet_uri() { return $GLOBALS['HB'] . '/assets/theme/style.css'; }
function get_template_directory() { return $GLOBALS['THEME_DIR']; }
function get_theme_mod($k, $d = '') { return $d; }
function language_attributes() { echo 'lang="' . ($GLOBALS['LANG'] ?? 'ja') . '"'; }
function bloginfo($k = '') { echo $k === 'charset' ? 'UTF-8' : 'hototo'; }
function body_class() { echo 'class="' . esc_attr($GLOBALS['BODY_CLASS'] ?? '') . '"'; }
function wp_body_open() {}
function has_nav_menu($l) { return $l === 'primary'; }
// ヘッダーのメニュー（旧サイトの WordPress のメニューと同じ並び）
$GLOBALS['PRIMARY_MENU'] = [
  ['TOP', '/', 'HOME'], ['事業内容・PJ', '/philosophy/', 'BUSINESS'], ['hototoについて', [
    ['hototoについて', '/hototo/', '会社の考え方・動画・写真'],
    ['代表 水上篤', '/mizukami/', 'プロフィール・著書・講演'],
    ['掲載・出演', '/mizukami/#media', '雑誌・テレビ・ラジオ'],
    ['取材・メディアの方へ', '/press/', '取材のネタ・基本情報'],
    ['世界の流れの中のホトト', '/trends/', '修理・里山・小さく自由に生きる'],
    ['よくある質問', '/faq/', '採用・見学・講演'],
  ], 'ABOUT'],
  ['掲載コラム', '/掲載コラム（農業ビジネスなど）/', 'COLUMN'],
  ['採用', [
    ['中核メンバー募集', '/core/', 'COO候補・現場監督・社長補佐 月額40〜52万円'],
    ['アルバイト・正社員募集', '/アルバイト・正社員募集/', '正社員 月給30万円〜・業務委託・アルバイト'],
    ['研修生・インターン募集', '/研修生・インターン募集/', '15日〜1年・寮費無料'],
    ['ホトトで学べること', '/career/', '20代のキャリアマップ・独立や提携も'],
    ['山梨で働く・暮らす', '/iju/', '農業の仕事・田舎暮らし・移住'],
    ['農FIREを学ぶ', '/nofire/', '著者 水上篤の現場で見学・実践'],
  ], 'JOIN'],
  ['見学・再生ラボ', '/lab/', 'LAB'], ['会社情報', '/会社情報/', 'COMPANY'],
];
function hototo_is_cur($u) { if (strpos($u, '#') !== false) return false; return trim($GLOBALS['OUT_PATH'] ?? '', '/') === trim($u, '/'); }
function wp_nav_menu($a = []) {
    if (($a['theme_location'] ?? '') !== 'primary') return;
    foreach ($GLOBALS['PRIMARY_MENU'] as $i => [$t, $u, $en]) {
        $no = sprintf('%02d', $i + 1);
        if (is_array($u)) {
            $cur = array_filter($u, fn($c) => hototo_is_cur($c[1])) ? ' is-current' : '';
            echo '<div class="m-drop' . $cur . '"><button class="m-item" type="button" aria-haspopup="true"><span class="m-no">' . $no . '</span><span class="m-t">' . esc_html($t) . '</span><i class="m-caret" aria-hidden="true"></i></button><div class="m-panel">';
            foreach ($u as [$ct, $cu, $cd]) echo '<a href="' . esc_url(home_url($cu)) . '"' . (hototo_is_cur($cu) ? ' class="is-current"' : '') . '><b>' . esc_html($ct) . '</b><small>' . esc_html($cd) . '</small></a>';
            echo "</div></div>\n";
            continue;
        }
        $cls = 'm-item' . ($u === '/lab/' ? ' m-lab' : '') . (hototo_is_cur($u) ? ' is-current' : '');
        echo '<a class="' . $cls . '" href="' . esc_url(home_url($u)) . '"><span class="m-no">' . $no . '</span><span class="m-t">' . esc_html($t) . '</span>' . ($u === '/lab/' ? '<sup>NEW</sup>' : '') . "</a>\n";
    }
}
// スマホ用の全画面メニュー
function hototo_mobile_menu() {
    $n = 0;
    foreach ($GLOBALS['PRIMARY_MENU'] as [$t, $u, $en]) {
        $items = is_array($u) ? $u : [[$t, $u, '']];
        foreach ($items as [$ct, $cu]) {
            $n++;
            echo '<a href="' . esc_url(home_url($cu)) . '"' . (hototo_is_cur($cu) ? ' class="is-current"' : '') . '><span>' . sprintf('%02d', $n) . '</span>' . esc_html($ct) . "</a>\n";
        }
    }
    echo '<a href="' . esc_url(home_url('/お問い合わせ・アクセス/')) . '"><span>' . sprintf('%02d', $n + 1) . "</span>お問い合わせ・アクセス</a>\n";
}

// インスタの動画・投稿（data/instagram.txt）
function hototo_ig_urls($max = 6) {
    $f = dirname(__DIR__) . '/data/instagram.txt';
    if (!is_file($f)) return [];
    $u = array_filter(array_map('trim', file($f)), fn($l) => preg_match('#^https://(www\.)?instagram\.com/(p|reel|reels|tv)/[\w-]+#', $l));
    return array_slice(array_values(array_map(fn($l) => rtrim(preg_replace('#[?\#].*$#', '', $l), '/') . '/', $u)), 0, $max);
}
function hototo_ig_embeds($urls) {
    $h = '';
    foreach ($urls as $u) $h .= '<div class="ig-cell"><blockquote class="instagram-media" data-instgrm-permalink="' . esc_attr($u) . '?utm_source=ig_embed" data-instgrm-version="14" style="margin:0;max-width:540px;min-width:0;width:100%;border:0;border-radius:10px"><a href="' . esc_attr($u) . '" target="_blank" rel="noopener">Instagramで見る</a></blockquote></div>';
    return $h . '<script async src="https://www.instagram.com/embed.js"></script>';
}
function hototo_ig_section() {
    $urls = hototo_ig_urls();
    if (!$urls) return;
    echo '<section class="ig-sec" id="film"><div class="ig-head reveal"><div class="label"><span class="num">—</span> &nbsp; FIELD FILM</div>'
       . '<h2 class="h-display">現場は、<span class="shu">動いている。</span><em>From Atsushi Mizukami\'s Instagram.</em></h2>'
       . '<a class="view-all" href="https://www.instagram.com/atsushi_mizukami_hototo/" target="_blank" rel="noopener">INSTAGRAM でもっと見る →</a></div>'
       . '<div class="ig-grid">' . hototo_ig_embeds($urls) . "</div></section>\n";
}

function wp_get_theme() { return new class { function get($k) { return '2.5.1'; } }; }
function wp_head() {
    hototo_output_favicons();
    // CSS が変わるたびに番号を変えて、ブラウザに古いデザインを使わせない
    $v = substr(md5_file($GLOBALS['THEME_DIR'] . '/assets/css/main.css'), 0, 8);
    echo '<title>' . esc_html($GLOBALS['PAGE_TITLE']) . "</title>\n";
    echo '<meta name="description" content="' . esc_attr($GLOBALS['PAGE_DESC']) . "\">\n";
    if (function_exists('seo_head')) echo seo_head();
    echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,300;1,9..144,400;1,9..144,500&amp;family=Shippori+Mincho+B1:wght@400;500;600;700;800&amp;family=Zen+Kaku+Gothic+New:wght@300;400;500;700&amp;family=DM+Mono:wght@400;500&amp;display=swap">' . "\n";
    echo '<link rel="stylesheet" href="' . get_template_directory_uri() . "/assets/css/main.css?v=$v\">\n";
}
function wp_footer() { $v = substr(md5_file($GLOBALS['THEME_DIR'] . '/assets/js/main.js'), 0, 8); echo '<script src="' . get_template_directory_uri() . '/assets/js/main.js?v=' . $v . '"></script>' . "\n"; }
function get_header() { include $GLOBALS['THEME_DIR'] . '/header.php'; }
function get_footer() { include $GLOBALS['THEME_DIR'] . '/footer.php'; }
// note.com の記事は data/note.json から読む（GitHub Actions が毎日更新）
function hototo_fetch_note_rss($u = '', $n = 6) {
    $f = dirname(__DIR__) . '/data/note.json';
    if (!is_file($f)) return false;
    $items = json_decode(file_get_contents($f), true);
    return $items ? array_slice($items, 0, $n) : false;
}

// ---- 記事・固定ページ（data/wp.json：WordPress のエクスポートから作ったデータ）----
$GLOBALS['WP'] = json_decode(file_get_contents(dirname(__DIR__) . '/data/wp.json'), true);
$GLOBALS['BY_ID'] = [];
foreach (['pages', 'posts'] as $k) foreach ($GLOBALS['WP'][$k] as $p) $GLOBALS['BY_ID'][$p['id']] = $p;
$GLOBALS['CUR'] = null; $GLOBALS['LOOP'] = [];
function _p($id = null) { return $id === null ? $GLOBALS['CUR'] : ($GLOBALS['BY_ID'][is_object($id) ? $id->ID : $id] ?? null); }
function _wpobj($p) { $o = new stdClass; $o->ID = $p['id']; $o->post_title = $p['title']; return $o; }
function get_posts($a = []) {
    $n = $a['numberposts'] ?? 5; $need_thumb = !empty($a['meta_query']);
    $r = [];
    foreach ($GLOBALS['WP']['posts'] as $p) { if ($need_thumb && !$p['thumb']) continue; $r[] = _wpobj($p); if (count($r) >= $n) break; }
    return $r;
}
function get_the_title($id = null) { return _p($id)['title'] ?? ''; }
function the_title() { echo esc_html(get_the_title()); }
function get_permalink($id = null) { return $GLOBALS['HB'] . (_p($id)['path'] ?? '/'); }
function the_permalink() { echo esc_url(get_permalink()); }
function get_the_date($f = 'Y.m.d', $id = null) { $d = _p($id)['date'] ?? ''; return $d ? date($f, strtotime($d)) : ''; }
function get_the_post_thumbnail_url($id = null, $size = '') { return _p($id)['thumb'] ?? ''; }
function has_post_thumbnail($id = null) { return !empty(_p($id)['thumb']); }
function the_post_thumbnail($size = '') { $u = get_the_post_thumbnail_url(); if ($u) echo '<img src="' . esc_url($u) . '" alt="' . esc_attr(get_the_title()) . '">'; }
function get_the_excerpt($id = null) { $p = _p($id); if (!$p) return ''; return $p['excerpt'] ?: wp_strip_all_tags($p['content']); }
function wp_strip_all_tags($s) { return trim(preg_replace('/\s+/u', ' ', strip_tags($s))); }
function wp_trim_words($s, $n = 55) { $s = wp_strip_all_tags($s); return mb_strlen($s) > $n * 2 ? mb_substr($s, 0, $n * 2) . '…' : $s; }
function get_the_category($id = null) { return array_map(fn($c) => (object)$c, _p($id)['cats'] ?? []); }
function get_the_tags($id = null) { $t = _p($id)['tags'] ?? []; return $t ? array_map(fn($c) => (object)($c + ['term_id' => 0]), $t) : false; }
function get_tag_link($id) { return '#'; }
function previous_post_link(...$a) {} function next_post_link(...$a) {}
function have_posts() { return !empty($GLOBALS['LOOP']); }
function the_post() { $GLOBALS['CUR'] = array_shift($GLOBALS['LOOP']); }
function the_content() { echo wpautop_lite(_p()['content'] ?? ''); }
function wpautop_lite($s) {
    // 段落タグのない文章を <p> で包む（WordPress の自動整形の簡易版）
    $blocks = preg_split("/\n\s*\n/u", trim($s));
    return implode("\n", array_map(function ($b) {
        $b = trim($b);
        if ($b === '' ) return '';
        if (preg_match('/^<(h\d|figure|img|ul|ol|table|div|p|blockquote|iframe|hr|section)/i', $b)) return $b;
        return '<p>' . nl2br($b) . '</p>';
    }, $blocks));
}
