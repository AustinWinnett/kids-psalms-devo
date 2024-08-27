<?php
/*
Template Name: Basic
*/
?>
<?php while (have_posts()) : the_post(); ?>
  <?php
    ddd_include_component(
      'page-banner',
      [
        'heading'            => [
          'tag'  => 'h1',
          'text' => get_the_title(),
        ],
      ]
    );
  ?>

  <section class="container my-16">
    <div class="justify-center row">
      <div class="w-full col md:w-10/12">
        <div class="wysiwyg">
          <?php the_content(); ?>
        </div>
      </div>
    </div>
  </section>
<?php endwhile; ?>
