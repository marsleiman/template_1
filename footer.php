<?php
if (!defined('ABSPATH')) exit;
?>

<footer class="site-footer">
  <div class="container footer-inner">
    <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></p>

    <?php if (has_nav_menu('footer')) : ?>
      <nav class="footer-nav" aria-label="<?php esc_attr_e('Footer Menu', 'iawebness-starter'); ?>">
        <?php
          wp_nav_menu([
            'theme_location' => 'footer',
            'container'      => false,
            'fallback_cb'    => false,
            'depth'          => 1,
          ]);
        ?>
      </nav>
    <?php endif; ?>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
