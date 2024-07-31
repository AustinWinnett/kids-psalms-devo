<?php
/**
 * Any additional classes to apply to the main component container.
 *
 * @var array
 * @see args['classes']
 */
$classes = ( isset( $component_args['classes'] ) ? $component_args['classes'] : array() );

/**
 * ID to apply to the main component container.
 *
 * @var array
 * @see args['id']
 */
$component_id   = ( isset( $component_args['id'] ) ? $component_args['id'] : false );

$post = !empty($component_data['post']) ? $component_data['post'] : get_the_ID();
?>
<article <?php post_class(implode( " ", $classes ), $post ); ?> <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?>>
  <a class="flex flex-wrap items-center -mx-4 post__card group" href="<?php echo get_permalink($post) ?>" title="Read more about <?php echo get_the_title($post); ?>">
    <div class="flex-initial order-1 w-full lg:w-2/3 mb-4 lg:mb-0 px-4 <?php echo $component_data['flip'] ? 'lg:order-2' : ''; ?>">
      <div class="relative overflow-hidden post__image-wrapper aspect-3/2">
        <?php
          ddd_include_component(
            'fit-image',
            array(
              'image_id' => get_post_thumbnail_id($post),
              'position' => 'object-center'
            ),
            array(
              'classes' => ['post__image group-hover:scale-110 duration-300']
            )
          );
        ?>
      </div>
    </div>

    <div class="flex-initial order-2 w-full lg:w-1/3 px-4 <?php echo $component_data['flip'] ? 'lg:order-1' : ''; ?>">
      <div class="post__content">
        <p class="post__meta">
          <span class="block mb-3 post__date paragraph-small">
            <?php echo date_i18n( 'm.d.Y', strtotime( get_the_date( '', $post ) ) ); ?>
          </span>
        </p>

        <h2 class="text-3xl leading-tight post__title paragraph-default"><?php echo get_the_title( $post ); ?></h2>
      </div>
    </div>
  </a>
</article>
