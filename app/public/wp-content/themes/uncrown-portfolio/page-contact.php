<?php get_header(); ?>
<main id="main-content" class="contact-page">
  <section class="page-hero contact-hero"><div class="container">
    <p class="section-label"><?php esc_html_e( 'Contact', 'uncrown-portfolio' ); ?></p>
    <h1 class="page-title"><?php echo ctp_split_words( __( 'Send the team a message.', 'uncrown-portfolio' ) ); // phpcs:ignore ?></h1>
    <p class="page-intro"><?php esc_html_e( 'Choose who it is for, write your message and press send. It goes straight to a real inbox.', 'uncrown-portfolio' ); ?></p>
    <ul class="contact-badges">
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg><?php esc_html_e( 'Private routing', 'uncrown-portfolio' ); ?></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/></svg><?php esc_html_e( 'Real inbox', 'uncrown-portfolio' ); ?></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h12M12 6l6 6-6 6"/></svg><?php esc_html_e( 'We reply by email', 'uncrown-portfolio' ); ?></li>
    </ul>
  </div></section>

  <section class="section contact-section"><div class="container">
    <div class="contact-card" data-reveal>
      <?php while ( have_posts() ) : the_post(); $contact_content = trim( get_the_content() ); $contact_plain = trim( wp_strip_all_tags( $contact_content ) ); if ( $contact_plain && 'Add your team’s official contact information here.' !== $contact_plain ) : ?><div class="entry-content contact-note"><?php the_content(); ?></div><?php endif; endwhile; echo ctp_render_contact_form(); // phpcs:ignore ?>
    </div>

    <ol class="contact-flow" data-reveal>
      <li><span class="flow-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20l4-1 11-11-3-3L5 16z"/></svg></span><strong><?php esc_html_e( 'You write', 'uncrown-portfolio' ); ?></strong><span><?php esc_html_e( 'Pick the whole team or one member, then tell us what you have in mind.', 'uncrown-portfolio' ); ?></span></li>
      <li><span class="flow-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg></span><strong><?php esc_html_e( 'It is routed privately', 'uncrown-portfolio' ); ?></strong><span><?php esc_html_e( 'Member addresses are never shown. If a member has none saved, the team inbox gets it.', 'uncrown-portfolio' ); ?></span></li>
      <li><span class="flow-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/></svg></span><strong><?php esc_html_e( 'We reply by email', 'uncrown-portfolio' ); ?></strong><span><?php esc_html_e( 'Your address is used only to answer you.', 'uncrown-portfolio' ); ?></span></li>
    </ol>

    <?php $social = ctp_social_links_html( 'is-large' ); if ( $social ) : ?><div class="contact-social" data-reveal><p class="section-label"><?php esc_html_e( 'Or follow the team', 'uncrown-portfolio' ); ?></p><?php echo $social; // phpcs:ignore ?></div><?php endif; ?>
  </div></section>
</main>
<?php get_footer(); ?>
