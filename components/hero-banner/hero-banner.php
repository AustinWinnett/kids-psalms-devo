<?php
/**
* Hero Banner
* -----------------------------------------------------------------------------
*
* Hero Banner component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
  'heading' => array(
    'tag'  => 'h2',
    'text' => null
  ),
  'image_id' => null,
  'image_focus_point' => null,
];

$component_data      = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="hero-banner relative flex justify-center items-center <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="hero-banner">
  <?php if($component_data['loop_video_url']) : ?>
      <?php
        ddd_include_component(
          'loop-video',
          array(
            'video' => $component_data['loop_video_url'],
            'display' => 'desktop',
            'image_id' => $component_data['image_id'],
            'thumbnail_size' => 'full',
            'position' => $component_data['image_focus_point'],
            'loading' => $component_data['image_loading']
          )
        );
    ?>
  <?php else : ?>
    <?php
      ddd_include_component(
        'fit-image',
        array(
          'image_id' => $component_data['image_id'],
          'thumbnail_size' => 'full',
          'position' => $component_data['image_focus_point'],
          'fit' =>  $component_data['image_fit'],
          'loading' => $component_data['image_loading']
        )
      );
    ?>
  <?php endif; ?>
  <?php if( $component_data['heading'] && $component_data['heading']['text'] ) : ?>
    <div class="container relative">
      <<?php echo $component_data['heading']['tag']; ?> class="hdg-2 js-fade"><?php echo $component_data['heading']['text']; ?></<?php echo $component_data['heading']['tag']; ?>>
    </div>
  <?php endif; ?>
</section>
