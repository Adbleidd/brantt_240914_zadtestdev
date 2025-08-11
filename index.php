<?php get_header(); ?>

<main id="page" class="page">

   <?php while (have_posts()) :
      the_post(); ?>
      <?= the_content(); ?>
   <?php endwhile; ?>

</main>

<?php get_footer(); ?>