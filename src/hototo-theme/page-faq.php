<?php
/**
 * Template Name: よくある質問 (FAQ)
 */
get_header();
$faq = include __DIR__ . '/inc/faq-data.php';
?>
<main class="faq">
<section class="co-hero">
  <div class="rc">
    <div class="rc-eyebrow"><span class="dot"></span>FAQ · よくある質問</div>
    <h1 class="co-h1">よくある<span class="shu">質問</span></h1>
    <p class="co-lead">働くこと、見学、講演について、よく聞かれることをまとめました。ここにないことは、お問い合わせからどうぞ。</p>
  </div>
</section>
<section class="rc-sec">
  <div class="rc">
    <?php $i = 0; foreach ( $faq as $cat => $items ) : $i++; ?>
    <div class="fq-cat">
      <div class="rc-label"><b><?php echo sprintf( '%02d', $i ); ?></b> &nbsp; <?php echo esc_html( $cat ); ?></div>
      <div class="fq-list">
        <?php foreach ( $items as $qa ) : ?>
        <details>
          <summary><span class="q">Q</span><h3 class="fq-q"><?php echo esc_html( $qa[0] ); ?></h3><i aria-hidden="true"></i></summary>
          <p><span class="a">A</span><?php echo esc_html( $qa[1] ); ?></p>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<section class="rc-cta">
  <div class="rc">
    <h2 class="rc-h2">ほかに、<span class="shu">知りたいこと</span>は？</h2>
    <div class="pol-links">
      <a class="mail" href="<?php echo esc_url( home_url( '/お問い合わせ・アクセス/' ) ); ?>">お問い合わせ →</a>
      <a class="mail" href="<?php echo esc_url( home_url( '/career/' ) ); ?>">キャリアマップ →</a>
      <a class="mail" href="<?php echo esc_url( home_url( '/lab/' ) ); ?>">見学・再生ラボ →</a>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
