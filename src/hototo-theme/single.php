<?php get_header(); ?>

<main class="single-post">
  <div class="single-wrap">
    <?php while ( have_posts() ) : the_post(); ?>

      <article class="post-article">
        <header class="post-header">
          <div class="post-meta-top">
            <?php
            $cats = get_the_category();
            if ( ! empty( $cats ) ) {
                echo '<span class="cat">' . esc_html( $cats[0]->name ) . '</span>';
            }
            ?>
            <span class="date"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></span>
          </div>
          <h1 class="post-title"><?php the_title(); ?></h1>
          <?php if ( has_post_thumbnail() ) : ?>
            <div class="post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
          <?php endif; ?>
        </header>

        <div class="post-content">
          <?php the_content(); ?>
        </div>

        <footer class="post-footer">
          <?php
          $tags = get_the_tags();
          if ( $tags ) :
          ?>
          <div class="post-tags">
            <?php foreach ( $tags as $tag ) : ?>
              <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">#<?php echo esc_html( $tag->name ); ?></a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <nav class="post-nav">
            <?php previous_post_link( '<span class="prev">← %link</span>' ); ?>
            <?php next_post_link( '<span class="next">%link →</span>' ); ?>
          </nav>
        </footer>
      </article>

    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
