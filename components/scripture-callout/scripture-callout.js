/**
* Scripture Callout JS
* -----------------------------------------------------------------------------
*
* All the JS for the Scripture Callout component.
*/

/*
 * Example of importing modules if needed. Like for scroll magic / gsap
 */

import {gsap} from 'gsap';
// import {ScrollTrigger} from 'gsap/ScrollTrigger.js';
// gsap.registerPlugin( ScrollTrigger );
( function( app ) {
  const COMPONENT = {

    className: 'scripture-callout',
    selector: function() {
      return '.' + this.className;
    },
    // Fires after common.init, before .finalize and common.finalize
    init: function() {
      $( '.scripture-callout' ).each( function( key, val ) {
        const image = $( this ).find( '.image-wrapper--bottom' )[0];
        const height = $( this ).outerHeight();

        const tl = gsap.timeline( {
          scrollTrigger: {
            trigger: $( this ).find( '.row--bottom' ),
            start: 'top 80%',
            end: 'bottom 80%',
            scrub: 0,
          },
        } );
        tl.to( image, {y: '0%', ease: 'linear'}, 0 );
      } );
    },
    finalize: function() {
    },
  };

  // Hooks the component into the app
  app.registerComponent( 'scripture-callout', COMPONENT );
} )( app );
