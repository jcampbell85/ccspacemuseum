<?php
  $btn_class = afspacemuseum_get_button_class(get_field('button_style'));
  $link = get_field('button_link');
  $align = $block['align'];
  $block_open = '';
  $block_close = '';

  switch($align){
    case 'left':
      $block_open = '<p class="text-left">';
      $block_close = '</p>';
    break;

    case 'right':
      $block_open = '<p class="text-right">';
      $block_close = '</p>';
    break;

    case 'center':
      $block_open = '<p class="text-center">';
      $block_close = '</p>';
    break;

    default:
  }
?>
<?php echo $block_open; ?>
  <a href="<?php echo esc_url($link['url']); ?>" class="<?php echo $btn_class; ?>" target="<?php echo $link['target'] ? esc_attr($link['target']) : '_self'; ?>"><?php echo esc_html($link['title']); ?></a>
<?php echo $block_close; ?>