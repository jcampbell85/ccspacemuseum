<div class="swiper-container">
  <div class="swiper-wrapper">
    <?php 
      foreach($gallery_images as $gallery_image): ?>

        <div class="swiper-slide">
          <?php echo wp_get_attachment_image($gallery_image['id'], 'full', false, array('class' => 'img-fluid d-block mx-auto', 'alt' => esc_attr($gallery_image['alt']))); ?>
          <h4 class="slide-caption"><?php echo esc_html($gallery_image['caption']); ?></h4>
        </div>

      <?php endforeach; ?>
  </div>
  <div class="swiper-pagination"></div>
</div>
