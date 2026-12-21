<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
/** Team section: member cards and team skills. Used on the homepage and the About pages. */
$team = ctp_member_query();
?>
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
        <?php get_template_part( 'template-parts/team-skills' ); ?>
      <?php else : ?>
        <div class="empty-state" data-reveal><h3><?php esc_html_e( 'No members published yet.', 'uncrown-portfolio' ); ?></h3><p><?php esc_html_e( 'Add people under Team Members in your WordPress dashboard and they will appear here.', 'uncrown-portfolio' ); ?></p></div>
      <?php endif; ?>
    </div>
  </section>
