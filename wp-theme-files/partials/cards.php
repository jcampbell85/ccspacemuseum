<a href="<?php echo esc_url($card_link); ?>" class="card">
  <div class="card-img-top">
    <img src="<?php echo esc_url($card_image['url']); ?>" class="" alt="<?php echo esc_attr($card_image['alt']); ?>" />
  </div>
  <div class="card-body">
    <h3 class="card-title"><?php echo esc_html($card_title); ?></h3>
    <?php
      if($card_description){
        echo wp_kses_post($card_description);
      }
    ?>
  </div>
</a>