<?php
/**
* CTA
* -----------------------------------------------------------------------------
*
* CTA component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
];

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="cta relative py-32 overflow-hidden bg-image--overlay-dark before:absolute before:inset-0 before:bg-black before:opacity-50 before:z-10 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="cta">
  <?php
    ddd_include_component(
      'fit-image',
      [
        'image_id'            => $component_data['image_id'],
        'thumbnail_size'      => 'large',
        'position'            => $component_data['image_focus_point'],
        'fit'                 => $component_data['image_fit'],
        'loading'             => $component_data['image_loading'],
      ]
    );
  ?>

  <div class="container relative z-20 js-fade">
    <div class="justify-center row">
      <div class="w-full col md:w-10/12 lg:w-8/12 xl:w-6/12">
        <div class="text-center wysiwyg">
          <?php echo $component_data['content']; ?>
        </div>
      </div>
    </div>
  </div>
</section>
