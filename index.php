<?php
/**
 * Main template file
 * 
 * This is the fallback template for the GrowReach Post Theme.
 * Note: Most content is handled by single-learn.php via category filters in functions.php.
 */

get_header(); ?>

<main id="primary" class="site-main">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
    endif;
    ?>
</main>

<?php get_footer();
