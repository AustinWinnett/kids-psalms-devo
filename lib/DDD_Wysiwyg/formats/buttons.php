<?php

DDD_Wysiwyg()->add_format( array(
  'title' => 'Buttons & Links',
  'items' => array(
    array(
      'title'    => 'Standard Button',
      'classes'  => 'btn',
      'selector' => 'a',
      'wrapper'  => false
    ),
    array(
      'title'    => 'Secondary Button',
      'classes'  => 'btn-secondary',
      'selector' => 'a',
      'wrapper'  => false
    ),
    array(
      'title'    => 'Bible Reference',
      'classes'  => 'bibleref',
      'selector' => 'a',
      'wrapper'  => false
    ),
    array(
      'title' => 'Button Group',
      'classes' => 'btn-group', // if changing class update line 15 of DDD_Wysiwyg>plugins>buttonGroup>plugin.js to include your new class(es)
      'wrapper' => true,
      'block' => 'div',
    )
  )
) );
