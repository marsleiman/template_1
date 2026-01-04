<?php
if (!defined('ABSPATH')) exit;
get_header();
?>

<main class="site-main">
  <section class="section hero">
    <div class="container">
      <p class="badge"><?php esc_html_e('Buscar', 'iawebness-starter'); ?></p>
      <h1>
        <?php
          printf(
            esc_html__('Resultados para: %s', 'iawebness-starter'),
            '<span class="search-term">' . esc_html(get_search_query()) . '</span>'
          );
        ?>
      </h1>
      <p class="muted"><?php esc_html_e('¿No era lo que buscabas? Probá otra palabra.', 'iawebness-starter'); ?></p>
      <?php get_search_form(); ?>
    </div>
  </section>

  <section class="section section--tight">
    <div class="container">
      <?php if (have_posts()) : ?>
        <div class="post-grid">
          <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('post-card card'); ?>>
              <a class="post-thumb" href="<?php the_permalink(); ?>">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('large'); ?>
                <?php else : ?>
                  <span class="post-thumb--empty" aria-hidden="true"></span>
                <?php endif; ?>
              </a>

              <div class="post-content">
                <div class="post-meta">
                  <span class="post-date"><?php echo esc_html(get_the_date()); ?></span>
                  <span class="post-sep" aria-hidden="true">•</span>
                  <span class="post-author"><?php the_author(); ?></span>
                </div>

                <h2 class="post-title">
                  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>

                <p class="post-excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>

                <a class="post-read btn btn--ghost" href="<?php the_permalink(); ?>">
                  <?php esc_html_e('Leer más', 'iawebness-starter'); ?>
                </a>
              </div>
            </article>
          <?php endwhile; ?>
        </div>

        <div class="pagination">
          <?php
            the_posts_pagination([
              'mid_size'  => 1,
              'prev_text' => __('Anterior', 'iawebness-starter'),
              'next_text' => __('Siguiente', 'iawebness-starter'),
            ]);
          ?>
        </div>
      <?php else : ?>
        <p><?php esc_html_e('No se encontraron resultados.', 'iawebness-starter'); ?></p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
