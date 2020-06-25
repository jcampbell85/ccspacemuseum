<?php if(have_rows('bottom_links')): ?>
  <div class="container">
    <div class="bottom-links d-flex flex-column align-items-end">
      <?php while(have_rows('bottom_links')): the_row(); ?>
        <?php
          $btn_class = afspacemuseum_get_button_class(get_sub_field('bottom_links_button_style'));
          $link = get_sub_field('bottom_links_button_link');
        ?>
        <a href="<?php echo esc_url($link['url']); ?>" class="<?php echo $btn_class; ?>" target="<?php echo $link['target'] ? esc_attr($link['target']) : '_self'; ?>"><?php echo esc_html($link['title']); ?></a>
      <?php endwhile; ?>
    </div>
  </div>
<?php endif; ?>