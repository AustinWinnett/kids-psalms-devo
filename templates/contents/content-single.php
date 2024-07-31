<?php
$post_categories = get_the_terms( get_the_ID(), 'category' );
$post_main_category = null;
$post_subcategory = null;

if ( $post_categories ) {
  $post_main_category = $post_categories[0];

  foreach ($post_categories as $category) {
    if ( $category->parent == $post_main_category->term_id ) {
      $post_subcategory = $category;
      break;
    }
  }
}

$small_heading = get_field( 'post_small_heading' );
$heading_tag = ( empty($small_heading['text']) || empty($small_heading['tag']) || $small_heading['tag'] !== 'h1' ) ? 'h1' : 'h2';

$image_container = null;
if ( get_field( 'post_featured_image_width', get_option( 'page_for_posts' ) ) == 'fit' ) {
  $image_container = 'container';
}
?>

<div class="blog-page blog-page--single" data-component="blog">
  <div class="container">
    <div class="relative my-10">
      <ul class="flex flex-wrap items-center gap-2 mb-5 text-sm uppercase">
        <li><a href="<?php echo site_url(); ?>" class="hover:underline">Home</a></li>
        <li><svg class="icon icon-chevron-right -mt-0.5"><use xlink:href="#icon-chevron-right"></use></svg></li>
        <li><a href="<?php echo get_post_type_archive_link( 'post' ); ?>" class="hover:underline"><?php echo get_the_title( get_option( 'page_for_posts' ) ); ?></a></li>
        <?php if ( $post_categories ) : ?>
          <li><svg class="icon icon-chevron-right -mt-0.5"><use xlink:href="#icon-chevron-right"></use></svg></li>
          <li><a href="<?php echo get_term_link( $post_main_category->term_id, 'category' ); ?>" class="hover:underline"><?php echo $post_main_category->name; ?></a></li>

          <?php if ( $post_subcategory ) : ?>
            <li><svg class="icon icon-chevron-right -mt-0.5"><use xlink:href="#icon-chevron-right"></use></svg></li>
            <li><a href="<?php echo get_term_link( $post_subcategory->term_id, 'category' ); ?>" class="hover:underline"><?php echo $post_subcategory->name; ?></a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>

      <div class="justify-between row gap-y-5">
        <div class="flex items-center justify-start col lg:w-7/12">
          <div class="wysiwyg--blog">
            <<?php echo $heading_tag; ?> class="post__title">
              <?php echo get_the_title(); ?>
            </<?php echo $heading_tag; ?>>
          </div>
        </div>

        <div class="w-full col lg:w-5/12">
          <div class="flex flex-col justify-between flex-initial h-full">
            <ul class="social-share">
              <li class="social-share__item"><a href="http://www.facebook.com/sharer/sharer.php?s=100&p[url]=<?php echo urlencode(get_permalink()); ?>" class="social-share__link share-facebook" target="_blank" title="Share on Facebook (Opens in new window)"><svg class="icon icon-facebook"><use xlink:href="#icon-facebook"></use></svg></a></li>
              <li class="social-share__item"><a href="https://twitter.com/intent/tweet?text=<?php echo urlencode(get_the_title()); ?>+<?php echo urlencode(get_permalink()); ?>" class="social-share__link share-twitter" target="_blank" title="Share on Twitter (Opens in new window)"><svg class="icon icon-twitter"><use xlink:href="#icon-twitter"></use></svg></a></li>
              <li class="social-share__item"><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo get_permalink(); ?>" class="social-share__link share-linkedin" target="_blank" title="Share on LinkedIn (Opens in new window)"><svg class="icon icon-linkedin"><use xlink:href="#icon-linkedin"></use></svg></a></li>
              <li class="social-share__item"><button class="social-share__link share-link" data-url="<?php echo get_permalink(); ?>"><svg class="icon icon-link"><use xlink:href="#icon-link"></use></svg></button><span class="copied-text">Copied</span></li>
            </ul>

            <div class="flex flex-initial mt-5 paragraph-small lg:justify-end">
              <?php if ( ! empty($small_heading['text']) ) : ?>
                <<?php echo $small_heading['tag']; ?> class=""><?php echo $small_heading['text']; ?></<?php echo $small_heading['tag']; ?>> <span class="inline-block mx-1.5">|</span>
              <?php endif; ?>

              <?php echo date_i18n( 'm.d.Y', strtotime( get_the_date() ) ); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <article <?php post_class(); ?>>
    <div class="post">
      <?php if ( get_post_thumbnail_id() ) : ?>
        <div class="<?php echo $image_container; ?>">
          <div class="relative before:block before:pt-[80%] lg:before:pt-[56.25%] flex items-center justify-center">
            <?php if ( get_field( 'post_loop_video_url' ) ) : ?>
              <?php
                ddd_include_component(
                  'loop-video',
                  array(
                    'video'           => get_field( 'post_loop_video_url' ),
                    'display'         => 'desktop',
                    'image_id'        => get_post_thumbnail_id(),
                    'thumbnail_size'  => 'full',
                    'position'        => 'object-center',
                  )
                );
              ?>
            <?php else : ?>
              <?php
                ddd_include_component(
                  'fit-image',
                  array(
                    'image_id'        => get_post_thumbnail_id(),
                    'thumbnail_size'  => 'full',
                    'position'        => 'object-center',
                  )
                );
              ?>
            <?php endif; ?>

            <?php if ( get_field( 'post_popup_video_url' ) ) : ?>
              <a href="<?php echo get_field( 'post_popup_video_url' ); ?>" class="js-init-video post__featured-video"><span class="sr-only">Click to watch popup video</span></a>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="container my-10 lg:my-20">
        <div class="justify-center row">
          <div class="w-full col lg:w-10/12 xl:w-8/12">
            <div class="wysiwyg--blog">
              <?php the_content(); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </article>
</div>

<?php if ( get_field( 'post_bottom_components' ) ) : ?>
  <?php
    ddd_include_component(
      'global-component',
      [
        'id' => get_field( 'post_bottom_components' ),
      ]
    );
  ?>
<?php endif; ?>

<?php if ( get_field( 'post_bottom_components', get_option('page_for_posts') ) ) : ?>
  <?php
    ddd_include_component(
      'global-component',
      [
        'id' => get_field( 'post_bottom_components', get_option('page_for_posts') ),
      ]
    );
  ?>
<?php endif; ?>
