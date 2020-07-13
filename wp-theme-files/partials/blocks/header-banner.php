<?php
  $banner_text = get_field('banner_text');

  if($banner_text): ?>
  
      </article>
    </div>
    <div class="header-banner mb-5">
      <h2><?php echo esc_html($banner_text); ?></h2>
    </div>
    <div class="container">
      <article class="main-content" data-aos="fade-in">

  <?php endif; ?>