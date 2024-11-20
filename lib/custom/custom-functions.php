<?php
/**
 *
 * Desk Dog Development custom functions
 *
 */

/**
 * Formats text like the default WordPress wysiwyg
 * Example use case, get_the_content() to display p tags and format shortcodes
 */
function format_text( $content ) {
  $content = apply_filters('the_content', $content);
  return $content;
}

/**
* Converts phone numbers to the formatting standard
*
* @param   String   $num   A unformatted phone number
* @return  String   Returns the formatted phone number
*/
function format_phone( $num,$area = false,$sep='-' ) {

  $num = preg_replace( '/[^0-9]/', '', $num );
  $len = strlen( $num );

  if( $len == 7 ) {

    $num = preg_replace( '/([0-9]{3})([0-9]{4})/', '$1'.$sep.'$2', $num );
  }
  elseif( $len == 10 ) {

    if ( $area )
      $num = preg_replace( '/([0-9]{3})([0-9]{3})([0-9]{4})/','($1) $2'.$sep.'$3', $num );
    else
      $num = preg_replace( '/([0-9]{3})([0-9]{3})([0-9]{4})/','$1'.$sep.'$2'.$sep.'$3', $num );
  }
  elseif( $len > 10 ) {

    if ( $area )
      $num = preg_replace( '/([0-9]{3})([0-9]{3})([0-9]{4})([0-9])/','($1) $2'.$sep.'$3'.' ext. $4', $num );
    else
      $num = preg_replace( '/([0-9]{3})([0-9]{3})([0-9]{4})([0-9])/','$1'.$sep.'$2'.$sep.'$3'.' ext. $4', $num );
  }

  return $num;
}

/**
* Strips all non-numeric characters from a string
*
* @param   String   $num   A unformatted phone number
* @return  String   Returns number without any special characters or spaces
*/
function strip_phone($num) {
  $num = preg_replace('/[^0-9]/','',$num);
  if ( strlen( $num ) > 10 ) {
    $num = substr_replace( $num, ',', 10, 0 );
  }
  return $num;
}

/* ddd_get_address used with ddd_address_shortcode, remove or update to make more functional for dev use as well */
function ddd_get_address() {
  $address = array(
    'streetAddress'   => get_field('contact_street_address', 'option'),
    'addressLocality' => get_field('contact_city', 'option'),
    'addressRegion'   => get_field('contact_state', 'option'),
    'postalCode'      => get_field('contact_zip', 'option'),
  );
  return $address;
}

function blog_pre_get_posts( $query ) {
  if ( ! is_admin() && $query->is_main_query() && is_home() ) {
    $featured_post = get_field( 'blog_featured_post', get_option('page_for_posts') );
    if ( $featured_post ) {
      $query->set( 'post__not_in', [ $featured_post ] );
    }
  }
}
add_action( 'pre_get_posts', 'blog_pre_get_posts' );

/**
 * Add wrapper to oEmbed content and add in lazy
 */
add_filter( 'oembed_dataparse', 'ddd_wrap_oembed_dataparse', 99, 4 );
function ddd_wrap_oembed_dataparse( $return, $data, $url ) {

  // Add custom data-src to lazy load the embeds
  if($data->type == 'video') {
    $return = preg_replace('/(src="([^\"\']+)")/', 'src="" data-src-defer="$2" loading="lazy"', $return);
  }

  return '<div class="embed-responsive">' . $return . '</div>';
}

add_filter( 'wpseo_metabox_prio', 'ddd_move_yoast_to_bottom');
function ddd_move_yoast_to_bottom() {
  return 'low';
}

function ddd_allow_block_editor( $post_type ) {
  if ( $post_type == 'post' ) {
    return true;
  }

  return false;
}

add_filter('use_block_editor_for_post_type', 'ddd_allow_block_editor', 10);

