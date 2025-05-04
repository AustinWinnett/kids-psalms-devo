<?php
/**
* Verse Cards
* -----------------------------------------------------------------------------
*
* Verse Cards component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
  'show_logo_mark' => false,
  'heading' => [],
  'content' => null,
  'verses'  => null
];

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="verse-cards my-16 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="verse-cards">
  <div class="container">
    <div class="justify-center row">
      <div class="w-full col md:w-10/12 lg:w-8/12 xl:w-6/12 js-fade-group">
        <?php if ( $component_data['show_logo_mark'] && file_exists( get_template_directory() . '/assets/img/logo-mark.png' ) ) : ?>
          <img src="<?php echo get_template_directory_uri() . '/assets/img/logo-mark.png'; ?>" class="mx-auto max-w-[100px] mb-8" alt="<?php bloginfo('name'); ?>">
        <?php endif; ?>

        <div class="mb-10 text-center wysiwyg">
          <?php if ( !empty( $component_data['heading']['text'] ) ) : ?>
            <<?php echo $component_data['heading']['tag']; ?> class="hdg-2"><?php echo $component_data['heading']['text']; ?></<?php echo $component_data['heading']['tag']; ?>>
          <?php endif; ?>

          <?php if ( !empty( $component_data['content'] ) ) : ?>
            <?php echo $component_data['content']; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="justify-center row gap-y-5 js-fade-group">
      <?php foreach ( $component_data['verses'] as $key => $verse ) : ?>
        <div class="w-full col lg:w-1/3">
          <div class="flex flex-col justify-between h-full p-6 border-b-4 bg-brand-light-gray border-brand-secondary">
            <p><?php echo $verse['verse']; ?></p>

            <p class="mt-5 hdg-5 text-brand-dark-gray"><?php echo $verse['reference']; ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
