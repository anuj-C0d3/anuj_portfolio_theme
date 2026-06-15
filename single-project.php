<?php
get_header();
?>

<main id="primary" class="site-main project-single-template">
    <?php
    while ( have_posts() ) :
        the_post();

        // This single line acts as the receiver hook. 
        // When Elementor is used, it intercepts this function and completely replaces it with your visual drag-and-drop layouts.
        the_content();

    endwhile; 
    ?>
</main>

<?php
get_footer();