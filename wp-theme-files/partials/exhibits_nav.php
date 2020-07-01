<?php
  $exhibits = get_terms(array(
    'taxonomy' => 'exhibits',
    'orderby' => 'term_order',
    'hide_empty' => false,
    'child_of' => false
  ));

  if(!empty($exhibits) && !is_wp_error($exhibits)): ?>
    <section id="sub-nav" class="d-none d-md-flex">
      <div class="container-fluid">
        <nav id="header-subnav" class="subnav">
          <ul class="subnav-nav">
            <?php foreach($exhibits as $exhibit): ?>
              <li><a href="<?php echo esc_url(get_term_link($exhibit)); ?>"><?php echo esc_html($exhibit->name); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      </div>
    </section>
  <?php endif; ?>