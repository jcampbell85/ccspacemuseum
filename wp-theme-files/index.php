<?php get_header(); ?>
<main id="main">
  <?php
    if(is_search()){
      echo '<div class="container-fluid">';
        echo '<h2>' . esc_html__('Showing results for' , 'afspacemuseum') . '&nbsp;&ldquo;' . get_search_query() . '&rdquo;</h2>';
      echo '</div>';
    }

    if(have_posts()){
      if(is_search() || !is_singular()){
        echo '<div class="container-fluid"><section class="card-deck">';

          while(have_posts()){
            the_post();
            get_template_part('partials/loop', 'small_card');
          }

        echo '</section></div>';
      }
      else{
        while(have_posts()){
          the_post();
          
          echo '<div class="container"><article class="main-content" data-aos="fade-in">';
            the_content();
          echo '</article></div>';

        }
      }
    }
    else{
      get_template_part('partials/no_content');
    }
  ?>
</main>
<?php get_footer();