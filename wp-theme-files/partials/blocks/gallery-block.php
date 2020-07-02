<?php
$gallery_title = get_field('gallery_title');
$gallery_slug = sanitize_title($gallery_title);
$gallery_images = get_field('gallery_images');

if(isset($gallery_images)): ?>
  <div class="gallery" id="<?php echo esc_attr($gallery_title); ?>">
    <h3 class="gallery-title"><?php echo esc_html($gallery['gallery_title']); ?></h3>

    <?php include(locate_template('partials/swiper-gallery.php')); ?>

  </div>
<?php endif; 