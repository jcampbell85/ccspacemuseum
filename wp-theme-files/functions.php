<?php
add_action('wp_footer', 'show_template');
function show_template() {
  global $template;
  
  if(WP_DEBUG === true){
    print_r($template);
  }
}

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
    'afspacemuseum-scripts',
    get_stylesheet_directory_uri() . '/js/custom-scripts.min.js',
    array('jquery', 'bootstrap-scripts'),
    '',
    true
  );

  wp_enqueue_script('bootstrap-popper');
  wp_enqueue_script('bootstrap-scripts');
  wp_enqueue_script('afspacemuseum-scripts');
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

add_action('after_setup_theme', 'afspacemuseum_setup');
function afspacemuseum_setup(){
  add_theme_support('post-thumbnails');
  //set_post_thumbnail_size(320, 320);

  add_theme_support(
    'html5',
    array(
      'comment-form',
      'comment-list',
      'gallery',
      'caption'
    )
  );

  add_theme_support('editor-styles');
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

function afspacemuseum_header_fallback_menu(){ ?>
  <div id="header-nav" class="navbar-collapse collapse">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('The Museum', 'afspacemuseum'); ?>"><?php echo esc_html__('The Museum', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('about-us')); ?>" class="dropdown-item"><?php echo esc_html__('About Us', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('sands-space-history-center')); ?>" class="dropdown-item"><?php echo esc_html__('Sands Space History Center', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('cape-canaveral-air-force-station')); ?>" class="dropdown-item"><?php echo esc_html__('Cape Canaveral Air Force Station', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('virtual-tour')); ?>" class="dropdown-item"><?php echo esc_html__('Virtual Tour', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('other-missile-test-sites')); ?>" class="dropdown-item"><?php echo esc_html__('Other Missile Test Sites', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('related-links')); ?>" class="dropdown-item"><?php echo esc_html__('Related Links', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('Artifacts', 'afspacemuseum'); ?>"><?php echo esc_html__('Artifacts', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('exhibits')); ?>" class="dropdown-item"><?php echo esc_html__('Exhibits', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('museum-facilities')); ?>" class="dropdown-item"><?php echo esc_html__('Museum Facilities', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('missiles-rockets')); ?>" class="dropdown-item"><?php echo esc_html__('Missiles & Rockets', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('missile-components')); ?>" class="dropdown-item"><?php echo esc_html__('Missile Components', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('payload-reentry-vehicles')); ?>" class="dropdown-item"><?php echo esc_html__('Payload & Reentry Vehicles', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('support-hardware')); ?>" class="dropdown-item"><?php echo esc_html__('Support Hardware', 'afspacemuseum'); ?>></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('history-markers-displays')); ?>" class="dropdown-item"><?php echo esc_html__('History Markers & Displays', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('Archives', 'afspacemuseum'); ?>"><?php echo esc_html__('Archives', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('research-library')); ?>" class="dropdown-item"><?php echo esc_html__('Research Library', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('missile-photograph-collection')); ?>" class="dropdown-item"><?php echo esc_html__('Missile Photograph Collection', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('missileer-archives')); ?>" class="dropdown-item"><?php echo esc_html__('"Missileer" Archives', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('video-archives')); ?>" class="dropdown-item"><?php echo esc_html__('Video Archives', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('Support', 'afspacemuseum'); ?>"><?php echo esc_html__('Support', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('our-foundation')); ?>" class="dropdown-item"><?php echo esc_html__('Our Foundation', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('donate'); ?>" class="dropdown-item"><?php echo esc_html__('Donate', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('volunteer')); ?>" class="dropdown-item"><?php echo esc_html__('Volunteer', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('memorial-brick-garden')); ?>" class="dropdown-item"><?php echo esc_html__('Memorial Brick Garden', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <a href=#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('Visit Us', 'afspacemuseum'); ?>"><?php echo esc_html__('Visit Us', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('schedule-a-tour')); ?>" class="dropdown-item"><?php echo esc_html__('Schedule a Tour', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('location-hours')); ?>" class="dropdown-item"><?php echo esc_html__('Location & Hours', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
    </ul>
  </div>
<?php }