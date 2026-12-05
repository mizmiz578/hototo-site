<?php get_header(); ?>

<main class="archive">
  <div class="single-wrap">
    <header class="archive-header">
      <div class="label"><span class="num">—</span> &nbsp; ARCHIVE</div>
      <h1 class="h-display">
        <?php the_archive_title(); ?>
      </h1>
      <?php
      $desc = get_the_archive_description();
      if ( $desc ) echo '<p class="archive-desc">' . wp_kses_post( $desc ) . '</p>';
      ?>
    </header>

    <?php if ( have_posts() ) : ?>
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
        <?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '←', 'next_text' => '→' ) ); ?>
      </div>
    <?php else : ?>
      <p>記事が見つかりませんでした。</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
