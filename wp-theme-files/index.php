<?php get_header(); ?>
<main id="main">
  <div class="container">
    <?php
      if(is_search()){
        echo '<h2>' . esc_html__('Showing results for' , 'afspacemuseum') . '&nbsp;&ldquo;' . get_search_query() . '&rdquo;</h2>';
      }

      if(have_posts()){
        if(is_search() || !is_singular()){
          echo '<section class="card-deck">';

            while(have_posts()){
              the_post();
              get_template_part('partials/loop', 'small_card');
            }

          echo '</section>';
        }
        else{
          while(have_posts()){
            the_post();
            
            echo '<article class="main-content" data-aos="fade-in">';
              the_content();
            echo '</article>';

          }
        }
      }
      else{
        get_template_part('partials', 'no_content');
      }
    ?>
  </div>
</main>
<?php get_footer();