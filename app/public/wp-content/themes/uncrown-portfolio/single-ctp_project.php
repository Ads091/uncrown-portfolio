<?php get_header(); ?>
<main id="main-content">
<?php while ( have_posts() ) : the_post(); $year = get_post_meta( get_the_ID(), '_ctp_project_year', true ); $external_url = get_post_meta( get_the_ID(), '_ctp_project_url', true ); $terms = get_the_terms( get_the_ID(), 'ctp_project_category' ); ?>
  <article class="case">
    <section class="page-hero"><div class="container">
      <a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'ctp_project' ) ); ?>"><span aria-hidden="true">←</span> <?php esc_html_e( 'All projects', 'uncrown-portfolio' ); ?></a>
      <h1 class="page-title"><?php echo ctp_split_words( get_the_title() ); // phpcs:ignore ?></h1>
      <?php if ( has_excerpt() ) : ?><p class="page-intro"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
      <dl class="case-facts">
        <div><dt><?php esc_html_e( 'Year', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( $year ?: get_the_date( 'Y' ) ); ?></dd></div>
        <?php if ( $terms && ! is_wp_error( $terms ) ) : ?><div><dt><?php esc_html_e( 'Type', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( implode( ', ', wp_list_pluck( $terms, 'name' ) ) ); ?></dd></div><?php endif; ?>
        <?php if ( $external_url ) : ?><div><dt><?php esc_html_e( 'Live link', 'uncrown-portfolio' ); ?></dt><dd><a href="<?php echo esc_url( $external_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Visit project', 'uncrown-portfolio' ); ?> ↗</a></dd></div><?php endif; ?>
      </dl>
    </div></section>
    <?php
    $video = ctp_project_video( get_the_ID() ); $features = ctp_project_features( get_the_ID() ); $stack = ctp_project_stack( get_the_ID() );
    $platforms = ctp_project_platforms( get_the_ID() );
    $poster = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : '';
    ?>
    <div class="case-marquee" data-marquee aria-hidden="true"><div class="marquee-track"><?php for ( $m = 0; $m < 4; $m++ ) : ?><span><?php echo esc_html( get_the_title() ); ?></span><b>✦</b><?php endfor; ?></div></div>

    <?php if ( $platforms ) : ?>
    <section class="stage<?php echo count( $platforms ) > 1 ? ' is-multi' : ''; ?><?php echo ctp_project_is_film( get_the_ID() ) ? ' is-film' : ''; ?>" id="film" data-stage aria-label="<?php esc_attr_e( 'App previews', 'uncrown-portfolio' ); ?>">
      <div class="container stage-inner">
        <?php
        $main = isset( $platforms['web'] ) ? $platforms['web'] : reset( $platforms );
        get_template_part( 'template-parts/device', null, array( 'device' => $main['device'], 'video' => $main['video'], 'title' => get_the_title(), 'poster' => ( isset( $platforms['web'] ) || 'cinema' === $main['device'] ) ? $poster : '', 'class' => 'stage-main' ) );
        if ( isset( $platforms['web'] ) && isset( $platforms['tablet'] ) ) { echo '<div class="stage-float stage-left"><div class="float-bob">'; get_template_part( 'template-parts/device', null, array( 'device' => 'tablet', 'video' => $platforms['tablet']['video'], 'title' => $platforms['tablet']['title'] ) ); echo '</div></div>'; }
        if ( isset( $platforms['web'] ) && isset( $platforms['phone'] ) ) { echo '<div class="stage-float stage-right"><div class="float-bob">'; get_template_part( 'template-parts/device', null, array( 'device' => 'phone', 'video' => $platforms['phone']['video'], 'title' => $platforms['phone']['title'] ) ); echo '</div></div>'; }
        ?>
        <div class="device-glow" aria-hidden="true"></div>
      </div>
    </section>

    <?php if ( count( $platforms ) > 1 ) : ?>
    <section class="platforms" data-platforms>
      <div class="container platforms-grid">
        <div class="platforms-sticky" aria-hidden="true">
          <div class="platforms-viewport">
            <?php $n = 0; foreach ( $platforms as $slot => $pf ) : ?>
              <div class="pf-device pf-<?php echo esc_attr( $pf['device'] ); ?><?php echo 0 === $n ? ' is-active' : ''; ?>" data-pf-device="<?php echo (int) $n; ?>">
                <?php get_template_part( 'template-parts/device', null, array( 'device' => $pf['device'], 'video' => $pf['video'], 'title' => 'web' === $slot ? get_the_title() : $pf['title'], 'poster' => 'web' === $slot ? $poster : '' ) ); ?>
              </div>
            <?php $n++; endforeach; ?>
          </div>
        </div>
        <div class="platforms-copy">
          <header class="section-head" data-reveal><p class="section-label"><?php esc_html_e( 'One system, every screen', 'uncrown-portfolio' ); ?></p><h2><?php echo esc_html( sprintf( _n( '%d app.', '%d connected apps.', count( $platforms ), 'uncrown-portfolio' ), count( $platforms ) ) ); ?></h2></header>
          <?php $n = 0; foreach ( $platforms as $slot => $pf ) : ?>
            <article class="pf-panel<?php echo 0 === $n ? ' is-active' : ''; ?>" data-pf-panel="<?php echo (int) $n; ?>">
              <span class="pf-num"><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span>
              <h3><?php echo esc_html( $pf['title'] ); ?></h3>
              <?php if ( $pf['text'] ) : ?><p><?php echo esc_html( $pf['text'] ); ?></p><?php endif; ?>
              <span class="pf-tag"><?php echo esc_html( array( 'browser' => __( 'Web browser', 'uncrown-portfolio' ), 'tablet' => __( 'Tablet', 'uncrown-portfolio' ), 'phone' => __( 'Phone', 'uncrown-portfolio' ), 'cinema' => __( 'Film', 'uncrown-portfolio' ) )[ $pf['device'] ] ); ?></span>
              <div class="pf-inline"><?php get_template_part( 'template-parts/device', null, array( 'device' => $pf['device'], 'video' => $pf['video'], 'title' => 'web' === $slot ? get_the_title() : $pf['title'], 'poster' => 'web' === $slot ? $poster : '' ) ); ?></div>
            </article>
          <?php $n++; endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>
    <?php elseif ( has_post_thumbnail() ) : ?>
    <section class="stage"><div class="container stage-inner"><div class="device device-browser stage-main"><div class="device-bar" aria-hidden="true"><span class="device-dots"><i></i><i></i><i></i></span><span class="device-url"><?php the_title(); ?></span></div><div class="device-screen"><?php the_post_thumbnail( 'full' ); ?></div></div><div class="device-glow" aria-hidden="true"></div></div></section>
    <?php endif; ?>
    <?php
    $pid = get_the_ID();
    $is_film = ctp_project_is_film( $pid );
    $cat_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : __( 'Project', 'uncrown-portfolio' );
    $pf_names = array( 'browser' => __( 'Web', 'uncrown-portfolio' ), 'tablet' => __( 'Tablet', 'uncrown-portfolio' ), 'phone' => __( 'Phone', 'uncrown-portfolio' ), 'cinema' => __( 'Film', 'uncrown-portfolio' ) );
    $pf_list = array(); foreach ( $platforms as $pf ) { $pf_list[] = isset( $pf_names[ $pf['device'] ] ) ? $pf_names[ $pf['device'] ] : $pf['title']; }
    $all_projects = get_posts( array( 'post_type' => 'ctp_project', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids' ) );
    $ppos = array_search( $pid, $all_projects, true );
    $next_id = ( false !== $ppos && count( $all_projects ) > 1 ) ? $all_projects[ ( $ppos + 1 ) % count( $all_projects ) ] : 0;
    ?>
    <?php if ( $features ) : ?>
    <section class="case-features">
      <div class="container case-features-grid">
        <header class="case-features-head" data-reveal>
          <p class="section-label"><?php esc_html_e( 'Key features', 'uncrown-portfolio' ); ?></p>
          <h2><?php echo $is_film ? esc_html__( 'What you will see.', 'uncrown-portfolio' ) : esc_html__( 'What it does.', 'uncrown-portfolio' ); ?></h2>
          <p><?php echo esc_html( sprintf( _n( '%1$d highlight of %2$s.', '%1$d highlights of %2$s, one by one.', count( $features ), 'uncrown-portfolio' ), count( $features ), get_the_title() ) ); ?></p>
          <?php if ( $stack ) : ?>
            <div class="case-stack"><p class="case-mini-label"><?php esc_html_e( 'Built with', 'uncrown-portfolio' ); ?></p><ul class="row-stack"><?php foreach ( $stack as $tech ) : ?><li><?php echo esc_html( $tech ); ?></li><?php endforeach; ?></ul></div>
          <?php endif; ?>
        </header>
        <ol class="case-feature-list">
          <?php foreach ( $features as $n => $feature ) : ?>
            <li class="case-feature" data-reveal style="--d:<?php echo (int) min( $n, 4 ); ?>">
              <span class="case-feature-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span>
              <div><h3><?php echo esc_html( $feature['title'] ); ?></h3><?php if ( $feature['text'] ) : ?><p><?php echo esc_html( $feature['text'] ); ?></p><?php endif; ?></div>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>
    <?php elseif ( $stack ) : ?>
    <section class="case-features"><div class="container"><div class="case-stack" data-reveal><p class="case-mini-label"><?php esc_html_e( 'Built with', 'uncrown-portfolio' ); ?></p><ul class="row-stack"><?php foreach ( $stack as $tech ) : ?><li><?php echo esc_html( $tech ); ?></li><?php endforeach; ?></ul></div></div></section>
    <?php endif; ?>

    <?php $photos = ctp_project_photos( $pid ); if ( $photos ) : ?>
    <section class="case-photos">
      <div class="container">
        <header class="case-photos-head" data-reveal>
          <p class="section-label"><?php esc_html_e( 'Photos', 'uncrown-portfolio' ); ?></p>
          <h2><?php esc_html_e( 'Up close.', 'uncrown-portfolio' ); ?></h2>
        </header>
        <div class="case-photo-grid is-<?php echo (int) min( count( $photos ), 3 ); ?>">
          <?php foreach ( $photos as $n => $ph ) : ?>
            <figure class="case-photo" data-reveal style="--d:<?php echo (int) min( $n, 4 ); ?>">
              <a href="<?php echo esc_url( $ph['full'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $ph['caption'] ? sprintf( __( 'Open photo: %s', 'uncrown-portfolio' ), $ph['caption'] ) : __( 'Open photo', 'uncrown-portfolio' ) ); ?>">
                <img src="<?php echo esc_url( $ph['thumb'] ); ?>" alt="<?php echo esc_attr( $ph['caption'] ); ?>" loading="lazy">
                <span class="case-photo-zoom" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M10.5 3a7.5 7.5 0 0 1 5.96 12.05l4.25 4.24-1.42 1.42-4.24-4.25A7.5 7.5 0 1 1 10.5 3m0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11M9.5 7.5h2v2h2v2h-2v2h-2v-2h-2v-2h2z"/></svg></span>
              </a>
              <?php if ( $ph['caption'] ) : ?><figcaption><span class="case-photo-num"><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span><?php echo esc_html( $ph['caption'] ); ?></figcaption><?php endif; ?>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if ( trim( get_the_content() ) ) : ?>
    <section class="case-story">
      <div class="container">
        <div class="case-story-card" data-reveal>
          <aside class="case-story-side">
            <p class="section-label"><?php esc_html_e( 'The story', 'uncrown-portfolio' ); ?></p>
            <h2><?php echo $is_film ? esc_html__( 'Behind the film.', 'uncrown-portfolio' ) : esc_html__( 'Why we built it.', 'uncrown-portfolio' ); ?></h2>
            <dl class="case-story-facts">
              <div><dt><?php esc_html_e( 'Project', 'uncrown-portfolio' ); ?></dt><dd><?php the_title(); ?></dd></div>
              <div><dt><?php esc_html_e( 'Type', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( $cat_name ); ?></dd></div>
              <div><dt><?php esc_html_e( 'Year', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( $year ?: get_the_date( 'Y' ) ); ?></dd></div>
              <?php if ( $pf_list ) : ?><div><dt><?php esc_html_e( 'Platforms', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( implode( ' · ', $pf_list ) ); ?></dd></div><?php endif; ?>
              <div><dt><?php esc_html_e( 'Made by', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( sprintf( __( 'Team %s', 'uncrown-portfolio' ), ctp_brand_name() ) ); ?></dd></div>
            </dl>
          </aside>
          <div class="entry-content case-story-text"><?php the_content(); ?></div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <div class="container case-end">
      <div class="case-end-actions">
        <a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'ctp_project' ) ); ?>"><span aria-hidden="true">←</span> <?php esc_html_e( 'All projects', 'uncrown-portfolio' ); ?></a>
        <?php if ( $external_url ) : ?><a class="button button-ghost" href="<?php echo esc_url( $external_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Visit project', 'uncrown-portfolio' ); ?> ↗</a><?php endif; ?>
      </div>
      <?php if ( $next_id ) : $next_poster = has_post_thumbnail( $next_id ) ? get_the_post_thumbnail_url( $next_id, 'large' ) : ''; ?>
        <a class="case-next" href="<?php echo esc_url( get_permalink( $next_id ) ); ?>" data-reveal>
          <?php if ( $next_poster ) : ?><span class="case-next-bg" style="background-image:url('<?php echo esc_url( $next_poster ); ?>')" aria-hidden="true"></span><?php endif; ?>
          <span class="case-next-text"><small><?php esc_html_e( 'Next project', 'uncrown-portfolio' ); ?></small><strong><?php echo esc_html( get_the_title( $next_id ) ); ?></strong></span>
          <span class="case-next-arrow" aria-hidden="true">→</span>
        </a>
      <?php endif; ?>
    </div>
  </article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
