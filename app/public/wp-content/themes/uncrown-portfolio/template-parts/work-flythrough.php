<?php
/**
 * Fly-through Work section: scrolling flies past a glass card for each project.
 * Expects $args['ids'] (project IDs, newest first is fine; shown in that order).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$ids = isset( $args['ids'] ) ? array_map( 'intval', (array) $args['ids'] ) : array();
if ( ! $ids ) { return; }
// Put a film last so it plays on the big final screen.
usort( $ids, function ( $a, $b ) { return (int) ctp_project_is_film( $a ) - (int) ctp_project_is_film( $b ); } );
$data = ctp_flythrough_data( $ids );
?>
<div class="fx" data-fly>
  <script type="application/json" data-fly-data><?php echo wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
  <div class="fx-track">
    <div class="fx-stage">
      <canvas class="fx-canvas" aria-hidden="true"></canvas>
      <div class="fx-view"><div class="fx-world"></div></div>
      <canvas class="fx-canvas is-front" aria-hidden="true"></canvas>
      <div class="fx-ui">
        <div class="fx-caption is-hidden" aria-live="polite"><p class="fx-count"></p><p class="fx-tagline"></p><button type="button" class="fx-open" data-open="0"><?php esc_html_e( 'View project', 'uncrown-portfolio' ); ?> <span aria-hidden="true">→</span></button></div>
        <nav class="fx-rail" aria-label="<?php esc_attr_e( 'Projects', 'uncrown-portfolio' ); ?>"></nav>
        <div class="fx-hint" aria-hidden="true"><i></i><?php esc_html_e( 'Scroll to fly in', 'uncrown-portfolio' ); ?></div>
        <div class="fx-end"><h3><?php esc_html_e( 'Your project could be', 'uncrown-portfolio' ); ?> <em><?php esc_html_e( 'next.', 'uncrown-portfolio' ); ?></em></h3><a href="<?php echo esc_url( ctp_get_contact_page_url() ); ?>#contact-form" class="fx-cta" data-magnetic><span class="fx-cta-label"><?php esc_html_e( 'Message us', 'uncrown-portfolio' ); ?></span> <span class="fx-cta-arrow" aria-hidden="true">→</span></a></div>
        <div class="fx-progress" aria-hidden="true"><i></i></div>
      </div>
      <aside class="fx-panel" aria-hidden="true" aria-label="<?php esc_attr_e( 'Project details', 'uncrown-portfolio' ); ?>"><div class="fx-panel-media"></div><div class="fx-panel-body"></div></aside>
    </div>
  </div>
  <noscript><ul class="fx-noscript"><?php foreach ( $data['projects'] as $p ) : ?><li><a href="<?php echo esc_url( $p['url'] ); ?>"><?php echo esc_html( $p['title'] ); ?></a></li><?php endforeach; ?></ul></noscript>
</div>
