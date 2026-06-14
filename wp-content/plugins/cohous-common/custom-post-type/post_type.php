<?php
// register post type Services
add_action( 'init', 'register_cohous_Services' );
function register_cohous_Services() {
    
$labels = array( 
'name' => __( 'Services', 'cohous' ),
'singular_name' => __( 'Services', 'cohous' ),
'add_new' => __( 'Add New Services', 'cohous' ),
'add_new_item' => __( 'Add New Services', 'cohous' ),
'edit_item' => __( 'Edit Services', 'cohous' ),
'new_item' => __( 'New Services', 'cohous' ),
'view_item' => __( 'View Services', 'cohous' ),
'search_items' => __( 'Search Services', 'cohous' ),
'not_found' => __( 'No Services found', 'cohous' ),
'not_found_in_trash' => __( 'No Services found in Trash', 'cohous' ),
'parent_item_colon' => __( 'Parent Services:', 'cohous' ),
'menu_name' => __( 'Services', 'cohous' ),
);

$args = array( 
'labels' => $labels,
'hierarchical' => true,
'description' => 'List Services',
'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
'taxonomies' => array( 'Services', 'type' ),
'public' => true,
'show_ui' => true,
'show_in_menu' => true,
'menu_position' => 5,
'menu_icon' => 'dashicons-universal-access', 
'show_in_nav_menus' => true,
'publicly_queryable' => true,
'exclude_from_search' => false,
'has_archive' => true,
'query_var' => true,
'can_export' => true,
'rewrite' => true,
'capability_type' => 'post'
);

register_post_type( 'Services', $args );
}
add_action( 'init', 'create_Type_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
'name' => __( 'Type', 'cohous' ),
'singular_name' => __( 'Type', 'cohous' ),
'search_items' =>  __( 'Search Type','cohous' ),
'all_items' => __( 'All Type','cohous' ),
    'parent_item' => __( 'Parent Type','cohous' ),
    'parent_item_colon' => __( 'Parent Type:','cohous' ),
    'edit_item' => __( 'Edit Type','cohous' ), 
    'update_item' => __( 'Update Type','cohous' ),
    'add_new_item' => __( 'Add New Type','cohous' ),
    'new_item_name' => __( 'New Type Name','cohous' ),
    'menu_name' => __( 'Type','cohous' ),
  );     

// Now register the taxonomy

  register_taxonomy('type',array('Services'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'type' ),
  ));

}

?>