<a href="<?php echo esc_url($card_link); ?>" class="text-over-image">
  <div class="bg-img" style="background-image:url(<?php echo esc_url($card_image['url']); ?>);"></div>
  <div class="caption">
    <h3><?php echo esc_html($card_title); ?></h3>
    <?php 
      if($card_description){
        echo '<p>' . wp_kses_post($card_description) . '</p>';
      }
    ?>
  </div>
</a>