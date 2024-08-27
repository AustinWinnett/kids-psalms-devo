<?php
/**
 * Register the custom post type
 */
if ( ! function_exists('register_teaching_custom_post_type') ) {

  // Register Custom Post Type
  function register_teaching_custom_post_type() {

    /*
     * Checks if you've setup a custom page to use as
     * the archive for this post type. To do that, use the
     * commented out block at the bottom to register the settings page.
     * This makes it behave like the default page_for_posts so that
     * content can change the slug to be more seo friendly.
     */
    if (class_exists('ACF')) {
      $id = get_field( 'page_for_teaching', 'option' );
    }
    $slug = 'teaching';

    if ( $id ) {
      $slug = ddd_get_the_slug( $id );
    }

    $labels = array(
      'name'                => 'Teachings',
      'singular_name'       => 'Teaching',
      'menu_name'           => 'Teachings',
      'parent_item_colon'   => 'Parent Teaching',
      'all_items'           => 'All Teachings',
      'view_item'           => 'View Teaching',
      'add_new_item'        => 'Add New Teaching',
      'add_new'             => 'New Teaching',
      'edit_item'           => 'Edit Teaching',
      'update_item'         => 'Update Teaching',
      'search_items'        => 'Search Teaching',
      'not_found'           => 'No Teachings found',
      'not_found_in_trash'  => 'No Teachings found in Trash',
    );
    $args = array(
      'label'               => 'Teaching',
      'description'         => 'Teaching description',
      'labels'              => $labels,
      'supports'            => array( 'title', 'page-attributes', 'thumbnail' ),
      // 'taxonomies'          => array( 'category', 'post_tag' ),
      'hierarchical'        => true,
      'public'              => true,
      'show_ui'             => true,
      'show_in_menu'        => true,
      'show_in_nav_menus'   => true,
      'show_in_admin_bar'   => true,
      'menu_position'       => 20,
      'menu_icon'           => 'dashicons-format-status',
      'can_export'          => true,
      'has_archive'         => true,
      'exclude_from_search' => true, // false if using taxonomy pages
      'publicly_queryable'  => true,
      'capability_type'     => 'post',
      'rewrite'             => array( 'slug' => $slug )
    );
    register_post_type( 'ddd_teaching', $args );

  }

  // Hook into the 'init' action
  add_action( 'init', 'register_teaching_custom_post_type', 0 );

}

/**
 * Custom taxonomies
 */
if ( ! function_exists('register_teaching_taxonomies') ) {

  function register_teaching_taxonomies() {

    // Add new taxonomy, make it hierarchical (like categories)
    $labels = array(
      'name'                => _x( 'Book', 'taxonomy general name' ),
      'singular_name'       => _x( 'Book', 'taxonomy singular name' ),
      'search_items'        => __( 'Search Books' ),
      'all_items'           => __( 'All Books' ),
      'parent_item'         => __( 'Parent Book' ),
      'parent_item_colon'   => __( 'Parent Book:' ),
      'edit_item'           => __( 'Edit Book' ),
      'update_item'         => __( 'Update Book' ),
      'add_new_item'        => __( 'Add New Book' ),
      'new_item_name'       => __( 'New Book Name' ),
      'menu_name'           => __( 'Books' )
    );

    $args = array(
      'hierarchical'        => true,
      'labels'              => $labels,
      'show_ui'             => true,
      'show_admin_column'   => true,
      'query_var'           => true,
      'rewrite'             => array( 'slug' => get_field( 'teaching_book_slug', 'option' ) ?:  'teaching-book' )
    );

    register_taxonomy( 'ddd_teaching_book', array( 'ddd_teaching' ), $args );

    // Add new taxonomy, make it hierarchical (like categories)
    $labels = array(
      'name'                => _x( 'Series', 'taxonomy general name' ),
      'singular_name'       => _x( 'Series', 'taxonomy singular name' ),
      'search_items'        => __( 'Search Series' ),
      'all_items'           => __( 'All Series' ),
      'parent_item'         => __( 'Parent Series' ),
      'parent_item_colon'   => __( 'Parent Series:' ),
      'edit_item'           => __( 'Edit Series' ),
      'update_item'         => __( 'Update Series' ),
      'add_new_item'        => __( 'Add New Series' ),
      'new_item_name'       => __( 'New Series Name' ),
      'menu_name'           => __( 'Series' )
    );

    $args = array(
      'hierarchical'        => true,
      'labels'              => $labels,
      'show_ui'             => true,
      'show_admin_column'   => true,
      'query_var'           => true,
      'rewrite'             => array( 'slug' => get_field( 'teaching_series_slug', 'option' ) ?:  'teaching-series' )
    );

    register_taxonomy( 'ddd_teaching_series', array( 'ddd_teaching' ), $args );

    // Add new taxonomy, make it hierarchical (like categories)
    $labels = array(
      'name'                => _x( 'Teacher', 'taxonomy general name' ),
      'singular_name'       => _x( 'Teacher', 'taxonomy singular name' ),
      'search_items'        => __( 'Search Teachers' ),
      'all_items'           => __( 'All Teachers' ),
      'parent_item'         => __( 'Parent Teacher' ),
      'parent_item_colon'   => __( 'Parent Teacher:' ),
      'edit_item'           => __( 'Edit Teacher' ),
      'update_item'         => __( 'Update Teacher' ),
      'add_new_item'        => __( 'Add New Teacher' ),
      'new_item_name'       => __( 'New Teacher Name' ),
      'menu_name'           => __( 'Teachers' )
    );

    $args = array(
      'hierarchical'        => true,
      'labels'              => $labels,
      'show_ui'             => true,
      'show_admin_column'   => true,
      'query_var'           => true,
      'rewrite'             => array( 'slug' => get_field( 'teaching_teacher_slug', 'option' ) ?:  'teaching-teacher' )
    );

    register_taxonomy( 'ddd_teaching_teacher', array( 'ddd_teaching' ), $args );

  }

  add_action( 'init', 'register_teaching_taxonomies', 0 );

}

/**
 * Create ACF setting page under CPT menu
 */

// if ( function_exists( 'acf_add_options_sub_page' ) ){
//   acf_add_options_sub_page(array(
//     'page_title' => 'Teaching Settings',
//     'menu_title' => 'Settings',
//     'menu_slug'  => 'teaching-settings',
//     'parent'     => 'edit.php?post_type=ddd_teaching',
//     'capability' => 'edit_posts'
//   ));
// }



