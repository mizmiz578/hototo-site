<?php
/**
 * Note.com RSS フィード統合
 *
 * note.com の RSS を WordPress 標準の fetch_feed() で取得して表示する。
 * キャッシュは1時間（WordPress側で自動管理される）。
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * note.com の RSS から記事一覧を取得
 *
 * @param string $rss_url  RSSフィードのURL（例: https://note.com/hototomizukami/rss）
 * @param int    $count    取得する記事数
 * @return array|false     記事配列、または取得失敗時 false
 */
function hototo_fetch_note_rss( $rss_url = '', $count = 6 ) {

    if ( empty( $rss_url ) ) {
        $rss_url = hototo_option( 'hototo_note_rss_url', 'https://note.com/hototomizukami/rss' );
    }

    // include the SimplePie functions
    if ( ! function_exists( 'fetch_feed' ) ) {
        require_once ABSPATH . WPINC . '/feed.php';
    }

    // RSSの取得（WordPressが自動で1時間キャッシュ）
    $feed = fetch_feed( $rss_url );

    if ( is_wp_error( $feed ) ) {
        return false;
    }

    $max_items = $feed->get_item_quantity( $count );
    $rss_items = $feed->get_items( 0, $max_items );

    if ( empty( $rss_items ) ) {
        return false;
    }

    $items = array();

    foreach ( $rss_items as $item ) {
        // サムネイル画像を取得（複数のパターンに対応）
        $thumbnail = '';

        // パターン1: media:thumbnail
        $media_thumbnail = $item->get_item_tags( 'http://search.yahoo.com/mrss/', 'thumbnail' );
        if ( ! empty( $media_thumbnail[0]['attribs']['']['url'] ) ) {
            $thumbnail = $media_thumbnail[0]['attribs']['']['url'];
        }

        // パターン2: enclosure
        if ( empty( $thumbnail ) ) {
            $enclosure = $item->get_enclosure();
            if ( $enclosure ) {
                $thumbnail = $enclosure->get_link();
            }
        }

        // パターン3: 本文中のimgタグ
        if ( empty( $thumbnail ) ) {
            $content = $item->get_description();
            if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $matches ) ) {
                $thumbnail = $matches[1];
            }
        }

        // 抜粋（HTMLタグ除去・短縮）
        $description = $item->get_description();
        $description = wp_strip_all_tags( $description );
        $description = preg_replace( '/\s+/', ' ', $description );
        if ( mb_strlen( $description ) > 100 ) {
            $description = mb_substr( $description, 0, 100 ) . '…';
        }

        $items[] = array(
            'title'       => esc_html( $item->get_title() ),
            'link'        => esc_url( $item->get_permalink() ),
            'date'        => $item->get_date( 'Y.m.d' ),
            'date_full'   => $item->get_date( 'Y年m月d日' ),
            'description' => $description,
            'thumbnail'   => esc_url( $thumbnail ),
            'author'      => esc_html( $item->get_author() ? $item->get_author()->get_name() : '水上篤' ),
        );
    }

    return $items;
}

/**
 * RSSのキャッシュ時間を1時間に設定
 */
function hototo_set_feed_cache_lifetime( $seconds ) {
    return HOUR_IN_SECONDS;
}
add_filter( 'wp_feed_cache_transient_lifetime', 'hototo_set_feed_cache_lifetime' );

/**
 * カスタマイザーに note の設定項目を追加
 */
