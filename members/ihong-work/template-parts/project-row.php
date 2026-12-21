<?php
/** One project on the All projects page: a large live demo beside its story. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$ctp_index = isset( $args['index'] ) ? (int) $args['index'] : 1;
$pid = get_the_ID();
$terms = get_the_terms( $pid, 'ctp_project_category' );
$slugs = ( $terms && ! is_wp_error( $terms ) ) ? wp_list_pluck( $terms, 'slug' ) : array();
$category = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : __( 'Project', 'uncrown-portfolio' );
$year = get_post_meta( $pid, '_ctp_project_year', true ) ?: get_the_date( 'Y' );
$platforms = ctp_project_platforms( $pid );
$lead = $platforms ? reset( $platforms ) : null;
$poster = has_post_thumbnail() ? get_the_post_thumbnail_url( $pid, 'large' ) : '';
$stack = ctp_project_stack( $pid );
$features = ctp_project_features( $pid );
$hue = 30 + ( ( $pid * 37 ) % 16 );
$pf_names = array( 'browser' => __( 'Web', 'uncrown-portfolio' ), 'tablet' => __( 'Tablet', 'uncrown-portfolio' ), 'phone' => __( 'Phone', 'uncrown-portfolio' ), 'cinema' => __( 'Film', 'uncrown-portfolio' ) );
$is_film = function_exists( 'ctp_project_is_film' ) && ctp_project_is_film( $pid );
?>
<article class="project-row<?php echo 0 === $ctp_index % 2 ? ' is-flipped' : ''; ?>" data-categories="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>" data-reveal style="--hue:<?php echo (int) $hue; ?>">
  <a class="row-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
    <?php if ( $lead ) : ?>
      <video class="row-video" data-row-video src="<?php echo esc_url( $lead['video'] ); ?>#t=0.5" muted loop playsinline preload="metadata"<?php echo $poster ? ' poster="' . esc_url( $poster ) . '"' : ''; ?>></video>
    <?php elseif ( $poster ) : ?>
      <img src="<?php echo esc_url( $poster ); ?>" alt="" loading="lazy">
    <?php else : ?>
      <span class="row-placeholder"><span><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span></span>
    <?php endif; ?>
    <?php if ( $lead ) : ?><span class="row-live"><span class="row-live-dot"></span><?php echo $is_film ? esc_html__( 'Now playing', 'uncrown-portfolio' ) : esc_html__( 'Live demo', 'uncrown-portfolio' ); ?></span><?php endif; ?>
    <?php if ( $platforms ) : ?><span class="row-platforms"><?php foreach ( $platforms as $pf ) : ?><span><?php echo esc_html( isset( $pf_names[ $pf['device'] ] ) ? $pf_names[ $pf['device'] ] : $pf['title'] ); ?></span><?php endforeach; ?></span><?php endif; ?>
  </a>
  <div class="row-body">
    <span class="row-index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $ctp_index ) ); ?></span>
    <p class="row-meta"><span class="row-cat"><?php echo esc_html( $category ); ?></span><span><?php echo esc_html( $year ); ?></span></p>
    <h2 class="row-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <?php if ( has_excerpt() || get_the_content() ) : ?><p class="row-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
    <?php if ( $stack ) : ?>
      <ul class="row-stack" aria-label="<?php esc_attr_e( 'Built with', 'uncrown-portfolio' ); ?>"><?php foreach ( array_slice( $stack, 0, 4 ) as $tool ) : ?><li><?php echo esc_html( $tool ); ?></li><?php endforeach; ?><?php if ( count( $stack ) > 4 ) : ?><li class="is-more">+<?php echo (int) ( count( $stack ) - 4 ); ?></li><?php endif; ?></ul>
    <?php endif; ?>
    <div class="row-foot">
      <a class="button button-primary" href="<?php the_permalink(); ?>"><span><?php esc_html_e( 'Open case study', 'uncrown-portfolio' ); ?></span><span class="button-icon" aria-hidden="true">→</span></a>
      <?php if ( $features ) : ?><span class="row-note"><?php echo esc_html( sprintf( _n( '%d key feature', '%d key features', count( $features ), 'uncrown-portfolio' ), count( $features ) ) ); ?></span><?php endif; ?>
    </div>
  </div>
</article>
