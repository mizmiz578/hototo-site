<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav>
  <div class="brand">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo_horizontal.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
    </a>
    <div class="brand-tag">Adjust × Implement · for Local</div>
  </div>

  <div class="menu">
    <?php
    if ( has_nav_menu( 'primary' ) ) {
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'menu-list',
            'fallback_cb'    => false,
            'depth'          => 1,
            'items_wrap'     => '%3$s',
        ) );
    } else {
        // メニュー未設定時のフォールバック（新コンセプト準拠）
        echo '<a href="' . esc_url( home_url( '/#manifesto' ) ) . '">Manifesto</a>';
        echo '<a href="' . esc_url( home_url( '/#domains' ) ) . '">Domains</a>';
        echo '<a href="' . esc_url( home_url( '/#realism' ) ) . '">Realism</a>';
        echo '<a href="' . esc_url( home_url( '/#practices' ) ) . '">Practices</a>';
        echo '<a href="' . esc_url( home_url( '/hototo/' ) ) . '">About</a>';
        echo '<a href="' . esc_url( home_url( '/#words' ) ) . '">Words</a>';
    }
    ?>
  </div>

  <div class="nav-side">
    <?php if ( ( $GLOBALS['LANG'] ?? 'ja' ) === 'en' ) : ?><a class="nav-lang" href="<?php echo esc_url( home_url( '/' ) ); ?>" lang="ja">日本語</a><?php else : ?><a class="nav-lang" href="<?php echo esc_url( home_url( '/en/' ) ); ?>" lang="en">EN</a><?php endif; ?>
    <a href="<?php echo esc_url( home_url( '/お問い合わせ・アクセス/' ) ); ?>" class="nav-contact"><span>お問い合わせ</span><i aria-hidden="true">→</i></a>
    <button class="nav-burger" type="button" aria-label="メニューを開く" aria-expanded="false" aria-controls="nav-sheet"><span></span><span></span></button>
  </div>
</nav>

<div class="nav-sheet" id="nav-sheet" hidden>
  <div class="nav-sheet-in">
    <div class="nav-sheet-label">MENU</div>
    <div class="nav-sheet-list"><?php if ( function_exists( 'hototo_mobile_menu' ) ) hototo_mobile_menu(); ?></div>
    <div class="nav-sheet-foot">hototo ／ 山梨県山梨市牧丘町</div>
  </div>
</div>
