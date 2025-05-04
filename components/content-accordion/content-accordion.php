<?php
/**
* Content Accordion
* -----------------------------------------------------------------------------
*
* Content Accordion component
*/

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
$component_id   = ( isset( $component_args['id'] ) && $component_args['id'] != '' ? $component_args['id'] : 'content-accordion' );
?>

<?php
$defaults = [
  'intro'       => null,
  'show'        => null,
  'items'       => [],
  'faqs'        => [],
  'faq_categories'  => [],
  'icon_type'     => 'chevron',
];

$component_data = ddd_parse_args( $component_data, $defaults );

$args = array(
  'post_type'       => 'ddd_faq',
  'post_status'     => 'publish',
  'orderby'         => 'menu_order',
  'order'           => 'ASC',
  'posts_per_page'  => -1,
);

$items = [];
$faqs = [];

if ( $component_data['show'] == 'faqs' ) {
    if ( isset($component_data['faqs']) && !empty($component_data['faqs']) ) {
    $args['post__in'] = $component_data['faqs'];
    $args['orderby'] = 'post__in';
  }
  $faqs = get_posts( $args );
} elseif ( $component_data['show'] == 'faq_categories' ) {
  $args['tax_query'] = [
    [
      'taxonomy'    => 'ddd_faq_category',
      'field'       => 'term_id',
      'terms'       => $component_data['faq_categories'],
      'operator'    => 'IN'
    ]
  ];
  $faqs = get_posts( $args );
} else {
  $items = $component_data['items'];
}

if ( count($faqs) > 0 ) {
  foreach ( $faqs as $key => $faq ) {
    $items[$key]['title'] = get_the_title( $faq->ID );
    $items[$key]['content'] = get_the_content( '', '', $faq->ID );
  }
}

$add_microdata = isset( $component_data['add_microdata'] ) ? $component_data['add_microdata'] : false;
?>

<?php if ( ddd_empty( $component_data ) ) return; ?>
<section class="content-accordion bg-brand-light-gray py-16 <?php echo implode( " ", $classes ); ?>" <?php echo ( $component_id ? 'id="'.$component_id.'"' : '' ) ?> data-component="content-accordion" <?php echo $add_microdata ? 'itemscope itemtype="https://schema.org/FAQPage"' : ''; ?>>
  <div class="container">
    <?php if ( isset( $component_data['intro'] ) ) : ?>
      <div class="row">
        <div class="w-full mb-10 col js-animate-down content-accordion__title xl:w-10/12 xl:offset-1">
          <div class="wysiwyg js-fade">
            <?php echo $component_data['intro']; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <div class="w-full mx-auto xl:w-10/12">
      <div class="w-full mx-auto content-accordion__items js-fade-group">
        <?php if ( !empty( $items ) ) : ?>
          <?php foreach ( $items as $key => $item ) : ?>
            <article class="mb-8 bg-white border-b-4 content-accordion__item border-brand-secondary last:mb-0" <?php echo $add_microdata ? 'itemscope itemprop="mainEntity" itemtype="https://schema.org/Question"' : ''; ?>>
              <div class="content-accordion__item-content">
                <button
                  type="button"
                  id="<?php echo $component_id . '-' . $key;?>-button"
                  class="mb-0 text-base sm:text-lg py-6 px-3 lg:px-6 text-brand-dark-gray w-full flex flex-wrap justify-between items-center content-accordion__item-title hover:underline is-icon-<?php echo $component_data['icon_type']; ?>"
                  data-toggle-class="is-open"
                  data-toggle-group="<?php echo 'accordion-' . $component_id; ?>"
                  data-toggle-target="#<?php echo $component_id . '-' . $key;?>-content"
                  aria-controls="<?php echo $component_id . '-' . $key;?>-content"
                  data-toggle-escape
                  data-toggle-arrows
                  aria-expanded="false">

                  <h3 class="mb-0 text-left item-title hdg-3" <?php echo $add_microdata ? 'itemprop="name"' : ''; ?>><?php echo $item['title']; ?></h3>

                  <span class="block ml-4">
                    <?php if ( $component_data['icon_type'] == 'chevron' ) : ?>
                      <svg class="-mt-5 -mb-5 text-lg icon icon-chevron-down sm:text-2xl"><use xlink:href="#icon-chevron-down"></use></svg>
                    <?php elseif ( $component_data['icon_type'] == 'plus-minus' ) : ?>
                      <svg class="icon icon-plus"><use xlink:href="#icon-plus"></use></svg>
                      <svg class="icon icon-minus"><use xlink:href="#icon-minus"></use></svg>
                    <?php elseif ( $component_data['icon_type'] == 'plus-cross' ) : ?>
                      <svg class="icon icon-plus"><use xlink:href="#icon-plus"></use></svg>
                    <?php endif; ?>
                  </span>
                </button>

                <div
                  id="<?php echo $component_id . '-' . $key; ?>-content"
                  class="hidden px-6 py-6 pt-0 content-accordion__item-answer"
                  aria-labelledby="<?php echo $component_id . '-' . $key;?>-button"
                  <?php echo $add_microdata ? 'itemprop="suggestedAnswer acceptedAnswer" itemscope itemtype="https://schema.org/Answer"' : ''; ?>>
                  <div class="flex-fill sm:pr-16 wysiwyg" <?php echo $add_microdata ? 'itemprop="text"' : ''; ?>>
                    <?php echo format_text($item['content']); ?>
                  </div>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
