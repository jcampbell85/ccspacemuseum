<?php
  $exhibits = get_terms(array(
    'taxonomy' => 'exhibits',
    'orderby' => 'menu_order',
    'hide_empty' => false,
    'child_of' => false
  ));

  if(!empty($exhibits) && !is_wp_error($exhibits)){
    echo '<div class="text-over-image-cards">';
      foreach($exhibits as $exhibit){
        $card_title = $exhibit->name;
        $card_description = $exhibit->description;
        $card_link = get_term_link($exhibit);
        $card_image = get_field('exhibit_image', $exhibit->term_id);

        include(locate_template('partials/text-over-image-cards.php', false, false));
      }
    echo '</div>';
  }
