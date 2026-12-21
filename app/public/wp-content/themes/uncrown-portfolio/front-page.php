<?php
get_header();
$stats = ctp_get_portfolio_stats();
$project_categories = get_terms( array( 'taxonomy' => 'ctp_project_category', 'hide_empty' => true ) );
$projects = new WP_Query( array( 'post_type' => 'ctp_project', 'post_status' => 'publish', 'posts_per_page' => 8, 'orderby' => 'date', 'order' => 'DESC' ) );
?>
<main id="main-content">
  <?php get_template_part( 'template-parts/home-hero' ); ?>

  <?php $hero_mode = ctp_home_hero_mode(); if ( 'spotlight' !== $hero_mode ) : // The spotlight hero already shows these numbers. ?>
  <section class="readout" id="readout" aria-label="<?php esc_attr_e( 'Team at a glance', 'uncrown-portfolio' ); ?>">
    <div class="container readout-grid">
      <?php
      $readout = array(
          array( $stats['members'], __( 'Members', 'uncrown-portfolio' ) ),
          array( $stats['projects'], __( 'Projects published', 'uncrown-portfolio' ) ),
          array( $stats['skills'], __( 'Skills on the team', 'uncrown-portfolio' ) ),
      );
      foreach ( $readout as $n => $item ) :
      ?>
        <div class="readout-item" data-reveal style="--d:<?php echo (int) $n; ?>">
          <span class="readout-label"><?php echo esc_html( $item[1] ); ?></span>
          <strong class="readout-number" data-counter="<?php echo esc_attr( $item[0] ); ?>"><?php echo esc_html( number_format_i18n( $item[0] ) ); ?></strong>
          <span class="readout-bar" aria-hidden="true"><span></span></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php get_template_part( 'template-parts/team-roster' ); ?>

  <?php get_template_part( 'template-parts/about-section' ); ?>

  <section class="section work" id="work">
    <div class="container">
      <header class="section-head" data-reveal>
        <p class="section-label"><?php esc_html_e( 'Work', 'uncrown-portfolio' ); ?></p>
        <h2><?php echo esc_html( ctp_get_option( 'ctp_project_title', 'Things we have made.' ) ); ?></h2>
        <p class="section-text"><?php echo esc_html( ctp_get_option( 'ctp_project_description', 'Every system we built, from the first screen to the finished product. Keep scrolling.' ) ); ?></p>
      </header>
    </div>
    <?php if ( $projects->have_posts() && 'flythrough' === ctp_work_style() ) : get_template_part( 'template-parts/work-flythrough', null, array( 'ids' => wp_list_pluck( $projects->posts, 'ID' ) ) ); ?>
      <div class="container work-more" data-reveal>
        <a class="button button-ghost" href="<?php echo esc_url( get_post_type_archive_link( 'ctp_project' ) ); ?>"><?php esc_html_e( 'See all projects', 'uncrown-portfolio' ); ?> <span aria-hidden="true">→</span></a>
      </div>
    <?php elseif ( $projects->have_posts() ) : ?>
      <div class="chapters">
        <?php while ( $projects->have_posts() ) : $projects->the_post(); get_template_part( 'template-parts/project-chapter', null, array( 'index' => $projects->current_post + 1, 'total' => $projects->post_count ) ); endwhile; wp_reset_postdata(); ?>
      </div>
      <div class="container work-more" data-reveal>
        <a class="button button-ghost" href="<?php echo esc_url( get_post_type_archive_link( 'ctp_project' ) ); ?>"><?php esc_html_e( 'See all projects', 'uncrown-portfolio' ); ?> <span aria-hidden="true">→</span></a>
      </div>
    <?php else : ?>
      <div class="container"><div class="empty-state" data-reveal><h3><?php esc_html_e( 'No projects published yet.', 'uncrown-portfolio' ); ?></h3><p><?php esc_html_e( 'Publish work under Projects in your WordPress dashboard and it will appear here.', 'uncrown-portfolio' ); ?></p></div></div>
    <?php endif; ?>
  </section>

  <?php $social = ctp_social_links_html( 'is-large' ); if ( $social ) : ?>
  <section class="follow" aria-label="<?php esc_attr_e( 'Follow the team', 'uncrown-portfolio' ); ?>">
    <div class="container follow-inner" data-reveal>
      <p class="section-label"><?php esc_html_e( 'Follow the team', 'uncrown-portfolio' ); ?></p>
      <?php echo $social; // phpcs:ignore -- escaped in helper ?>
    </div>
  </section>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
