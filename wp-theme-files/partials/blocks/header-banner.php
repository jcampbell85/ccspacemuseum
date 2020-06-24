<?php
  $banner_text = get_field('banner_text');

  if($banner_text): ?>

    <div class="header-banner">
      <h2><?php echo esc_html($banner_text); ?></h2>
    </div>

  <?php endif; ?>