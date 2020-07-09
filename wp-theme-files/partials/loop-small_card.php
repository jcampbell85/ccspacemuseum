<div class="card small-card">
  <?php
    $card_image_url = get_the_post_thumbnail_url();
    if(!$card_image_url){
      $post_type = get_post_type();

      switch($post_type){
        case 'exhibits':
          $card_image = get_field('default_artifact_image', 'option');
        break;

        case 'facilities':
          $card_image = get_field('default_facility_image', 'option');
        break;

        default:
          $card_image = get_field('default_featured_image', 'option');
      }

      $card_image_url = $card_image['url'];
    }

    $card_link = get_permalink();
    $card_title = get_field('card_short_title');
    if(!$card_title){
      $card_title = get_the_title();
    }
    $card_subtitle = get_field('card_subtitle');
  ?>
  <div class="card-img-top" style="background-image:url(<?php echo esc_url($card_image_url); ?>);"></div>
  <div class="card-body">
    <a href="<?php echo esc_url($card_link); ?>" class="card-title">
      <h3><?php echo esc_html($card_title); ?><?php if(get_field('facility_never_built')){ echo '*'; } ?>
        <?php if(get_field('one_of_our_launch_sites')): ?>
          <span class="sunburst">
            <svg class="sunburst-icon">
              <use xlink:href="#icon-sunburst" />
            </svg>
          </span>
        <?php endif; ?>
      </h3>
      <?php if($card_subtitle): ?>
        <span class="subtitle"><?php echo esc_html($card_subtitle); ?></span>
      <?php endif; ?>
    </a>
    <div class="card-links">
      <a href="<?php echo esc_url($card_link); ?>" class="card-link">
        <svg class="right-arrow">
          <use xlink:href="#icon-arrow-right" />
        </svg>
      </a>
      <?php
        $virtual_views = get_field('virtual_views');
        if($virtual_views):
          foreach($virtual_views as $virtual_view): ?>
            <a href="<?php echo esc_url($virtual_view); ?>" class="card-link">
              <svg class="sunglasses">
                <use xlink:href="#icon-sunglasses" />
              </svg>
            </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>