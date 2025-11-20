<?php
function registering_post_type() {
    // Assuming $data should be retrieved from somewhere or passed to this function
    $data = apply_filters('recipe_register_post_type', array());

    if (empty($data)) {
        return false;
    }

    $post_labels = isset($data["labels"]) ? $data["labels"] : false;
    $post_args = isset($data["args"]) ? $data["args"] : array();

    // If labels or args are missing, return false
    if (!$post_labels) {
        return false;
    }

    // Ensure that the name label exists
    if (empty($post_labels["name"])) {
        return false;
    }

    // Define the labels
    $labels = array(
        'name'               => ucfirst($post_labels["name"]),
        'singular_name'      => isset($post_labels["singular_name"]) ? ucfirst($post_labels["singular_name"]) : ucfirst($post_labels["name"]),
        'add_new'            => isset($post_labels["add_new"]) ? $post_labels["add_new"] : 'Add New',
        'add_new_item'       => isset($post_labels["add_new_item"]) ? $post_labels["add_new_item"] : 'Add New '.ucfirst($post_labels["name"]),
        'edit_item'          => isset($post_labels["edit_item"]) ? $post_labels["edit_item"] : 'Edit '.ucfirst($post_labels["name"]),
        'new_item'           => isset($post_labels["new_item"]) ? $post_labels["new_item"] : 'New '.ucfirst($post_labels["name"]),
        'view_item'          => isset($post_labels["view_item"]) ? $post_labels["view_item"] : 'View '.ucfirst($post_labels["name"]),
        'search_items'       => isset($post_labels["search_items"]) ? $post_labels["search_items"] : 'Search '.ucfirst($post_labels["name"]).'s',
        'not_found'          => isset($post_labels["not_found"]) ? $post_labels["not_found"] : 'No '.strtolower($post_labels["name"]).'s found',
        'not_found_in_trash' => isset($post_labels["not_found_in_trash"]) ? $post_labels["not_found_in_trash"] : 'No '.strtolower($post_labels["name"]).'s found in Trash',
        'all_items'          => isset($post_labels["all_items"]) ? $post_labels["all_items"] : 'All '.ucfirst($post_labels["name"]).'s',
        'archives'           => isset($post_labels["archives"]) ? $post_labels["archives"] : ucfirst($post_labels["name"]).' Archives',
        'attributes'         => isset($post_labels["attributes"]) ? $post_labels["attributes"] : ucfirst($post_labels["name"]).' Attributes',
        'insert_into_item'   => isset($post_labels["insert_into_item"]) ? $post_labels["insert_into_item"] : 'Insert into '.strtolower($post_labels["name"]),
        'uploaded_to_this_item' => isset($post_labels["uploaded_to_this_item"]) ? $post_labels["uploaded_to_this_item"] : 'Uploaded to this '.strtolower($post_labels["name"]),
        'menu_name'          => isset($post_labels["menu_name"]) ? $post_labels["menu_name"] : ucfirst($post_labels["name"]),
    );

    // Define the arguments for the custom post type
    $args = array(
        'labels'             => $labels,
        'public'             => isset($post_args['public']) ? $post_args['public'] : true,
        'has_archive'        => isset($post_args['has_archive']) ? $post_args['has_archive'] : true,
        'rewrite'            => array( 'slug' => isset($post_args['rewrite']['slug']) ? $post_args['rewrite']['slug'] : strtolower($post_labels["name"]) ),
        'show_in_rest'       => isset($post_args['show_in_rest']) ? $post_args['show_in_rest'] : true,
        'supports'           => (isset($post_args['supports']) && is_array($post_args['supports'])) ? $post_args['supports'] : array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'menu_icon'          => isset($post_args['menu_icon']) ? $post_args['menu_icon'] : 'dashicons-screenoptions',
    );

    // Register the custom post type
    $post_type = isset($post_args['post_type']) ? $post_args['post_type'] : strtolower(str_replace(' ', '-', $post_labels['name'])); // Default to 'book'
    register_post_type( $post_type, $args );
}

add_action( 'init', 'registering_post_type' );

function registering_custom_taxonomy() {
    // Ensure the filter returns a valid array
    $data = apply_filters('recipe_register_taxonomy', array());

    if (empty($data)) {
        return false;
    }

    $post_labels = isset($data["labels"]) ? $data["labels"] : false;
    $post_type = (isset($data["post_type"]) && post_type_exists($data["post_type"])) ? $data["post_type"] : false;
    $post_args = isset($data["args"]) ? $data["args"] : array();

    // If labels or args are missing, return false
    if (!$post_labels || !$post_type) {
        return false;
    }

    // Ensure that the name label exists
    if (empty($post_labels["name"])) {
        return false;
    }

    // Define labels for the taxonomy
    $labels = array(
        'name'              => ucfirst($post_labels['name']),
        'singular_name'     => isset($post_labels['singular_name']) ? $post_labels['singular_name'] : ucfirst($post_labels['name']),
        'search_items'      => isset($post_labels['search_items']) ? $post_labels['search_items'] : 'Search '.ucfirst($post_labels['name']),
        'all_items'         => isset($post_labels['all_items']) ? $post_labels['all_items'] : 'All '.ucfirst($post_labels['name']),
        'parent_item'       => isset($post_labels['parent_item']) ? $post_labels['parent_item'] : 'Parent '.ucfirst($post_labels['name']),
        'parent_item_colon' => isset($post_labels['parent_item_colon']) ? $post_labels['parent_item_colon'] : 'Parent '.ucfirst($post_labels['name']).':',
        'edit_item'         => isset($post_labels['edit_item']) ? $post_labels['edit_item'] : 'Edit '.ucfirst($post_labels['name']),
        'update_item'       => isset($post_labels['update_item']) ? $post_labels['update_item'] : 'Update '.ucfirst($post_labels['name']),
        'add_new_item'      => isset($post_labels['add_new_item']) ? $post_labels['add_new_item'] : 'Add New '.ucfirst($post_labels['name']),
        'new_item_name'     => isset($post_labels['new_item_name']) ? $post_labels['new_item_name'] : 'New '.ucfirst($post_labels['name']).' Name',
        'menu_name'         => isset($post_labels['menu_name']) ? $post_labels['menu_name'] : ucfirst($post_labels['name']),
    );

    $rewrite_args = isset($post_args['rewrite']) ? $post_args['rewrite'] : array();

    // Register the custom taxonomy
    register_taxonomy(
        strtolower(str_replace(' ', '-', $post_labels['name'])),
        $post_type,
        array(
            'hierarchical' => isset($post_args['hierarchical']) ? $post_args['hierarchical'] : true,
            'labels' => $labels,
            'show_ui' => isset($post_args['show_ui']) ? $post_args['show_ui'] : true,
            'show_admin_column' => isset($post_args['show_admin_column']) ? $post_args['show_admin_column'] : true,
            'query_var' => isset($post_args['query_var']) ? $post_args['query_var'] : true,
            'rewrite' => array(
                'slug' => isset($rewrite_args['slug']) ? $rewrite_args['slug'] : strtolower(str_replace(' ', '-', $post_labels['name'])),
                'with_front' => isset($rewrite_args['with_front']) ? $rewrite_args['with_front'] : false,
                'hierarchical' => isset($rewrite_args['hierarchical']) ? $rewrite_args['hierarchical'] : true,
            ),
        )
    );
}
add_action( 'init', 'registering_custom_taxonomy' );