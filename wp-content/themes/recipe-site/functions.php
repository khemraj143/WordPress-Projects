<?php

function recipe_menu_locations() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'theme_name'),
        'footer'  => __('Footer Menu', 'theme_name'),
        'admin'  => __('Admin Menu', 'theme_name'),
    ));
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array(
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption'
	) );
    add_theme_support( 'post-formats', array(
		'aside', 'image', 'video', 'quote', 'link', 'gallery', 'status', 'audio', 'chat'
	) );
    add_editor_style( 'assets/css/editor-style.css' );
}
add_action('after_setup_theme', 'recipe_menu_locations');

add_filter('show_admin_bar', '__return_false');

function site_normalize_CSS() {
    if(is_page_template( 'templates/admin-panel.php' ) ||
        is_page_template( 'templates/recipe-post.php' ) ||
        is_page_template( 'templates/taxonomy.php' )){
        wp_enqueue_style('wp-editor');
        wp_enqueue_style( 'admin-page-styles', get_stylesheet_directory_uri().'/assets/css/admin-style.css' );
        wp_enqueue_style('dashicons');
    }
    wp_enqueue_style( 'page-styles', get_stylesheet_uri() );
    wp_enqueue_style( 'responsive-styles', get_stylesheet_directory_uri().'/assets/css/responsive.css' );
    // wp_enqueue_style( 'bootstrap-styles', "https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css");
} 
add_action('wp_enqueue_scripts', 'site_normalize_CSS');

function site_normalize_JS() {
    wp_enqueue_script('wp-tinymce');
    wp_enqueue_script('jquery');
    wp_enqueue_media();
    wp_enqueue_script( 'events', get_stylesheet_directory_uri().'/assets/js/events.js', array('jquery'), NULL, true);
    // wp_enqueue_script( 'page-events', "https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js", array('jquery'), '5.3.3', true);
} 
add_action('wp_enqueue_scripts', 'site_normalize_JS');


include_once("template-parts/register-post-type.php");

add_filter('recipe_register_post_type', 'create_recipe_post_type');
function create_recipe_post_type($data){
    $data = array(
        "labels" => array(
            "name" => "Recipe"
        )
    );
    return $data;
}

add_filter('recipe_register_taxonomy', 'create_recipe_taxonomy');
function create_recipe_taxonomy($cats){
    $data = array(
        "labels" => array(
            "name" => "Recipe Category"
        ),
        "post_type" => "recipe",
    );
    return $data;
}

function redirect_user_on_login() {
    $some_url = home_url("admin");
    wp_redirect( $some_url );
    exit;
}
add_action( 'wp_login', 'redirect_user_on_login', 1 );

function redirect_user_action(){

    if ( !is_user_logged_in() &&
        (is_page("admin") || is_page("add-recipe") || is_page("edit-recipe") || is_page("taxonomy")) ) {
        wp_redirect( home_url("/wp-login.php") );
        exit;
    }
}
add_action( 'template_redirect', 'redirect_user_action' );

