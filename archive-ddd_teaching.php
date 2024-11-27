<?php
$books = get_terms( array(
  'taxonomy' => 'ddd_teaching_book',
  'hide_empty' => false,
) );

usort($books, function($a, $b) {
  return $a->term_id - $b->term_id;
});
?>

<?php
    ddd_include_component(
      'page-banner',
      [
        'heading'            => [
          'tag'  => 'h1',
          'text' => 'Teachings',
        ],
        'width' => 'full'
      ]
    );
  ?>

<section class="my-16">
  <div class="container">
    <div class="row gap-y-6">
      <div class="w-full col lg:w-1/3">
        <div class="p-6 border-b-4 border-brand-secondary bg-brand-light-gray">
          <h2 class="hidden hdg-3 lg:block">Filter</h2>
          <button class="flex items-center justify-between w-full group lg:hidden hdg-3" data-toggle-target-next data-toggle-class="is-open">
            Filter
            <svg class="icon icon-chevron-down group-[&.is-open]:rotate-180"><use xlink:href="#icon-chevron-down"></use></svg>
          </button>

          <div class="hidden mt-2 lg:block [&.is-open]:block">
            <?php echo do_shortcode( '[searchandfilter id="' . get_field( 'teaching_search_form_id', 'option' ) . '"]' ) ?>
          </div>
        </div>
      </div>

      <div class="w-full col lg:w-2/3">
        <div id="search-results">
          <?php if (!have_posts()) : ?>
            <p>There are currently no teachings matching this criteria.</p>
          <?php else : ?>
            <?php while (have_posts()) : the_post(); ?>
              <?php
                $books = ddd_split_terms( get_the_ID(), 'ddd_teaching_book' );
                $series = ddd_split_terms( get_the_ID(), 'ddd_teaching_series' );
                $teacher = ddd_split_terms( get_the_ID(), 'ddd_teaching_teacher' );
              ?>
              <div class="p-6 mb-8 border-b-4 bg-brand-light-gray border-brand-secondary">
                <div class="items-stretch row gap-y-5">
                  <div class="flex-initial w-full md:w-auto md:flex-1 col gap-y-2">
                    <div class="mb-4 last:mb-0">
                      <h2 class="hdg-3"><?php echo get_the_title(); ?></h2>
                      <?php if ( !empty( $series ) ) : ?>
                        <p class="mt-2 tag"><?php echo $series; ?></p>
                      <?php endif; ?>
                    </div>

                    <?php if ( get_field( 'teaching_brief_description' ) ) : ?>
                      <div class="wysiwyg">
                        <p class="paragraph-default">
                          <?php echo get_field( 'teaching_brief_description' ); ?>
                        </p>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="flex flex-col justify-between w-full gap-y-4 col md:w-auto">
                    <div class="flex-initial">
                      <p class="flex mb-2 text-sm last:mb-0 gap-x-2">
                        <svg class="icon icon-calendar mt-[3px]"><use xlink:href="#icon-calendar"></use></svg>
                        <span><?php echo date( 'F j, Y', strtotime( get_the_date() ) ); ?></span>
                      </p>

                      <?php if ( !empty( get_field( 'teaching_passages' ) ) ) : ?>
                        <p class="flex mb-2 text-sm last:mb-0 gap-x-2">
                          <svg class="icon icon-book mt-[3px]"><use xlink:href="#icon-book"></use></svg>
                          <span><?php echo get_field( 'teaching_passages' ); ?></span>
                        </p>
                      <?php endif; ?>

                      <?php if ( !empty( $teacher ) ) : ?>
                        <p class="flex mb-2 text-sm last:mb-0 gap-x-2">
                          <svg class="icon icon-user mt-[3px]"><use xlink:href="#icon-user"></use></svg>
                          <span><?php echo $teacher; ?></span>
                        </p>
                      <?php endif; ?>
                    </div>

                    <?php if ( !empty( get_field( 'teaching_video_url' ) ) ) : ?>
                      <div class="flex-initial">
                        <a href="<?php echo get_field( 'teaching_video_url' ); ?>" class="btn-secondary" target="_blank">Watch on Youtube</a>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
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
</section>
