<?php
get_header();
$stats = ctp_get_portfolio_stats();
$team = ctp_member_query();
$project_categories = get_terms( array( 'taxonomy' => 'ctp_project_category', 'hide_empty' => true ) );
$projects = new WP_Query( array( 'post_type' => 'ctp_project', 'post_status' => 'publish', 'posts_per_page' => 8, 'orderby' => 'date', 'order' => 'DESC' ) );
$steps = array(
    array( __( 'Discover', 'uncrown-portfolio' ), __( 'We talk to the people affected and read what already exists before deciding anything.', 'uncrown-portfolio' ) ),
    array( __( 'Define', 'uncrown-portfolio' ), __( 'We turn what we learned into a clear problem statement, scope and success measures.', 'uncrown-portfolio' ) ),
    array( __( 'Build', 'uncrown-portfolio' ), __( 'We design, prototype and develop in short cycles, reviewing each other’s work as we go.', 'uncrown-portfolio' ) ),
    array( __( 'Test & refine', 'uncrown-portfolio' ), __( 'We put the work in front of real users, measure the results and fix what they find.', 'uncrown-portfolio' ) ),
);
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

  <section class="section roster" id="team">
    <div class="container">
      <header class="section-head" data-reveal>
        <p class="section-label"><?php esc_html_e( 'Team', 'uncrown-portfolio' ); ?></p>
        <h2><?php esc_html_e( 'Meet the team.', 'uncrown-portfolio' ); ?></h2>
        <p class="section-text"><?php esc_html_e( 'Open a card to see each member’s full profile, skill levels and how to reach them.', 'uncrown-portfolio' ); ?></p>
      </header>
      <?php if ( $team->have_posts() ) : ?>
        <div class="roster-grid">
          <?php while ( $team->have_posts() ) : $team->the_post(); $role = get_post_meta( get_the_ID(), '_ctp_member_role', true ); $skills = get_post_meta( get_the_ID(), '_ctp_member_skills', true ); ?>
            <article class="member-card" data-reveal data-tilt data-member-card style="--d:<?php echo (int) $team->current_post; ?>">
              <a class="member-card-link" href="<?php the_permalink(); ?>">
                <div class="member-photo" style="view-transition-name: uc-member-<?php echo (int) get_the_ID(); ?>">
                  <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large' ); } else { ?><span class="member-initial" aria-hidden="true"><?php echo esc_html( strtoupper( mb_substr( get_the_title(), 0, 1 ) ) ); ?></span><?php } ?>
                  <span class="member-open" aria-hidden="true">↗</span>
                </div>
                <div class="member-body">
                  <p class="member-role"><?php echo esc_html( $role ?: __( 'Team member', 'uncrown-portfolio' ) ); ?></p>
                  <h3><?php the_title(); ?></h3>
                  <?php
                  $goal = ctp_member_goal( get_the_ID() );
                  $open = ctp_member_open( get_the_ID() );
                  if ( $goal || $open ) : ?>
                  <div class="mc-goal">
                    <span class="mc-goal-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1" fill="currentColor"/></svg></span>
                    <span class="mc-goal-text"><small><?php esc_html_e( 'Aiming for', 'uncrown-portfolio' ); ?></small><strong><?php echo esc_html( $goal ? $goal : __( 'Open to opportunities', 'uncrown-portfolio' ) ); ?></strong></span>
                    <?php if ( $open ) : ?><span class="mc-open" aria-label="<?php echo esc_attr( ctp_open_line( $open ) ); ?>"><?php foreach ( array_keys( $open ) as $ok ) : ?><span class="mc-chip"><span class="open-dot" aria-hidden="true"></span><?php echo esc_html( ctp_open_short( $ok ) ); ?></span><?php endforeach; ?></span><?php endif; ?>
                  </div>
                  <?php endif; ?>
                  <?php if ( has_excerpt() || get_the_excerpt() ) : ?><p class="mc-bio"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
                  <?php
                  $tags = wp_list_pluck( ctp_member_expertise( get_the_ID() ), 'title' );
                  if ( ! $tags ) { $tags = array_values( array_filter( array_map( 'trim', explode( ',', (string) $skills ) ) ) ); }
                  if ( $tags ) : ?>
                  <div class="mc-skills">
                    <p class="mc-label"><?php esc_html_e( 'Expertise', 'uncrown-portfolio' ); ?></p>
                    <ul><?php foreach ( array_slice( $tags, 0, 5 ) as $ti => $tag ) : ?><li style="--t:<?php echo (int) $ti; ?>"><span class="mc-icon" aria-hidden="true"><?php echo ctp_expertise_icon( $tag ); // phpcs:ignore -- static SVG ?></span><?php echo esc_html( $tag ); ?></li><?php endforeach; ?></ul>
                    <?php if ( count( $tags ) > 5 ) : ?><p class="mc-more"><?php echo esc_html( sprintf( _n( '+%d more on the profile', '+%d more on the profile', count( $tags ) - 5, 'uncrown-portfolio' ), count( $tags ) - 5 ) ); ?></p><?php endif; ?>
                  </div>
                  <?php endif; ?>
                  <span class="mc-foot"><?php esc_html_e( 'View profile', 'uncrown-portfolio' ); ?> <span aria-hidden="true">→</span></span>
                </div>
              </a>
            </article>
          <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <?php get_template_part( 'template-parts/team-expertise' ); ?>
        <?php get_template_part( 'template-parts/team-skills' ); ?>
      <?php else : ?>
        <div class="empty-state" data-reveal><h3><?php esc_html_e( 'No members published yet.', 'uncrown-portfolio' ); ?></h3><p><?php esc_html_e( 'Add people under Team Members in your WordPress dashboard and they will appear here.', 'uncrown-portfolio' ); ?></p></div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section about process" id="about" data-process>
    <span id="process" class="anchor-alias" aria-hidden="true"></span>
    <div class="container">
      <div class="about-intro">
        <header class="section-head" data-reveal>
          <p class="section-label"><?php esc_html_e( 'About us', 'uncrown-portfolio' ); ?></p>
          <h2><?php echo esc_html( ctp_get_option( 'ctp_about_title', 'No titles. Only the work.' ) ); ?></h2>
        </header>
        <div class="about-copy" data-reveal>
          <p class="about-lead"><?php echo esc_html( ctp_get_option( 'ctp_about_text', 'Uncrown is a team of BSIT students who build systems for real people: a hardware store, a campus election and a barangay. We do not lean on titles. We earn trust by listening first and shipping work that holds up.' ) ); ?></p>
        </div>
      </div>
      <div class="about-cards">
        <?php
        $about_cards = array(
            array( __( 'Mission', 'uncrown-portfolio' ), ctp_get_option( 'ctp_about_mission', 'Build software that solves a real problem for the people who use it every day.' ) ),
            array( __( 'Vision', 'uncrown-portfolio' ), ctp_get_option( 'ctp_about_vision', 'Be the team people trust to turn a messy process into a system that simply works.' ) ),
            array( __( 'Values', 'uncrown-portfolio' ), ctp_get_option( 'ctp_about_values', 'Listen first. Keep it simple. Test with real users. Finish what we start.' ) ),
        );
        foreach ( $about_cards as $n => $card ) : if ( '' === trim( (string) $card[1] ) ) { continue; } ?>
          <article class="about-card" data-reveal style="--d:<?php echo (int) $n; ?>">
            <span class="about-card-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span>
            <h3><?php echo esc_html( $card[0] ); ?></h3>
            <p><?php echo esc_html( $card[1] ); ?></p>
          </article>
        <?php endforeach; ?>
      </div>

      <header class="section-head about-process-head" data-reveal>
        <p class="section-label"><?php esc_html_e( 'How we work', 'uncrown-portfolio' ); ?></p>
        <h2><?php esc_html_e( 'How a project moves through the team.', 'uncrown-portfolio' ); ?></h2>
      </header>
      <div class="process-wrap">
      <span class="process-line" aria-hidden="true"><span></span></span>
      <ol class="process-track">
        <?php foreach ( $steps as $n => $step ) : ?>
          <li class="process-step" data-step="<?php echo (int) $n; ?>">
            <span class="process-node" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span>
            <h3><?php echo esc_html( $step[0] ); ?></h3>
            <p><?php echo esc_html( $step[1] ); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
      </div>
    </div>
  </section>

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
