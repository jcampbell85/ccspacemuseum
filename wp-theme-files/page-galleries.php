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
    $galleries = new WP_Query(array(
      'post_type' => 'galleries',
      'posts_per_page' => -1,
      'orderby' => 'menu_order',
      'order' => 'ASC',
      'status' => 'publish'
    ));

    if($galleries->have_posts()): ?>
      <div class="container-fluid">
        <section id="galleries">
          <div class="card-deck">
            <?php while($galleries->have_posts()): $galleries->the_post(); ?>

              <?php
                $card_title = get_the_title();
                $card_image_url = get_the_post_thumbnail_url(get_the_ID(), 'card-thumb');
                $card_image_alt = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);

                if(!$card_image_url){
                  $card_image = get_field('default_gallery_image', 'option');
                  //$card_image_url = $card_image['url'];
                  $card_image_url = $card_image['sizes']['card-thumb'];
                  $card_image_alt = $card_image['alt'];
                }
                $card_link = get_permalink();

                include(locate_template('partials/cards.php'));
              ?>

            <?php endwhile; wp_reset_postdata(); ?>
          </div>
        </section>
      </div>
    <?php endif; ?>
</main>
<?php get_footer();