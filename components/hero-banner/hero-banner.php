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
  'small_heading' => array(
    'tag'  => 'h2',
    'text' => null
  ),
  'large_heading' => array(
    'tag'  => 'h2',
    'text' => null
  ),
  'image_id' => null,
  'image_focus_point' => null,
];

$component_data      = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="hero-banner overflow-hidden relative flex justify-center items-end bg-image--overlay-dark <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="hero-banner">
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

  <?php if ( !empty( $component_data['large_heading']['text'] ) ) : ?>
    <div class="container relative z-20 my-10 text-white lg:my-16 js-fade">
      <div class="row">
        <div class="w-full col xl:w-10/12">
          <?php if ( !empty( $component_data['large_heading']['text'] ) ) : ?>
            <<?php echo $component_data['small_heading']['tag']; ?> class="mb-5 hdg-6"><?php echo $component_data['small_heading']['text']; ?></<?php echo $component_data['small_heading']['tag']; ?>>
          <?php endif; ?>

          <<?php echo $component_data['large_heading']['tag']; ?> class="hdg-1"><?php echo $component_data['large_heading']['text']; ?></<?php echo $component_data['large_heading']['tag']; ?>>
        </div>
      </div>
    </div>
  <?php endif; ?>
</section>
