<?php
/**
 * One project on the homepage, told like a short film:
 * 1. a pinned scene where the demo flies in from full screen and lands in a frame while the name rises,
 * 2. a slider of every app and screen,
 * 3. the numbers and a button into the project page.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$ctp_index = isset( $args['index'] ) ? (int) $args['index'] : 1;
$ctp_total = isset( $args['total'] ) ? (int) $args['total'] : 1;
$ctp_id = get_the_ID();
$terms = get_the_terms( $ctp_id, 'ctp_project_category' );
$category = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : __( 'Project', 'uncrown-portfolio' );
$year = get_post_meta( $ctp_id, '_ctp_project_year', true ) ?: get_the_date( 'Y' );
$platforms = ctp_project_platforms( $ctp_id );
$features = ctp_project_features( $ctp_id );
$stack = ctp_project_stack( $ctp_id );
$poster = has_post_thumbnail() ? get_the_post_thumbnail_url( $ctp_id, 'full' ) : '';
$lead = $platforms ? reset( $platforms ) : null;
$excerpt = get_the_excerpt();

// Slides: every app video, then the cover image.
$slides = array();
foreach ( $platforms as $slot => $platform ) {
    $slides[] = array( 'video' => $platform['video'], 'device' => $platform['device'], 'title' => $platform['title'], 'text' => $platform['text'] );
}
if ( $poster ) {
    $slides[] = array( 'image' => $poster, 'device' => 'image', 'title' => get_the_title(), 'text' => $excerpt );
}

$is_film = ctp_project_is_film( $ctp_id );
$numbers = array(
    $is_film ? array( __( 'Film', 'uncrown-portfolio' ), __( 'Format', 'uncrown-portfolio' ) ) : array( count( $platforms ) ?: 1, _n( 'Platform', 'Platforms', max( 1, count( $platforms ) ), 'uncrown-portfolio' ) ),
    array( count( $features ), _n( 'Key feature', 'Key features', max( 1, count( $features ) ), 'uncrown-portfolio' ) ),
    array( count( $stack ), _n( 'Tool used', 'Tools used', max( 1, count( $stack ) ), 'uncrown-portfolio' ) ),
);
$hue = 30 + ( ( $ctp_id * 37 ) % 16 );
?>
<article class="chapter" data-chapter style="--hue:<?php echo (int) $hue; ?>">
  <div class="chapter-pin" data-chapter-pin>
    <div class="chapter-sticky">
      <div class="chapter-frame" data-chapter-frame>
        <?php if ( $lead ) : ?>
          <video class="chapter-media" data-chapter-video src="<?php echo esc_url( $lead['video'] ); ?>" muted loop playsinline preload="metadata"<?php echo $poster ? ' poster="' . esc_url( $poster ) . '"' : ''; ?> aria-hidden="true"></video>
        <?php elseif ( $poster ) : ?>
          <img class="chapter-media" src="<?php echo esc_url( $poster ); ?>" alt="" loading="lazy">
        <?php else : ?>
          <span class="chapter-media chapter-placeholder" aria-hidden="true"><span><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span></span>
        <?php endif; ?>
        <span class="chapter-shade" aria-hidden="true"></span>
      </div>
      <div class="chapter-hud" aria-hidden="true">
        <span><?php echo esc_html( $category ); ?> · <?php echo esc_html( $year ); ?><?php echo $is_film ? ' · ' . esc_html__( 'Film', 'uncrown-portfolio' ) : ''; ?></span>
        <span><?php echo esc_html( sprintf( '%02d / %02d', $ctp_index, $ctp_total ) ); ?></span>
      </div>
      <div class="chapter-title-wrap">
        <h3 class="chapter-title<?php echo mb_strlen( get_the_title() ) > 22 ? ' is-long' : ''; ?>"><a href="<?php the_permalink(); ?>"><?php echo ctp_split_chars( get_the_title() ); // phpcs:ignore -- escaped per character ?></a></h3>
        <?php if ( $excerpt ) : ?><p class="chapter-tagline"><?php echo esc_html( wp_trim_words( $excerpt, 22 ) ); ?></p><?php endif; ?>
        <?php if ( isset( $platforms['film'] ) ) : ?><a class="chapter-watch" href="<?php echo esc_url( get_permalink() . '#film' ); ?>"><span class="chapter-watch-icon" aria-hidden="true"></span><?php esc_html_e( 'Watch the film', 'uncrown-portfolio' ); ?></a><?php endif; ?>
      </div>
    </div>
  </div>

  <div class="container chapter-body">
    <?php if ( count( $slides ) > 0 ) : ?>
      <div class="chapter-slider" data-slider>
        <div class="slider-head" data-reveal>
          <p class="section-label"><?php esc_html_e( 'Inside the system', 'uncrown-portfolio' ); ?></p>
          <?php if ( count( $slides ) > 1 ) : ?>
            <div class="slider-arrows">
              <button type="button" class="slider-arrow" data-slider-prev aria-label="<?php esc_attr_e( 'Previous screen', 'uncrown-portfolio' ); ?>">←</button>
              <span class="slider-count" data-slider-count>1 / <?php echo (int) count( $slides ); ?></span>
              <button type="button" class="slider-arrow" data-slider-next aria-label="<?php esc_attr_e( 'Next screen', 'uncrown-portfolio' ); ?>">→</button>
            </div>
          <?php endif; ?>
        </div>
        <div class="slider-track" data-slider-track tabindex="0" aria-label="<?php echo esc_attr( sprintf( __( 'Screens of %s', 'uncrown-portfolio' ), get_the_title() ) ); ?>">
          <?php foreach ( $slides as $i => $slide ) : ?>
            <figure class="slide slide-<?php echo esc_attr( $slide['device'] ); ?>" data-slide>
              <div class="slide-media">
                <?php if ( ! empty( $slide['video'] ) ) : ?>
                  <video data-slide-video src="<?php echo esc_url( $slide['video'] ); ?>#t=0.5" muted loop playsinline preload="metadata" aria-hidden="true"></video>
                <?php else : ?>
                  <img src="<?php echo esc_url( $slide['image'] ); ?>" alt="" loading="lazy">
                <?php endif; ?>
              </div>
              <figcaption><strong><?php echo esc_html( $slide['title'] ); ?></strong><?php if ( $slide['text'] ) : ?><span><?php echo esc_html( wp_trim_words( $slide['text'], 18 ) ); ?></span><?php endif; ?></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="chapter-details">
      <div class="chapter-copy" data-reveal>
        <p class="section-label"><?php echo esc_html( $category ); ?></p>
        <h4><?php the_title(); ?></h4>
        <?php if ( $excerpt ) : ?><p><?php echo esc_html( $excerpt ); ?></p><?php endif; ?>
      </div>
      <dl class="chapter-numbers" data-reveal>
        <?php foreach ( $numbers as $n => $item ) : ?>
          <?php if ( is_int( $item[0] ) ) : ?><div><dt><?php echo esc_html( $item[1] ); ?></dt><dd data-counter="<?php echo (int) $item[0]; ?>"><?php echo (int) $item[0]; ?></dd></div><?php else : ?><div><dt><?php echo esc_html( $item[1] ); ?></dt><dd><?php echo esc_html( $item[0] ); ?></dd></div><?php endif; ?>
        <?php endforeach; ?>
        <div><dt><?php esc_html_e( 'Year', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( $year ); ?></dd></div>
      </dl>
    </div>

    <a class="chapter-cta" href="<?php the_permalink(); ?>" data-reveal>
      <span class="chapter-cta-text"><small><?php esc_html_e( 'Full case study', 'uncrown-portfolio' ); ?></small><?php echo esc_html( sprintf( __( 'Explore %s', 'uncrown-portfolio' ), get_the_title() ) ); ?></span>
      <span class="chapter-cta-arrow" aria-hidden="true">→</span>
    </a>
  </div>
</article>
