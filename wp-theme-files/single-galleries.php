<?php get_header(); ?>
<main id="main">
  <div class="container">
    <?php
      $galleries = get_field('galleries');
      if($galleries): ?>
        <div class="row">
          <div class="col-md-6">
            <?php 
              $first_gallery = $galleries[0]; 
              $first_gallery_title = sanitize_title($first_gallery['gallery_title']);
            ?>
            <div class="gallery mt-0" id="<?php echo esc_attr($first_gallery_title); ?>-0">
              <h3 class="gallery-title"><?php echo esc_html($first_gallery_title); ?></h3>
              <?php 
                $first_gallery_images = $first_gallery['gallery_images'];
                if($first_gallery_images): ?>
                  <div class="swiper-container">
                    <div class="swiper-wrapper">
                      <?php
                        foreach($first_gallery_images as $gallery_image){
                          include(locate_template('partials/gallery-slide.php'));
                        }
                      ?>
                    </div>
                    <div class="swiper-pagination"></div>
                  </div>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-md-6">
            <h2><?php the_field('gallery_main_title'); ?></h2>
            <?php if(have_rows('gallery_related_links')): ?>
              <p><?php echo esc_html__('Related Pages', 'afspacemuseum'); ?></p>
              <ul>
                <?php while(have_rows('gallery_related_links')): the_row(); ?>

                  <?php $related_link = get_field('related_link'); ?>
                  <li><a href="<?php echo esc_url($related_link['url']); ?>"><?php echo esc_html($related_link['title']); ?></a></li>

                <?php endwhile; ?>
              </ul>
            <?php endif; ?>
          </div>
        </div>

        <div class="row">
          <?php $i = 0; foreach($galleries as $gallery): ?>
            <?php if($i > 0): ?>

              <div class="col-md-6">
                <?php $gallery_title = sanitize_title($gallery['gallery_title']); ?>
                <div class="gallery" id="<?php echo esc_attr($gallery_title) . '-' . $i; ?>">
                  <h3 class="gallery-title"><?php echo esc_html($gallery_title); ?></h3>
                  <?php
                    $gallery_images = $gallery['gallery_images'];
                    if($gallery_images): ?>
                      <div class="swiper-container">
                        <div class="swiper-wrapper">
                          <?php
                            foreach($gallery_images as $gallery_image){
                              include(locate_template('partials/gallery-slide.php'));
                            }
                          ?>
                        </div>
                        <div class="swiper-pagination"></div>
                      </div>
                  <?php endif; ?>
                </div>
              </div>

            <?php endif; ?>
          <?php $i++; endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="mt-5 text-center">
      <a href="<?php echo esc_url(home_url('galleries')); ?>" class="btn-main btn-alt"><?php echo esc_html__('Back to Main Archive', 'afspacemuseum'); ?></a>
      <a href="<?php echo esc_url(home_url('exhibits')); ?>" class="btn-main"><?php echo esc_html__('Our Exhibits', 'afspacemuseum'); ?></a>
    </div>
  </div>
</main>
<?php get_footer();