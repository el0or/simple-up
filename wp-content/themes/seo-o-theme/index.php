
<?php get_header(); ?>
<main class="site-main container">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article <?php post_class('entry'); ?>>
      <div class="entry__content"><?php the_content(); ?></div>
    </article>
  <?php endwhile; else: ?>
    <p><?php _e('Ничего не найдено.', 'seo-o-theme'); ?></p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
