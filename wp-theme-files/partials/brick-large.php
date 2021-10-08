<?php
  $brick_class = array('brick', 'brick-large', $args['letter']);
  if($args['company_slug'] !== ''){
    array_push($brick_class, $args['company_slug']);
  }

  $brick_class = implode(' ', $brick_class);
?>

<div class="<?php echo esc_attr($brick_class); ?>"
    data-date="<?php echo esc_attr($args['date']); ?>"
    data-name="<?php echo esc_attr(strtoupper($args['last_name'])); ?>">
  <?php if($args['photo_bio'] == 'yes'): ?>
    <a href="#wall-modal"
        data-toggle="modal"
        data-bio_photo="<?php echo esc_attr($args['photo_url']); ?>"
        data-bio_logo="<?php echo esc_attr($args['company_logo_url']); ?>"
        data-bio_memoriam="<?php echo esc_attr($args['in_memoriam']); ?>"
        data-bio_name="<?php echo esc_attr($args['name']); ?>"
        data-bio_company="<?php echo esc_attr($args['company_name']); ?>"
        data-bio="<?php echo esc_attr($args['bio']); ?>">
  <?php endif; ?>

  <?php if($args['company_logo_url'] !== ''): ?>
    <img src="<?php echo esc_url($args['company_logo_url']); ?>" 
        class="company-logo" 
        alt="<?php echo esc_attr($args['company_name']); ?>" />
  <?php endif; ?>

  <?php if($args['in_memoriam'] !== ''): ?>
    <span class="in-memoriam"><?php echo esc_html($args['in_memoriam']); ?></span>
  <?php endif; ?>

  <h5><?php echo esc_html($args['name']); ?></h5>

  <?php if($args['company_name'] !== ''): ?>
    <span class="company-branch"><?php echo esc_html($args['company_name']); ?></span>
  <?php endif; ?>

  <?php if($args['photo_bio'] == 'yes'): ?>
      <span class="see-bio">
        <svg class="icon-see-bio">
          <use xlink:href="#icon-arrow-right" />
        </svg>
      </span>
    </a>
  <?php endif; ?>
</div>