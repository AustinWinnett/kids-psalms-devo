<?php
/**
* Icon Grid
* -----------------------------------------------------------------------------
*
* Icon Grid component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
];

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="icon-grid bg-brand-primary text-white py-12 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="icon-grid">
  <div class="container">
    <div class="row gap-y-8">
      <div class="w-full col lg:w-5/12 xl:w-4/12 xl:offset-1">
        <div class="wysiwyg js-fade">
          <?php echo $component_data['intro']; ?>

          <?php if ( !empty( $component_data['link']['url'] ) ) : ?>
            <p>
              <a href="<?php echo $component_data['link']['url']; ?>" class="btn" target="<?php echo isset( $component_data['link']['target'] ) ? $component_data['link']['target'] : ''; ?>"><?php echo $component_data['link']['title']; ?></a>
            </p>
          <?php endif; ?>
        </div>
      </div>

      <div class="w-full col lg:w-7/12 xl:w-6/12">
        <div class="row js-fade-group">
          <?php foreach ( $component_data['items'] as $key => $item ) : ?>
            <div class="flex flex-col justify-between w-full mb-8 col md:w-1/2">
              <div class="flex-1 mb-5">
                <svg class="icon icon-<?php echo $item['svg_icon']; ?> mb-4 text-3xl"><use xlink:href="#icon-<?php echo $item['svg_icon']; ?>"></use></svg>

                <h3 class="mb-3 hdg-3"><?php echo $item['title']; ?></h3>

                <div class="wysiwyg">
                  <p class="paragraph-small"><?php echo $item['content']; ?></p>
                </div>
              </div>

              <div class="flex-initial">
                <a href="<?php echo $item['link']['url']; ?>" class="text-white btn-secondary" target="<?php echo isset( $item['link']['target'] ) ? $item['link']['target'] : ''; ?>"><?php echo $item['link']['title']; ?></a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
