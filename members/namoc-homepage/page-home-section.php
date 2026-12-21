<?php
/**
 * "Homepage layout": only the Home section (intro film + hero) of the homepage.
 * Used by copies of the homepage and by any page set to this layout. Its buttons lead to the sections on the real homepage.
 */
get_header();
?>
<main id="main-content" class="home-section-page">
  <?php get_template_part( 'template-parts/home-hero' ); ?>
</main>
<?php get_footer(); ?>
