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
    <span class="lang">JP / EN</span>
    <a href="<?php echo esc_url( home_url( '/#join' ) ); ?>" class="join">Join Us →</a>
  </div>
</nav>
