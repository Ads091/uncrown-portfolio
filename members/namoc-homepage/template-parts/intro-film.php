<?php
/**
 * Startup intro: scenes 1–5 play over the spotlight hero, then reveal it.
 * Three looks share this markup: dark (A), colour (B) and mix (C).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$play = ctp_intro_play_mode();
if ( 'off' === $play ) { return; }
$style = ctp_sanitize_intro_style( ctp_get_option( 'ctp_intro_style', 'random' ) );
$chapters = array_slice( ctp_story_chapters(), 0, 5 );
$total = count( $chapters );
// Background, text, accent, drawing colour, soft fill, outline word, check mark ink.
$palette = array(
    array( '#0f0d0a', '#f4f0e7', '#f5bd2e', '#f5bd2e', 'rgba(245,189,46,.14)', 'rgba(245,189,46,.35)', '#1d1300' ),
    array( '#f5bd2e', '#1d1300', '#fffbea', '#1d1300', 'rgba(29,19,0,.12)', 'rgba(29,19,0,.22)', '#ffd45c' ),
    array( '#faf6ea', '#1d1810', '#d98300', '#d98300', 'rgba(217,131,0,.12)', 'rgba(217,131,0,.35)', '#fffbea' ),
    array( '#17120a', '#f4f0e7', '#ffd45c', '#f5bd2e', 'rgba(245,189,46,.12)', 'rgba(255,212,92,.3)', '#1d1300' ),
    array( 'linear-gradient(120deg,#ffd45c,#e3990c)', '#1d1300', '#fffbea', '#1d1300', 'rgba(29,19,0,.12)', 'rgba(29,19,0,.22)', '#ffd45c' ),
);
$visuals = array( 'crown', 'rings', 'frame', 'blocks', 'checks' );
?>
<script>(function(){try{var d=document.documentElement,p=<?php echo wp_json_encode( $play ); ?>;if(p==="button"||location.hash||(window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches))return;if(p==="session"&&sessionStorage.getItem("ctp-intro-seen"))return;d.classList.add("uc-intro-play");setTimeout(function(){if(!window.ctpIntroStarted)d.classList.remove("uc-intro-play");},4000);}catch(e){}})();</script>
<div class="uc-intro" data-intro data-style="<?php echo esc_attr( $style ); ?>" data-len="<?php echo esc_attr( (int) round( ctp_sanitize_intro_seconds( ctp_get_option( 'ctp_intro_seconds', 3 ) ) * 1000 ) ); ?>" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Introduction', 'uncrown-portfolio' ); ?>" hidden>
  <div class="ui-finale" aria-hidden="true">
    <div class="ui-fmove"><div class="ui-flogo">
      <img class="logo-for-dark" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/uncrown-mark.png' ) ); ?>" alt="" width="420" height="430">
      <img class="logo-for-light" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/uncrown-mark-light.png' ) ); ?>" alt="" width="408" height="420">
    </div></div>
    <svg class="ui-fring" viewBox="0 0 200 200"><circle cx="100" cy="100" r="98"/></svg>
    <p class="ui-fspell"><span><?php echo esc_html( strtoupper( ctp_brand_name() ) ); ?></span><small><?php echo esc_html( strtoupper( rtrim( (string) ctp_get_option( 'ctp_hero_title', 'Earn every crown.' ), '.!' ) ) ); ?></small></p>
  </div>
  <div class="ui-stage">
  <div class="ui-scenes">
    <?php foreach ( $chapters as $n => $chapter ) :
        $c = $palette[ $n % count( $palette ) ];
        $words = preg_split( '/\s+/u', trim( (string) $chapter['line'] ), -1, PREG_SPLIT_NO_EMPTY );
        $last_word = $words ? trim( end( $words ), '.,!?;:' ) : '';
        $vis = $visuals[ $n % count( $visuals ) ];
        ?>
      <section class="ui-scene" data-intro-scene style="--bg:<?php echo esc_attr( $c[0] ); ?>;--fg:<?php echo esc_attr( $c[1] ); ?>;--ac:<?php echo esc_attr( $c[2] ); ?>;--vs:<?php echo esc_attr( $c[3] ); ?>;--vf:<?php echo esc_attr( $c[4] ); ?>;--gs:<?php echo esc_attr( $c[5] ); ?>;--vk:<?php echo esc_attr( $c[6] ); ?>;z-index:<?php echo (int) ( $n + 1 ); ?>">
        <span class="ui-bignum" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span>
        <span class="ui-ghost" aria-hidden="true"><?php echo esc_html( $last_word ); ?></span>
        <div class="ui-text">
          <p class="ui-kicker"><?php echo esc_html( $chapter['kicker'] ); ?></p>
          <h2 class="ui-line"><?php foreach ( $words as $j => $word ) : ?><span class="ui-m<?php echo $j === count( $words ) - 1 ? ' is-last' : ''; ?>" style="--j:<?php echo (int) $j; ?>"><span><?php echo esc_html( $word ); ?></span></span> <?php endforeach; ?></h2>
          <p class="ui-sub"><?php echo esc_html( $chapter['sub'] ); ?></p>
        </div>
        <div class="ui-vis ui-vis-<?php echo esc_attr( $vis ); ?>" aria-hidden="true">
          <?php if ( 'crown' === $vis ) : ?>
            <svg class="ui-crown" viewBox="0 0 480 480"><path d="M70 330 L95 150 L175 235 L240 95 L305 235 L385 150 L410 330 Z M80 380 H400"/></svg>
          <?php elseif ( 'rings' === $vis ) : ?>
            <?php foreach ( array( 25, 48, 71, 94 ) as $k => $size ) : ?><span class="ui-ring" style="--s:<?php echo (int) $size; ?>%;--k:<?php echo (int) $k; ?>"></span><?php endforeach; ?><span class="ui-dot"></span>
          <?php elseif ( 'frame' === $vis ) : ?>
            <span class="ui-br is-a"></span><span class="ui-br is-b"></span><span class="ui-br is-c"></span><span class="ui-br is-d"></span><span class="ui-ptag"><?php esc_html_e( 'ONE PROBLEM', 'uncrown-portfolio' ); ?></span>
          <?php elseif ( 'blocks' === $vis ) : ?>
            <span class="ui-grid"><?php foreach ( array( 6, 7, 8, 3, 4, 5, 0, 1, 2 ) as $cell ) : ?><i class="<?php echo 4 === $cell ? 'is-gold' : ''; ?>" style="--k:<?php echo (int) array_search( $cell, array( 6, 7, 8, 3, 4, 5, 0, 1, 2 ), true ); ?>;order:<?php echo (int) $cell; ?>"></i><?php endforeach; ?></span>
          <?php else : ?>
            <span class="ui-rows"><?php foreach ( array( __( 'Usability', 'uncrown-portfolio' ), __( 'Accuracy', 'uncrown-portfolio' ), __( 'Speed', 'uncrown-portfolio' ), __( 'Real users', 'uncrown-portfolio' ) ) as $k => $row ) : ?><span class="ui-row" style="--k:<?php echo (int) $k; ?>"><span><?php echo esc_html( $row ); ?></span><span class="ui-bar"><b></b></span><span class="ui-ck"></span></span><?php endforeach; ?></span>
          <?php endif; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>

  <div class="ui-brand"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/uncrown-mark.png' ) ); ?>" alt="" width="28" height="29"><?php echo esc_html( strtoupper( ctp_brand_name() ) ); ?></div>
  <div class="ui-count" aria-hidden="true"><b data-intro-count>01</b> / <?php echo esc_html( sprintf( '%02d', $total ) ); ?></div>
  <div class="ui-segs" aria-hidden="true"><?php for ( $i = 0; $i < $total; $i++ ) : ?><i data-intro-seg></i><?php endfor; ?></div>
  <div class="ui-timeline" aria-hidden="true" style="--n:<?php echo (int) $total; ?>">
    <i class="ui-track"></i><i class="ui-run" data-intro-run></i>
    <?php foreach ( $chapters as $n => $chapter ) :
        $label = 0 === $n ? __( 'Start', 'uncrown-portfolio' ) : trim( preg_replace( '/^\s*\d+\s*[—–-]\s*/u', '', $chapter['kicker'] ) );
        $label = trim( preg_replace( '/\s*&.*$/u', '', $label ) );
        ?>
      <span data-intro-label><?php echo esc_html( $label ); ?></span>
    <?php endforeach; ?>
  </div>
  <div class="ui-controls">
    <button type="button" class="ui-pause" data-intro-pause aria-pressed="false" data-label-pause="<?php esc_attr_e( 'Pause', 'uncrown-portfolio' ); ?>" data-label-resume="<?php esc_attr_e( 'Resume', 'uncrown-portfolio' ); ?>"><span class="ui-pause-icon" aria-hidden="true"></span><span data-pause-label><?php esc_html_e( 'Pause', 'uncrown-portfolio' ); ?></span></button>
    <button type="button" class="ui-skip" data-intro-skip><?php esc_html_e( 'Skip intro', 'uncrown-portfolio' ); ?> <span aria-hidden="true">↓</span></button>
  </div>
  </div>
</div>
