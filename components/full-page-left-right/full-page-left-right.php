<?php
/**
* Full Page Left Right
* -----------------------------------------------------------------------------
*
* Full Page Left Right component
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
  'content'           => null,
  'image_id'          => null,
  'image_focus_point' => null,
  'layout'            => 'content-image'
];

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="full-page-left-right relative <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ) ?> data-component="full-page-left-right">
  <div class="image-wrapper mb-12 lg:mb-0 <?php echo $component_data['layout']; ?>">
    <?php
      ddd_include_component(
        'fit-image',
        [
          'image_id'            => $component_data['image_id'],
          'thumbnail_size'      => 'full',
          'position' => isset( $component_data['image_focus_point'] ) ? $component_data['image_focus_point'] : null,
          'fit' =>  isset( $component_data['image_fit'] ) ? $component_data['image_fit'] : null,
          'loading' => isset( $component_data['image_loading'] ) ? $component_data['image_loading'] : null
        ]
      );
    ?>
  </div>

  <div class="alignment-container">
    <div class="container">
      <div class="justify-center row">
        <div class="w-full col xl:w-10/12">
          <div class="items-center row">
            <div class="order-2 w-full col lg:w-1/2">
              <div class="wysiwyg lg:py-24 <?php echo $component_data['layout'] == 'image-content' ? 'lg:pl-10' : 'lg:pr-10'; ?>">
                <?php echo $component_data['content']; ?>
              </div>
            </div>

            <div class="col w-full lg:w-1/2 order-1 <?php echo $component_data['layout'] == 'image-content' ? 'lg:order-1' : 'lg:order-2'; ?>"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
