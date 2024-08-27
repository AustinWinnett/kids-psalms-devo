<?php
/**
* Page Banner
* -----------------------------------------------------------------------------
*
* Page Banner component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
  'width'  => 'narrow'
];


// function create_ddd_teaching_book_terms() {
//   $terms = array(
//     'Genesis',
//     'Exodus',
//     'Leviticus',
//   );

//   foreach ($terms as $key => $term_name) {
//     $new_term = wp_insert_term( $term_name, 'ddd_teaching_book', array( 'order' => $key ) );
//   }
// }

// create_ddd_teaching_book_terms();

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="page-banner relative py-16 bg-brand-primary <?php echo !empty( $component_data['background_image_id'] ) ? '' : 'border-b-4 border-brand-secondary'; ?> <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="page-banner">
  <?php
    if ( !empty( $component_data['background_image_id'] ) ) {
      ddd_include_component(
        'fit-image',
        [
          'image_id'            => $component_data['background_image_id'],
          'thumbnail_size'      => 'large',
          'position'            => $component_data['background_image_focus_point'],
          'fit'                 => $component_data['background_image_fit'],
          'loading'             => $component_data['background_image_loading'],
        ],
        [
          'classes' => ['before:absolute before:inset-0 before:bg-black before:opacity-50 before:z-10']
        ]
      );
    }
  ?>

  <div class="container relative z-10">
    <div class="row">
      <div class="w-full col md:w-10/12 lg:w-8/12 xl:w-7/12 <?php echo $component_data['width'] == 'narrow' ? 'lg:offset-1' : ''; ?>">
        <div class="wysiwyg js-fade">
          <?php if ( !empty( $component_data['heading']['text'] ) ) : ?>
            <<?php echo $component_data['heading']['tag']; ?> class="hdg-1"><?php echo $component_data['heading']['text']; ?></<?php echo $component_data['heading']['tag']; ?>>
          <?php endif; ?>

          <?php if ( !empty( $component_data['content'] ) ) : ?>
            <?php echo $component_data['content']; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
