<?php
/**
 * hototo theme functions
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ============================================================
   THEME SETUP
   ============================================================ */
function hototo_setup() {
    // タイトルタグをWPに任せる
    add_theme_support( 'title-tag' );

    // アイキャッチ画像
    add_theme_support( 'post-thumbnails' );

    // HTML5マークアップ
    add_theme_support( 'html5', array(
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
    ) );

    // メニュー登録
    register_nav_menus( array(
        'primary'           => 'メインナビゲーション',
        'footer_about'      => 'フッター: ABOUT',
        'footer_domains'    => 'フッター: DOMAINS',
        'footer_voice'      => 'フッター: WORDS',
        'footer_join'       => 'フッター: JOIN',
    ) );

    // 画像サイズ追加
    add_image_size( 'hototo-card', 800, 1000, true );
    add_image_size( 'hototo-wide', 1200, 800, true );
}
add_action( 'after_setup_theme', 'hototo_setup' );

/* ============================================================
   FAVICON 出力（テーマ同梱のファビコンを各サイズで出力）
   ============================================================ */
function hototo_output_favicons() {
    $base = get_template_directory_uri() . '/assets/favicons';
    ?>
    <link rel="icon" type="image/x-icon" href="<?php echo esc_url( $base . '/favicon.ico' ); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( $base . '/favicon_16.png' ); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( $base . '/favicon_32.png' ); ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?php echo esc_url( $base . '/favicon_48.png' ); ?>">
    <link rel="icon" type="image/png" sizes="96x96" href="<?php echo esc_url( $base . '/favicon_96.png' ); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo esc_url( $base . '/favicon_192.png' ); ?>">
    <link rel="icon" type="image/png" sizes="512x512" href="<?php echo esc_url( $base . '/favicon_512.png' ); ?>">
    <link rel="apple-touch-icon" sizes="152x152" href="<?php echo esc_url( $base . '/favicon_152.png' ); ?>">
    <link rel="apple-touch-icon" sizes="167x167" href="<?php echo esc_url( $base . '/favicon_167.png' ); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $base . '/apple-touch-icon.png' ); ?>">
    <meta name="theme-color" content="#D85A1F">
    <meta name="msapplication-TileColor" content="#D85A1F">
    <?php
}
add_action( 'wp_head', 'hototo_output_favicons', 5 );

/**
 * WordPress標準のサイトアイコン機能との競合回避
 * （管理画面で別のアイコンが設定されている場合、テーマ側を優先する）
 */
function hototo_remove_default_site_icon() {
    remove_action( 'wp_head', 'wp_site_icon', 99 );
}
add_action( 'init', 'hototo_remove_default_site_icon' );

/* ============================================================
   ENQUEUE STYLES & SCRIPTS
   ============================================================ */
