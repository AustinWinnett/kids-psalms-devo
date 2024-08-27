<?php if ( get_field( 'page_staff', 'option' ) ) : ?>
  <div class="mt-16 -mb-8">
    <div class="container">
      <div class="justify-center row">
        <div class="w-full col xl:w-10/12">
          <a href="<?php echo get_field( 'page_staff', 'option' ) ?>" class="btn-chevron">
            <svg class="icon icon-chevron-left"><use xlink:href="#icon-chevron-left"></use></svg>
            Back to Our Staff
          </a>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php
  $content = '<h1 class="hdg-2">' . get_the_title() . '</h1>';

  if ( get_field( 'team_member_position' ) ) {
    $content .= '<p class="mt-2 hdg-6">' . get_field( 'team_member_position' ) . '</p>';
  }

  if ( get_field( 'team_member_email_address' ) ) {
    $content .= '<a href="mailto:' . get_field( 'team_member_email_address' ) . '">' . get_field( 'team_member_email_address' ) . '</a>';
  }

  ddd_include_component(
    'left-right',
    [
      'image_id'            => get_post_thumbnail_id(),
      'image_fit'           => 'object-cover',
      'image_aspect_ratio'  => 'aspect-square',
      'content'             => $content,
      'layout'              => 'image-content',
      'sizing'              => 'narrow',
      'vertical_spacing'    => '16',
      'align_items'         => 'items-center'
    ]
  );
?>

<div class="py-16 bg-brand-light-gray">
  <div class="container">
    <div class="justify-center row">
      <div class="w-full col lg:w-10/12 xl:w-8/12 js-fade">
        <h2 class="mb-5 hdg-2">About <?php echo get_field( 'team_member_first_name' ) ?: get_the_title(); ?></h2>
        <div class="wysiwyg">
          <?php the_content(); ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ( get_field( 'team_member_form_shortcode' ) ) : ?>
  <div class="my-16">
    <div class="container">
      <div class="justify-center row">
        <div class="w-full col lg:w-10/12 xl:w-8/12 js-fade">
          <h2 class="mb-5 hdg-2">Contact <?php echo get_field( 'team_member_first_name' ) ?: get_the_title(); ?></h2>

          <?php echo do_shortcode( '[forminator_form id="' . get_field( 'team_member_form' ) . '"]' ) ?>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>
