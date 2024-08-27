<?php
/**
* Books Grid
* -----------------------------------------------------------------------------
*
* Books Grid component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
];

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="books-grid py-16 bg-brand-light-gray <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="books-grid">
  <div class="container">
    <div class="justify-center row">
      <div class="w-full col ">
        <div class="row gap-y-8 js-fade-group">
          <?php foreach ( $component_data['books'] as $key => $book ) : ?>
            <div class="w-full col lg:w-1/3">
              <div class="relative flex items-center justify-center mb-5 bg-white aspect-square image-wrapper">
                <?php echo wp_get_attachment_image($book['image'], 'large', '', ['class' => 'max-h-full m-10 w-auto']); ?>
              </div>

              <div class="wysiwyg">
                <p class="mb-0 hdg-4"><?php echo $book['title']; ?></p>
                <?php if ( $book['author'] ) : ?>
                  <p class="mt-1 paragraph-small">By <?php echo $book['author']; ?></p>
                <?php endif; ?>

                <?php if ( $book['description'] ) : ?>
                  <p class="mt-4"><?php echo $book['description']; ?></p>
                <?php endif; ?>

                <?php if ( !empty( $book['link']['url'] ) ) : ?>
                  <p>
                    <a href="<?php echo $book['link']['url']; ?>" class="btn-secondary" target="<?php echo isset( $book['link']['target'] ) ? $book['link']['target'] : ''; ?>"><?php echo $book['link']['title']; ?></a>
                  </p>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
