<?php
if ( ! function_exists( 'demo_setup' ) ) :
    function demo_setup() {
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'custom-logo', array(
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        ) );

        register_nav_menus( array(
            'primary' => esc_html__( 'Primary', 'demo' ),
        ) );

        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ) );
    }
endif;
add_action( 'after_setup_theme', 'demo_setup' );

function demo_scripts() {
    wp_enqueue_style( 'demo-style', get_stylesheet_uri() );
    wp_enqueue_script( 'demo-navigation', get_template_directory_uri() . '/js/navigation.js', array(), '20201231', true );
    if ( is_page_template( 'template/services-tpl.php' ) ) {
        wp_enqueue_script( 'ajax-loader', get_template_directory_uri() . '/js/ajax-loader.js', array('jquery'), '1.0', true );
        wp_localize_script( 'ajax-loader', 'ajax_object', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    }

    if (is_page_template('template/home-tpl.php')) {
        wp_enqueue_script('home-ajax', get_template_directory_uri() . '/js/home.js', array('jquery'), '1.0', true);
        wp_localize_script('home-ajax', 'home_ajax_obj', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('featured-services-nonce')
        ));
    }
}
add_action( 'wp_enqueue_scripts', 'demo_scripts' );

function create_services_post_type() {
    $labels = array(
        'name'                  => _x( 'Services', 'Post type general name', 'demo' ),
        'singular_name'         => _x( 'Service', 'Post type singular name', 'demo' ),
        'menu_name'             => _x( 'Services', 'Admin Menu text', 'demo' ),
        'name_admin_bar'        => _x( 'Service', 'Add New on Toolbar', 'demo' ),
        'add_new'               => __( 'Add New', 'demo' ),
        'add_new_item'          => __( 'Add New Service', 'demo' ),
        'new_item'              => __( 'New Service', 'demo' ),
        'edit_item'             => __( 'Edit Service', 'demo' ),
        'view_item'             => __( 'View Service', 'demo' ),
        'all_items'             => __( 'All Services', 'demo' ),
        'search_items'          => __( 'Search Services', 'demo' ),
        'parent_item_colon'     => __( 'Parent Services:', 'demo' ),
        'not_found'             => __( 'No services found.', 'demo' ),
        'not_found_in_trash'    => __( 'No services found in Trash.', 'demo' ),
        'featured_image'        => _x( 'Service Cover Image', 'Overrides the “Featured Image” phrase for this post type.', 'demo' ),
        'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type.', 'demo' ),
        'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type.', 'demo' ),
        'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type.', 'demo' ),
        'archives'              => _x( 'Service archives', 'The post type archive label used in nav menus.', 'demo' ),
        'insert_into_item'      => _x( 'Insert into service', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post).', 'demo' ),
        'uploaded_to_this_item' => _x( 'Uploaded to this service', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post).', 'demo' ),
        'filter_items_list'     => _x( 'Filter services list', 'Screen reader text for the filter links heading on the post type listing screen.', 'demo' ),
        'items_list_navigation' => _x( 'Services list navigation', 'Screen reader text for the pagination heading on the post type listing screen.', 'demo' ),
        'items_list'            => _x( 'Services list', 'Screen reader text for the items list heading on the post type listing screen.', 'demo' ),
    );
 
    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'services' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments' ),
        'menu_icon'          => 'dashicons-admin-tools',
    );
 
    register_post_type( 'services', $args );
}
add_action( 'init', 'create_services_post_type' );

function create_services_taxonomy() {
    $labels = array(
        'name'              => _x( 'Service Types', 'taxonomy general name', 'demo' ),
        'singular_name'     => _x( 'Service Type', 'taxonomy singular name', 'demo' ),
        'search_items'      => __( 'Search Service Types', 'demo' ),
        'all_items'         => __( 'All Service Types', 'demo' ),
        'parent_item'       => __( 'Parent Service Type', 'demo' ),
        'parent_item_colon' => __( 'Parent Service Type:', 'demo' ),
        'edit_item'         => __( 'Edit Service Type', 'demo' ),
        'update_item'       => __( 'Update Service Type', 'demo' ),
        'add_new_item'      => __( 'Add New Service Type', 'demo' ),
        'new_item_name'     => __( 'New Service Type Name', 'demo' ),
        'menu_name'         => __( 'Service Types', 'demo' ),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'service-type' ),
    );

    register_taxonomy( 'service_type', array( 'services' ), $args );
}
add_action( 'init', 'create_services_taxonomy' );

function load_services_callback() {
    $services_query = new WP_Query(array(
        'post_type' => 'services',
        'posts_per_page' => -1, // Fetch all services
        'orderby' => 'menu_order',
        'order' => 'ASC',
        'post_status' => 'publish',
    ));

    $response_data = array();

    if ($services_query->have_posts()) {
        while ($services_query->have_posts()) {
            $services_query->the_post();
            $excerpt = has_excerpt() ? get_the_excerpt() : wp_trim_words(get_the_content(), 20, '...');
            
            $service_data = array(
                'title'     => get_the_title(),
                'excerpt'   => $excerpt,
                'permalink' => get_the_permalink(),
                'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'medium_large')
            );
            $response_data[] = $service_data;
        }
        wp_reset_postdata();
    }

    wp_send_json_success($response_data);
}
add_action('wp_ajax_load_services', 'load_services_callback');
add_action('wp_ajax_nopriv_load_services', 'load_services_callback');

function get_featured_services_ajax() {
    check_ajax_referer('featured-services-nonce', 'nonce');

    $services = get_posts([
        'post_type' => 'services',
        'numberposts' => 3,
        'post_status' => 'publish',
        'meta_key' => 'is_featured',
        'meta_value' => 1
    ]);

    $response_data = array();

    if ($services) {
        foreach ($services as $post) {
            $excerpt = !empty($post->post_excerpt) ? $post->post_excerpt : wp_trim_words($post->post_content, 20, '...');

            $service_data = array(
                'title'     => $post->post_title,
                'excerpt'   => $excerpt,
                'permalink' => get_permalink($post->ID),
                'thumbnail' => get_the_post_thumbnail_url($post->ID, 'medium_large')
            );
            $response_data[] = $service_data;
        }
    }

    wp_send_json_success($response_data);
}
add_action('wp_ajax_get_featured_services', 'get_featured_services_ajax');
add_action('wp_ajax_nopriv_get_featured_services', 'get_featured_services_ajax');

/**
 * Return SVG markup for the loader.
 */
function get_loader_svg() {
    return '<div class="loader-container"><svg class="loader-svg" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"><path fill="currentColor" d="M12,4a8,8,0,0,1,7.89,6.7A1.53,1.53,0,0,0,21.38,12h0a1.5,1.5,0,0,0,1.48-1.75,11,11,0,0,0-21.72,0A1.5,1.5,0,0,0,2.62,12h0a1.53,1.53,0,0,0,1.49-1.3A8,8,0,0,1,12,4Z"><animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur="1s" repeatCount="indefinite"/></path></svg></div>';
}