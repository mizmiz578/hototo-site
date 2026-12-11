<?php
/**
 * Template Name: 取材・メディアの方へ (Press)
 */
get_header();
$form = 'https://docs.google.com/forms/d/e/1FAIpQLSelZURBNqEjUpeC2rEVk9EZcH2DMYqiTGZFu5hr68k0C4zdHg/viewform';
?>

<main class="press">

<section class="co-hero pr-hero">
  <div class="rc">
    <div class="rc-eyebrow"><span class="dot"></span>PRESS · 取材・メディアの方へ</div>
    <h1 class="co-h1">取材を、<br><span class="shu">受け付けています</span>。</h1>
    <p class="co-lead">山梨の農業生産法人 株式会社hototo（ホトト）と代表 水上篤への取材を受け付けています。テレビ、新聞、雑誌、WEB、ラジオなど、媒体は問いません。写真・動画の貸し出しもご相談ください。</p>
  </div>
</section>

<section class="rc-cta">
  <div class="rc">
    <div class="rc-label" style="color: rgba(244,238,224,.6)"><b>—</b> &nbsp; CONTACT</div>
    <h2 class="rc-h2">取材のご依頼は、<span class="shu">こちら</span>へ。</h2>
    <p>お問い合わせフォームで「取材・講演のご依頼」を選び、媒体名・企画の内容・希望の日程をお書きください。メール（info@hototo.jp）、電話（0553-37-1265）でも受け付けています。</p>
    <div class="pol-links">
      <a class="mail" href="<?php echo esc_url( $form ); ?>" target="_blank" rel="noopener">取材を申し込む →</a>
      <a class="mail" href="mailto:info@hototo.jp">info@hototo.jp →</a>
      <a class="mail" href="<?php echo esc_url( home_url( '/mizukami/' ) ); ?>">代表 水上篤のプロフィール →</a>
    </div>
    <p class="pr-en" style="color: rgba(244,238,224,.6)">For international media: please write to <a href="mailto:info@hototo.jp" style="color: inherit">info@hototo.jp</a>.</p>
  </div>
</section>

</main>

<?php get_footer(); ?>
