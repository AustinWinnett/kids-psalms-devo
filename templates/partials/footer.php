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
<footer class="footer" role="contentinfo">
  <div class="container py-12">
    <div class="row">
      <?php if ( $logo ) : ?>
        <div class="w-full mb-5 col">
          <a class="inline-block" href="<?php echo esc_url(home_url('/')); ?>">
            <img class="logo logo--footer" src="<?php echo $logo['url']; ?>" alt="<?php bloginfo('name'); ?>">
          </a>
        </div>
      <?php endif; ?>

      <?php foreach ( $menus as $menu ) : ?>
        <div class="w-full md:w-4/12 col">
          <?php if ( isset($menu->hasItems) ) : ?>
            <nav class="">
              <h4 class=""><?php echo $menu->name; ?></h4>
              <ul>
                <?php foreach( $menu->items as $menu_item ): ?>
                  <li class="">
                    <a class="text-sm hover:underline" href="<?php echo $menu_item->url ?>" target="<?php echo $menu_item->target; ?>"><?php echo $menu_item->title; ?></a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </nav>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="py-2 text-white bg-black footer-bottom">
    <div class="container">
      <div class="flex flex-wrap items-center justify-center text-sm text-center md:flex-nowrap md:justify-between">
        <div class="w-full md:w-auto md:text-left">
          &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved.
        </div>

        <div class="w-full md:w-auto md:text-right">
          <a class="hover:underline" href="https://deskdogdevelopment.com/" target="_blank">Web Design</a> & <a class="hover:underline" href="https://deskdogdevelopment.com/" target="_blank">SEO</a> by <a class="hover:underline" href="https://deskdogdevelopment.com/" target="_blank">Desk Dog Development</a>
        </div>
      </div>
    </div>
  </div>
</footer>