/* Utilizes Yoast breadcrumbs for blog pages & makes them ADA compliant */
function modify_yoast_breadcrumb_single_link( $link_output, $link ) {
  global $post;
  // Replace the <span> tag with an <li> tag
  $separator = apply_filters( 'wpseo_breadcrumb_separator', '' );
  $link_output = str_replace( '<span', '<li class="yoast-breadcrumb__link"' , $link_output );
  $link_output = str_replace( '</span>', '</li>', $link_output );


  // remove the current page aka last breadcrumb
  if(is_single () && ('post' == get_post_type() ) && strpos( $link_output, 'breadcrumb_last' ) !== false ) {
    $link_output = '';
  }

  // Return the modified link
  return $link_output;
}
add_filter( 'wpseo_breadcrumb_single_link', 'modify_yoast_breadcrumb_single_link', 10, 2 );

function modify_yoast_breadcrumb_wrapper( $output, $context ) {
  // Replace the <span> wrapper with an <ol> wrapper
  $output = str_replace( '<span', '<nav aria-label="breadcrumb" class="mb-10 yoast-breadcrumb"><ol class="flex flex-wrap list-none"', $output );
  $output = str_replace( '</span>', '</ol></nav>', $output );

  return $output;
}
add_filter( 'wpseo_breadcrumb_output', 'modify_yoast_breadcrumb_wrapper', 10, 2 );

function modify_breadcrumb_separator($separator) {
  // Update the separator to be more ada friendly
  $separator = '<li class="mx-2 yosat-breadcrumb__separator" aria-hidden="true">' . $separator . '</li>';
  return $separator;
}
add_filter('wpseo_breadcrumb_separator', 'modify_breadcrumb_separator');

function ddd_split_terms( $post, $taxonomy, $link = false ) {
  $terms = get_the_terms( $post, $taxonomy );
  $terms_string = '';

  if ( $terms ) {
    foreach ( $terms as $key => $term ) {
      $terms_string .= $link ? '<a href="' . get_term_link( $term, $taxonomy ) . '">' : '';
      if ( $key == count( $terms ) - 1 ) {
        $terms_string .= $term->name;
      } else {
        $terms_string .= $term->name . ', ';
      }
      $terms_string .= $link ? '</a>' : '';
    }
  }

  return $terms_string;
}

function generate_bible_books_terms( $post_id ) {
  if ( 'options' !== $post_id || !get_field( 'global_generate_bible_books', 'option' ) ) {
    return;
  }

  $books_of_the_bible = [
    'Genesis', 'Exodus', 'Leviticus', 'Numbers', 'Deuteronomy',
    'Joshua', 'Judges', 'Ruth', '1 Samuel', '2 Samuel',
    '1 Kings', '2 Kings', '1 Chronicles', '2 Chronicles', 'Ezra',
    'Nehemiah', 'Esther', 'Job', 'Psalms', 'Proverbs',
    'Ecclesiastes', 'Song of Solomon', 'Isaiah', 'Jeremiah', 'Lamentations',
    'Ezekiel', 'Daniel', 'Hosea', 'Joel', 'Amos',
    'Obadiah', 'Jonah', 'Micah', 'Nahum', 'Habakkuk',
    'Zephaniah', 'Haggai', 'Zechariah', 'Malachi', 'Matthew',
    'Mark', 'Luke', 'John', 'Acts', 'Romans',
    '1 Corinthians', '2 Corinthians', 'Galatians', 'Ephesians', 'Philippians',
    'Colossians', '1 Thessalonians', '2 Thessalonians', '1 Timothy', '2 Timothy',
    'Titus', 'Philemon', 'Hebrews', 'James', '1 Peter',
    '2 Peter', '1 John', '2 John', '3 John', 'Jude', 'Revelation'
  ];

  foreach ($books_of_the_bible as $index => $book) {
    $term = term_exists($book, 'ddd_teaching_book');
    if (!$term) {
      $result = wp_insert_term($book, 'ddd_teaching_book');
      if (!is_wp_error($result)) {
        // Add term order for sorting
        update_term_meta($result['term_id'], 'order', $index);
      }
    }
  }
}
add_action('acf/save_post', 'generate_bible_books_terms');
