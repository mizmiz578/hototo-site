<?php get_header(); ?>

<main class="archive">
  <div class="single-wrap">
    <?php if ( have_posts() ) : ?>
      <header class="archive-header">
        <div class="label"><span class="num">—</span> &nbsp; LATEST</div>
        <h1 class="h-display">最新の記事</h1>
      </header>
      <div class="words-grid archive-grid">
        <?php while ( have_posts() ) : the_post(); ?>
          <a class="word" href="<?php the_permalink(); ?>">
            <?php if ( has_post_thumbnail() ) : ?>
              <div class="archive-thumb"><?php the_post_thumbnail( 'medium_large' ); ?></div>
            <?php endif; ?>
            <div class="meta">
              <?php $cat = hototo_first_category(); ?>
              <span class="src"><?php echo $cat ? esc_html( strtoupper( $cat->slug ) ) : 'POST'; ?></span>
              <span><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></span>
            </div>
            <h3><?php the_title(); ?></h3>
            <p><?php echo esc_html( hototo_excerpt( 80 ) ); ?></p>
          </a>
        <?php endwhile; ?>
      </div>
      <div class="pagination">
        <?php the_posts_pagination(); ?>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
