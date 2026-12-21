<?php
get_header();
$stats = ctp_get_portfolio_stats();
$project_categories = get_terms( array( 'taxonomy' => 'ctp_project_category', 'hide_empty' => true ) );
$projects = new WP_Query( array( 'post_type' => 'ctp_project', 'post_status' => 'publish', 'posts_per_page' => 8, 'orderby' => 'date', 'order' => 'DESC' ) );
?>
<main id="main-content">
  <?php $hero_mode = ctp_home_hero_mode(); if ( 'spotlight' === $hero_mode ) : get_template_part( 'template-parts/intro-film' ); get_template_part( 'template-parts/hero-spotlight' ); elseif ( 'film' === $hero_mode ) : get_template_part( 'template-parts/story' ); else : ?>
  <?php $hero_media = ctp_hero_video(); ?>
  <section class="hero<?php echo $hero_media ? ' has-video' : ''; ?>" id="home">
    <?php if ( $hero_media ) : ?>
      <div class="hero-media" aria-hidden="true">
        <?php if ( $hero_media['poster'] ) : ?><img class="hero-poster" src="<?php echo esc_url( $hero_media['poster'] ); ?>" alt="" fetchpriority="high"><?php endif; ?>
        <?php if ( $hero_media['video'] ) : ?><video class="hero-video" data-hero-video data-src="<?php echo esc_url( $hero_media['video'] ); ?>" muted loop playsinline preload="none"<?php echo $hero_media['poster'] ? ' poster="' . esc_url( $hero_media['poster'] ) . '"' : ''; ?>></video><?php endif; ?>
        <span class="hero-shade"></span>
      </div>
    <?php endif; ?>
    <canvas class="hero-canvas" data-signal aria-hidden="true"></canvas>
    <div class="hero-glow" aria-hidden="true"></div>
    <div class="container hero-inner">
      <div class="hero-copy">
        <p class="hero-label"><span class="live-dot" aria-hidden="true"></span><?php echo esc_html( ctp_hero_eyebrow() ); ?> <span class="hero-label-sep">/</span> <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
        <h1 class="hero-title"><?php echo ctp_split_words( ctp_get_option( 'ctp_hero_title', 'Earn every crown.' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?></h1>
        <p class="hero-text"><?php echo esc_html( ctp_get_option( 'ctp_hero_description', 'We are Uncrown, a team that treats every title as something to earn. Meet the people, see the process and explore the work.' ) ); ?></p>
        <div class="hero-actions">
          <a class="button button-primary" href="#team" data-magnetic><span><?php esc_html_e( 'Meet the team', 'uncrown-portfolio' ); ?></span><span class="button-icon" aria-hidden="true">↓</span></a>
          <a class="button button-ghost" href="#work" data-magnetic><span><?php esc_html_e( 'View our work', 'uncrown-portfolio' ); ?></span></a>
        </div>
      </div>
      <div class="hero-mark" data-tilt>
        <div class="hero-mark-ring" aria-hidden="true"></div>
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/uncrown-mark.png' ) ); ?>" alt="<?php echo esc_attr( sprintf( __( '%s logo', 'uncrown-portfolio' ), ctp_brand_name() ) ); ?>" width="420" height="420">
        <span class="hero-mark-sheen" aria-hidden="true"></span>
      </div>
    </div>
    <a class="scroll-cue" href="#readout"><span class="scroll-cue-line" aria-hidden="true"></span><?php esc_html_e( 'Scroll', 'uncrown-portfolio' ); ?></a>
  </section>

  <?php endif; ?>

  <?php if ( 'spotlight' !== $hero_mode ) : // The spotlight hero already shows these numbers. ?>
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
