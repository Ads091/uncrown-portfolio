<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
/** About us section: intro, mission / vision / values and how we work. Used on the homepage and the About pages. */
$steps = array(
    array( __( 'Discover', 'uncrown-portfolio' ), __( 'We talk to the people affected and read what already exists before deciding anything.', 'uncrown-portfolio' ) ),
    array( __( 'Define', 'uncrown-portfolio' ), __( 'We turn what we learned into a clear problem statement, scope and success measures.', 'uncrown-portfolio' ) ),
    array( __( 'Build', 'uncrown-portfolio' ), __( 'We design, prototype and develop in short cycles, reviewing each other’s work as we go.', 'uncrown-portfolio' ) ),
    array( __( 'Test & refine', 'uncrown-portfolio' ), __( 'We put the work in front of real users, measure the results and fix what they find.', 'uncrown-portfolio' ) ),
);
?>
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
