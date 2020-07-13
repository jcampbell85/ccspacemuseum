<?php if(have_rows('quick_links', 'option')) : ?>
  <div class="container">
    <section id="quick-links">
      <div class="quick-links">
        <?php while(have_rows('quick_links', 'option')): the_row(); ?>

          <?php 
            $quick_link = get_sub_field('quick_link'); 
            $quick_link_svg_icon_id = get_sub_field('quick_link_svg_icon_id');
          ?>
          <a href="<?php echo esc_url($quick_link['url']); ?>" class="quick-link">
            <?php if($quick_link_svg_icon_id): ?>
              <svg class="quick-link-icon">
                <use xlink:href="#<?php echo esc_attr($quick_link_svg_icon_id); ?>" />
              </svg>
            <?php endif; ?>
            <h3><?php the_sub_field('quick_link_title'); ?></h3>
            <p><?php the_sub_field('quick_link_subtitle'); ?></p>
          </a>

        <?php endwhile; ?>
      </div>
    </section>
  </div>
<?php endif; ?>