function hototo_enqueue_assets() {
    $version = wp_get_theme()->get( 'Version' );

    // Google Fonts
    wp_enqueue_style(
        'hototo-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,300;1,9..144,400;1,9..144,500&family=Shippori+Mincho+B1:wght@400;500;600;700;800&family=Zen+Kaku+Gothic+New:wght@300;400;500;700&family=DM+Mono:wght@400;500&display=swap',
        array(),
        null
    );

    // Main CSS
    wp_enqueue_style(
        'hototo-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        $version
    );

    // WP本体のstyle.css（テーマ識別用）
    wp_enqueue_style( 'hototo-style', get_stylesheet_uri(), array(), $version );

    // Main JS
    wp_enqueue_script(
        'hototo-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        $version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'hototo_enqueue_assets' );

/* ============================================================
   CUSTOMIZER (管理画面でテーマ要素を編集できるようにする)
   ============================================================ */
function hototo_customize_register( $wp_customize ) {

    // ── HEROセクション ──
    $wp_customize->add_section( 'hototo_hero', array(
        'title'    => 'HEROセクション',
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'hototo_hero_title', array(
        'default'           => 'ローカルにアジャストして、実装する。',
        'sanitize_callback' => 'wp_kses_post',
    ) );
    $wp_customize->add_control( 'hototo_hero_title', array(
        'label'   => 'メインキャッチコピー',
        'section' => 'hototo_hero',
        'type'    => 'textarea',
    ) );

    $wp_customize->add_setting( 'hototo_hero_subtitle', array(
        'default'           => 'We adjust to local conditions, then build solutions on the ground. Education, energy, machines, food, people — all locally made, in Yamanashi.',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'hototo_hero_subtitle', array(
        'label'   => '英文サブタイトル',
        'section' => 'hototo_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'hototo_hero_byline', array(
        'default'           => 'ホトトは、山梨という土地に必要なものを <strong>その土地でつくる</strong> ローカル・ソリューション・カンパニーです。教育も、エネルギーも、機械も、食も、そして<strong>人材も</strong>。地域の文脈にアジャストして、現場で実装する。それが私たちの仕事です。',
        'sanitize_callback' => 'wp_kses_post',
    ) );
    $wp_customize->add_control( 'hototo_hero_byline', array(
        'label'   => '紹介文',
        'section' => 'hototo_hero',
        'type'    => 'textarea',
    ) );

    // ── WHAT WE MAKE 数値 ──
    $wp_customize->add_section( 'hototo_make', array(
        'title'    => 'What We Make 数値',
        'priority' => 31,
    ) );

    $make_fields = array(
        'grapes' => array( 'label' => 'ぶどう園に来る人',     'default' => '2',     'unit' => '万人 / 年' ),
        'builds' => array( 'label' => 'セルフビルド建物', 'default' => '12',    'unit' => '棟' ),
        'shops'  => array( 'label' => '直営店舗数',       'default' => '4',     'unit' => '店舗' ),
        'taught' => array( 'label' => '育てた人材数',     'default' => '1,000', 'unit' => '+ 人' ),
    );
    foreach ( $make_fields as $key => $f ) {
        $wp_customize->add_setting( "hototo_make_{$key}_num", array(
            'default'           => $f['default'],
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( "hototo_make_{$key}_num", array(
            'label'   => $f['label'] . ' (数値)',
            'section' => 'hototo_make',
            'type'    => 'text',
        ) );

        $wp_customize->add_setting( "hototo_make_{$key}_unit", array(
            'default'           => $f['unit'],
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( "hototo_make_{$key}_unit", array(
            'label'   => $f['label'] . ' (単位)',
            'section' => 'hototo_make',
            'type'    => 'text',
        ) );
    }

    // ── ヒーロー動画URL ──
    $wp_customize->add_section( 'hototo_media', array(
        'title'    => 'メディア設定',
        'priority' => 32,
    ) );
    $wp_customize->add_setting( 'hototo_drone_video', array(
        'default'           => 'https://hototo.jp/wp-content/uploads/2022/06/DJI_0010_4_1.mp4',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'hototo_drone_video', array(
        'label'       => 'ドローン動画URL',
        'section'     => 'hototo_media',
        'type'        => 'url',
        'description' => 'ヒーローセクションで使用される動画URL',
    ) );

    $wp_customize->add_setting( 'hototo_note_url', array(
        'default'           => 'https://note.com/hototomizukami',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'hototo_note_url', array(
        'label'   => 'note.com URL',
        'section' => 'hototo_media',
        'type'    => 'url',
    ) );
}
add_action( 'customize_register', 'hototo_customize_register' );

/* ============================================================
   ヘルパー関数
   ============================================================ */
function hototo_option( $key, $default = '' ) {
    return get_theme_mod( $key, $default );
}

/**
 * 抜粋を指定文字数で取得
 */
function hototo_excerpt( $length = 80 ) {
    $excerpt = get_the_excerpt();
    if ( mb_strlen( $excerpt ) > $length ) {
        $excerpt = mb_substr( $excerpt, 0, $length ) . '…';
    }
    return $excerpt;
}

/**
 * カテゴリの最初の1つを取得
 */
function hototo_first_category() {
    $cats = get_the_category();
    return ! empty( $cats ) ? $cats[0] : null;
}

/* ============================================================
   インクルード
   ============================================================ */
require_once get_template_directory() . '/inc/note-rss.php';
