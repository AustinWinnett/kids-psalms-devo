<?php
$classes = $component_args['classes'] ?? [];
$component_id = $component_args['id'] ?? false;
$defaults = [
  'socials' => [],
  'list_classes' => 'grid grid-flow-col justify-start gap-3',
  'link_classes' => 'inline-flex items-center justify-center border border-brand-primary relative hover:bg-brand-primary hover:text-white text-brand-primary rounded-full h-8 w-8',
  'icon_classes' => '',
  'item_classes' => 'inline-block leading-none'
];

if ( empty( $component_data['socials'] ) ) {
  $component_data['socials'] = [
    'facebook' => get_field( 'social_facebook', 'option' ),
    'youtube' => get_field( 'social_youtube', 'option' ),
    'instagram' => get_field( 'social_instagram', 'option' ),
    'linkedin' => get_field( 'social_linkedin', 'option' ),
    'tiktok' => get_field( 'social_tiktok', 'option' ),
    'x' => get_field( 'social_x', 'option' ),
    'pinterest' => get_field( 'social_pinterest', 'option' ),
    'discord' => get_field( 'social_discord', 'option' ),
    'email' => 'mailto:' . get_field( 'social_email', 'option' ),
  ];
}

$component_data = ddd_parse_args( $component_data, $defaults );
?>

<?php if ( ddd_empty($component_data['socials']) ) return; ?>
<ul class="<?= $component_data['list_classes'] ?>">
  <?php foreach( $component_data['socials'] as $name => $url ) : ?>
    <?php if (!empty($url)) : ?>
      <li class="<?= $component_data['item_classes'] ?>">
        <a class="<?= $component_data['link_classes'] ?>" href="<?= $url ?>" target="_blank">
          <span class="sr-only"><?= $name ?></span>
          <svg class="<?= "icon icon-$name {$component_data['icon_classes']}" ?>"><use xlink:href="<?= "#icon-$name" ?>"></use></svg>
        </a>
      </li>
    <?php endif; ?>
  <?php endforeach; ?>
</ul>

