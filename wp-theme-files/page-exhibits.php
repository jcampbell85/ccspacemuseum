<?php get_header(); ?>
<main id="main">
  <div class="container">
    <article class="main-content" data-aos="fade-in">
      <?php
        if(have_posts()){
          while(have_posts()){
            the_post();
            the_content();
          }
        }
      ?>
    </article>
  </div>

  <?php
    $exhibits = get_terms(array(
      'taxonomy' => 'exhibits',
      'orderby' => 'term_order',
      'order' => 'ASC',
      'hide_empty' => false,
      'child_of' => false
    ));
  
    if(!empty($exhibits) && !is_wp_error($exhibits)): ?>
      <div class="container-fluid">
        <section id="exhibits">
          <div class="card-deck">
            <?php
              foreach($exhibits as $exhibit){
                $card_title = $exhibit->name;
                $card_description = $exhibit->description;
                $card_link = get_term_link($exhibit);
                $card_image = get_field('exhibit_image', $exhibit);
                if(!$card_image){
                  $card_image = get_field('default_exhibit_image', 'option');
                }

                //$card_image_url = $card_image['url'];
                $card_image_url = $card_image['sizes']['card-thumb'];
                $card_image_alt = $card_image['alt'];

                include(locate_template('partials/cards.php'));
              }
            ?>
          </div>
        </section>
      </div>
    <?php endif; ?>
</main>
<?php get_footer();