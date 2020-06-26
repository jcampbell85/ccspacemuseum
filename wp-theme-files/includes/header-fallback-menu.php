<?php
/**
 * Header fallback menu
 */
if(!defined('ABSPATH')){ exit; }

function afspacemuseum_header_fallback_menu(){ ?>
  <div id="header-nav" class="navbar-collapse collapse">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('The Museum', 'afspacemuseum'); ?>"><?php echo esc_html__('The Museum', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('about-us')); ?>" class="dropdown-item"><?php echo esc_html__('About Us', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('sands-space-history-center')); ?>" class="dropdown-item"><?php echo esc_html__('Sands Space History Center', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('cape-canaveral-air-force-station')); ?>" class="dropdown-item"><?php echo esc_html__('Cape Canaveral Air Force Station', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('virtual-tour')); ?>" class="dropdown-item"><?php echo esc_html__('Virtual Tour', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('other-missile-test-sites')); ?>" class="dropdown-item"><?php echo esc_html__('Other Missile Test Sites', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('related-links')); ?>" class="dropdown-item"><?php echo esc_html__('Related Links', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('Artifacts', 'afspacemuseum'); ?>"><?php echo esc_html__('Artifacts', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('exhibits')); ?>" class="dropdown-item"><?php echo esc_html__('Exhibits', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('museum-facilities')); ?>" class="dropdown-item"><?php echo esc_html__('Museum Facilities', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('missiles-rockets')); ?>" class="dropdown-item"><?php echo esc_html__('Missiles & Rockets', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('missile-components')); ?>" class="dropdown-item"><?php echo esc_html__('Missile Components', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('payload-reentry-vehicles')); ?>" class="dropdown-item"><?php echo esc_html__('Payload & Reentry Vehicles', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('support-hardware')); ?>" class="dropdown-item"><?php echo esc_html__('Support Hardware', 'afspacemuseum'); ?>></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('history-markers-displays')); ?>" class="dropdown-item"><?php echo esc_html__('History Markers & Displays', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('Archives', 'afspacemuseum'); ?>"><?php echo esc_html__('Archives', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('research-library')); ?>" class="dropdown-item"><?php echo esc_html__('Research Library', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('missile-photograph-collection')); ?>" class="dropdown-item"><?php echo esc_html__('Missile Photograph Collection', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('missileer-archives')); ?>" class="dropdown-item"><?php echo esc_html__('"Missileer" Archives', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('video-archives')); ?>" class="dropdown-item"><?php echo esc_html__('Video Archives', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('Support', 'afspacemuseum'); ?>"><?php echo esc_html__('Support', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('our-foundation')); ?>" class="dropdown-item"><?php echo esc_html__('Our Foundation', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('donate')); ?>" class="dropdown-item"><?php echo esc_html__('Donate', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('volunteer')); ?>" class="dropdown-item"><?php echo esc_html__('Volunteer', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('memorial-brick-garden')); ?>" class="dropdown-item"><?php echo esc_html__('Memorial Brick Garden', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
      <li class="nav-item dropdown">
        <a href=#" class="nav-link dropdown-toggle text-nowrap" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="<?php echo esc_attr__('Visit Us', 'afspacemuseum'); ?>"><?php echo esc_html__('Visit Us', 'afspacemuseum'); ?></a>
        <ul class="dropdown-menu">
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('schedule-a-tour')); ?>" class="dropdown-item"><?php echo esc_html__('Schedule a Tour', 'afspacemuseum'); ?></a>
          </li>
          <li class="nav-item">
            <a href="<?php echo esc_url(home_url('location-hours')); ?>" class="dropdown-item"><?php echo esc_html__('Location & Hours', 'afspacemuseum'); ?></a>
          </li>
        </ul>
      </li>
    </ul>
  </div>
<?php }