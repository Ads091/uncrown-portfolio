<?php
/**
 * Team page (slug "team"), also used by any page set to "Team page layout".
 * Shows anything added in the page editor (text, images), then the member cards and team skills.
 */
get_header();
?>
<main id="main-content" class="team-page">
  <section class="page-hero"><div class="container">
    <p class="section-label"><?php echo esc_html( ctp_brand_name() ); ?></p>
    <h1 class="page-title"><?php echo ctp_split_words( get_the_title(), false ); // phpcs:ignore ?></h1>
  </div></section>

  <?php
  while ( have_posts() ) : the_post();
      $team_content = trim( get_the_content() );
      $team_plain = trim( wp_strip_all_tags( $team_content ) );
      $is_placeholder = 'Introduce your team, your academic program, and the shared goals that brought you together.' === $team_plain;
      if ( $team_content && ( ! $is_placeholder || false !== strpos( $team_content, '<img' ) ) ) :
  ?>
    <section class="section page-section team-page-content"><div class="container"><div class="entry-content"><?php the_content(); ?></div></div></section>
  <?php endif; endwhile; ?>

  <?php get_template_part( 'template-parts/team-roster' ); ?>
</main>
<?php get_footer(); ?>
