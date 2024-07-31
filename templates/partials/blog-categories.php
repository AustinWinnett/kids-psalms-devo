<?php
$categories = get_terms( array(
    'taxonomy' => 'category',
    'hide_empty' => true,
) );

if ( get_field( 'blog_featured_categories', get_option('page_for_posts') ) ) {
  $categories = get_field( 'blog_featured_categories', get_option('page_for_posts') );
}

$categories = array_slice($categories, 0, 7); // limit to only 7 categories

$display_posts_count = false;
$all_posts_count = '';

if ( $display_posts_count ) {
  $all_posts_count = '(' . wp_count_posts()->publish . '<span class="sr-only"> Posts</span>)';
}
?>

<button class="flex items-end justify-between w-full border border-brand-light-gray rounded-sm gap-x-2 py-2.5 px-5 blog__categories-toggle lg:hidden" data-toggle-target=".blog__categories--mobile" data-toggle-class="is-blog-categories-open" aria-expanded="false"><span class="flex items-center flex-1 gap-x-2"><svg class="icon icon-blog-filter"><use xlink:href="#icon-blog-filter"></use></svg> Filter Categories</span> <svg class="text-xl icon icon-chevron-down"><use xlink:href="#icon-chevron-down"></use></svg></button>

<div class="hidden lg:block">
  <?php if ( $categories ) : ?>
    <div class="blog__categories-block blog__block blog__block--categories">
      <ul class="flex blog__block-list gap-x-8">
        <li><a href="<?php echo get_post_type_archive_link( 'post' ); ?>" class="hover:underline <?php echo empty(get_queried_object()->term_id) ? 'underline' : ''; ?>">All <?php echo $all_posts_count; ?></a></li>

        <?php foreach ( $categories as $key => $cat ) : ?>
          <?php
            $posts_count = '';
            if ( $display_posts_count ) {
              $posts_count = '(' . $cat->count . '<span class="sr-only"> Posts</span>)';
            }
          ?>
          <li>
            <a href="<?php echo get_term_link( $cat->term_id, 'category' ); ?>" class="<?php echo get_queried_object_id() == $cat->term_id ? 'is-active underline' : ''; ?> hover:underline"><?php echo $cat->name; ?> <?php echo $posts_count; ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
</div>

<div class="blog__categories--mobile fixed top-[var(--wp-admin--admin-bar--height)] overflow-auto h-[calc(100vh-var(--wp-admin--admin-bar--height))] left-0 z-[150] block w-full bg-white opacity-0 pointer-events-none transform translate-y-8 [&.is-blog-categories-open]:opacity-100 duration-300 [&.is-blog-categories-open]:pointer-events-auto [&.is-blog-categories-open]:translate-y-0" aria-hidden="true">
  <?php if ( $categories ) : ?>
    <div class="blog__categories-block blog__block blog__block--categories">
      <button class="flex items-center w-full px-8 pt-8 pb-5 border-b border-brand-light-gray" data-toggle-trigger-off=".blog__categories--mobile">
        <svg class="flex-initial w-5 h-5 icon icon-blog-close"><use xlink:href="#icon-blog-close"></use></svg>
        <div class="flex-1 text-sm tracking-wider text-center uppercase">Filter</div>
        <div class="flex-initial w-5 h-5"></div>
      </button>

      <ul class="blog__block-list">
        <li class="border-b border-brand-light-gray"><a href="<?php echo get_post_type_archive_link( 'post' ); ?>" class="hover:underline py-4 px-8 flex items-center justify-between text-left <?php echo empty(get_queried_object()->term_id) ? 'underline' : ''; ?>">All Categories <?php echo $all_posts_count; ?> <svg class="text-xl icon icon-blog-right-arrow"><use xlink:href="#icon-blog-right-arrow"></use></svg></a></li>

        <?php foreach ( $categories as $key => $cat ) : ?>
          <?php
            $posts_count = '';
            if ( $display_posts_count ) {
              $posts_count = '(' . $cat->count . '<span class="sr-only"> Posts</span>)';
            }
          ?>
          <li class="border-b border-brand-light-gray">
            <a href="<?php echo get_term_link( $cat->term_id, 'category' ); ?>" class="py-4 px-8 text-left flex items-center justify-between <?php echo get_queried_object_id() == $cat->term_id ? 'is-active underline' : ''; ?> hover:underline"><?php echo $cat->name; ?> <?php echo $posts_count; ?> <svg class="text-xl icon icon-blog-right-arrow"><use xlink:href="#icon-blog-right-arrow"></use></svg></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
</div>
