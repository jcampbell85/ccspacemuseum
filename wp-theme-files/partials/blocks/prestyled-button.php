<?php
  $btn_class = 'btn-main';
  switch(get_field('button_style')){
    case 'clear_background':
      $btn_class .= ' btn-transparent';
    break;

    case 'red_background':
      $btn_class .= ' btn-alt';
    break;

    default:
  }

  $link = get_field('button_link'); ?>

  <a href="<?php echo esc_url($link['url']); ?>" class="<?php echo $btn_class; ?>" target="<?php echo $link['target'] ? esc_attr($link['target']) : '_self'; ?>"><?php echo esc_html($link['title']); ?></a>