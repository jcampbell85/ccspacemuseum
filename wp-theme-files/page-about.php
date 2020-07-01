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

<?php if(have_rows('timeline')): ?>
  <div class="container-fluid">
    <section id="timeline">
      <?php $t = 1; while(have_rows('timeline')): the_row(); ?>

        <div class="row no-gutters">
          <?php $timeline_image = get_sub_field('timeline_image'); ?>
          <div class="col-md-6 image-side<?php if($t % 2 == 0){ echo ' order-md-12'; } ?>" style="background-image:url(<?php echo esc_url($timeline_image['url']);?>);" data-aos="fade-<?php echo ($t % 2 == 0) ? 'right' : 'left'; ?>"></div> 
          <div class="col-md-6 text-side<?php if($t % 2 == 0){ echo ' order-md-1 text-right align-items-end'; } ?>" data-aos="fade-<?php echo ($t % 2 == 0) ? 'left' : 'right'; ?>">
            <span class="timeline-date"><?php the_sub_field('timeline_date'); ?></span>
            <?php the_sub_field('timeline_content'); ?>

            <?php 
              $timeline_link_class = afspacemuseum_get_button_class(get_sub_field('timeline_link_button_style'));
              $timeline_link = get_sub_field('timeline_link_button_link'); 
            ?>
            <a href="<?php echo esc_url($timeline_link['url']); ?>" class="<?php echo $timeline_link_class; ?>"><?php echo esc_html($timeline_link['title']); ?></a>
          </div>
        </div>

      <?php $t++; endwhile; ?>
    </section>
  </div>
<?php endif; ?>
</main>
<?php get_footer();