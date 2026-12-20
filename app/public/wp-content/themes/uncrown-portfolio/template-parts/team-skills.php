<?php
/**
 * Team skills: a ring per skill showing the team average, then a skill matrix
 * (skills × members) where each cell glows brighter the higher the level.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$stats = ctp_team_skill_stats( 10 );
if ( ! $stats ) { return; }
$people = ctp_team_skill_members();
$crown = '<svg class="matrix-crown" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 8l4.5 4L12 5l4.5 7L21 8l-2 10H5z"/></svg>';
$best = $stats[0];
$team_avg = 0;
foreach ( $stats as $row ) { $team_avg += $row['average']; }
$team_avg = (int) round( $team_avg / count( $stats ) );
?>
<div class="skills-panel" data-reveal>
  <header class="skills-head">
    <div>
      <p class="section-label"><?php esc_html_e( 'Skill analytics', 'uncrown-portfolio' ); ?></p>
      <h3><?php esc_html_e( 'Team skills', 'uncrown-portfolio' ); ?></h3>
      <p><?php esc_html_e( 'How strong the team is in each skill, from the levels members set on their profiles.', 'uncrown-portfolio' ); ?></p>
    </div>
    <dl class="skills-summary">
      <div><dt><?php esc_html_e( 'Strongest skill', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( $best['name'] ); ?></dd></div>
      <div><dt><?php esc_html_e( 'Overall average', 'uncrown-portfolio' ); ?></dt><dd><span data-count-to="<?php echo (int) $team_avg; ?>"><?php echo (int) $team_avg; ?></span>%</dd></div>
      <div><dt><?php esc_html_e( 'Skills tracked', 'uncrown-portfolio' ); ?></dt><dd><?php echo (int) count( $stats ); ?></dd></div>
    </dl>
  </header>

  <ol class="skill-rings">
    <?php foreach ( $stats as $i => $row ) :
      $top = $row['members'][0];
      foreach ( $row['members'] as $m ) { if ( $m['level'] > $top['level'] ) { $top = $m; } }
    ?>
      <li class="skill-ring<?php echo 0 === $i ? ' is-best' : ''; ?>" style="--v:<?php echo (int) $row['average']; ?>;--i:<?php echo (int) $i; ?>">
        <span class="ring-rank"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
        <span class="ring">
          <svg viewBox="0 0 120 120" aria-hidden="true">
            <circle class="ring-track" cx="60" cy="60" r="52" pathLength="100"></circle>
            <circle class="ring-fill" cx="60" cy="60" r="52" pathLength="100"></circle>
          </svg>
          <span class="ring-value"><span data-count-to="<?php echo (int) $row['average']; ?>"><?php echo (int) $row['average']; ?></span><small>%</small></span>
        </span>
        <span class="ring-name"><?php echo esc_html( $row['name'] ); ?></span>
        <span class="ring-top"><?php echo $crown; // phpcs:ignore -- static SVG ?><?php echo esc_html( sprintf( __( '%1$s · %2$d%%', 'uncrown-portfolio' ), ctp_member_short_name( $top['name'] ), $top['level'] ) ); ?></span>
      </li>
    <?php endforeach; ?>
  </ol>

  <?php if ( $people ) : ?>
    <div class="skill-matrix-block">
      <div class="matrix-head">
        <h4><?php esc_html_e( 'Skill matrix', 'uncrown-portfolio' ); ?></h4>
        <div class="matrix-legend" aria-hidden="true">
          <span>0</span><span class="matrix-scale"></span><span>100</span>
          <span class="matrix-legend-crown"><?php echo $crown; // phpcs:ignore -- static SVG ?><?php esc_html_e( 'Top in skill', 'uncrown-portfolio' ); ?></span>
        </div>
      </div>
      <div class="matrix-scroll" tabindex="0">
        <table class="skill-matrix">
          <caption class="screen-reader-text"><?php esc_html_e( 'Skill level of each member, with the team average', 'uncrown-portfolio' ); ?></caption>
          <thead>
            <tr>
              <th scope="col" class="matrix-corner"><?php esc_html_e( 'Skill', 'uncrown-portfolio' ); ?></th>
              <?php foreach ( $people as $j => $p ) : ?>
                <th scope="col" class="matrix-person" style="--j:<?php echo (int) $j; ?>">
                  <a href="<?php echo esc_url( $p['url'] ); ?>">
                    <span class="matrix-avatar"><?php if ( $p['photo'] ) : ?><img src="<?php echo esc_url( $p['photo'] ); ?>" alt="" loading="lazy"><?php else : echo esc_html( $p['initials'] ); endif; ?></span>
                    <span class="matrix-person-name"><?php echo esc_html( $p['short'] ); ?></span>
                    <?php if ( $p['role'] ) : ?><small><?php echo esc_html( $p['role'] ); ?></small><?php endif; ?>
                  </a>
                </th>
              <?php endforeach; ?>
              <th scope="col" class="matrix-avg-head"><?php esc_html_e( 'Team', 'uncrown-portfolio' ); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ( $stats as $i => $row ) :
              $by = array(); $max = 0;
              foreach ( $row['members'] as $m ) { $by[ $m['id'] ] = (int) $m['level']; $max = max( $max, (int) $m['level'] ); }
            ?>
              <tr style="--i:<?php echo (int) $i; ?>">
                <th scope="row"><?php echo esc_html( $row['name'] ); ?></th>
                <?php foreach ( $people as $j => $p ) : ?>
                  <?php if ( isset( $by[ $p['id'] ] ) ) : $lv = $by[ $p['id'] ]; ?>
                    <td class="matrix-cell<?php echo $lv >= 75 ? ' is-hot' : ''; ?><?php echo $lv === $max ? ' is-top' : ''; ?>" style="--v:<?php echo (int) $lv; ?>;--j:<?php echo (int) $j; ?>">
                      <span class="matrix-num"><?php if ( $lv === $max ) { echo $crown; /* phpcs:ignore -- static SVG */ } ?><?php echo (int) $lv; ?><small>%</small></span>
                      <span class="matrix-bar" aria-hidden="true"></span>
                    </td>
                  <?php else : ?>
                    <td class="matrix-cell is-empty" style="--j:<?php echo (int) $j; ?>"><span class="matrix-num">—</span></td>
                  <?php endif; ?>
                <?php endforeach; ?>
                <td class="matrix-avg" style="--v:<?php echo (int) $row['average']; ?>"><strong><?php echo (int) $row['average']; ?>%</strong></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</div>
