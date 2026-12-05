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
function language_attributes() { echo 'lang="ja"'; }
function bloginfo($k = '') { echo $k === 'charset' ? 'UTF-8' : 'hototo'; }
function body_class() { echo 'class="' . esc_attr($GLOBALS['BODY_CLASS'] ?? '') . '"'; }
function wp_body_open() {}
function has_nav_menu($l) { return false; }
function wp_nav_menu($a = []) {}
function get_posts($a = []) { return []; }
function wp_get_theme() { return new class { function get($k) { return '2.5.1'; } }; }
function wp_head() {
    hototo_output_favicons();
    $v = '2.5.1';
    echo '<title>' . esc_html($GLOBALS['PAGE_TITLE']) . "</title>\n";
    echo '<meta name="description" content="' . esc_attr($GLOBALS['PAGE_DESC']) . "\">\n";
    echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,300;1,9..144,400;1,9..144,500&amp;family=Shippori+Mincho+B1:wght@400;500;600;700;800&amp;family=Zen+Kaku+Gothic+New:wght@300;400;500;700&amp;family=DM+Mono:wght@400;500&amp;display=swap">' . "\n";
    echo '<link rel="stylesheet" href="' . get_template_directory_uri() . "/assets/css/main.css?v=$v\">\n";
}
function wp_footer() { echo '<script src="' . get_template_directory_uri() . '/assets/js/main.js?v=2.5.1"></script>' . "\n"; }
function get_header() { include $GLOBALS['THEME_DIR'] . '/header.php'; }
function get_footer() { include $GLOBALS['THEME_DIR'] . '/footer.php'; }
// note.com の記事は data/note.json から読む（GitHub Actions が毎日更新）
function hototo_fetch_note_rss($u = '', $n = 6) {
    $f = dirname(__DIR__) . '/data/note.json';
    if (!is_file($f)) return false;
    $items = json_decode(file_get_contents($f), true);
    return $items ? array_slice($items, 0, $n) : false;
}
