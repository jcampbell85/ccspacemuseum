<form action="<?php echo esc_url(home_url()); ?>" method="get">
  <div class="input-group flex-nowrap">
    <div class="input-group-prepend">
      <button type="submit" id="button-search" class="btn-search" aria-label="<?php echo esc_attr__('Search', 'afspacemuseum'); ?>">
        <svg class="search-icon">
          <use xlink:href="#icon-search" />
        </svg>
      </button>
    </div>
    <input type="search" name="s" id="search" class="search-field" placeholder="<?php echo esc_attr__('TYPE YOUR SEARCH...', 'afspacemuseum'); ?>" />
  </div>
</form>
