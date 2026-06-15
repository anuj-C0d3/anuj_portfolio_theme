<?php
get_header();
?>

<main id="primary" class="site-main single-page-scroller">
    <?php
    while ( have_posts() ) : the_post();
        the_content();
    endwhile; 
    ?>
</main>

<?php
get_footer();