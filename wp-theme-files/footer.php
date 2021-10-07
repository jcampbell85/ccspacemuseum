 <?php 
  if(get_field('show_quick_links')){
    get_template_part('partials/quick_links');
  }
?>

  <footer id="footer">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-6">

          <div class="row">
            <div class="col-lg-4">
              <a href="<?php echo esc_url(home_url()); ?>" class="footer-brand">
              <?php $footer_logo = get_field('footer_logo', 'option'); ?>
                <img src="<?php echo esc_url($footer_logo['url']); ?>" class="img-fluid d-block mx-auto" alt="<?php echo esc_attr($footer_logo['alt']); ?>" />
              </a>
            </div>
            <div class="col-lg-8">
              <nav class="footer-navs">
                <?php if(has_nav_menu('footer-nav-one')): ?>
                  <div class="footer-nav">
                    <h4><?php echo esc_html(wp_get_nav_menu_name('footer-nav-one')); ?></h4>
                    <?php
                      $footer_nav_one_args = array(
                        'theme_location' => 'footer-nav-one',
                        'menu' => '',
                        'container' => '',
                        'container_id' => '',
                        'container_class' => '',
                        'menu_id' => '',
                        'menu_class' => '',
                        'echo' => true,
                        'fallback_cb' => '',
                        'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'depth' => 1
                      );
                      wp_nav_menu($footer_nav_one_args);
                    ?>
                  </div>
                <?php endif; ?>
                
                <?php if(has_nav_menu('footer-nav-two')): ?>
                  <div class="footer-nav">
                    <h4><?php echo esc_html(wp_get_nav_menu_name('footer-nav-two')); ?></h4>
                    <?php
                      $footer_nav_two_args = array(
                        'theme_location' => 'footer-nav-two',
                        'menu' => '',
                        'container' => '',
                        'container_id' => '',
                        'container_class' => '',
                        'menu_id' => '',
                        'menu_class' => '',
                        'echo' => true,
                        'fallback_cb' => '',
                        'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'depth' => 1
                      );
                      wp_nav_menu($footer_nav_two_args);
                    ?>
                  </div>
                <?php endif; ?>

                <?php if(has_nav_menu('footer-nav-three')): ?>
                  <div class="footer-nav">
                    <h4><?php echo esc_html(wp_get_nav_menu_name('footer-nav-three')); ?></h4>
                    <?php
                      $footer_nav_three_args = array(
                        'theme_location' => 'footer-nav-three',
                        'menu' => '',
                        'container' => '',
                        'container_id' => '',
                        'container_class' => '',
                        'menu_id' => '',
                        'menu_class' => '',
                        'echo' => true,
                        'fallback_cb' => '',
                        'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'depth' => 1
                      );
                      wp_nav_menu($footer_nav_three_args);
                    ?>
                  </div>
                <?php endif; ?>
              </nav>
            </div>
          </div>

        </div>
        <div class="col-lg-6">

          <div class="row">
            <div class="col-lg-6">
              <?php echo do_shortcode(get_field('footer_newsletter_form_shortcode', 'option')); ?>

              <?php
                $facebook = get_field('facebook', 'option');
                $twitter = get_field('twitter', 'option');
                $instagram = get_field('instagram', 'option');
                $youtube = get_field('youtube', 'option');
              ?>
              <div class="footer-social">
                <?php if($facebook): ?>
                  <a href="<?php echo esc_url($facebook); ?>" aria-label="Facebook" target="_blank">
                    <svg class="social-icon">
                      <use xlink:href="#icon-facebook" />
                    </svg>
                  </a>
                <?php endif; ?>
                <?php if($twitter): ?>
                  <a href="<?php echo esc_url($twitter); ?>" aria-label="Twitter" target="_blank">
                    <svg class="social-icon">
                      <use xlink:href="#icon-twitter" />
                    </svg>
                  </a>
                <?php endif; ?>
                <?php if($instagram): ?>
                  <a href="<?php echo esc_url($instagram); ?>" aria-label="instagram" target="_blank">
                    <svg class="social-icon">
                      <use xlink:href="#icon-instagram" />
                    </svg>
                  </a>
                <?php endif; ?>
                <?php if($youtube): ?>
                  <a href="<?php echo esc_url($youtube); ?>" aria-label="youTube" target="_blank">
                    <svg class="social-icon">
                      <use xlink:href="#icon-youtube" />
                    </svg>
                  </a>
                <?php endif; ?>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="footer-hours-contact">
                <?php 
                  $hours = get_field('hours', 'option');
                  if($hours): ?>
                    <div class="footer-hours">
                      <h4><?php echo esc_html__('HOURS', 'afspacemuseum'); ?></h4>
                      <?php echo wp_kses_post($hours); ?>
                    </div>
                <?php endif; ?>
                <?php
                  $address = get_field('address', 'option');
                  $phone = get_field('main_phone_number', 'option');
                  $email = get_field('main_email_address', 'option');
                ?>
                <div class="footer-contact-info">
                  <?php if($address): ?>
                      <h4><?php echo esc_html__('CONTACT', 'afspacemuseum'); ?></h4>
                      <address>
                        <?php echo wp_kses_post($address); ?>
                      </address>
                  <?php endif; if($phone): ?>
                    <p><?php echo esc_html($phone); ?></p>
                  <?php endif; if($email): ?>
                    <p><?php echo esc_html($email); ?></p>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <p class="copyright">
        &copy;<?php echo date('Y'); ?> <?php echo esc_html(bloginfo('name')); ?><br />
        website created by <a href="https://childressagency.com" target="_blank">Childress Agency</a>
      </p>
    </div>
  </footer>

  <?php
    if(is_front_page()){
      get_template_part('partials/modal', 'newsletter');
      get_template_part('partials/modal', 'volunteers');
    }

    if(is_page('volunteer')){
      get_template_part('partials/modal', 'volunteers');
    }

    if(is_page('legacy-wall')){
      get_template_part('partials/modal', 'wall');
    }
  ?>

  <?php get_template_part('partials/sprites.svg'); ?>

  <?php wp_footer(); ?>
</body>
</html>