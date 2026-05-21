<?php
/**
 * Default template fallback
 */
get_header();

if (have_posts()) :
  while (have_posts()) : the_post();
?>
<section style="padding-top: 60px;">
  <div class="container container--narrow">
    <h1><?php the_title(); ?></h1>
    <div class="entry-content">
      <?php the_content(); ?>
    </div>
  </div>
</section>
<?php
  endwhile;
endif;

get_footer();
