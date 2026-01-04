<?php
if (!defined('ABSPATH')) exit;
get_header();
?>

<main class="site-main">
  <section class="section section--tight">
    <div class="container">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article <?php post_class('page'); ?>>
          <header class="single-header">
            <h1><?php the_title(); ?></h1>
          </header>
          <div class="entry-content">
            <?php the_content(); ?>
          </div>
        </article>
      <?php endwhile; endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
