<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <meta http-equiv="cache-control" content="public">
  <meta http-equiv="cache-control" content="private">

  <title><?php echo esc_html(bloginfo('name')); ?></title>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <header id="header">
    <div class="container-fluid">
      <nav class="navbar navbar-expand-lg">
        <a href="<?php echo esc_url(home_url()); ?>" class="navbar-brand">
          <?php $header_logo = get_field('header_logo', 'option'); ?>
          <img src="<?php echo esc_url($header_logo['url']); ?>" class="navbar-logo" alt="<?php echo esc_attr($header_logo['alt']); ?>" />
        </a>
        <button type="button" class="navbar-toggler collapsed" data-toggle="collapse" data-target="#header-nav" aria-controls="header-nav" aria-expanded="false" aria-label="<?php echo esc_html__('Toggle Navigation', 'afspacemuseum'); ?>">
          <svg class="icon-bars">
            <use xlink:href="#icon-bars" />
          </svg>
        </button>

        <div class="search-location mr-0 order-lg-12">
          <button type="button" id="btn-search" class="btn-search" aria-label="<?php echo esc_html__('Toggle Search Field', 'afspacemuseum'); ?>">
            <svg class="search-btn">
              <use xlink:href="#icon-search" />
            </svg>
          </button>
          <a href="<?php echo esc_url(home_url('location-and-hours')); ?>" class="btn-location">
            <svg class="location-btn">
              <use xlink:href="#icon-map-marker" />
            </svg>
          </a>
        </div>

        <?php
          $header_nav_args = array(
            'theme_location' => 'header-nav',
            'menu' => '',
            'container' => 'div',
            'container_id' => 'header-nav',
            'container_class' => 'navbar-collapse collapse',
            'menu_id' => '',
            'menu_class' => 'navbar-nav mr-auto',
            'echo' => true,
            'fallback_cb' => 'afspacemuseum_header_fallback_menu',
            'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
            'depth' => 2,
            'walker' => new WP_Bootstrap_Navwalker()
          );
          wp_nav_menu($header_nav_args);
        ?>

      </nav>
    </div>

    <div id="search-bar">
      <div class="container">
        <?php get_search_form(); ?>
      </div> 
    </div>
  </header>

<?php
if(is_tax('exhibits')){
  $field_location = get_queried_object();
}
else{
  $field_location = get_the_ID();
}
if(have_rows('hero_style', $field_location)){
  while(have_rows('hero_style', $field_location)){
    the_row();
    $hero_style = get_row_layout();
    switch($hero_style){
      case 'slideshow': ?>
        <?php if(have_rows('hero_slides')): ?>
          <section id="hero" class="hp-hero">
            <div class="swiper-container">
              <div class="swiper-wrapper">
                <?php while(have_rows('hero_slides')): the_row(); ?>
                  <?php
                    $slide_image = get_sub_field('slide_background_image');
                    $slide_image_css = get_sub_field('slide_background_image_css');

                    $slide_link = get_sub_field('slide_caption_link');
                  ?>
                  <div class="swiper-slide" style="background-image:url(<?php echo esc_url($slide_image['url']); ?>); <?php echo esc_attr($slide_image_css); ?>">
                    <div class="container">
                      <div class="hero-caption">
                        <div class="row">
                          <div class="col-md-5 order-md-12 message" data-aos="fade-right">
                            <p><?php the_sub_field('slide_caption'); ?></p>
                          </div>
                          <div class="col-md-7 order-md-1 title" data-aos="fade-left">
                            <h1><?php the_sub_field('slide_caption_title'); ?></h1>
                            <?php if($slide_link): ?>
                              <a href="<?php echo esc_url($slide_link['url']); ?>" class="btn-main btn-transparent"><?php echo esc_html($slide_link['title']); ?></a>
                            <?php endif; ?>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endwhile; ?>
              </div>

              <div class="swiper-pagination"></div>
            </div>
          </section>
        <?php endif; ?>
      <?php break;

      case 'image_with_caption': ?>
        <?php 
          $hero_image = get_sub_field('hero_background_image');
          $hero_image_css = get_sub_field('hero_background_image_css');

          $hero_link = get_sub_field('hero_caption_link');
        ?>
        <section id="hero" class="hero" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>); <?php echo esc_attr($hero_image_css); ?>">
          <div class="container">
            <div class="hero-caption">
              <div class="row">
                <div class="col-sm-5 title" data-aos="fade-left">
                  <h1><?php the_sub_field('hero_caption_title'); ?></h1>
                  <?php if($hero_link): ?>
                    <a href="<?php echo esc_url($hero_link['url']); ?>" class="btn-main btn-transparent"><?php echo esc_html($hero_link['title']); ?></a>
                  <?php endif; ?>
                </div>
                <div class="col-sm-7 story" data-aos="fade-right">
                  <?php the_sub_field('hero_caption'); ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      <?php break;

      default: ?>
        <section id="hero" class="title-hero">
          <div class="container">
            <h1><?php the_sub_field('page_title'); ?></h1>
          </div>
        </section>

<?php 
    } //end switch
  } //end while
} //end if