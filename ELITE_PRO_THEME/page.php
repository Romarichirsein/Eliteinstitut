<?php
/**
 * The template for displaying all pages
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php
    while ( have_posts() ) :
        the_post();
        
        // Output the content
        the_content();

    endwhile; // End of the loop.
    ?>
</main>

<?php
get_footer();
