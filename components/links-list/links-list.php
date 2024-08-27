<?php
/**
* Links List
* -----------------------------------------------------------------------------
*
* Links List component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
];

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="links-list my-16 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="links-list">
  <div class="container">
    <div class="justify-center row">
      <div class="w-full col xl:w-10/12 js-fade-group">
        <?php foreach ( $component_data['links'] as $key => $link ) : ?>
          <div class="flex flex-wrap items-center p-6 mb-6 border-b-4 gap-y-5 gap-x-8 bg-brand-light-gray border-brand-secondary">
            <div class="w-full lg:w-1/3">
              <a href="<?php echo $link['link']['url']; ?>" class="btn-secondary" target="_blank"><?php echo $link['link']['title']; ?></a>
            </div>

            <div class="flex-initial w-full lg:w-auto lg:flex-1">
              <div class="wysiwyg">
                <?php echo $link['description']; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
