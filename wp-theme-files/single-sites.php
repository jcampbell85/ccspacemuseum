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
    $site_id = get_the_ID();
    $has_facilities = new WP_Query(array(
      'post_type' => 'facilities',
      'meta_query' => array(
        array(
          'key' => 'site',
          'value' => '"' . $site_id . '"',
          'compare' => 'LIKE'
        )
      )
    ));

    if($has_facilities->have_posts()): ?>
      <div class="container-fluid">
        <section id="facilities">

          <?php
            $facility_types = get_terms(array(
              'taxonomy' => 'facility_type',
              'orderby' => 'term_order',
              'order' => 'ASC',
              'hide_empty' => true,
              'child_of' => false
            ));

            if(!empty($facility_types) && !is_wp_error($facility_types)):
              foreach($facility_types as $facility_type):
                $facilities = new WP_Query(array(
                  'post_type' => 'facilities',
                  'posts_per_page' => -1,
                  'orderby' => 'menu_order',
                  'order' => 'ASC',
                  'tax_query' => array(
                    array(
                      'taxonomy' => 'facility_type',
                      'field' => 'slug',
                      'terms' => $facility_type->slug
                    )
                  ),
                  'meta_query' => array(
                    array(
                      'key' => 'site',
                      'value' => '"' . $site_id . '"',
                      'compare' => 'LIKE'
                    )
                  )
                ));

                if($facilities->have_posts()): ?>

                  <div class="facility_type">
                    <h2><?php echo esc_html($facility_type->name); ?></h2>
                    <div class="card-deck">
                      <?php while($facilities->have_posts()): $facilities->the_post(); ?>
                        <?php get_template_part('partials/loop', 'small_card'); ?>
                      <?php endwhile; wp_reset_postdata(); ?>
                    </div>
                  </div>

              <?php endif; ?>
            <?php endforeach; ?>
          <?php endif; ?>
        </section>
      </div>
    <?php endif; wp_reset_postdata(); ?>
</main>
<?php get_footer();