add_action( 'wp_ajax_recipe_posts', 'handling_recipe_posts' );
add_action( 'wp_ajax_nopriv_recipe_posts', 'handling_recipe_posts' );
function handling_recipe_posts() {
    if (isset($_POST['action']) && $_POST['action'] == 'recipe_posts') {

        $terms = isset($_POST['recipe'][5]['value']) ? sanitize_text_field($_POST['recipe'][5]['value']) : '';
        $terms_array = $terms ? explode(',', $terms) : '';
        $post_title = isset($_POST['recipe'][0]['value']) ? sanitize_text_field($_POST['recipe'][0]['value']) : '';
        $post_slug = isset($_POST['recipe'][1]['value']) ? sanitize_text_field($_POST['recipe'][1]['value']) : '';
        $post_content = isset($_POST['recipe'][3]['value']) ? wp_kses_post($_POST['recipe'][3]['value']) : '';
        $featured_image_id = isset($_POST['recipe'][4]['value']) ? intval($_POST['recipe'][4]['value']) : 0;
        $ingredients =  isset($_POST['recipe'][2]['value']) ? sanitize_text_field($_POST['recipe'][2]['value']) : "";
        $user = $_POST['user'];
        $action = isset($_POST['option']) ? explode("-", $_POST['option']) : [];

        if (!user_can($user, 'publish_posts')) {
            echo json_encode(['message' => 'You do not have permission to create posts.']);
            wp_die();
        }

        $term_ids = [];
        if (isset($terms_array) && is_array($terms_array)) {
            foreach ($terms_array as $term_name) {
                $term_name = trim($term_name);

                $term = term_exists($term_name, 'recipe-category');
                if (!$term) {
                    $term_obj = wp_insert_term($term_name, 'recipe-category');
                    if (is_wp_error($term_obj)) {
                        echo json_encode(['message' => 'Term creation has error: ' . $term_obj->get_error_message()]);
                        wp_die();
                    }
                    $term_ids[] = (int) $term_obj['term_id'];
                } else {
                    $term_ids[] = (int) $term['term_id'];
                }
            }
        }

        if (isset($action[0])) {
            $post_data = [
                'post_title'   => $post_title,
                'post_content' => $post_content,
                'post_status'  => 'publish',
                'post_author'  => $user,
                'post_type'    => 'recipe',
                'post_name'    => $post_slug,
            ];

            if ($action[0] === "add") {
                $post_id = wp_insert_post($post_data);
                if (is_wp_error($post_id)) {
                    echo json_encode(['message' => 'Post creation has error: ' . $post_id->get_error_message()]);
                    wp_die();
                }
                $text = "created";
            } elseif ($action[0] === "modify" && isset($action[1])) {
                $post_id = (int) $action[1];
                $existing_post = get_post($post_id);
                if ($existing_post && $existing_post->post_type === 'recipe') {
                    $post_data['ID'] = $post_id;
                    $post_id = wp_update_post($post_data);
                    if (is_wp_error($post_id)) {
                        echo json_encode(['message' => 'Post updation has error: ' . $post_id->get_error_message()]);
                        wp_die();
                    }
                } else {
                    echo json_encode(['message' => 'Post not found or incorrect post type.']);
                    wp_die();
                }
                $text = "updated";
            }
        }

        if ($post_id && intval($post_id)) {
            if ($featured_image_id) {
                set_post_thumbnail($post_id, $featured_image_id);
            }
            update_post_meta($post_id, "recipes-ingredients", $ingredients);
            if (isset($term_ids) && is_array($term_ids) && $action[0] === "add") {
                wp_set_post_terms($post_id, $term_ids, 'recipe-category');
            }elseif (isset($term_ids) && is_array($term_ids) && $action[0] === "modify") {
                $current_terms = wp_get_post_terms($post_id, 'recipe-category', array('fields' => 'ids'));
                $remove_terms = array_diff($current_terms, $term_ids);

                if (!empty($remove_terms)) {
                    wp_remove_object_terms($post_id, $remove_terms, 'recipe-category');
                }

                if (!empty($term_ids)) {
                    wp_set_post_terms($post_id, $term_ids, 'recipe-category');
                }
            }

            echo json_encode(['message' => 'Recipe '.$text.' successfully!', 'post_id' => $post_id, 'terms' => $term_ids, 'diff' => $remove_terms] );
            wp_die();
        } else {
            echo json_encode(['message' => 'Something went wrong. No post created or updated.']);
            wp_die();
        }
    }
}

add_action( 'wp_ajax_delete_request', 'handling_delete_request' );
add_action( 'wp_ajax_nopriv_delete_request', 'handling_delete_request' );
function handling_delete_request(){
    $post = $_POST;
    $id = (int) $post["recipe_id"];
    $user = (int) $post["user"];
    
    if (!user_can( $user, 'delete_posts' )) {
        echo json_encode(['message' => 'You do not have permission to delete post.']);
        wp_die();
    }

    $recipe = get_post( $id );
    if ( $recipe && $recipe->post_type == 'recipe' ) {
        if(wp_delete_post( $recipe->ID, false )){
            echo json_encode(['message' => 'The recipe data is deleted']);
            wp_die();
        }
    }else{
        echo json_encode(['message' => 'Recipe id is invalid!']);
        wp_die();
    }
}
