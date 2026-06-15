<?php
if (! function_exists('anuj_portfolio_setup')) :
    function anuj_portfolio_setup()
    {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        register_nav_menus(
            array(
                'primary-menu' => 'Header Menu'
            )
        );
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ));
    }
endif;
add_action('after_setup_theme', 'anuj_portfolio_setup');
function custom_portfolio_scripts()
{
    // Enqueue main stylesheet (style.css)
    wp_enqueue_style('custom-portfolio-style', get_stylesheet_uri(), array(), '1.0.0');

    // Optional: If you want to add a separate custom JS file later
    // wp_enqueue_script( 'custom-portfolio-script', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true );
}
add_action('wp_enqueue_scripts', 'custom_portfolio_scripts');


// Register Custom Post Type
function register_project_post_type()
{
    $labels = array(
        'name'                  => _x('Projects', 'Post Type General Name', 'anuj-portfolio-theme-dom'),
        'singular_name'         => _x('Project', 'Post Type Singular Name', 'anuj-portfolio-theme-dom'),
        'menu_name'            => __('Projects', 'anuj-portfolio-theme-dom'),
        'all_items'            => __('All Projects', 'anuj-portfolio-theme-dom'),
        'add_new_item'         => __('Add New Project', 'anuj-portfolio-theme-dom'),
        'add_new'              => __('Add New', 'anuj-portfolio-theme-dom'),
        'view_item'            => __('View Project', 'anuj-portfolio-theme-dom'),
        'edit_item'            => __('Edit Project', 'anuj-portfolio-theme-dom'),
        'update_item'          => __('Update Project', 'anuj-portfolio-theme-dom'),
        'search_items'         => __('Search Project', 'anuj-portfolio-theme-dom'),
    );

    $args = array(
        'label'                 => __('Project', 'anuj-portfolio-theme-dom'),
        'labels'                => $labels,
        'supports'              => ["title", "editor", "thumbnail", "custom-fields", "author", "excerpt", "page-attributes"],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_icon'             => 'dashicons-portfolio',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'show_in_rest'          => true,
        'capability_type'       => 'post',
    );

    register_post_type('project', $args);
}
add_action('init', 'register_project_post_type', 0);


// Register Custom Post Type
function register_experience_post_type() {
    $labels = array(
        'name'                  => _x('Experience', 'Post Type General Name', 'anuj-portfolio-theme-dom'),
        'singular_name'         => _x('Experience', 'Post Type Singular Name', 'anuj-portfolio-theme-dom'),
        'menu_name'            => __('Experience', 'anuj-portfolio-theme-dom'),
        'all_items'            => __('All Experience', 'anuj-portfolio-theme-dom'),
        'add_new_item'         => __('Add New Experience', 'anuj-portfolio-theme-dom'),
        'add_new'              => __('Add New', 'anuj-portfolio-theme-dom'),
        'edit_item'            => __('Edit Experience', 'anuj-portfolio-theme-dom'),
        'update_item'          => __('Update Experience', 'anuj-portfolio-theme-dom'),
        'search_items'         => __('Search Experience', 'anuj-portfolio-theme-dom'),
    );

    $args = array(
        'label'                 => __('Experience', 'anuj-portfolio-theme-dom'),
        'labels'                => $labels,
        'supports'              => ["title","editor","thumbnail","excerpt","author","custom-fields"],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_icon'             => 'dashicons-post',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'show_in_rest'          => true,
        'capability_type'       => 'post',
    );

    register_post_type('experience', $args);
}
add_action('init', 'register_experience_post_type', 0);
/**
 * Register Custom Taxonomy: Technologies
 */
function custom_portfolio_register_technologies_taxonomy()
{
    $labels = array(
        'name'              => _x('Technologies', 'taxonomy general name', 'anuj-portfolio-theme-dom'),
        'singular_name'     => _x('Technology', 'taxonomy singular name', 'anuj-portfolio-theme-dom'),
        'search_items'      => __('Search Technologies', 'custom-portfolio'),
        'all_items'         => __('All Technologies', 'anuj-portfolio-theme-dom'),
        'parent_item'       => __('Parent Technology', 'anuj-portfolio-theme-dom'),
        'parent_item_colon' => __('Parent Technology:', 'anuj-portfolio-theme-dom'),
        'edit_item'         => __('Edit Technology', 'anuj-portfolio-theme-dom'),
        'update_item'       => __('Update Technology', 'anuj-portfolio-theme-dom'),
        'add_new_item'      => __('Add New Technology', 'anuj-portfolio-theme-dom'),
        'new_item_name'     => __('New Technology Name', 'anuj-portfolio-theme-dom'),
        'menu_name'         => __('Technologies', 'anuj-portfolio-theme-dom'),
    );

    $args = array(
        'hierarchical'      => true, // Acts like default Categories (checkboxes), false makes it act like Tags
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true, // Displays the terms inside the project list dashboard table
        'query_var'         => true,
        'show_in_rest'      => true, // Crucial for Block editor compatibility
        'rewrite'           => array('slug' => 'technology'),
    );

    // Link this taxonomy strictly to our custom post type 'project'
    register_taxonomy('technology', array('project','experience'), $args);
}
add_action('init', 'custom_portfolio_register_technologies_taxonomy');

