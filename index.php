<?php
$blog_style_options = [
  'uniform', // set post per page to 14
  'variable', // set post per page to 14
  'standard', // set post per page to 12
];

$blog_style = 'standard'; // choose an option from $blog_style_options

$blog_headings = get_field( 'blog_headings', get_option('page_for_posts') );
$blog_header_styles = '';
$pagination_top_margin = 'mt-20';

if ( $blog_style == 'uniform' ) {
  $blog_header_styles = 'border-b border-brand-dark-gray pb-2';
  $pagination_top_margin = 'mt-16';
}
?>

<?php if ( get_field( 'blog_archive_top_components', get_option('page_for_posts') ) ) : ?>
  <?php
    ddd_include_component(
      'global-component',
      [
        'id' => get_field( 'blog_archive_top_components', get_option('page_for_posts') ),
      ]
    );
  ?>
<?php endif; ?>

<div class="mb-16 blog-page">
  <div class="container">
    <div class="mb-8 <?php echo $blog_header_styles; ?>">
      <?php if (
        (
          !empty($blog_headings['small_heading']['text']) ||
          !empty($blog_headings['large_heading']['text'])
        ) &&
        !get_field( 'blog_archive_top_components', get_option('page_for_posts') )
      ) : ?>
        <div class="mt-10 mb-5 blog__headings">
          <?php if ( !empty($blog_headings['small_heading']['text']) ) : ?>
            <<?php echo $blog_headings['small_heading']['tag']; ?> class=""><?php echo $blog_headings['small_heading']['text']; ?></<?php echo $blog_headings['small_heading']['tag']; ?>>
          <?php endif; ?>

          <?php if ( !empty($blog_headings['large_heading']['text']) ) : ?>
            <<?php echo $blog_headings['large_heading']['tag']; ?> class="hdg-2"><?php echo $blog_headings['large_heading']['text']; ?></<?php echo $blog_headings['large_heading']['tag']; ?>>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="blog__sidebar">
        <?php get_template_part('templates/partials/blog-categories'); ?>
      </div>
    </div>

    <div class="blog__columns">
      <div class="blog__posts">
        <?php if (!have_posts()) : ?>
          <div class="alert alert-warning">
            <?php _e('Sorry, no results were found.', 'roots'); ?>
          </div>
          <?php get_search_form(); ?>
        <?php else : ?>
          <div class="row gap-y-8 blog__posts-grid">
            <?php $i = 0; ?>
            <?php while (have_posts()) : the_post(); ?>
              <?php if ( ( $i == 0 || $i == 7 ) && $blog_style == 'uniform' ) : ?>
                <div class="flex-initial w-full blog__featured-post-wrapper col">
                  <?php
                    ddd_include_component(
                      'content-featured',
                      array(
                        'post'  => get_the_ID(),
                        'flip'  => $i == 0 ? false : true,
                      ),
                      array(
                        'classes' => ['blog__featured-post']
                      )
                    );
                  ?>
                </div>
                <?php $i = 0; ?>
              <?php else : ?>
                <?php
                  $post_width = '';
                  if ( $blog_style == 'uniform' ) {
                    $post_width = 'md:w-1/2 lg:w-1/3';
                  } elseif ( $blog_style == 'variable' ) {
                    if ( $i == 0 || $i == 9 ) {
                      $post_width = 'lg:w-1/2';
                    } else {
                      $post_width = 'md:w-1/2 lg:w-1/4';
                    }
                  } elseif ( $blog_style == 'standard' ) {
                    $post_width = 'lg:w-1/4';
                  }
                ?>

                <div class="flex-initial col w-full <?php echo $post_width; ?>">
                  <?php
                    ddd_include_component(
                      'content',
                      array(
                        'post'          => get_the_ID(),
                        'blog_style'    => $blog_style,
                        'blog_post_key' => $i,
                      ),
                    );
                  ?>
                </div>
              <?php endif; ?>

              <?php $i++; ?>
            <?php endwhile; ?>
          </div>
        <?php endif; ?>

        <?php if ($wp_query->max_num_pages > 1) : ?>
          <nav class="flex items-center justify-center blog__pagination gap-x-8 <?php echo $pagination_top_margin; ?>">
            <?php
              echo paginate_links( array(
                'format'          => 'page/%#%',
                'current'         => max( 1, get_query_var('paged') ),
                'total'           => $wp_query->max_num_pages,
                'mid_size'        => 5,
                'prev_text'       => __('<svg class="block text-xl icon icon-chevron-left"><use xlink:href="#icon-chevron-left"></use></svg>'),
                'next_text'       => __('<svg class="block text-xl icon icon-chevron-right"><use xlink:href="#icon-chevron-right"></use></svg>')
              ) );
            ?>
          </nav>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php if ( get_field( 'blog_archive_bottom_components', get_option('page_for_posts') ) ) : ?>
  <?php
    ddd_include_component(
      'global-component',
      [
        'id' => get_field( 'blog_archive_bottom_components', get_option('page_for_posts') ),
      ]
    );
  ?>
<?php endif; ?>
