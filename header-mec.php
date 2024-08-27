<?php if ( is_singular( 'mec-events' ) ) : ?>
  <div class="single-event-back">
    <div class="-mb-10 mec-container">
      <a href="<?php echo get_post_type_archive_link( 'mec-events' ); ?>" class="btn-chevron">
        <svg class="icon icon-chevron-left"><use xlink:href="#icon-chevron-left"></use></svg>
        Back to Calendar
      </a>
    </div>
  </div>
<?php endif; ?>
