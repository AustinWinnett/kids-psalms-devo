<?php
/**
 * Register the custom post type
 */
if ( ! function_exists('register_team_member_custom_post_type') ) {

  // Register Custom Post Type
  function register_team_member_custom_post_type() {

    /*
     * Checks if you've setup a custom page to use as
     * the archive for this post type. To do that, use the
     * commented out block at the bottom to register the settings page.
     * This makes it behave like the default page_for_posts so that
     * content can change the slug to be more seo friendly.
     */
    if (class_exists('ACF')) {
      $id = get_field( 'page_for_team_member', 'option' );
    }
    $slug = 'team-member';

    if ( $id ) {
      $slug = ddd_get_the_slug( $id );
    }

    $labels = array(
      'name'                => 'Team Members',
      'singular_name'       => 'Team Member',
      'menu_name'           => 'Team Members',
      'parent_item_colon'   => 'Parent Team Member',
      'all_items'           => 'All Team Members',
      'view_item'           => 'View Team Member',
      'add_new_item'        => 'Add New Team Member',
      'add_new'             => 'New Team Member',
      'edit_item'           => 'Edit Team Member',
      'update_item'         => 'Update Team Member',
      'search_items'        => 'Search Team Member',
      'not_found'           => 'No Team Members found',
      'not_found_in_trash'  => 'No Team Members found in Trash',
    );
    $args = array(
      'label'               => 'Team Member',
      'description'         => 'Team Member description',
      'labels'              => $labels,
      'supports'            => array( 'title', 'page-attributes', 'thumbnail', 'editor' ),
      // 'taxonomies'          => array( 'category', 'post_tag' ),
      'hierarchical'        => true,
      'public'              => true,
      'show_ui'             => true,
      'show_in_menu'        => true,
      'show_in_nav_menus'   => true,
      'show_in_admin_bar'   => true,
      'menu_position'       => 20,
      'menu_icon'           => 'dashicons-groups',
      'can_export'          => true,
      'has_archive'         => false,
      'exclude_from_search' => true, // false if using taxonomy pages
      'publicly_queryable'  => true,
      'capability_type'     => 'post',
      'rewrite'             => array( 'slug' => 'team-member' )
    );
    register_post_type( 'ddd_team', $args );

  }

  // Hook into the 'init' action
  add_action( 'init', 'register_team_member_custom_post_type', 0 );

}

/**
 * Custom taxonomies
 */
// if ( ! function_exists('register_team_member_taxonomies') ) {

//   function register_team_member_taxonomies() {

//     // Add new taxonomy, make it hierarchical (like categories)
//     $labels = array(
//       'name'                => _x( 'Category', 'taxonomy general name' ),
//       'singular_name'       => _x( 'Category', 'taxonomy singular name' ),
//       'search_items'        => __( 'Search Categories' ),
//       'all_items'           => __( 'All Categories' ),
//       'parent_item'         => __( 'Parent Category' ),
//       'parent_item_colon'   => __( 'Parent Category:' ),
//       'edit_item'           => __( 'Edit Category' ),
//       'update_item'         => __( 'Update Category' ),
//       'add_new_item'        => __( 'Add New Category' ),
//       'new_item_name'       => __( 'New Category Name' ),
//       'menu_name'           => __( 'Categories' )
//     );

//     $args = array(
//       'hierarchical'        => true,
//       'labels'              => $labels,
//       'show_ui'             => true,
//       'show_admin_column'   => true,
//       'query_var'           => true,
//       'rewrite'             => array( 'slug' => get_field( 'team_member_category_slug', 'option' ) ?:  'team_member-category' )
//     );

//     register_taxonomy( 'ddd_team_category', array( 'ddd_team' ), $args ); // Must include custom post type name

//   }

//   add_action( 'init', 'register_team_member_taxonomies', 0 );

// }

/**
 * Create ACF setting page under CPT menu
 */

// if ( function_exists( 'acf_add_options_sub_page' ) ){
//   acf_add_options_sub_page(array(
//     'page_title' => 'Team Member Settings',
//     'menu_title' => 'Settings',
//     'menu_slug'  => 'team_member-settings',
//     'parent'     => 'edit.php?post_type=ddd_team',
//     'capability' => 'edit_posts'
//   ));
// }



