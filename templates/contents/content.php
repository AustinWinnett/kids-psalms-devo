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

if ( empty( $component_data['aspect_ratio'] ) ) {
  $component_data['aspect_ratio'] = 'aspect-3/2';
}

if ( empty( $component_data['blog_style'] ) ) {
  $component_data['blog_style'] = 'uniform';
}

$aspect_ratio_options = [
  'before:block before:pt-[100%] lg:before:pt-[75%]',
  'before:block before:pt-[100%] lg:before:pt-[80%]',
  'before:block before:pt-[100%] lg:before:pt-[125%]',
  'before:block before:pt-[100%] lg:before:pt-[125%]',
  'before:block before:pt-[100%] lg:before:pt-[66.66%]',
  'before:block before:pt-[100%] lg:before:pt-[80%]',
  'before:block before:pt-[100%] lg:before:pt-[100%]',
  'before:block before:pt-[100%] lg:before:pt-[66.66%]',
  'before:block before:pt-[100%] lg:before:pt-[125%]',
  'before:block before:pt-[100%] lg:before:pt-[75%]',
  'before:block before:pt-[100%] lg:before:pt-[100%]',
  'before:block before:pt-[100%] lg:before:pt-[66.66%]',
  'before:block before:pt-[100%] lg:before:pt-[80%]',
  'before:block before:pt-[100%] lg:before:pt-[125%]',
];

$aspect_ratio = 'before:block before:pt-[100%] lg:before:pt-[66.66%]';

if ( !empty( $component_data['blog_post_key'] ) && $component_data['blog_style'] == 'variable' ) {
  $aspect_ratio = $aspect_ratio_options[$component_data['blog_post_key']];
}

$post = !empty($component_data['post']) ? $component_data['post'] : get_the_ID();
?>
<article <?php post_class(implode( " ", $classes ), $post ); ?> <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?>>
  <a class="post__card group" href="<?php echo get_permalink($post) ?>" title="Read more about <?php echo get_the_title($post); ?>">
    <div class="relative mb-4 overflow-hidden post__image-wrapper <?php echo $aspect_ratio; ?>">
      <?php
        if ( get_post_thumbnail_id($post) ) {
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
        } else {
          ddd_include_component(
            'fit-image',
            array(
              'image_id'            => get_field('blog_global_default_image_id', get_option('page_for_posts')),
              'thumbnail_size'      => 'large',
              'position'            => get_field('blog_global_default_image_focus_point', get_option('page_for_posts')),
              'fit'                 => get_field('blog_global_default_image_fit', get_option('page_for_posts')),
              'loading'             => get_field('blog_global_default_image_loading', get_option('page_for_posts')),
            ),
            array(
              'classes' => ['post__image group-hover:scale-110 duration-300']
            )
          );
        }
      ?>
    </div>

    <div class="post__content">
      <p class="post__meta">
        <span class="block mb-3 post__date paragraph-small">
          <?php echo date_i18n( 'm.d.Y', strtotime( get_the_date( '', $post ) ) ); ?>
        </span>
      </p>

      <h2 class="text-3xl leading-tight post__title paragraph-default"><?php echo get_the_title( $post ); ?></h2>
    </div>
  </a>
</article>
