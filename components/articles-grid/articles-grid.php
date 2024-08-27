<?php
/**
* Articles Grid
* -----------------------------------------------------------------------------
*
* Articles Grid component
*/

$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
];

$component_data = ddd_parse_args( $component_data, $defaults );

$args = array(
  'post_type'       => 'ddd_article',
  'post_status'     => 'publish',
  'orderby'         => 'menu_order',
  'order'           => 'ASC',
  'posts_per_page'  => -1,
  'fields'          => 'ids',
);

if ( $component_data['articles'] ) {
  $args['post__in']         = $component_data['articles'];
  $args['orderby']          = 'post__in';
}

$articles = get_posts( $args );
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="articles-grid my-16 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ); ?> data-component="articles-grid">
  <div class="container">
    <div class="justify-center row">
      <div class="w-full col">
        <div class="row gap-y-10 js-fade-group">
          <?php foreach ( $articles as $key => $article ) : ?>
            <?php
              $terms = get_the_terms( $article, 'ddd_article_category' );
            ?>

            <div class="w-full col lg:w-1/3">
              <div class="relative flex items-center justify-center mb-4 aspect-3/2 bg-brand-light-gray">
                <?php if ( get_post_thumbnail_id( $article ) ) : ?>
                  <?php
                    ddd_include_component(
                      'fit-image',
                      [
                        'image_id'            => get_post_thumbnail_id( $article ),
                        'thumbnail_size'      => 'large',
                      ]
                    );
                  ?>
                <?php else : ?>
                  <?php if ( file_exists( get_template_directory() . '/assets/img/logo-mark.png' ) ) : ?>
                    <img src="<?php echo get_template_directory_uri() . '/assets/img/logo-mark.png'; ?>" class="w-24" alt="The Village Logo">
                  <?php endif; ?>
                <?php endif; ?>
              </div>

              <?php if ( !empty( $terms ) ) : ?>
                <div class="flex flex-wrap gap-2 mb-4">
                  <?php foreach ( $terms as $key => $term ) : ?>
                    <span class="tag"><?php echo $term->name; ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <div class="wysiwyg">
                <p class="mb-0 hdg-4"><?php echo get_the_title( $article ); ?></p>
                <?php if ( get_field( 'article_author', $article ) ) : ?>
                  <p class="mt-1 paragraph-small">By <?php echo get_field( 'article_author', $article ); ?></p>
                <?php endif; ?>

                <?php if ( get_field( 'article_description', $article ) ) : ?>
                  <p class="mt-4"><?php echo get_field( 'article_description', $article ); ?></p>
                <?php endif; ?>

                <?php if ( get_field( 'article_file', $article ) ) : ?>
                  <p>
                    <a href="<?php echo get_field( 'article_file', $article ); ?>" class="btn-secondary" target="_blank">Read more</a>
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