function anuj_portfolio_theme_skills_shortcode()
{
    $terms = get_terms(array(
        'taxonomy' => 'technology',
        'hide_empty' => false,
    ));


    ob_start();
    if (!empty($terms) && !is_wp_error($terms)): ?>
        <div class="homepage-skills-grid" style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 20px;">
            <?php foreach ($terms as $term) : ?>

                <div class="skill-badge" style="background: #f4f4f5; border: 1px solid #e4e4e7; padding: 10px 20px; border-radius: 50px; display: flex; align-items: center; gap: 10px; font-weight: 500; color: #27272a; font-size: 0.95rem; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">

                    <!-- Skill Name -->
                    <span class="skill-name">
                        <?php echo esc_html($term->name); ?>
                    </span>

                    <!-- Project Count Badge (Optional, shows experience depth) -->
                    <?php if ($term->count > 0) : ?>
                        <span class="skill-count" style="background: #0073aa; color: #fff; font-size: 0.75rem; padding: 2px 6px; border-radius: 10px; font-weight: bold;">
                            <?php echo $term->count; ?> <?php echo $term->count === 1 ? 'Project' : 'Projects'; ?>
                        </span>
                    <?php endif; ?>

                </div>

            <?php endforeach; ?>
        </div>
    <?php
    else :
        echo '<p>No technologies found. Go to Projects > Technologies to add some skills!</p>';
    endif;
    return ob_get_clean();
}
add_shortcode('my_skills', 'anuj_portfolio_theme_skills_shortcode');

function anuj_portfolio_theme_projects_shortcode()
{
    $args = array(
        'post_type' => 'project',
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $project_query = new WP_Query($args);

    ob_start();

    if ($project_query->have_posts()): ?>
        <div class="project_container">
            <?php while ($project_query->have_posts()) : $project_query->the_post(); ?>

                <div class="card_body">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="project_card">
                            <div class="card_thumb">
                                <a href="<?php the_permalink() ?>"><?php the_post_thumbnail('small', array('style' => 'width: 100%; height: 100%; object-fit: contain; display: block;')); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <h3 style="margin: 0 0 10px 0; font-size: 1.25rem; ">
                        <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: white;">
                            <?php the_title(); ?>
                        </a>
                    </h3>
                    <p style="font-size: 0.9rem; color: white; line-height: 1.4; margin-bottom: 15px;">
                        <?php echo get_the_excerpt() ?>
                    </p>
                    <div class="item-technologies" style="font-size: 0.85rem; color: white; font-weight: bold; margin-bottom: 12px;">
                            <?php echo get_the_term_list(get_the_ID(), 'technology', 'Tech Used: ', ', '); ?>
                        </div>
                </div>
            <?php endwhile; ?>
        </div>
<?php
    else :
        echo '<p> No projects found. Add some under the Projects menu!</p>';
    endif;
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('my_projects', 'anuj_portfolio_theme_projects_shortcode');


function anuj_portfolio_theme_experiences_shortcode()
{
    $args = array(
        'post_type' => 'experience',
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $project_query = new WP_Query($args);

    ob_start();

    if ($project_query->have_posts()): ?>
        <div class="project_container">
            <?php while ($project_query->have_posts()) : $project_query->the_post(); ?>

                <div class="card_body">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="project_card">
                            <div class="card_thumb">
                                <a href="<?php the_permalink() ?>"><?php the_post_thumbnail('small', array('style' => 'width: 100%; height: 100%; object-fit: contain; display: block;')); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <h3 style="margin: 0 0 10px 0; font-size: 1.25rem; ">
                        <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: white;">
                            <?php the_title(); ?>
                        </a>
                    </h3>
                    
                    <p style="font-size: 0.9rem; color: white; line-height: 1.4; margin-bottom: 15px;">
                        <?php echo get_the_excerpt() ?>
                    </p>
                    <div class="item-technologies" style="font-size: 0.85rem; color: white; font-weight: bold; margin-bottom: 12px;">
                            <?php echo get_the_term_list(get_the_ID(), 'technology', 'Tech Used: ', ', '); ?>
                        </div>
                </div>
            <?php endwhile; ?>
        </div>
<?php
    else :
        echo '<p> No experience found. Add some under the experience menu!</p>';
    endif;
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('my_experience', 'anuj_portfolio_theme_experiences_shortcode');
?>