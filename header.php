<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <div class="container header-inner">
    <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>">
      <span class="dot" aria-hidden="true"></span>
      <span><?php bloginfo('name'); ?></span>
    </a>

    <nav class="main-nav" aria-label="<?php esc_attr_e('Primary Menu', 'iawebness-starter'); ?>">
      <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'fallback_cb'    => false,
          'depth'          => 1,
        ]);
      ?>
    </nav>
  </div>
</header>
