<?php
/**
 * Spotlight hero: the logo in the middle, labels around it, headline on the left.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$stats = ctp_get_portfolio_stats();
$callouts = ctp_hero_callouts();
$latest = get_posts( array( 'post_type' => 'ctp_project', 'post_status' => 'publish', 'posts_per_page' => 1, 'orderby' => 'date', 'order' => 'DESC', 'fields' => 'ids' ) );
$latest = $latest ? (int) $latest[0] : 0;
$callout_icons = array(
    '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3 3-5 6-5s6 2 6 5M16 5a3 3 0 0 1 0 6M21 20c0-2.5-1.5-4-3.5-4.6"/>',
    '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>',
    '<path d="M8 5v14l11-7z"/>',
    '<path d="M3 21h18M5 21V9l7-5 7 5v12M10 21v-6h4v6"/>',
);
$positions = array( 'tl', 'tr', 'r', 'bl' );
?>
<section class="spot" id="home" aria-label="<?php esc_attr_e( 'Introduction', 'uncrown-portfolio' ); ?>">
  <div class="spot-card">
    <div class="spot-word" aria-hidden="true"><?php echo esc_html( strtoupper( ctp_brand_name() ) ); ?></div>

    <div class="spot-grid">
      <div class="spot-copy">
        <?php $team_open = ctp_team_open(); if ( $team_open ) : ?><a class="spot-open" href="<?php echo esc_url( ctp_get_contact_page_url() ); ?>#contact-form"><span class="open-dot" aria-hidden="true"></span><?php echo esc_html( ctp_open_line( $team_open ) ); ?><span aria-hidden="true">→</span></a><?php endif; ?>
        <p class="spot-eyebrow"><span aria-hidden="true"></span><?php echo esc_html( ctp_hero_eyebrow() ); ?></p>
        <h1 class="spot-title"><?php echo ctp_hero_title_html( ctp_get_option( 'ctp_hero_title', 'Earn every crown.' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?></h1>
        <p class="spot-text"><?php echo esc_html( ctp_get_option( 'ctp_hero_description', 'We are Uncrown, a team that treats every title as something to earn. Meet the people, see the process and explore the work.' ) ); ?></p>
        <div class="spot-actions">
          <a class="spot-pill" href="<?php echo esc_url( ctp_home_anchor( '#team' ) ); ?>"><?php esc_html_e( 'Meet the team', 'uncrown-portfolio' ); ?><span class="spot-pill-arrow" aria-hidden="true">→</span></a>
          <a class="spot-link" href="<?php echo esc_url( ctp_home_anchor( '#work' ) ); ?>"><?php esc_html_e( 'See our projects', 'uncrown-portfolio' ); ?></a>
          <?php if ( 'off' !== ctp_intro_play_mode() ) : ?><button type="button" class="spot-play" data-intro-play><span class="spot-play-icon" aria-hidden="true"></span><?php esc_html_e( 'Play intro', 'uncrown-portfolio' ); ?></button><?php endif; ?>
        </div>
        <dl class="spot-stats">
          <div><dt><?php esc_html_e( 'Members', 'uncrown-portfolio' ); ?></dt><dd data-pad data-count-to="<?php echo (int) $stats['members']; ?>"><?php echo esc_html( sprintf( '%02d', $stats['members'] ) ); ?></dd></div>
          <div><dt><?php esc_html_e( 'Projects made', 'uncrown-portfolio' ); ?></dt><dd data-pad data-count-to="<?php echo (int) $stats['projects']; ?>"><?php echo esc_html( sprintf( '%02d', $stats['projects'] ) ); ?></dd></div>
          <div><dt><?php esc_html_e( 'Skills on the team', 'uncrown-portfolio' ); ?></dt><dd data-pad data-count-to="<?php echo (int) $stats['skills']; ?>"><?php echo esc_html( sprintf( '%02d', $stats['skills'] ) ); ?></dd></div>
        </dl>
      </div>

      <div class="spot-stage">
        <span class="spot-glow" aria-hidden="true"></span>
        <div class="spot-mark" data-tilt>
          <img class="logo-for-dark" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/uncrown-mark.png' ) ); ?>" alt="<?php echo esc_attr( sprintf( __( '%s logo', 'uncrown-portfolio' ), ctp_brand_name() ) ); ?>" width="420" height="430" fetchpriority="high">
          <img class="logo-for-light" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/uncrown-mark-light.png' ) ); ?>" alt="<?php echo esc_attr( sprintf( __( '%s logo', 'uncrown-portfolio' ), ctp_brand_name() ) ); ?>" width="408" height="420">
        </div>
        <span class="spot-floor" aria-hidden="true"></span>

        <?php foreach ( $callouts as $n => $callout ) : ?>
          <div class="spot-callout is-<?php echo esc_attr( $positions[ $n ] ); ?>" style="--d:<?php echo (int) $n; ?>">
            <span class="spot-line" aria-hidden="true"><i></i></span>
            <span class="spot-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?php echo $callout_icons[ $n ]; // phpcs:ignore -- static SVG ?></svg></span>
            <span class="spot-callout-text"><strong><?php echo esc_html( $callout[0] ); ?></strong><?php if ( '' !== $callout[1] ) : ?><small><?php echo esc_html( $callout[1] ); ?></small><?php endif; ?></span>
          </div>
        <?php endforeach; ?>

        <?php if ( $latest ) : ?>
          <a class="spot-badge" href="<?php echo esc_url( get_permalink( $latest ) ); ?>">
            <span class="spot-badge-thumb">
              <?php if ( has_post_thumbnail( $latest ) ) : echo get_the_post_thumbnail( $latest, 'thumbnail', array( 'alt' => '' ) ); else : ?>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M12 3l2.6 5.6 6 .7-4.5 4.1 1.2 6L12 16.5 6.7 19.4l1.2-6L3.4 9.3l6-.7z"/></svg>
              <?php endif; ?>
            </span>
            <span class="spot-badge-text"><small><?php esc_html_e( 'Latest project', 'uncrown-portfolio' ); ?></small><strong><?php echo esc_html( get_the_title( $latest ) ); ?></strong></span>
            <span class="spot-badge-arrow" aria-hidden="true">→</span>
          </a>
        <?php endif; ?>
      </div>
    </div>

    <div class="spot-dots" aria-hidden="true"><i class="is-on"></i><i></i><i></i><i></i></div>
    <a class="spot-scroll" href="<?php echo esc_url( ctp_home_anchor( '#team' ) ); ?>"><span><?php esc_html_e( 'Scroll to explore', 'uncrown-portfolio' ); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M6 13l6 6 6-6"/></svg></a>
  </div>
</section>
