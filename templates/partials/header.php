<?php
  $logo = get_field( 'global_logo', 'option' );
  $primary_menu   = new DDD_Menu( 'primary_navigation' );
?>
<header class="navbar text-brand-dark-gray" role="banner">
  <?php if ( !empty( get_field( 'global_announcement_banner', 'option' )['content'] ) ) : ?>
    <div class="hidden py-2.5 alert-banner bg-brand-secondary" data-id="<?php echo get_field( 'global_announcement_banner', 'option' )['id']; ?>">
      <div class="relative flex items-center justify-center px-5">
        <div class="flex flex-wrap items-center justify-start flex-initial text-left md:text-center md:justify-center gap-y-2 gap-x-5">
          <div class="w-11/12 text-left lg:flex-1 md:text-center wysiwyg">
            <?php echo get_field( 'global_announcement_banner', 'option' )['content']; ?>
          </div>

          <?php if ( !empty( get_field( 'global_announcement_banner', 'option' )['link']['url'] ) ) : ?>
            <a href="<?php echo get_field( 'global_announcement_banner', 'option' )['link']['url']; ?>" class="btn-secondary" target="<?php echo isset( get_field( 'global_announcement_banner', 'option' )['link']['target'] ) ? get_field( 'global_announcement_banner', 'option' )['link']['target'] : ''; ?>"><?php echo get_field( 'global_announcement_banner', 'option' )['link']['title']; ?></a>
          <?php endif; ?>
        </div>

        <button type="button" class="absolute flex-shrink-0 -translate-y-1/2 focus:outline-none top-1/2 right-8 close-alert">
          <svg class="w-4 h-4 icon icon-close"><use xlink:href="#icon-close"></use></svg>
        </button>
      </div>
    </div>
  <?php endif; ?>

  <div class="container">
    <div class="flex items-center justify-between py-4 lg:py-2 flex-nowrap">
      <?php if ( $logo ) : ?>
        <a class="" href="<?php echo esc_url(home_url('/')); ?>">
          <img class="logo logo--header max-w-[118px] lg:max-w-[150px]" src="<?php echo $logo['url']; ?>" alt="<?php bloginfo('name'); ?>">
        </a>
      <?php endif; ?>

      <button type="button" class="lg:hidden navbar-toggle" data-toggle-class="is-open" data-toggle-target="#primary-nav">
        <span class="navbar-toggle-icon"></span>
        <span class="sr-only">Main Menu</span>
      </button>

      <nav class="hidden lg:block primary-nav" id="primary-nav" role="navigation">
        <ul class="items-center text-center lg:flex gap-x-6 lg:text-left">
          <?php if ( $primary_menu->items ) : ?>
            <?php foreach( $primary_menu->items as $menu_item ) : ?>
              <li class="primary-menu-item mb-3 lg:mb-0 <?php echo implode($menu_item->classes); ?>">
                <<?php echo $menu_item->has_children ? 'button' : 'a'; ?> class="inline-block font-serif text-xl hover:underline group lg:font-sans lg:text-base"
                  <?php if( $menu_item->has_children ) : ?>
                    data-toggle-class="is-open"
                    data-toggle-target="#menu-<?php echo $menu_item->ID; ?>" aria-expanded="false"
                    data-toggle-group="menu-accordions"
                    data-toggle-outside
                    data-toggle-escape
                    id="item-<?php echo $menu_item->ID; ?>"
                    <?php else : ?>
                    href="<?php echo $menu_item->url ?>"
                    target="<?php echo $menu_item->target; ?>"
                  <?php endif; ?>
                >
                  <?php echo $menu_item->title; ?>

                  <?php if ( $menu_item->has_children ) : ?>
                    <span class="inline-block ml-1">
                      <svg class="icon icon-chevron-down group-[.is-open]:rotate-180" aria-hidden="true"><use xlink:href="#icon-chevron-down"></use></svg>
                    </span>
                  <?php endif; ?>
                </<?php echo $menu_item->has_children ? 'button' : 'a'; ?>>

                <?php if ( $menu_item->has_children ) : ?>
                  <div class="hidden dropdown-menu [&.is-open]:block lg:absolute lg:top-full my-4 lg:my-0" id="menu-<?php echo $menu_item->ID; ?>" aria-hidden="true" aria-labelledby="item-<?php echo $menu_item->ID; ?>">
                    <ul class="lg:px-6 lg:py-4 min-w-[175px] bg-white lg:border-t-4 lg:border-brand-secondary">
                      <?php foreach ( $menu_item->children as $child_item ) : ?>
                        <li class="mb-1 last:mb-0">
                          <a href="<?php echo $child_item->url; ?>" class="hover:underline" target="<?php echo $child_item->target; ?>"><?php echo $child_item->title; ?></a>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          <?php endif; ?>
        </ul>
      </nav>

    </div>
  </div>
</header>
