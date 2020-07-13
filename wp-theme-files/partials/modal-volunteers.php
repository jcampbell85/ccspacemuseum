  <modal id="volunteers-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body">
          <?php echo do_shortcode(get_field('modal_volunteers_form_shortcode', 'option')); ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="close" data-dismiss="modal" aria-label="<?php echo esc_html__('Close', 'afspacemuseum'); ?>">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      </div>
    </div>
  </modal>