<div class="card small-card">
  <?php
    $card_image_url = get_the_post_thumbnail_url();
    if(!$card_image_url){
      $card_image = get_field('default_featured_image', 'option');
      $card_image_url = $card_image['url'];
    }

    $card_link = get_permalink();
  ?>
  <div class="card-img-top" style="background-image:url(<?php echo esc_url($card_image_url); ?>);"></div>
  <div class="card-body">
    <a href="<?php echo esc_url($card_link); ?>" class="card-title">
      <h3><?php the_title(); ?></h3>
    </a>
    <a href="<?php echo esc_url($card_link); ?>" class="card-link">
      <svg class="right-arrow">
        <use xlink:href="#icon-arrow-right" />
      </svg>
    </a>
  </div>
</div>