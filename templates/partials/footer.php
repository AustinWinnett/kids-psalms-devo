<?php
  $logo  = get_field( 'global_footer_logo', 'option' );
  /*
   * create as an array to loop through
   * if they're in a list, or create them individually
   *
   * Call individually
   * $footer_menu_one = new DDD_Menu( 'footer_menu_one' );
   * $footer_menu_two = new DDD_Menu( 'footer_menu_two' );
  */

  $menus = array(
    new DDD_Menu( 'footer_menu_one' ),
    new DDD_Menu( 'footer_menu_two' )
  );
?>
<footer class="footer bg-brand-light-gray" role="contentinfo">
  <div class="container py-12">
    <div class="row gap-y-8">
      <?php if ( $logo ) : ?>
        <div class="w-full lg:w-6/12 col">
          <a class="inline-block mb-5" href="<?php echo esc_url(home_url('/')); ?>">
            <img class="logo logo--footer max-w-[250px]" src="<?php echo $logo['url']; ?>" alt="<?php bloginfo('name'); ?>">
          </a>

          <?php
            ddd_include_component(
              'social-list',
            );
          ?>
        </div>
      <?php endif; ?>

      <?php foreach ( $menus as $menu ) : ?>
        <div class="w-1/2 lg:w-3/12 col">
          <?php if ( isset($menu->hasItems) ) : ?>
            <nav class="">
              <h2 class="mb-3 hdg-3 text-brand-dark-gray"><?php echo $menu->name; ?></h2>
              <ul>
                <?php foreach( $menu->items as $menu_item ): ?>
                  <li class="mb-1 last:mb-0">
                    <a class="hover:underline" href="<?php echo $menu_item->url ?>" target="<?php echo $menu_item->target; ?>"><?php echo $menu_item->title; ?></a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </nav>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="py-2 text-white bg-brand-primary footer-bottom">
    <div class="container">
      <div class="flex flex-wrap items-center justify-center text-sm text-center md:flex-nowrap md:justify-between">
        <div class="w-full md:w-auto md:text-left">
          &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved.
        </div>
      </div>
    </div>
  </div>

  <script src="https://www.biblegateway.com/public/link-to-us/tooltips/bglinks.js" type="text/javascript"></script>
  <script type="text/javascript">
  BGLinks.version = "NIV";
  BGLinks.linkVerses();
  </script>
</footer>
