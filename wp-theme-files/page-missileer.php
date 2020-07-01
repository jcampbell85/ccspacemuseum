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

  <div class="container-fluid">
    <section id="past-issues">
      <h2 class="text-center mb-5"><?php echo esc_html__('READ PAST ISSUES', 'afspacemuseum'); ?></h2>
      <nav id="select-year-nav" class="dropdown">
        <button type="button" id="select-year" class="btn-main dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Select Year
          <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
        </button>
        <div id="year-selector" class="dropdown-menu" aria-labelledby="select-year">
          <?php for($y = 1950; $y < 2000; $y++): ?>
            <?php 
              $available_year = get_page_by_title($y, OBJECT, 'missileers');
              if($available_year && have_rows('missileer_issues', $available_year->ID)): ?>
                <a href="#" class="dropdown-item" data-missileer_year="<?php echo $y; ?>"><?php echo $y; ?></a>
            <?php else: ?>
              <span class="not-available"><?php echo $y; ?> (not available)</span>
            <?php endif; ?>
          <?php endfor; ?>
        </div>
      </nav>

      <div id="missileer-issues">
        <div class="card-deck">
        
        </div>
      </div>
    </section>
  </div>
</main>
<?php get_footer();