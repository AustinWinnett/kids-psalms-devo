<?php
/**
* Locations Grid
* -----------------------------------------------------------------------------
*
* Locations Grid component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
];

$component_data = ddd_parse_args( $component_data, $defaults );

$args = array(
  'post_type'       => 'ddd_location',
  'post_status'     => 'publish',
  'orderby'         => 'menu_order',
  'order'           => 'ASC',
  'posts_per_page'  => -1,
  'fields'          => 'ids',
);

if ( $component_data['locations'] ) {
  $args['post__in']         = $component_data['locations'];
  $args['orderby']          = 'post__in';
}

$locations = get_posts( $args );
?>

<section class="locations-grid my-16 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="locations-grid">
  <div class="container">
    <div class="justify-center row">
      <div class="w-full col xl:w-10/12">
        <div class="row gap-y-8">
          <?php foreach ( $locations as $key => $location ) : ?>
            <div class="w-full col lg:w-1/2">
              <div class="relative flex items-center justify-center mb-5 aspect-3/2 bg-brand-light-gray">
                <?php if ( get_post_thumbnail_id($location) ) : ?>
                <?php
                  ddd_include_component(
                    'fit-image',
                    [
                      'image_id'            => get_post_thumbnail_id($location),
                      'thumbnail_size'      => 'large',
                    ]
                  );
                ?>
                <?php else : ?>
                  <?php if ( file_exists( get_template_directory() . '/assets/img/logo-mark.png' ) ) : ?>
                    <img src="<?php echo get_template_directory_uri() . '/assets/img/logo-mark.png'; ?>" class="max-w-[100px]" alt="<?php bloginfo('name'); ?>">
                  <?php endif; ?>
                <?php endif; ?>
              </div>

              <p class="mb-3 hdg-2 text-brand-dark-gray"><?php echo get_the_title( $location ); ?></p>

              <?php if ( !empty( get_field( 'location_meeting_day', $location ) ) ) : ?>
                <div class="flex items-start mb-3 gap-x-2 last:mb-0">
                  <svg class="icon icon-lc-pin text-brand-primary text-lg mt-0.5"><use xlink:href="#icon-lc-pin"></use></svg>
                  <span><?php echo get_field( 'location_meeting_day', $location ); ?>s at <?php echo get_field( 'location_meeting_time', $location ); ?></span>
                </div>
              <?php endif; ?>

              <?php if ( !empty( get_field( 'location_address', $location )['street'] ) ) : ?>
                <div class="flex items-start mb-3 gap-x-2 last:mb-0">
                  <svg class="icon icon-lc-clock text-brand-primary text-lg mt-0.5"><use xlink:href="#icon-lc-clock"></use></svg>
                  <a href="https://maps.google.com/?q=<?php echo get_field( 'location_address', $location )['street']; ?>, <?php echo get_field( 'location_address', $location )['city']; ?>, <?php echo get_field( 'location_address', $location )['state']; ?> <?php echo get_field( 'location_address', $location )['zip']; ?>" class="hover:underline" title="Find <?php echo get_the_title( $location ); ?> on Google Maps" target="_blank">
                    <address class="not-italic">
                      <span class="block"><?php echo get_field( 'location_address', $location )['street']; ?></span>
                      <span class="block"><?php echo get_field( 'location_address', $location )['city']; ?>, <?php echo get_field( 'location_address', $location )['state']; ?> <?php echo get_field( 'location_address', $location )['zip']; ?></span>
                    </address>
                  </a>
                </div>
              <?php endif; ?>

              <?php if ( !empty( get_field( 'location_contact', $location )['name'] ) ) : ?>
                <div class="flex items-start mb-3 gap-x-2 last:mb-0">
                  <svg class="icon icon-lc-paper-plane text-brand-primary text-lg mt-0.5"><use xlink:href="#icon-lc-paper-plane"></use></svg>
                  <a href="mailto:<?php echo get_field( 'location_contact', $location )['email_address']; ?>" class="hover:underline">Contact <?php echo get_field( 'location_contact', $location )['name']; ?></a>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>

          <?php if ( count( $locations ) == 1 && !empty( get_field( 'global_planting_scripture', 'option' )['scripture'] ) ) : ?>
            <div class="w-full col lg:w-1/2">
              <div class="flex items-center justify-center h-full p-10 text-center bg-brand-light-gray">
                <div class="flex-initial w-full">
                  <svg class="text-4xl icon icon-book"><use xlink:href="#icon-book"></use></svg>

                  <p class="my-4 paragraph-large"><?php echo get_field( 'global_planting_scripture', 'option' )['scripture']; ?></p>

                  <p class="hdg-4"><?php echo get_field( 'global_planting_scripture', 'option' )['reference']; ?></p>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
