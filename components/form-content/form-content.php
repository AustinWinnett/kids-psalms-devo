<?php
/**
* Form Content
* -----------------------------------------------------------------------------
*
* Form Content component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
];

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="form-content my-16 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="form-content">
  <div class="container">
    <div class="justify-center row">
      <div class="w-full col xl:w-10/12">
        <div class="row gap-y-8">
          <div class="w-full col lg:w-5/12">
            <div class="wysiwyg">
              <?php echo $component_data['content']; ?>
            </div>
          </div>

          <div class="w-full col lg:w-7/12">
            <div class="p-6 md:p-10 bg-brand-light-gray">
              <?php echo do_shortcode( '[forminator_form id="' . $component_data['form'] . '"]' ) ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
