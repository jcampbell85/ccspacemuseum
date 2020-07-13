<?php
if(have_rows('cards')){
  echo '<div class="card-deck">';

  while(have_rows('cards')){
    the_row();

    $card_title = get_sub_field('card_title');
    $card_description = get_sub_field('card_body');
    $card_link = get_sub_field('card_link');
    $card_link = $card_link['url'];

    $card_image = get_sub_field('card_image');
    //$card_image_url = $card_image['url'];
    $card_image_url = $card_image['sizes']['card-thumb'];
    $card_image_alt = $card_image['alt'];

    include(locate_template('partials/cards.php'));
  }

  echo '</div>';
}