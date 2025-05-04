<?php
/**
* Scripture Callout
* -----------------------------------------------------------------------------
*
* Scripture Callout component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
];

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="scripture-callout my-16 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="scripture-callout">
  <div class="container">
    <div class="items-center row gap-y-8">
      <div class="w-full col lg:w-6/12 xl:w-4/12 xl:offset-1">
        <div class="wysiwyg js-fade">
          <?php echo $component_data['top_content']; ?>
        </div>
      </div>

      <div class="w-full col lg:w-6/12">
        <div class="p-10 text-center bg-brand-light-gray">
          <svg class="text-4xl icon icon-book text-brand-dark-gray"><use xlink:href="#icon-book"></use></svg>

          <p class="my-4 paragraph-large"><?php echo $component_data['scripture']; ?></p>

          <?php if ( !empty( $component_data['scripture_url'] ) ) : ?>
            <a href="<?php echo $component_data['scripture_url']; ?>" class="hdg-4 text-brand-dark-gray hover:underline" target="_blank"><?php echo $component_data['scripture_reference']; ?></a>
          <?php else : ?>
            <p class="hdg-4 text-brand-dark-gray"><?php echo $component_data['scripture_reference']; ?></p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="items-center mt-16 row gap-y-8 row--bottom">
      <div class="w-full col lg:w-5/12 xl:offset-1">
        <div class="relative pb-10">
          <div class="w-8/12 ml-auto">
            <div class="relative aspect-square">
              <?php
                ddd_include_component(
                  'fit-image',
                  [
                    'image_id'            => $component_data['large_image_id'],
                    'thumbnail_size'      => 'large',
                    'position'            => $component_data['large_image_focus_point'],
                    'fit'                 => $component_data['large_image_fit'],
                    'loading'             => $component_data['large_image_loading'],
                  ]
                );
              ?>
            </div>
          </div>

          <div class="absolute bottom-0 left-0 z-10 w-6/12 aspect-square image-wrapper--bottom">
            <?php
              ddd_include_component(
                'fit-image',
                [
                  'image_id'            => $component_data['small_image_id'],
                  'thumbnail_size'      => 'large',
                  'position'            => $component_data['small_image_focus_point'],
                  'fit'                 => $component_data['small_image_fit'],
                  'loading'             => $component_data['small_image_loading'],
                ]
              );
            ?>
          </div>
        </div>
      </div>

      <div class="w-full col lg:w-6/12 xl:w-5/12">
        <div class="wysiwyg js-fade">
          <?php echo $component_data['bottom_content']; ?>
        </div>
      </div>
    </div>
  </div>
</section>
