<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
/** The Home section at the top of the homepage (intro film + hero). Also shown alone on pages that use "Homepage layout". */
?>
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
          <a class="button button-primary" href="<?php echo esc_url( ctp_home_anchor( '#team' ) ); ?>" data-magnetic><span><?php esc_html_e( 'Meet the team', 'uncrown-portfolio' ); ?></span><span class="button-icon" aria-hidden="true">↓</span></a>
          <a class="button button-ghost" href="<?php echo esc_url( ctp_home_anchor( '#work' ) ); ?>" data-magnetic><span><?php esc_html_e( 'View our work', 'uncrown-portfolio' ); ?></span></a>
        </div>
      </div>
      <div class="hero-mark" data-tilt>
        <div class="hero-mark-ring" aria-hidden="true"></div>
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/uncrown-mark.png' ) ); ?>" alt="<?php echo esc_attr( sprintf( __( '%s logo', 'uncrown-portfolio' ), ctp_brand_name() ) ); ?>" width="420" height="420">
        <span class="hero-mark-sheen" aria-hidden="true"></span>
      </div>
    </div>
    <a class="scroll-cue" href="<?php echo esc_url( ctp_home_anchor( '#readout' ) ); ?>"><span class="scroll-cue-line" aria-hidden="true"></span><?php esc_html_e( 'Scroll', 'uncrown-portfolio' ); ?></a>
  </section>

  <?php endif; ?>
