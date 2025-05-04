<?php
/**
* Team Grid
* -----------------------------------------------------------------------------
*
* Team Grid component
*/

/**
 * Any additional classes to apply to the main component container.
 *
 * @var array
 * @see args['classes']
 */
$classes = ( isset( $component_args['classes'] ) ? $component_args['classes'] : array() );

/**
 * ID to apply to the main component container.
 *
 * @var array
 * @see args['id']
 */
$component_id   = ( isset( $component_args['id'] ) ? $component_args['id'] : false );
?>

<?php
$defaults = [
  'members'             => []
];

$component_data = ddd_parse_args( $component_data, $defaults );

$args = array(
  'post_type'       => 'ddd_team',
  'post_status'     => 'publish',
  'orderby'         => 'menu_order',
  'order'           => 'ASC',
  'posts_per_page'  => -1,
  'fields'          => 'ids',
);

if ( $component_data['members'] ) {
  $args['post__in']         = $component_data['members'];
  $args['orderby']          = 'post__in';
}

$members = get_posts( $args );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="team-grid my-16 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ) ?> data-component="team-grid">
  <div class="container">
    <div class="justify-center row">
      <div class="w-full col xl:w-10/12">
        <?php if ( !empty( $component_data['heading']['text'] ) ) : ?>
          <<?php echo $component_data['heading']['tag']; ?> class="mb-8 hdg-3 js-fade text-brand-dark-gray"><?php echo $component_data['heading']['text']; ?></<?php echo $component_data['heading']['tag']; ?>>
        <?php endif; ?>

        <div class="row -mb-gutter-full js-fade-group">
          <?php if ( !empty( $members ) ) : ?>
            <?php foreach ( $members as $key => $member ) : ?>
              <div class="w-full col md:w-1/2 lg:w-1/3 mb-gutter-full">
                <div class="relative <?php echo get_field( 'team_member_brief_description', $member ) ? 'group' : ''; ?>">
                  <div class="relative mb-4 overflow-hidden aspect-square">
                    <?php
                      ddd_include_component(
                        'fit-image',
                        [
                          'image_id'            => get_post_thumbnail_id( $member ),
                          'thumbnail_size'      => 'medium_large',
                          'position'            => 'object-top',
                        ]
                      );
                    ?>
                  </div>

                  <p class="hdg-4 group-hover:underline text-brand-dark-gray"><?php echo get_the_title( $member ); ?></p>

                  <?php if ( get_field( 'team_member_position', $member ) ) : ?>
                    <p class="mt-2 hdg-6"><?php echo get_field( 'team_member_position', $member ); ?></p>
                  <?php endif; ?>

                  <?php if ( get_field( 'team_member_brief_description', $member ) ) : ?>
                    <a href="#team-grid-<?php echo $component_id; ?>-<?php echo $key; ?>" class="absolute inset-0 js-init-content"><span class="sr-only">Learn More about <?php echo get_the_title( $member ); ?></span></a>
                  <?php endif; ?>
                </div>

                <div class="mfp-hide bg-white p-8 md:p-16 relative my-16 max-w-[970px] mx-auto" id="team-grid-<?php echo $component_id; ?>-<?php echo $key; ?>">
                  <div class="row gap-y-5">
                    <div class="w-full col lg:w-1/2">
                      <div class="relative aspect-square max-w-[400px] lg:max-w-full">
                        <?php
                          ddd_include_component(
                            'fit-image',
                            [
                              'image_id'            => get_post_thumbnail_id( $member ),
                              'thumbnail_size'      => 'medium_large',
                              'position'            => 'object-top',
                            ]
                          );
                        ?>
                      </div>
                    </div>

                    <div class="w-full col lg:w-1/2">
                      <div class="mb-6">
                        <p class="hdg-4 text-brand-dark-gray"><?php echo get_the_title( $member ); ?></p>

                        <?php if ( get_field( 'team_member_position', $member ) ) : ?>
                          <p class="mt-2 hdg-6"><?php echo get_field( 'team_member_position', $member ); ?></p>
                        <?php endif; ?>
                      </div>

                      <div class="wysiwyg">
                        <p class="paragraph-small">
                          <?php echo get_field( 'team_member_brief_description', $member ); ?>
                        </p>

                        <?php if ( get_the_content( '', '', $member ) ) : ?>
                          <p>
                            <a href="<?php echo get_permalink( $member ); ?>" class="mt-4 btn-secondary">Learn More <span class="sr-only">about <?php echo get_the_title( $member ); ?></span></a>
                          </p>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
