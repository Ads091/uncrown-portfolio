<?php
/**
 * About page (slug "about-our-team"), also used by copies of it.
 * Shows anything added in the page editor (text, images), then the About us section and the team.
 */
get_header();
?>
<main id="main-content" class="about-page">
  <section class="page-hero"><div class="container">
    <p class="section-label"><?php echo esc_html( ctp_brand_name() ); ?></p>
    <h1 class="page-title"><?php echo ctp_split_words( get_the_title(), false ); // phpcs:ignore ?></h1>
  </div></section>

  <?php
  while ( have_posts() ) : the_post();
      $about_content = trim( get_the_content() );
      $about_plain = trim( wp_strip_all_tags( $about_content ) );
      $is_placeholder = 'Introduce your team, your academic program, and the shared goals that brought you together.' === $about_plain;
      if ( $about_content && ( ! $is_placeholder || false !== strpos( $about_content, '<img' ) ) ) :
  ?>
    <section class="section page-section about-page-content"><div class="container"><div class="entry-content"><?php the_content(); ?></div></div></section>
  <?php endif; endwhile; ?>

  <?php get_template_part( 'template-parts/about-section' ); ?>

  <?php get_template_part( 'template-parts/team-roster' ); ?>
</main>
<?php get_footer(); ?>