function hototo_note_customize_register( $wp_customize ) {
    $wp_customize->add_setting( 'hototo_note_rss_url', array(
        'default'           => 'https://note.com/hototomizukami/rss',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'hototo_note_rss_url', array(
        'label'       => 'note.com RSS URL',
        'description' => '水上篤さんのnote.com RSS フィードのURL',
        'section'     => 'hototo_media',
        'type'        => 'url',
    ) );

    $wp_customize->add_setting( 'hototo_note_count', array(
        'default'           => 6,
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'hototo_note_count', array(
        'label'       => 'note 記事の表示件数',
        'description' => 'WORDSセクションに表示するnote記事数（推奨：6件）',
        'section'     => 'hototo_media',
        'type'        => 'number',
        'input_attrs' => array( 'min' => 1, 'max' => 20, 'step' => 1 ),
    ) );
}
add_action( 'customize_register', 'hototo_note_customize_register' );

/**
 * 管理画面に「noteフィード再取得」ボタンを追加
 */
function hototo_admin_clear_feed_cache() {
    if ( isset( $_GET['hototo_clear_note_cache'] ) && current_user_can( 'manage_options' ) ) {
        if ( wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'hototo_clear_cache' ) ) {
            // SimplePieのトランジェントキャッシュを削除
            global $wpdb;
            $wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '%feed_%'" );
            $wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '%_transient_feed_%'" );

            wp_redirect( admin_url( 'options-general.php?page=hototo-note&cleared=1' ) );
            exit;
        }
    }
}
add_action( 'admin_init', 'hototo_admin_clear_feed_cache' );

function hototo_admin_menu() {
    add_options_page(
        'hototo: note連携',
        'hototo / note',
        'manage_options',
        'hototo-note',
        'hototo_admin_note_page'
    );
}
add_action( 'admin_menu', 'hototo_admin_menu' );

function hototo_admin_note_page() {
    $rss_url = hototo_option( 'hototo_note_rss_url', 'https://note.com/hototomizukami/rss' );
    $clear_url = wp_nonce_url(
        admin_url( 'options-general.php?page=hototo-note&hototo_clear_note_cache=1' ),
        'hototo_clear_cache'
    );

    $items = hototo_fetch_note_rss( $rss_url, 10 );
    ?>
    <div class="wrap">
        <h1>hototo / note 連携</h1>

        <?php if ( isset( $_GET['cleared'] ) ) : ?>
            <div class="notice notice-success is-dismissible"><p>キャッシュをクリアしました。</p></div>
        <?php endif; ?>

        <h2>現在の設定</h2>
        <p><strong>RSS URL:</strong> <code><?php echo esc_html( $rss_url ); ?></code></p>
        <p>※ 変更は「外観 → カスタマイズ → メディア設定」から行えます。</p>

        <h2>キャッシュ管理</h2>
        <p>noteのRSSは<strong>1時間ごとに自動更新</strong>されます。すぐに反映したい場合は下のボタンを押してください。</p>
        <p><a href="<?php echo esc_url( $clear_url ); ?>" class="button button-primary">キャッシュをクリアして再取得</a></p>

        <h2>取得状況プレビュー（最新10件）</h2>
        <?php if ( $items && ! empty( $items ) ) : ?>
            <p style="color: green;">✅ note.com から正常に取得できています（<?php echo count( $items ); ?>件）</p>
            <table class="wp-list-table widefat striped">
                <thead>
                    <tr>
                        <th width="100">公開日</th>
                        <th>タイトル</th>
                        <th width="80">サムネイル</th>
                        <th width="80">リンク</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ( $items as $item ) : ?>
                    <tr>
                        <td><?php echo esc_html( $item['date'] ); ?></td>
                        <td><strong><?php echo esc_html( $item['title'] ); ?></strong><br>
                            <small style="color: #666;"><?php echo esc_html( $item['description'] ); ?></small></td>
                        <td><?php if ( $item['thumbnail'] ) : ?>
                            <img src="<?php echo esc_url( $item['thumbnail'] ); ?>" style="max-width: 60px; height: auto;">
                        <?php else : ?>—<?php endif; ?></td>
                        <td><a href="<?php echo esc_url( $item['link'] ); ?>" target="_blank">開く →</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p style="color: red;">❌ note.com からの取得に失敗しています。RSS URLを確認してください。</p>
        <?php endif; ?>
    </div>
    <?php
}
