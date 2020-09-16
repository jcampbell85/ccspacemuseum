<?php get_header(); ?>
  <main id="main">
    <div class="container">
      <?php if(have_posts()): ?>
        <article class="main-content" data-aos="fade-in">
          <?php while(have_posts()): the_post(); ?>
            <?php the_content(); ?>
          <?php endwhile; ?>
        </article>
      <?php endif; ?>

      <?php
        $exhibits = get_terms(array(
          'taxonomy' => 'exhibits',
          'orderby' => 'term_order',
          'order' => 'ASC',
          'hide_empty' => false,
          'child_of' => false
        ));

        if(!empty($exhibits) && !is_wp_error($exhibits)): ?>
          <div class="text-over-image-cards">
            <?php 
              foreach($exhibits as $exhibit){
                $card_title = $exhibit->name;
                $card_description = $exhibit->description;
                $card_link = get_term_link($exhibit);
                $card_image = get_field('exhibit_image', $exhibit);
                if(!$card_image){
                  $card_image_object = get_field('default_exhibit_image', 'option');
                  $card_image = $card_image_object['url'];
                }

                include(locate_template('partials/text-over-image-cards.php', false, false));
              }
            ?>
          </div>
        <?php endif; ?>

      <?php
        $plan_your_visit_content = get_field('plan_your_visit_content');
        if($plan_your_visit_content): ?>
          <div class="row" data-aos="fade-in">
            <div class="col-lg-6">
              <?php echo apply_filters('the_content', $plan_your_visit_content); ?>

              <?php if(have_rows('visit_addresses')): while(have_rows('visit_addresses')): the_row(); ?>
                <?php $address_link = get_sub_field('address_link'); ?>
                <a href="<?php echo esc_url($address_link['url']); ?>" class="address-with-marker">
                  <span class="number-marker">
                    <svg class="address-marker">
                      <use xlink:href="#icon-map-marker" />
                    </svg>
                  </span>
                  <address>
                    <?php the_sub_field('address'); ?>
                  </address>
                </a>
              <?php endwhile; endif; ?>
            </div>
            <div class="col-lg-6">
              <?php if(have_rows('visit_links')): while(have_rows('visit_links')): the_row(); ?>
                <div class="row image-title-learn-more">
                  <div class="col-md-6">
                    <?php 
                      $visit_link_image = get_sub_field('visit_link_image'); 
                      if($visit_link_image): ?>
                        <img src="<?php echo esc_url($visit_link_image['url']); ?>" class="img-fluid d-block mx-auto" alt="<?php echo esc_attr($visit_link_image['alt']); ?>" />
                      <?php endif; ?>
                  </div>
                  <div class="col-md-6 add-border">
                    <h3><?php the_sub_field('visit_link_title'); ?></h3>
                    <?php 
                      $visit_link = get_sub_field('visit_link'); 
                      if($visit_link): ?>
                        <a href="<?php echo esc_url($visit_link['url']); ?>" class="btn-main btn-alt"><?php echo esc_html($visit_link['title']); ?></a>
                      <?php endif; ?>
                  </div>
                </div>
              <?php endwhile; endif; ?>
            </div>
          </div>
      <?php endif; ?>

      <?php
        $upcoming_launches = get_field('upcoming_launches');
        if($upcoming_launches): ?>
          <section id="upcoming-launch" data-aos="fade-in">
            <div class="row">
              <div class="col-md-6" data-aos="fade-left" data-aos-delay="300">
                <?php $upcoming_launch_image = get_field('upcoming_launches_image'); ?>
                <img src="<?php echo esc_url($upcoming_launch_image['url']); ?>" class="img-fluid d-block mx-auto" alt="<?php echo esc_attr($upcoming_launch_image['alt']); ?>" />
              </div>
              <div class="col-md-6 left-border" data-aos="fade-right" data-aos-delay="600">
                <?php echo apply_filters('the_content', $upcoming_launches); ?>
                <?php 
                  $upcoming_launches_link = get_field('upcoming_launches_link');
                  if($upcoming_launches_link): ?>
                    <a href="<?php echo esc_url($upcoming_launches_link['url']); ?>" class="btn-main btn-alt"><?php echo esc_html($upcoming_launches_link['title']); ?></a>
                  <?php endif; ?>
              </div>
            </div>
          </section>
        <?php endif; ?>

        <section id="archive-galleries">
          <div class="row">
            <div class="col-lg-6">
              <?php 
                $featured_item_1_link = get_field('featured_item_1_link');
                $featured_item_1_image = get_field('featured_item_1_image');
                if($featured_item_1_link && $featured_item_1_image): ?>
                  <a href="<?php echo esc_url($featured_item_1_link['url']); ?>" id="gallery-1" class="archive-gallery text-over-image">
                    <div class="bg-img" style="background-image:url(<?php echo esc_url($featured_item_1_image['url']); ?>);"></div>
                    <div class="caption">
                      <h3>
                        <?php the_field('featured_item_1_caption') ; ?>
                        <svg class="arrow-icon">
                          <use xlink:href="#icon-arrow-right" />
                        </svg>
                      </h3>
                    </div>
                  </a>
                <?php endif; ?>
            </div>
            <div class="col-lg-6">
              <div class="row">
                <div class="col-md-8">
                  <?php 
                    $featured_item_2_link = get_field('featured_item_2_link');
                    $featured_item_2_image = get_field('featured_item_2_image');
                    if($featured_item_2_link && $featured_item_2_image): ?>
                      <a href="<?php echo esc_url($featured_item_2_link['url']); ?>" id="gallery-2" class="archive-gallery text-over-image">
                        <div class="bg-img" style="background-image:url(<?php echo esc_url($featured_item_2_image['url']); ?>);"></div>
                        <div class="caption">
                          <h3>
                            <?php the_field('featured_item_2_caption'); ?>
                            <svg class="arrow-icon">
                              <use xlink:href="#icon-arrow-right" />
                            </svg>
                          </h3>
                        </div>
                      </a>
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                  <?php
                    $featured_item_3_link = get_field('featured_item_3_link');
                    $featured_item_3_image = get_field('featured_item_3_image');
                    if($featured_item_3_link && $featured_item_3_image): ?>
                      <a href="<?php echo esc_url($featured_item_3_link['url']); ?>" id="gallery-3" class="archive-gallery text-over-image">
                        <div class="bg-img" style="background-image:url(<?php echo esc_url($featured_item_3_image['url']); ?>);"></div>
                        <div class="caption">
                          <h3>
                            <?php the_field('featured_item_3_caption'); ?>
                            <svg class="arrow-icon">
                              <use xlink:href="#icon-arrow-right" />
                            </svg>
                          </h3>
                        </div>
                      </a>
                    <?php endif; ?>
                </div>
              </div>
              <div class="row">
                <div class="col-md-8">
                  <?php
                    $featured_item_4_link = get_field('featured_item_4_link');
                    $featured_item_4_image = get_field('featured_item_4_image');
                    if($featured_item_4_link && $featured_item_4_image): ?>
                      <a href="<?php echo esc_url($featured_item_4_link['url']); ?>" id="gallery-4" class="archive-gallery text-over-image">
                        <div class="bg-img" style="background-image:url(<?php echo esc_url($featured_item_4_image['url']); ?>);"></div>
                        <div class="caption">
                          <h3>
                            <?php the_field('featured_item_4_caption'); ?>
                            <svg class="arrow-icon">
                              <use xlink:href="#icon-arrow-right" />
                            </svg>
                          </h3>
                        </div>
                      </a>
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                  <?php
                    $featured_item_5_link = get_field('featured_item_5_link');
                    if($featured_item_5_link): ?>
                      <a href="<?php echo esc_url($featured_item_5_link['url']); ?>" id="gallery-5" class="archive-gallery text-over-image">
                        <div class="caption">
                          <h3>
                            <svg class="search-icon">
                              <use xlink:href="#icon-search" />
                            </svg>
                            <?php the_field('featured_item_5_caption'); ?>
                          </h3>
                        </div>
                      </a>
                    <?php endif; ?>
                </div>
              </div>
            </div>  
          </div>
        </section>

        <section id="reach-out-cards">
          <div class="row">
            <div class="col-md-4" data-aos="fade-in">
              <div class="reach-out-card">
                <?php
                  $bottom_block_1_content = get_field('bottom_block_1_content');
                  if($bottom_block_1_content){
                    echo '<div class="reach-out-card__body">';
                      echo apply_filters('the_content', $bottom_block_1_content);
                    echo '</div>';

                    $bottom_block_1_link_1 = get_field('bottom_block_1_link_1_button_link');
                    $bottom_block_1_link_2 = get_field('bottom_block_1_link_2_button_link');
                    if($bottom_block_1_link_1 || $bottom_block_1_link_2){
                      echo '<div class="reach-out-card__footer">';
                        if($bottom_block_1_link_1){
                          $bottom_block_1_link_1_btn_class = afspacemuseum_get_button_class(get_field('bottom_block_1_link_1_button_style'));
                          echo '<a href="' . esc_url($bottom_block_1_link_1['url']) . '" class="' . $bottom_block_1_link_1_btn_class . '">' . esc_html($bottom_block_1_link_1['title']) . '</a>';
                        }
                        if($bottom_block_1_link_2){
                          $bottom_block_1_link_2_btn_class = afspacemuseum_get_button_class(get_field('bottom_block_1_link_2_button_style'));
                          echo '<a href="' . esc_url($bottom_block_1_link_2['url']) . '" class="' . $bottom_block_1_link_2_btn_class . '">' . esc_html($bottom_block_1_link_2['title']) . '</a>';
                        }
                      echo '</div>';
                    }
                  }
                ?>
              </div>
            </div>
            <div class="col-md-4 left-border" data-aos="fade-in" data-aos-delay="300">
              <div class="reach-out-card">
                <?php
                  $bottom_block_2_content = get_field('bottom_block_2_content');
                  if($bottom_block_2_content){
                    echo '<div class="reach-out-card__body">';
                      echo apply_filters('the_content', $bottom_block_2_content);
                    echo '</div>';
                  }
                ?>

                <div class="reach-out-card__footer">
                  <a href="<?php echo esc_url(home_url('volunteer')); ?>" class="btn-main btn-alt"><?php echo esc_html__('About Our Volunteers', 'afspacemuseum'); ?></a>
                  <button type="button" class="btn-main" data-toggle="modal" data-target="#volunteers-modal"><?php echo esc_html__('Sign Up Now', 'afspacemuseum'); ?></button>
                </div>
              </div>
            </div>
            <div class="col-md-4 left-border" data-aos="fade-in" data-aos-delay="600">
              <div class="reach-out-card">
                <?php
                  $bottom_block_3_content = get_field('bottom_block_3_content');
                  if($bottom_block_3_content){
                    echo '<div class="reach-out-card__body">';
                      echo apply_filters('the_content', $bottom_block_3_content);
                    echo '</div>';
                  }
                ?>
                
                <div class="reach-out-card__footer">
                  <button type="button" class="btn-main btn-alt" data-toggle="modal" data-target="#newsletter-modal"><?php echo esc_html__('Subscribe to Newsletter', 'afspacemuseum'); ?></button>
                  <p class="social">
                    <?php echo esc_html__('Follow Us on Social:', 'afspacemuseum'); ?>&nbsp;
                    <?php
                      $facebook = get_field('facebook', 'option');
                      $twitter = get_field('twitter', 'option');
                      $instagram = get_field('instagram', 'option');
                      $youtube = get_field('youtube', 'option');
                      $hashtag = get_field('hashtag', 'option');
                    ?>
                    <?php if($facebook): ?>
                      <a href="<?php echo esc_url($facebook); ?>" id="facebook" aria-label="Facebook" target="_blank">
                        <svg class="social-icon">
                          <use xlink:href="#icon-facebook" />
                        </svg>
                      </a>
                    <?php endif; if($twitter): ?>
                      <a href="<?php echo esc_url($twitter); ?>" id="twitter" aria-label="Twitter" target="_blank">
                        <svg class="social-icon">
                          <use xlink:href="#icon-twitter" />
                        </svg>
                      </a>
                    <?php endif; if($instagram): ?>
                      <a href="<?php echo esc_url($instagram); ?>" id="instagram" aria-label="Instagram" target="_blank">
                        <svg class="social-icon">
                          <use xlink:href="#icon-instagram" />
                        </svg>
                      </a>
                    <?php endif; if($youtube): ?>
                      <a href="<?php echo esc_url($youtube); ?>" id="youtube" aria-label="YouTube" target="_blank">
                        <svg class="social-icon">
                          <use xlink:href="#icon-youtube" />
                        </svg>
                      </a>
                    <?php endif; ?>
                  </p>
                  <?php if($hashtag): ?>
                    <p class="hashtag"><?php echo esc_html($hashtag); ?></p>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      </article>
    </div>
  </main>
<?php get_footer();