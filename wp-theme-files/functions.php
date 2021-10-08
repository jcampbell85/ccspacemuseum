<?php
add_action('wp_footer', 'show_template');
function show_template() {
  global $template;
  
  if(WP_DEBUG === true){
    print_r($template);
  }
}

//add_filter('acf/settings/show_admin', '__return_false');

add_action('wp_enqueue_scripts', 'jquery_cdn');
function jquery_cdn(){
  if(!is_admin()){
    wp_deregister_script('jquery');
    wp_register_script('jquery', 'https://code.jquery.com/jquery-3.5.1.min.js', false, null, true);
    wp_enqueue_script('jquery');
  }
}

add_action('wp_enqueue_scripts', 'afspacemuseum_scripts');
function afspacemuseum_scripts(){
  wp_register_script(
    'bootstrap-popper',
    'https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js',
    array('jquery'),
    '',
    true
  );

  wp_register_script(
    'bootstrap-scripts',
    'https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js',
    array('jquery', 'bootstrap-popper'),
    '',
    true
  );

  wp_register_script(
    'isotope',
    'https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js',
    array('jquery'),
    '',
    true
  );

  wp_register_script(
    'afspacemuseum-scripts',
    get_stylesheet_directory_uri() . '/js/custom-scripts.min.js',
    array('jquery', 'bootstrap-scripts'),
    '',
    true
  );

  wp_enqueue_script('bootstrap-popper');
  wp_enqueue_script('bootstrap-scripts');
  if(is_page('legacy-wall')){
    wp_enqueue_script('isotope');
  }
  wp_enqueue_script('afspacemuseum-scripts');

  wp_localize_script('afspacemuseum-scripts', 'afspacemuseum_settings', array(
    'afspacemuseum_ajaxurl' => admin_url('admin-ajax.php'),
    'error' => esc_html__('Sorry, something went wrong. Please try again.', 'afspacemuseum'),
    'ajax_nonce' => wp_create_nonce('afspacemuseum_ajax_nonce')
  ));
}

add_filter('script_loader_tag', 'afspacemuseum_add_script_meta', 10, 2);
function afspacemuseum_add_script_meta($tag, $handle){
  switch($handle){
    case 'jquery':
      $tag = str_replace('></script>', ' integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>', $tag);
      break;

    case 'bootstrap-popper':
      $tag = str_replace('></script>', ' integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>', $tag);
      break;

    case 'bootstrap-scripts':
      $tag = str_replace('></script>', ' integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>', $tag);
      break;
  }

  return $tag;
}

add_action('wp_enqueue_scripts', 'afspacemuseum_styles');
function afspacemuseum_styles(){
  wp_register_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap'
  );

  wp_register_style(
    'afspacemuseum-css',
    get_stylesheet_directory_uri() . '/style.css'
  );

  wp_enqueue_style('google-fonts');
  wp_enqueue_style('afspacemuseum-css');
}

add_action('enqueue_block_editor_assets', 'afspacemuseum_admin_styles');
function afspacemuseum_admin_styles(){
  wp_enqueue_style(
    'editor-style',
    get_stylesheet_directory_uri() . '/editor.css'
  );
}

add_action('after_setup_theme', 'afspacemuseum_setup');
function afspacemuseum_setup(){
  add_theme_support('post-thumbnails');
  add_image_size('card-thumb', 310, 290, true);
  add_image_size('wall-logo', 75, 75, true);

  add_theme_support(
    'html5',
    array(
      'comment-form',
      'comment-list',
      'gallery',
      'caption'
    )
  );

  //add_theme_support('editor-styles');
  add_theme_support('wp-block-styles');
  add_theme_support('responsive-embeds');

  register_nav_menus(array(
    'header-nav' => 'Header Navigation',
    'footer-nav-one' => 'Footer Navigation 1',
    'footer-nav-two' => 'Footer Navigation 2',
    'footer-nav-three' => 'Footer Navigation 3'
  ));

  load_theme_textdomain('afspacemuseum', get_stylesheet_directory_uri() . '/languages');
}

require_once dirname(__FILE__) . '/includes/class-wp-bootstrap-navwalker.php';
require_once dirname(__FILE__) . '/includes/header-fallback-menu.php';
require_once dirname(__FILE__) . '/includes/afspacemuseum-post-types.php';

add_action('init', 'afspacemuseum_create_post_types');

add_filter('block_categories', 'afspacemuseum_custom_block_categories', 10, 2);
function afspacemuseum_custom_block_categories($categories, $post){
  return array_merge(
    $categories,
    array(
      array(
        'slug' => 'custom-blocks',
        'title' => esc_html__('Custom Blocks', 'afspacemuseum'),
        'icon' => 'wordpress'
      )
    )
  );
}

