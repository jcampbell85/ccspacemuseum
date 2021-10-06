<?php
if(!defined('ABSPATH')){ exit; }

function afspacemuseum_create_post_types(){
  $artifacts_labels = array(
    'name' => esc_html_x('Artifacts', 'post type name', 'afspacemuseum'),
    'singular_name' => esc_html_x('Artifact', 'post type singular name', 'afspacemuseum'),
    'menu_name' => esc_html_x('Artifacts', 'post type menu name', 'afspacemuseum'),
    'add_new_item' => esc_html__('Add New Artifact', 'afspacemuseum'),
    'search_items' => esc_html__('Search Artifacts', 'afspacemuseum'),
    'edit_item' => esc_html__('Edit Artifact', 'afspacemuseum'),
    'view_item' => esc_html__('View Artifact', 'afspacemuseum'),
    'all_items' => esc_html__('All Artifacts', 'afspacemuseum'),
    'new_item' => esc_html__('New Artifact', 'afspacemuseum'),
    'not_found' => esc_html__('No Artifacts Found', 'afspacemuseum')
  );

  $artifacts_args = array(
    'labels' => $artifacts_labels,
    'capability_type' => 'post',
    'public' => true,
    'menu_position' => 6,
    'menu_icon' => 'dashicons-awards',
    'query_var' => 'artifacts',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title',
      'editor',
      'custom-fields',
      'revisions',
      'thumbnail'
    )
  );
  register_post_type('artifacts', $artifacts_args);

  register_taxonomy(
    'exhibits', 
    'artifacts',
    array(
      'hierarchical' => true,
      'show_admin_column' => true,
      'public' => true,
      'show_in_rest' => true,
      'labels' => array(
        'name' => esc_html__('Exhibits', 'afspacemuseum'),
        'singular_name' => esc_html__('Exhibit', 'afspacemuseum'),
        'all_items' => esc_html__('All Exhibits', 'afspacemuseum'),
        'edit_item' => esc_html__('Edit Exhibit', 'afspacemuseum'),
        'view_item' => esc_html__('View Exhibit', 'afspacemuseum'),
        'update_item' => esc_html__('Update Exhibit', 'afspacemuseum'),
        'add_new_item' => esc_html__('Add New Exhibit', 'afspacemuseum'),
        'parent_item' => esc_html__('Parent Exhibit', 'afspacemuseum'),
        'search_items' => esc_html__('Search Exhibits', 'afspacemuseum'),
        'popular_items' => esc_html__('Popular Exhibits', 'afspacemuseum'),
        'add_or_remove_item' => esc_html__('Add or Remove Exhibit', 'afspacemuseum'),
        'not_found' => esc_html__('No Exhibits Found', 'afspacemuseum'),
        'back_to_items' => esc_html__('Back to Exhibits', 'afspacemuseum')
      )
    )
  );

  $sites_labels = array(
    'name' => esc_html_x('Missile Test Sites', 'post type name', 'afspacemuseum'),
    'singular_name' => esc_html_x('Missile Test Site', 'post type singular name', 'afspacemuseum'),
    'menu_name' => esc_html_x('Missile Test Sites', 'post type menu name', 'afspacemuseum'),
    'add_new_item' => esc_html__('Add New Site', 'afspacemuseum'),
    'search_items' => esc_html__('Search Sites', 'afspacemuseum'),
    'edit_item' => esc_html__('Edit Site', 'afspacemuseum'),
    'view_item' => esc_html__('View Site', 'afspacemuseum'),
    'all_items' => esc_html__('All Sites', 'afspacemuseum'),
    'new_item' => esc_html__('New Site', 'afspacemuseum'),
    'not_found' => esc_html__('No Sites Found', 'afspacemuseum')
  );

  $sites_args = array(
    'labels' => $sites_labels,
    'capability_type' => 'post',
    'public' => true,
    'menu_position' => 6,
    'menu_icon' => 'dashicons-building',
    'query_var' => 'sites',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title',
      'editor',
      'custom-fields',
      'revisions',
      'thumbnail'
    )
  );
  register_post_type('sites', $sites_args);

  $facilities_labels = array(
    'name' => esc_html_x('Facilities', 'post type name', 'afspacemuseum'),
    'singular_name' => esc_html_x('Facility', 'post type singular name', 'afspacemuseum'),
    'menu_name' => esc_html_x('Facilities', 'post type menu name', 'afspacemuseum'),
    'add_new_item' => esc_html__('Add New Facility', 'afspacemuseum'),
    'search_items' => esc_html__('Search Facilities', 'afspacemuseum'),
    'edit_item' => esc_html__('Edit Facility', 'afspacemuseum'),
    'view_item' => esc_html__('View Facility', 'afspacemuseum'),
    'all_items' => esc_html__('All Facilities', 'afspacemuseum'),
    'new_item' => esc_html__('New Facility', 'afspacemuseum'),
    'not_found' => esc_html__('No Facilities Found', 'afspacemuseum')
  );

  $facilities_args = array(
    'labels' => $facilities_labels,
    'capability_type' => 'post',
    'public' => true,
    'menu_position' => 8,
    'menu_icon' => 'dashicons-store',
    'query_var' => 'facilities',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title',
      'editor',
      'custom-fields',
      'revisions',
      'thumbnail'
    )
  );
  register_post_type('facilities', $facilities_args);

  register_taxonomy(
    'facility_type', 
    'facilities',
    array(
      'hierarchical' => true,
      'show_admin_column' => true,
      'public' => true,
      'show_in_rest' => true,
      'labels' => array(
        'name' => esc_html__('Facility Types', 'afspacemuseum'),
        'singular_name' => esc_html__('Facility Type', 'afspacemuseum '),
        'all_items' => esc_html__('All Facility Types', 'afspacemuseum'),
        'edit_item' => esc_html__('Edit Facility Type', 'afspacemuseum'),
        'view_item' => esc_html__('View Facility Type', 'afspacemuseum'),
        'update_item' => esc_html__('Update Facility Type', 'afspacemuseum'),
        'add_new_item' => esc_html__('Add New Facility Type', 'afspacemuseum'),
        'parent_item' => esc_html__('Parent Facility Type', 'afspacemuseum'),
        'search_items' => esc_html__('Search Facility Types', 'afspacemuseum'),
        'popular_items' => esc_html__('Popular Facility Tpe', 'afspacemuseum'),
        'add_or_remove_item' => esc_html__('Add or Remove Facility Type', 'afspacemuseum'),
        'not_found' => esc_html__('No Facility Types Found', 'afspacemuseum'),
        'back_to_items' => esc_html__('Back to Facility Types', 'afspacemuseum')
      )
    )
  );

  $galleries_labels = array(
    'name' => esc_html_x('Galleries', 'post type name', 'afspacemuseum'),
    'singular_name' => esc_html_x('Galleries', 'post type singular name', 'afspacemuseum'),
    'menu_name' => esc_html_x('Galleries', 'post type menu name', 'afspacemuseum'),
    'add_new_item' => esc_html__('Add New Gallery', 'afspacemuseum'),
    'search_items' => esc_html__('Search Galleries', 'afspacemuseum'),
    'edit_item' => esc_html__('Edit Gallery', 'afspacemuseum'),
    'view_item' => esc_html__('View Gallery', 'afspacemuseum'),
    'all_items' => esc_html__('All Galleries', 'afspacemuseum'),
    'new_item' => esc_html__('New Gallery', 'afspacemuseum'),
    'not_found' => esc_html__('No Galleries Found', 'afspacemuseum')
  );

  $galleries_args = array(
    'labels' => $galleries_labels,
    'capability_type' => 'post',
    'public' => true,
    'menu_position' => 9,
    'menu_icon' => 'dashicons-images-alt2',
    'query_var' => 'galleries',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title',
      'editor',
      'custom-fields',
      'revisions',
      'thumbnail'
    )
  );
  register_post_type('galleries', $galleries_args);

  register_taxonomy(
    'gallery_categories',
    'galleries',
    array(
      'hierarchical',
      'show_admin_column' => true,
      'public' => true,
      'show_in_rest' => true,
      'labels' => array(
        'name' => esc_html__('Gallery Categories', 'afspacemuseum'),
        'singular_name' => esc_html__('Gallery Category', 'afspacemuseum'),
        'all_items' => esc_html__('All Gallery Categories', 'afspacemuseum'),
        'edit_item' => esc_html__('Edit Gallery Category', 'afspacemuseum'),
        'view_item' => esc_html__('View Gallery Category', 'afspacemuseum'),
        'update_item' => esc_html__('Update Gallery Category', 'afspacemuseum'),
        'add_new_item' => esc_html__('Add New Gallery Category', 'afspacemuseum'),
        'parent_item' => esc_html__('Parent Gallery Category', 'afspacemuseum'),
        'search_items' => esc_html__('Search Gallery Categories', 'afspacemuseum'),
        'popular_items' => esc_html__('Popular Gallery Categories', 'afspacemuseum'),
        'add_or_remove_item' => esc_html__('Add or Remove Gallery Category', 'afspacemuseum'),
        'not_found' => esc_html__('No Gallery Categories Found', 'afspacemuseum'),
        'back_to_items' => esc_html__('Back to Gallery Categories', 'afspacemuseum')
      )
    )
  );

  $missileer_labels = array(
    'name' => esc_html_x('Missileers', 'post type name', 'afspacemuseum'),
    'singular_name' => esc_html_x('Missileer', 'post type singular name', 'afspacemuseum'),
    'menu_name' => esc_html_x('Missileers', 'post type menu name', 'afspacemuseum'),
    'add_new_item' => esc_html__('Add New Missileer', 'afspacemuseum'),
    'search_items' => esc_html__('Search Missileers', 'afspacemuseum'),
    'edit_item' => esc_html__('Edit Missileer', 'afspacemuseum'),
    'view_item' => esc_html__('View Missileer', 'afspacemuseum'),
    'all_items' => esc_html__('All Missileers', 'afspacemuseum'),
    'new_item' => esc_html__('New Missileer', 'afspacemuseum'),
    'not_found' => esc_html__('No Missileers Found', 'afspacemuseum')
  );

  $missileer_args = array(
    'labels' => $missileer_labels,
    'capability_type' => 'post',
    'public' => true,
    'menu_position' => 10,
    'menu_icon' => 'dashicons-text-page',
    'query_var' => 'missileers',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title', 
      'editor',
      'custom-fields',
      'revisions',
      'thumbnail'
    )
  );
  register_post_type('missileers', $missileer_args);

  $brick_labels = array(
    'name' => esc_html_x('Legacy Wall Bricks', 'post type name', 'afspacemuseum'),
    'singular_name' => esc_html_x('Legacy Wall Brick', 'post type singular name', 'afspacemuseum'),
    'menu_name' => esc_html_x('Legacy Wall', 'post type menu name', 'afspacemuseum'),
    'add_new_item' => esc_html__('Add New Brick', 'afspacemuseum'),
    'search_items' => esc_html__('Search Bricks', 'afspacemuseum'),
    'edit_item' => esc_html__('Edit Brick', 'afspacemuseum'),
    'view_item' => esc_html__('View Brick', 'afspacemuseum'),
    'all_items' => esc_html__('All Bricks', 'afspacemuseum'),
    'new_item' => esc_html__('New Brick', 'afspacemuseum'),
    'not_found' => esc_html__('No Bricks Found', 'afspacemuseum')
  );

  $brick_args = array(
    'labels' => $brick_labels,
    'capability_type' => 'post',
    'public' => true,
    'menu_position' => 10,
    'menu_icon' => 'dashicons-layout',
    'query_var' => 'brick',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title',
      'custom-fields',
      'revisions',
      'thumbnail'
    )
  );
  register_post_type('brick', $brick_args);

  register_taxonomy(
    'company',
    'brick',
    array(
      'hierarchical' => true,
      'show_admin_column' => true,
      'public' => true,
      'show_in_rest' => true,
      'labels' => array(
        'name' => esc_html__('Companies', 'afspacemuseum'),
        'singular_name' => esc_html__('Company', 'afspacemuseum'),
        'all_items' => esc_html__('All Companies', 'afspacemuseum'),
        'edit_item' => esc_html__('Edit Company', 'afspacemuseum'),
        'view_item' => esc_html__('View Company', 'afspacemuseum'),
        'update_item' => esc_html__('Update Company', 'afspacemuseum'),
        'add_new_item' => esc_html__('Add New Company', 'afspacemuseum'),
        'parent_item' => esc_html__('Parent Company', 'afspacemuseum'),
        'search_items' => esc_html__('Search Companies', 'afspacemuseum'),
        'popular_items' => esc_html__('Popular Companies', 'afspacemuseum'),
        'add_or_remove_item' => esc_html__('Add or Remove Company', 'afspacemuseum'),
        'not_found' => esc_html__('No Companies Found', 'afspacemuseum'),
        'back_to_items' => esc_html__('Back to Companies', 'afspacemuseum')
      )
    )
  );
}