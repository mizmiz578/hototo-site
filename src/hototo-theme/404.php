<?php get_header(); ?>

<main class="error-404">
  <div class="single-wrap" style="text-align: center; padding: 120px 24px;">
    <div class="label" style="justify-content: center;"><span class="num">404</span> &nbsp; NOT FOUND</div>
    <h1 class="h-display" style="margin-bottom: 32px;">ページが、<br>見つかりません。<em>The page you are looking for does not exist.</em></h1>
    <p>URLを確認するか、トップページからもう一度お探しください。</p>
    <p style="margin-top: 32px;">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="view-all">トップページへ戻る →</a>
    </p>
  </div>
</main>

<?php get_footer(); ?>
