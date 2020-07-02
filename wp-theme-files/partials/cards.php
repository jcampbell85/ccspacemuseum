<a href="<?php echo esc_url($card_link); ?>" class="card">
  <div class="card-img-top">
    <img src="<?php echo esc_url($card_image_url); ?>" class="" alt="<?php echo esc_attr($card_image_alt); ?>" />
  </div>
  <div class="card-body">
    <h3 class="card-title"><?php echo esc_html($card_title); ?></h3>
    <?php
      if(isset($card_description)){
        echo wp_kses_post($card_description);
      }
    ?>
  </div>
</a>