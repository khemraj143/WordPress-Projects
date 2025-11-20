<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'astra-theme-css' ) );
        wp_enqueue_style('child_page_style', trailingslashit( get_stylesheet_directory_uri() ) . 'assets/css/page-style.css');
        wp_enqueue_style('responsive_style', trailingslashit( get_stylesheet_directory_uri() ) . 'assets/css/responsive-style.css');
        wp_enqueue_script('jquery');
        wp_enqueue_style('dashicons');
        wp_enqueue_script( 'child_page_events', trailingslashit( get_stylesheet_directory_uri() ) . 'assets/js/page-events.js', array('jquery'), null, true );

        //Slick CSS & JS
        wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
        wp_enqueue_style('slick-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css');
        wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), null, true);

        wp_enqueue_script('custom-slick-init', get_template_directory_uri() . '/js/slick-init.js', array('slick-js'), null, true);
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

// END ENQUEUE PARENT ACTION

//Register Testimonial Custom Post Type
function create_testimonials_cpt() {
    register_post_type('testimonial',
        array(
            'labels' => array(
                'name' => __('Testimonials'),
                'singular_name' => __('Testimonial'),
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail'),
            'menu_icon' => 'dashicons-testimonial',
        )
    );
}
add_action('init', 'create_testimonials_cpt');