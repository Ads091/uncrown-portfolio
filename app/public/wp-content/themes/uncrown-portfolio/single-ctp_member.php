<?php get_header(); ?>
<main id="main-content">
<?php while ( have_posts() ) : the_post();
  $mid = get_the_ID();
  $role = (string) get_post_meta( $mid, '_ctp_member_role', true );
  $skills = array_values( array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $mid, '_ctp_member_skills', true ) ) ) ) );
  $levels = ctp_member_skill_levels( $mid );
  arsort( $levels );
  list( $first, $last ) = ctp_member_name_parts( get_the_title() );
  $short = ctp_member_short_name( get_the_title() );
  $ids = ctp_member_ids_in_order();
  $pos = array_search( $mid, $ids, true );
  $count = count( $ids );
  $prev = ( false !== $pos && $count > 1 ) ? $ids[ ( $pos - 1 + $count ) % $count ] : 0;
  $next = ( false !== $pos && $count > 1 ) ? $ids[ ( $pos + 1 ) % $count ] : 0;
  $cv_about = trim( (string) get_post_meta( $mid, '_ctp_member_about', true ) );
  $content = '' !== $cv_about ? $cv_about : trim( get_the_content() );
  $lead = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( $content ), 34 );
  $top_skill = $levels ? array_key_first( $levels ) : '';
  $avg = $levels ? (int) round( array_sum( $levels ) / count( $levels ) ) : 0;
  $message_url = add_query_arg( 'member', $mid, ctp_get_contact_page_url() ) . '#contact-form';
