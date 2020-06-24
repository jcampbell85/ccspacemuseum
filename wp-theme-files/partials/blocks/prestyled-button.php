<?php
  $btn_class = afspacemuseum_get_button_class(get_field('button_style'));
  $link = get_field('button_link'); ?>

  <a href="<?php echo esc_url($link['url']); ?>" class="<?php echo $btn_class; ?>" target="<?php echo $link['target'] ? esc_attr($link['target']) : '_self'; ?>"><?php echo esc_html($link['title']); ?></a>