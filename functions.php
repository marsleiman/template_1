<?php
/**
 * IAWebness Starter Gutenberg - functions.php
 */

if (!defined('ABSPATH')) exit;

define('IAW_THEME_VERSION', '1.0.0');

add_action('after_setup_theme', function () {
  // Traducciones
  load_theme_textdomain('iawebness-starter', get_template_directory() . '/languages');

  // Soportes básicos
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('responsive-embeds');
  add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
  add_theme_support('custom-logo', [
    'height' => 60,
    'width'  => 220,
    'flex-height' => true,
    'flex-width'  => true,
  ]);

  // Gutenberg
  add_theme_support('align-wide');
  add_theme_support('editor-styles');
  add_editor_style('style.css'); // Reutiliza estilos en editor

  // Menús
  register_nav_menus([
    'primary' => __('Primary Menu', 'iawebness-starter'),
    'footer'  => __('Footer Menu', 'iawebness-starter'),
  ]);
});

add_action('wp_enqueue_scripts', function () {
  // CSS principal
  wp_enqueue_style(
    'iaw-style',
    get_stylesheet_uri(),
    [],
    IAW_THEME_VERSION
  );

  // JS opcional (si después querés menú mobile, etc.)
  // wp_enqueue_script('iaw-main', get_template_directory_uri() . '/assets/js/main.js', [], IAW_THEME_VERSION, true);
});

/**
 * (Opcional pro) Registrar estilos de bloques
 */
add_action('init', function () {
  if (!function_exists('register_block_style')) return;

  register_block_style('core/group', [
    'name'  => 'iaw-card',
    'label' => __('Card', 'iawebness-starter'),
  ]);

  register_block_style('core/columns', [
    'name'  => 'iaw-glow',
    'label' => __('Glow', 'iawebness-starter'),
  ]);
});

/**
 * Pattern de Home para que también puedas insertarlo desde Gutenberg
 * (Además de tener front-page.php)
 */
add_action('init', function () {
  if (!function_exists('register_block_pattern')) return;

  register_block_pattern_category('iaw', [
    'label' => __('IAWebness Patterns', 'iawebness-starter'),
  ]);

  $pattern = <<<HTML
<!-- wp:group {"tagName":"main","className":"section hero"} -->
<main class="wp-block-group section hero"><div class="wp-block-group__inner-container">
  <!-- wp:group {"className":"container"} -->
  <div class="wp-block-group container"><div class="wp-block-group__inner-container">

    <!-- wp:paragraph {"className":"badge"} -->
    <p class="badge">🚀 Landing lista para vender • Gutenberg</p>
    <!-- /wp:paragraph -->

    <!-- wp:heading {"level":1} -->
    <h1>Webs que convierten: diseño + velocidad + claridad</h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"className":"muted"} -->
    <p class="muted">Un template pensado para servicios: hero con CTA, secciones que venden y base técnica limpia.</p>
    <!-- /wp:paragraph -->

    <!-- wp:buttons -->
    <div class="wp-block-buttons">
      <!-- wp:button -->
      <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#contacto">Pedir presupuesto</a></div>
      <!-- /wp:button -->

      <!-- wp:button {"className":"is-style-outline"} -->
      <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#servicios">Ver servicios</a></div>
      <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->

  </div></div>
  <!-- /wp:group -->
</div></main>
<!-- /wp:group -->
HTML;

  register_block_pattern('iaw/home-hero', [
    'title'       => __('Home – Hero (IAW)', 'iawebness-starter'),
    'categories'  => ['iaw'],
    'content'     => $pattern,
    'inserter'    => true,
  ]);
});