?>
  <article class="profile2">
    <section class="p2-hero">
      <div class="container">
        <a class="back-link" href="<?php echo esc_url( home_url( '/#team' ) ); ?>"><span aria-hidden="true">←</span> <?php esc_html_e( 'All members', 'uncrown-portfolio' ); ?></a>
        <div class="p2-grid">
          <div class="p2-photo-col">
            <div class="p2-photo-frame" data-tilt>
              <span class="p2-corner is-tl" aria-hidden="true"></span><span class="p2-corner is-br" aria-hidden="true"></span>
              <div class="p2-photo" style="view-transition-name: uc-member-<?php echo (int) $mid; ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { ?><span class="p2-initials" aria-hidden="true"><?php echo esc_html( ctp_member_initials( get_the_title() ) ); ?></span><?php } ?></div>
            </div>
            <p class="p2-id"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8l4.5 4L12 5l4.5 7L21 8l-2 10H5z"/></svg><span><?php echo esc_html( ctp_brand_name() ); ?></span><?php if ( false !== $pos ) : ?><b><?php echo esc_html( sprintf( __( 'Member %1$02d / %2$02d', 'uncrown-portfolio' ), $pos + 1, $count ) ); ?></b><?php endif; ?></p>
          </div>
          <div class="p2-info">
            <p class="p2-role"><span class="live-dot" aria-hidden="true"></span><?php echo esc_html( $role ?: __( 'Team member', 'uncrown-portfolio' ) ); ?></p>
            <h1 class="p2-name"><span class="p2-first"><?php echo ctp_split_words( $first, false ); // phpcs:ignore ?></span><?php if ( $last ) : ?><span class="p2-last"><?php echo esc_html( $last ); ?></span><?php endif; ?></h1>
            <?php $goal = ctp_member_goal( $mid ); $open = ctp_member_open( $mid ); if ( $goal || $open ) : ?>
            <div class="p2-future" data-reveal>
              <?php if ( $goal ) : ?><p class="p2-goal"><span><?php esc_html_e( 'Aiming for', 'uncrown-portfolio' ); ?></span><strong><?php echo esc_html( $goal ); ?></strong></p><?php endif; ?>
              <?php if ( $open ) : ?><ul class="p2-open" aria-label="<?php esc_attr_e( 'Open to', 'uncrown-portfolio' ); ?>"><?php foreach ( $open as $label ) : ?><li><span class="open-dot" aria-hidden="true"></span><?php echo esc_html( $label ); ?></li><?php endforeach; ?></ul><?php endif; ?>
            </div>
            <?php endif; ?>
            <dl class="p2-facts" data-reveal>
              <?php if ( $top_skill ) : ?><div><dt><?php esc_html_e( 'Strongest skill', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( $top_skill ); ?> <small><?php echo (int) $levels[ $top_skill ]; ?>%</small></dd></div><?php endif; ?>
              <?php if ( $levels ) : ?><div><dt><?php esc_html_e( 'Average level', 'uncrown-portfolio' ); ?></dt><dd><span data-count-to="<?php echo (int) $avg; ?>"><?php echo (int) $avg; ?></span>%</dd></div><?php endif; ?>
              <?php if ( $levels || $skills ) : ?><div><dt><?php esc_html_e( 'Skills', 'uncrown-portfolio' ); ?></dt><dd><?php echo (int) max( count( $levels ), count( $skills ) ); ?></dd></div><?php endif; ?>
              <div><dt><?php esc_html_e( 'Team', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( ctp_brand_name() ); ?></dd></div>
            </dl>
            <div class="p2-actions" data-reveal>
              <a class="button button-primary" href="<?php echo esc_url( $message_url ); ?>" data-magnetic><span><?php echo esc_html( sprintf( __( 'Message %s', 'uncrown-portfolio' ), $short ) ); ?></span><span class="button-icon" aria-hidden="true">→</span></a>
              <a class="button button-ghost" href="<?php echo esc_url( home_url( '/#team' ) ); ?>"><?php esc_html_e( 'Meet the rest of the team', 'uncrown-portfolio' ); ?></a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <?php
      $edu = ctp_member_education( $mid );
      $certs = ctp_member_certs( $mid );
      $expertise = ctp_member_expertise( $mid );
      $has_side = ( $levels || $skills || $expertise );
      $about = ctp_member_about_parts( $content );
      if ( $content || $edu || $certs || $has_side ) :
    ?>
    <section class="cv" aria-label="<?php esc_attr_e( 'Curriculum vitae', 'uncrown-portfolio' ); ?>">
      <div class="container">
        <div class="cv-sheet" data-reveal>
          <header class="cv-head">
            <p class="cv-head-title"><span><?php esc_html_e( 'Curriculum Vitae', 'uncrown-portfolio' ); ?></span><em><?php echo esc_html( ctp_member_full_name( get_the_title() ) ); ?><?php echo $role ? ' · ' . esc_html( $role ) : ''; ?></em></p>
            <a class="cv-download" href="<?php echo esc_url( add_query_arg( 'cv', 'pdf', get_permalink( $mid ) ) ); ?>" download="<?php echo esc_attr( sanitize_file_name( ctp_member_full_name( get_the_title() ) . '-CV.pdf' ) ); ?>" rel="nofollow"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 3h2v9.2l3.3-3.3 1.4 1.4L12 16l-5.7-5.7 1.4-1.4 3.3 3.3zM4 18h16v2H4z"/></svg><?php esc_html_e( 'Download CV (PDF)', 'uncrown-portfolio' ); ?></a>
          </header>
          <div class="cv-cols<?php echo $has_side ? '' : ' is-single'; ?>">
            <div class="cv-main">
              <?php if ( $content ) : ?>
                <div class="cv-sec cv-about">
                  <p class="section-label"><?php esc_html_e( 'About me', 'uncrown-portfolio' ); ?></p>
                  <?php if ( $about['lead'] ) : ?><p class="cv-quote">“<?php echo esc_html( $about['lead_a'] ); ?><?php if ( $about['lead_b'] ) : ?> <em><?php echo esc_html( $about['lead_b'] ); ?></em><?php endif; ?>”</p><?php endif; ?>
                  <?php if ( $about['rest'] ) : ?><p class="cv-text"><?php echo esc_html( $about['rest'] ); ?></p><?php endif; ?>
                </div>
              <?php endif; ?>
              <?php if ( $edu ) : ?>
                <div class="cv-sec cv-edu">
                  <p class="section-label"><?php esc_html_e( 'Education', 'uncrown-portfolio' ); ?></p>
                  <h2><?php esc_html_e( 'Where I studied', 'uncrown-portfolio' ); ?></h2>
                  <ol class="cv-tl">
                    <?php foreach ( $edu as $e ) : ?>
                      <li class="<?php echo $e['now'] ? 'is-now' : ''; ?>">
                        <span class="cv-tl-years"><?php echo esc_html( $e['years'] ); ?></span>
                        <span class="cv-tl-body"><strong><?php echo esc_html( $e['school'] ); ?></strong><?php if ( $e['level'] ) : ?><span><?php echo esc_html( $e['level'] ); ?></span><?php endif; ?></span>
                      </li>
                    <?php endforeach; ?>
                  </ol>
                </div>
              <?php endif; ?>
              <?php if ( $certs ) : ?>
                <div class="cv-sec cv-certs">
                  <p class="section-label"><?php esc_html_e( 'Certificates & achievements', 'uncrown-portfolio' ); ?></p>
                  <h2><?php esc_html_e( 'Recognition', 'uncrown-portfolio' ); ?></h2>
                  <ul class="cv-cert-list">
                    <?php foreach ( $certs as $c ) : ?>
                      <li class="cv-cert">
                        <?php if ( $c['thumb'] ) : ?>
                          <a class="cv-cert-shot" href="<?php echo esc_url( $c['full'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( __( 'View certificate: %s', 'uncrown-portfolio' ), $c['title'] ) ); ?>"><img src="<?php echo esc_url( $c['thumb'] ); ?>" alt="" loading="lazy"><span class="cv-cert-zoom" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M10.5 3a7.5 7.5 0 0 1 5.96 12.05l4.25 4.24-1.42 1.42-4.24-4.25A7.5 7.5 0 1 1 10.5 3m0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11M9.5 7.5h2v2h2v2h-2v2h-2v-2h-2v-2h2z"/></svg><?php esc_html_e( 'View', 'uncrown-portfolio' ); ?></span></a>
                        <?php else : ?>
                          <span class="cv-cert-shot is-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 1 4.95 11.95L18 22l-6-3-6 3 1.05-8.05A7 7 0 0 1 12 2m0 2a5 5 0 1 0 0 10 5 5 0 0 0 0-10"/></svg></span>
                        <?php endif; ?>
                        <div class="cv-cert-body">
                          <?php if ( $c['type'] && $c['type'] !== $c['title'] ) : ?><span class="cv-cert-type"><?php echo esc_html( $c['type'] ); ?></span><?php endif; ?>
                          <strong><?php echo esc_html( $c['title'] ); ?></strong>
                          <span class="cv-cert-meta"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2h2v2h6V2h2v2h3v18H4V4h3zm11 8H6v10h12z"/></svg><?php echo esc_html( implode( ' · ', array_filter( array( $c['date'], $c['event'] ) ) ) ); ?></span>
                        </div>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endif; ?>
            </div>
            <?php if ( $has_side ) : ?>
              <aside class="cv-side">
                <?php if ( $levels ) : ?>
                  <div class="cv-sec">
                    <p class="section-label"><?php esc_html_e( 'Skills', 'uncrown-portfolio' ); ?></p>
                    <h2><?php esc_html_e( 'Skill levels', 'uncrown-portfolio' ); ?></h2>
                    <ul class="cv-bars">
                      <?php $i = 0; foreach ( $levels as $name => $lv ) : ?>
                        <li style="--v:<?php echo (int) $lv; ?>;--i:<?php echo (int) $i; ?>"><span class="cv-bar-name"><?php echo esc_html( $name ); ?></span><span class="cv-bar-val"><span data-count-to="<?php echo (int) $lv; ?>"><?php echo (int) $lv; ?></span>%</span><span class="cv-bar-track"><span class="cv-bar-fill"></span></span></li>
                      <?php $i++; endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>
                <?php if ( $expertise ) : ?>
                  <div class="cv-sec">
                    <p class="section-label"><?php esc_html_e( 'Expertise', 'uncrown-portfolio' ); ?></p>
                    <h2><?php esc_html_e( 'What I do', 'uncrown-portfolio' ); ?></h2>
                    <ul class="cv-exp">
                      <?php foreach ( $expertise as $item ) : ?>
                        <li><span class="cv-exp-icon" aria-hidden="true"><?php echo ctp_expertise_icon( $item['title'] ); // phpcs:ignore ?></span><span><strong><?php echo esc_html( $item['title'] ); ?></strong><?php if ( $item['text'] ) : ?><span><?php echo esc_html( $item['text'] ); ?></span><?php endif; ?></span></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php elseif ( $skills ) : ?>
                  <div class="cv-sec">
                    <p class="section-label"><?php esc_html_e( 'Strengths', 'uncrown-portfolio' ); ?></p>
                    <ul class="chip-list member-tags"><?php foreach ( $skills as $n => $skill ) : ?><li style="--t:<?php echo (int) $n; ?>"><?php echo esc_html( $skill ); ?></li><?php endforeach; ?></ul>
                  </div>
                <?php endif; ?>
              </aside>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if ( $prev && $next ) : ?>
      <nav class="p2-pager container" aria-label="<?php esc_attr_e( 'Other members', 'uncrown-portfolio' ); ?>">
        <?php foreach ( array( array( $prev, __( 'Previous member', 'uncrown-portfolio' ), 'is-prev' ), array( $next, __( 'Next member', 'uncrown-portfolio' ), 'is-next' ) ) as $nav ) : $nid = $nav[0]; ?>
          <a class="p2-pager-link <?php echo esc_attr( $nav[2] ); ?>" href="<?php echo esc_url( get_permalink( $nid ) ); ?>">
            <span class="p2-pager-arrow" aria-hidden="true"><?php echo 'is-prev' === $nav[2] ? '←' : '→'; ?></span>
            <span class="p2-pager-avatar" aria-hidden="true"><?php if ( has_post_thumbnail( $nid ) ) : ?><img src="<?php echo esc_url( get_the_post_thumbnail_url( $nid, 'thumbnail' ) ); ?>" alt=""><?php else : echo esc_html( ctp_member_initials( get_the_title( $nid ) ) ); endif; ?></span>
            <span class="p2-pager-text"><small><?php echo esc_html( $nav[1] ); ?></small><strong><?php echo esc_html( get_the_title( $nid ) ); ?></strong><em><?php echo esc_html( get_post_meta( $nid, '_ctp_member_role', true ) ); ?></em></span>
          </a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
  </article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
