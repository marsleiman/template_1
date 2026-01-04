<?php
if (!defined('ABSPATH')) exit;
get_header();
?>

<main class="site-main">
  <section class="section section--tight">
    <div class="container">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article <?php post_class('single'); ?>>
          <header class="single-header">
            <p class="badge"><?php esc_html_e('Blog', 'iawebness-starter'); ?></p>
            <h1><?php the_title(); ?></h1>
            <div class="post-meta">
              <span class="post-date"><?php echo esc_html(get_the_date()); ?></span>
              <span class="post-sep" aria-hidden="true">•</span>
              <span class="post-author"><?php the_author(); ?></span>
              <?php $cats = get_the_category_list(', '); ?>
              <?php if ($cats) : ?>
                <span class="post-sep" aria-hidden="true">•</span>
                <span class="post-cats"><?php echo wp_kses_post($cats); ?></span>
              <?php endif; ?>
            </div>
          </header>

          <?php if (has_post_thumbnail()) : ?>
            <figure class="single-thumb">
              <?php the_post_thumbnail('large'); ?>
            </figure>
          <?php endif; ?>

          <div class="entry-content">
            <?php the_content(); ?>
          </div>

          <?php $tags = get_the_tag_list('', ', '); ?>
          <?php if ($tags) : ?>
            <footer class="single-footer">
              <div class="post-tags">
                <span><?php esc_html_e('Tags:', 'iawebness-starter'); ?></span>
                <?php echo wp_kses_post($tags); ?>
              </div>
            </footer>
          <?php endif; ?>
        </article>
      <?php endwhile; endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
