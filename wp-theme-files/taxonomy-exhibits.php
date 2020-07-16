<?php get_header(); ?>
  <?php get_template_part('partials/exhibits_nav'); ?>

<main id="main">
  <div class="container">
    <article class="main-content" data-aos="fade-in">
      <?php
        $term = get_queried_object();
        $exhibit_intro = get_field('exhibit_page_intro', $term);
        if($exhibit_intro){
          echo apply_filters('the_content', $exhibit_intro);
        }
      ?>
    </article>
  </div>

  <?php 
  $artifacts = new WP_Query(array(
    'post_type' => 'artifacts',
    'posts_per_page' => -1,
    'orderby' => 'menu_order',
    'order' => 'ASC',
    'tax_query' => array(
      array(
        'taxonomy' => 'exhibits',
        'field' => 'slug',
        'terms' => $term->slug
      )
    )
  ));
  if($artifacts->have_posts()): ?>
    <div class="container-fluid">
      <section class="card-deck">
        <?php 
          while($artifacts->have_posts()){
            $artifacts->the_post();
            get_template_part('partials/loop', 'small_card');
          }
        ?>
      </section>
    </div>
  <?php endif; ?>

  <?php get_template_part('partials/bottom_links'); ?>
</main>
<?php get_footer();