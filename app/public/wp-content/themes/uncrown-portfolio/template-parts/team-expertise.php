<?php
/** Team expertise: pick a member, see them in the spotlight with their expertise listed beside them. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$people = array();
foreach ( ctp_member_ids_in_order() as $id ) {
    $items = ctp_member_expertise( $id );
    if ( ! $items ) { continue; }
    $np = ctp_member_name_parts( get_the_title( $id ) );
    $people[] = array(
        'id'    => $id,
        'name'  => trim( $np[0] . ' ' . $np[1] ),
        'first' => ctp_member_short_name( get_the_title( $id ) ),
        'role'  => (string) get_post_meta( $id, '_ctp_member_role', true ),
        'thumb' => has_post_thumbnail( $id ) ? get_the_post_thumbnail_url( $id, 'thumbnail' ) : '',
        'photo' => has_post_thumbnail( $id ) ? get_the_post_thumbnail_url( $id, 'large' ) : '',
        'items' => $items,
    );
}
if ( ! $people ) { return; }
?>
<div class="xp" data-reveal data-expertise>
  <div class="xp-top">
    <header class="xp-head">
      <p class="section-label"><?php esc_html_e( 'Expertise', 'uncrown-portfolio' ); ?></p>
      <h3><?php esc_html_e( 'What each of us does best.', 'uncrown-portfolio' ); ?></h3>
    </header>
    <div class="xp-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Team members', 'uncrown-portfolio' ); ?>">
      <?php foreach ( $people as $i => $p ) : ?>
        <button class="xp-tab<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" role="tab" id="exp-tab-<?php echo (int) $p['id']; ?>" aria-controls="exp-panel-<?php echo (int) $p['id']; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>">
          <span class="xp-tab-avatar"><?php if ( $p['thumb'] ) : ?><img src="<?php echo esc_url( $p['thumb'] ); ?>" alt=""><?php else : echo esc_html( ctp_member_initials( $p['name'] ) ); endif; ?></span>
          <span class="xp-tab-text"><strong><?php echo esc_html( $p['first'] ); ?></strong><small><?php echo esc_html( $p['role'] ); ?></small></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
  <?php foreach ( $people as $i => $p ) : ?>
    <section class="xp-panel<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tabpanel" id="exp-panel-<?php echo (int) $p['id']; ?>" aria-labelledby="exp-tab-<?php echo (int) $p['id']; ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
      <a class="xp-spot" href="<?php echo esc_url( get_permalink( $p['id'] ) ); ?>">
        <span class="xp-spot-photo"><?php if ( $p['photo'] ) : ?><img src="<?php echo esc_url( $p['photo'] ); ?>" alt="" loading="lazy"><?php else : ?><span class="xp-spot-initials"><?php echo esc_html( ctp_member_initials( $p['name'] ) ); ?></span><?php endif; ?></span>
        <span class="xp-spot-info">
          <span class="xp-spot-role"><?php echo esc_html( $p['role'] ?: __( 'Member', 'uncrown-portfolio' ) ); ?></span>
          <strong class="xp-spot-name"><?php echo esc_html( $p['name'] ); ?></strong>
          <span class="xp-spot-meta"><span><?php echo esc_html( sprintf( _n( '%d expert skill', '%d expert skills', count( $p['items'] ), 'uncrown-portfolio' ), count( $p['items'] ) ) ); ?></span><span class="xp-spot-link"><?php esc_html_e( 'View profile', 'uncrown-portfolio' ); ?> →</span></span>
        </span>
      </a>
      <ol class="xp-list">
        <?php foreach ( $p['items'] as $k => $item ) : ?>
          <li class="xp-item" style="--k:<?php echo (int) $k; ?>">
            <span class="xp-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $k + 1 ) ); ?></span>
            <span class="xp-icon"><?php echo ctp_expertise_icon( $item['title'] ); // phpcs:ignore -- static SVG ?></span>
            <span class="xp-copy"><strong><?php echo esc_html( $item['title'] ); ?></strong><?php if ( $item['text'] ) : ?><span><?php echo esc_html( $item['text'] ); ?></span><?php endif; ?></span>
          </li>
        <?php endforeach; ?>
      </ol>
    </section>
  <?php endforeach; ?>
</div>
