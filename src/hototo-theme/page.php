<?php get_header(); ?>

<main class="single-page">
  <div class="single-wrap">
    <?php while ( have_posts() ) : the_post(); ?>

      <header class="post-header">
        <h1 class="post-title"><?php the_title(); ?></h1>
        <?php if ( has_post_thumbnail() ) : ?>
          <div class="post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
        <?php endif; ?>
      </header>

      <div class="post-content">
        <?php the_content(); ?>
      </div>

    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
