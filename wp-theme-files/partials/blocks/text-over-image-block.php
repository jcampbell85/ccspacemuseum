<?php if(have_rows('text_over_image_cards')): ?>
  <div class="text-over-image-cards">
    <?php while(have_rows('text_over_image_cards')): the_row(): ?>

      <?php
        $card_title = get_sub_field('text_over_image_card_title');
        $card_description = get_sub_field('text_over_image_card_description');
        $card_link_object = get_sub_field('text_over_image_card_link');
        $card_link = $card_link_object['url'];
        $card_image = get_sub_field('text_over_image_card_image');

        include(locate_template('partials/text-over-image-cards.php'));
      ?>

    <?php endwhile; ?>
  </div>
<?php endif; ?>