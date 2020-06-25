<?php if(have_rows('cards')): ?>
  <div class="card-deck">
    <?php while(have_rows('cards')): the_row(); ?>

    <?php endwhile; ?>
  </div>
<?php endif; ?>

<?php
if(have_rows('cards')){
  echo '<div class="card-deck">';

  while(have_rows('cards')){
    the_row();

    $card_title = get_sub_field('card_title');
    $card_description = get_sub_field('card_body');
    $card_link = get_sub_field('card_link');
    $card_image = get_sub_field('card_image');

    include(locate_template('partials/cards.php'));
  }

  echo '</div>';
}