<?php

/**
 * Template Name: Use Cases
 */
get_header(); ?>

<?php while (have_posts()):
   the_post(); ?>
   <?php the_content(); ?>
<?php endwhile; ?>


<!-- Your custom layout here -->

<?php get_footer('use-cases'); ?>