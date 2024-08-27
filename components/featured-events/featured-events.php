<?php
/**
* Events Grid
* -----------------------------------------------------------------------------
*
* Events Grid component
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
  'heading'       => [],
  'mec_shortcode' => [],
];

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="featured-events bg-brand-primary py-16 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="featured-events">
  <div class="container">
    <div class="justify-center row">
      <div class="w-full col xl:w-10/12 js-fade-group">
        <?php if ( !empty($component_data['heading']['text']) ) : ?>
          <div class="mb-8">
            <div class="items-end justify-between row gap-y-4">
              <div class="col">
                <<?php echo $component_data['heading']['tag']; ?> class="text-white hdg-2"><?php echo $component_data['heading']['text']; ?></<?php echo $component_data['heading']['tag']; ?>>
              </div>

              <div class="col">
                <a href="<?php echo get_post_type_archive_link( 'mec-events' ); ?>" class="text-white btn-chevron">View All Events<svg class="icon icon-chevron-right"><use xlink:href="#icon-chevron-right"></use></svg></a>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <?php echo do_shortcode( '[MEC id="' . $component_data['mec_shortcode'] . '"]' ); ?>
      </div>
    </div>
  </div>
</section>