add_action('acf/init', 'afspacemuseum_register_blocks');
function afspacemuseum_register_blocks(){
  if(function_exists('acf_register_block_type')){
    acf_register_block_type(array(
      'name' => 'prestyled_button',
      'title' => esc_html__('Pre-Styled Button', 'afspacemuseum'),
      'description' => esc_html__('Add a pre-styled button.', 'afspacemuseum'),
      'category' => 'custom-blocks',
      'mode' => 'auto',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/prestyled-button.php'
    ));

    acf_register_block_type(array(
      'name' => 'header_banner',
      'title' => esc_html__('Header Banner', 'afspacemuseum'),
      'description' => esc_html__('Add a full width banner with header text.', 'afspacemuseum'),
      'category' => 'custom-blocks',
      'mode' => 'auto',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/header-banner.php'
    ));

    acf_register_block_type(array(
      'name' => 'cards-block',
      'title' => esc_html__('Cards Block', 'afspacemuseum'),
      'description' => esc_html__('Add a block of cards.', 'afspacemuseum'),
      'category' => 'custom-blocks',
      'mode' => 'auto',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/cards-block.php'
    ));

    acf_register_block_type(array(
      'name' => 'icon-links',
      'title' => esc_html__('Icon Links', 'afspacemuseum'),
      'description' => esc_html__('Add a section of Icon Links', 'afspacemuseum'),
      'category' => 'custom-blocks',
      'mode' => 'auto',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/icon-links.php'
    ));

    acf_register_block_type(array(
      'name' => 'text-over-image-cards',
      'title' => esc_html__('Text Over Image Cards', 'afspacemuseum'),
      'description' => esc_html__('Add a section of Text Over Image Cards', 'afspacemuseum'),
      'category' => 'custom-blocks',
      'mode' => 'auto',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/text-over-image-block.php'
    ));

    acf_register_block_type(array(
      'name' => 'custom-gallery',
      'title' => esc_html__('Custom Gallery', 'afspacemuseum'),
      'description' => esc_html__('Add a custom image gallery.', 'afspacemuseum'),
      'category' => 'custom-blocks',
      'mode' => 'edit',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/gallery-block.php'
    ));
  }
}

add_action('acf/init', 'afspacemuseum_acf_options_page');
function afspacemuseum_acf_options_page(){
  if(function_exists('acf_add_options_page')){
    acf_add_options_page(array(
      'page_title' => esc_html__('Theme Settings', 'afspacemuseum'),
      'menu_title' => esc_html__('Theme Settings', 'afspacemuseum'),
      'menu_slug' => 'theme-settings',
      'parent_slug' => '',
      'capability' => 'edit_posts'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Logos', 'afspacemuseum'),
      'menu_title' => esc_html__('Logos', 'afspacemuseum'),
      'parent_slug' => 'theme-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Contact Info', 'afspacemuseum'),
      'menu_title' => esc_html__('Contact Info', 'afspacemuseum'),
      'parent_slug' => 'theme-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Default Images', 'afspacemuseum'),
      'menu_title' => esc_html__('Default Images', 'afspacemuseum'),
      'parent_slug' => 'theme-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => esc_html__('Quick Links Section Settings', 'afspacemuseum'),
      'menu_title' => esc_html__('Quick Links', 'afspacemuseum'),
      'parent_slug' => 'theme-settings'
    ));
  }
}

function afspacemuseum_get_button_class($button_style){
  $button_class = 'btn-main';

  switch($button_style){
    case 'clear_background':
      $button_class .= ' btn-transparent';
    break;

    case 'red_background':
      $button_class .= ' btn-alt';
    break;

    default:
  }

  return $button_class;
}

add_action('wp_ajax_missileer_get_issues', 'missileer_issues');
add_action('wp_ajax_nopriv_missileer_get_issues', 'missileer_issues');
function missileer_issues(){
  check_ajax_referer('afspacemuseum_ajax_nonce', 'ajax_nonce');

  if(isset($_POST['missileer_year'])){
    $year = $_POST['missileer_year'];

    $missileer_issues = new WP_Query(array(
      'post_type' => 'missileers',
      'name' => $year,
    ));

    if($missileer_issues->have_posts()){
      echo '<div class="card-deck">';
      while($missileer_issues->have_posts()){
        $missileer_issues->the_post();

        $card_image_url = get_the_post_thumbnail_url();
        $card_image_alt = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
        if(!$card_image_url){
          $card_image = get_field('default_missileer_image', 'option');
          $card_image_url = $card_image['url'];
          $card_image_alt = $card_image['alt'];
        }

        if(have_rows('missileer_issues')){
          while(have_rows('missileer_issues')){
            the_row();
            $card_file = get_sub_field('missileer_issue');
            $card_link = $card_file['url'];
            $card_title = $card_file['title'];

            include(locate_template('partials/cards.php'));
          }
        }
      }
      echo '</div>';
    }
    else{
      echo '<div class="card-deck">';
      get_template_part('partials/no-content');
      echo '</div>';
    }

  }

  wp_die();
}