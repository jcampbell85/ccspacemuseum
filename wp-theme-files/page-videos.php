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

  <?php if(have_rows('videos')): ?>
    <div class="container-fluid">
      <section id="videos">
        <div class="card-deck">
          <?php while(have_rows('videos')): the_row(); ?>

            <?php
              $card_title = get_sub_field('video_title');
              $card_description = get_sub_field('video_description');
              $card_link = get_sub_field('video_link');
              $card_image = get_sub_field('video_thumbnail');
              if(!$card_image){
                $card_image = get_field('default_video_thumbnail', 'option');
              }

              //$card_image_url = $card_image['url'];
              $card_image_url = $card_image['sizes']['card-thumb'];
              $card_image_alt = $card_image['alt'];
            
              include(locate_template('partials/cards.php'));
            ?>

          <?php endwhile; ?>
        </div>
      </section>
    </div>
  <?php endif; ?>
</main>
<?php get_footer();