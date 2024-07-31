<?php


add_action('init', function() {
  $router = new DDD_Router('lifted_logic');
  $routes = array(
    'component_preview' => DDD_Route::default( 'component-preview', '', get_stylesheet_directory() . '/templates/component-preview.php' )
  );

  DDD_RouteProcessor::init( $router, $routes );
}, 0 );
