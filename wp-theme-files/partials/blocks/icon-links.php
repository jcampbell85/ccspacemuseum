<?php if(have_rows('icon_links')): ?>
  <div class="icon-links">

    <?php while(have_rows('icon_links')): the_row(); ?>
      <?php
        $icon_link = get_sub_field('icon_link');
        $icon = get_sub_field('icon');
        $icon_description = get_sub_field('icon_link_description');
      ?>
      <a href="<?php echo esc_url($icon_link['url']); ?>" class="icon-link">
        <img src="<?php echo esc_url($icon['url']); ?>" class="img-fluid d-block mx-auto" alt="<?php echo esc_attr($icon['alt']); ?>" />
        <h3><?php the_sub_field('icon_link_title'); ?></h3>
        <?php if($icon_description): ?>
          <p><?php echo wp_kses_post($icon_description); ?></p>
        <?php endif; ?>
      </a>

    <?php endwhile; ?>

  </div>
<?php endif; ?>