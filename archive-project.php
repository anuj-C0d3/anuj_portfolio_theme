<?php
get_header();
?>

<div class="archive-container" style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <header class="archive-header" style="margin-bottom: 40px;">
        <h1 class="page-title" style="font-size: 2.5rem; color: #333;">My Creative Works</h1>
        <p class="archive-description" style="color: #666;">A collection of systems, applications, and custom solutions built by me.</p>
    </header>

    <div class="projects-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
        <?php
        // The WordPress Loop
        if ( have_posts() ) :
            while ( have_posts() ) : the_post(); 
            ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('project-card'); ?> style="border: 1px solid #eee; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="project-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'medium_large', array( 'style' => 'width: 100%; height: 200px; object-fit: cover; display: block;' ) ); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="project-content" style="padding: 20px;">
                        <h2 class="project-title" style="font-size: 1.3rem; margin: 0 0 10px 0;">
                            <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: #111;">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <div class="project-technologies" style="margin-bottom: 15px; font-size: 0.85rem; color: #0073aa;">
                            <?php 
                            // Fetch and display terms assigned from our custom taxonomy
                            echo get_the_term_list( get_the_ID(), 'technology', 'Tech Stack: ', ', ' ); 
                            ?>
                        </div>

                        <div class="project-excerpt" style="color: #555; font-size: 0.95rem; line-height: 1.5; margin-bottom: 15px;">
                            <?php the_excerpt(); ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="read-more" style="display: inline-block; font-weight: bold; color: #0073aa; text-decoration: none; font-size: 0.9rem;">
                            View Case Study &rarr;
                        </a>
                    </div>
                </article>
            <?php
            endwhile;

            // Simple Pagination handling
            the_posts_navigation();

        else :
            echo '<p>No projects uploaded yet.</p>';
        endif;
        ?>
    </div>
</div>

<?php
get_footer();
