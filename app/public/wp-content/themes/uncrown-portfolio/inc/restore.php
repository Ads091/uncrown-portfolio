<?php
/**
 * Restore site content: rebuilds the team members, projects and pages after the database was reset.
 * Team Members → Restore content. Safe to run more than once: anything that already exists is kept.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
    add_submenu_page( 'edit.php?post_type=ctp_member', __( 'Restore site content', 'uncrown-portfolio' ), __( 'Restore content', 'uncrown-portfolio' ), 'manage_options', 'ctp-restore', 'ctp_restore_page' );
} );

/** Find an existing attachment by file name, or register a file already sitting in uploads. Returns attachment ID or 0. */
function ctp_restore_media( $name, &$log ) {
    if ( '' === $name ) { return 0; }
    $base = sanitize_file_name( wp_basename( preg_replace( '/^@theme:/', '', $name ) ) );
    global $wpdb;
    $id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND ( meta_value = %s OR meta_value LIKE %s ) LIMIT 1", $base, '%/' . $wpdb->esc_like( $base ) ) );
    if ( $id ) { return $id; }
    $up = wp_upload_dir();
    $path = '';
    if ( 0 === strpos( $name, '@theme:' ) ) {
        // A file bundled with the theme: copy it into uploads first.
        $src = get_template_directory() . '/restore/' . sanitize_file_name( substr( $name, 7 ) );
        if ( file_exists( $src ) ) {
            $dest = trailingslashit( $up['path'] ) . wp_unique_filename( $up['path'], wp_basename( $src ) );
            if ( @copy( $src, $dest ) ) { $path = $dest; }
        }
    } else {
        $it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $up['basedir'], FilesystemIterator::SKIP_DOTS ) );
        foreach ( $it as $file ) {
            if ( $file->isFile() && $file->getFilename() === $base ) { $path = $file->getPathname(); break; }
        }
    }
    if ( ! $path ) { $log['missing'][] = wp_basename( $name ); return 0; }
    $type = wp_check_filetype( $path );
    $id = wp_insert_attachment( array( 'post_mime_type' => $type['type'], 'post_title' => preg_replace( '/\.[^.]+$/', '', wp_basename( $path ) ), 'post_status' => 'inherit' ), $path );
    if ( is_wp_error( $id ) || ! $id ) { $log['missing'][] = wp_basename( $name ); return 0; }
    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $path ) );
    $log['media'][] = wp_basename( $path );
    return (int) $id;
}

function ctp_restore_find( $type, $title ) {
    $q = get_posts( array( 'post_type' => $type, 'post_status' => 'any', 'title' => $title, 'posts_per_page' => 1, 'fields' => 'ids' ) );
    return $q ? (int) $q[0] : 0;
}

/** Fill education and certificates on a member when those fields are still empty. Bundled images become media items. */
function ctp_restore_member_cv( $id, $m, &$log ) {
    $done = false;
    if ( ! empty( $m['about'] ) && '' === trim( (string) get_post_meta( $id, '_ctp_member_about', true ) ) ) {
        update_post_meta( $id, '_ctp_member_about', $m['about'] );
        $done = true;
    }
    if ( ! empty( $m['education'] ) && '' === trim( (string) get_post_meta( $id, '_ctp_member_education', true ) ) ) {
        update_post_meta( $id, '_ctp_member_education', $m['education'] );
        $done = true;
    }
    if ( ! empty( $m['certs'] ) && '' === trim( (string) get_post_meta( $id, '_ctp_member_certs', true ) ) ) {
        $lines = array();
        foreach ( preg_split( '/\r\n|\r|\n/', $m['certs'] ) as $line ) {
            $line = preg_replace_callback( '/@theme:[\w.\-]+/', function ( $hit ) use ( &$log ) {
                $att = ctp_restore_media( $hit[0], $log );
                return $att ? (string) $att : '';
            }, $line );
            $lines[] = rtrim( $line, " |" );
        }
        update_post_meta( $id, '_ctp_member_certs', implode( "\n", $lines ) );
        $done = true;
    }
    if ( $done ) { $log['updated'][] = get_the_title( $id ) . ' (About me, education, certificates)'; }
}

/** Fill a project's empty videos, main image and photo gallery from the restore data. */
function ctp_restore_project_fill( $id, $p, &$log ) {
    $done = false;
    $slots = ctp_project_platform_slots();
    foreach ( (array) ( $p['videos'] ?? array() ) as $slot => $v ) {
        if ( ! isset( $slots[ $slot ] ) ) { continue; }
        $vkey = '_' . $slots[ $slot ]['video_key'];
        $lkey = '_' . $slots[ $slot ]['label_key'];
        if ( '' === trim( (string) get_post_meta( $id, $vkey, true ) ) ) {
            $att = ctp_restore_media( $v[0], $log );
            if ( $att ) { update_post_meta( $id, $vkey, wp_get_attachment_url( $att ) ); $done = true; }
        }
        if ( '' === trim( (string) get_post_meta( $id, $lkey, true ) ) && ! empty( $v[1] ) ) { update_post_meta( $id, $lkey, $v[1] ); $done = true; }
    }
    if ( ! empty( $p['poster'] ) && ! has_post_thumbnail( $id ) ) {
        $poster = ctp_restore_media( $p['poster'], $log );
        if ( $poster ) { set_post_thumbnail( $id, $poster ); $done = true; }
    }
    if ( ! empty( $p['photos'] ) && '' === trim( (string) get_post_meta( $id, '_ctp_project_photos', true ) ) ) {
        $lines = array();
        foreach ( preg_split( '/\r\n|\r|\n/', $p['photos'] ) as $line ) {
            $line = preg_replace_callback( '/@theme:[\w.\-]+/', function ( $hit ) use ( &$log ) {
                $att = ctp_restore_media( $hit[0], $log );
                return $att ? (string) $att : '';
            }, $line );
            if ( '' !== trim( strtok( $line, '|' ) ) ) { $lines[] = $line; }
        }
        if ( $lines ) { update_post_meta( $id, '_ctp_project_photos', implode( "\n", $lines ) ); $done = true; }
    }
    if ( $done ) { $log['updated'][] = get_the_title( $id ) . ' (video, photos)'; }
}

function ctp_restore_run() {
    $log = array( 'created' => array(), 'kept' => array(), 'media' => array(), 'missing' => array(), 'removed' => array(), 'updated' => array() );
    $file = get_template_directory() . '/restore/content.json';
    $data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null;
    if ( ! is_array( $data ) ) { return new WP_Error( 'ctp_restore', __( 'The restore file is missing from the theme.', 'uncrown-portfolio' ) ); }

    // Remove the placeholder members and page a fresh install creates, but only if nobody edited them.
    foreach ( get_posts( array( 'post_type' => 'ctp_member', 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $p ) {
        if ( preg_match( '/^Member \d$/', $p->post_title ) && false !== strpos( $p->post_excerpt, 'Replace this text' ) ) { wp_trash_post( $p->ID ); $log['removed'][] = $p->post_title; }
    }
    $placeholder = get_page_by_path( 'our-capstone-project' );
    if ( $placeholder && false !== strpos( $placeholder->post_content, 'Describe your capstone project' ) ) { wp_trash_post( $placeholder->ID ); $log['removed'][] = $placeholder->post_title; }

    // Members.
    foreach ( $data['members'] as $m ) {
        $found = ctp_restore_find( 'ctp_member', $m['title'] );
        if ( $found ) { $log['kept'][] = $m['title']; ctp_restore_member_cv( $found, $m, $log ); continue; }
        $id = wp_insert_post( array( 'post_type' => 'ctp_member', 'post_status' => 'publish', 'post_title' => $m['title'], 'post_excerpt' => $m['excerpt'], 'post_content' => '<!-- wp:paragraph --><p>' . esc_html( ! empty( $m['about'] ) ? $m['about'] : $m['excerpt'] ) . '</p><!-- /wp:paragraph -->' ), true );
        if ( is_wp_error( $id ) ) { continue; }
        update_post_meta( $id, '_ctp_member_role', $m['role'] );
        update_post_meta( $id, '_ctp_member_order', (int) $m['order'] );
        update_post_meta( $id, '_ctp_member_skills', $m['skills'] );
        update_post_meta( $id, '_ctp_member_expertise', $m['expertise'] );
        $photo = ctp_restore_media( $m['photo'], $log );
        if ( $photo ) { set_post_thumbnail( $id, $photo ); }
        ctp_restore_member_cv( $id, $m, $log );
        $log['created'][] = $m['title'];
    }

    // Projects.
    $slots = ctp_project_platform_slots();
    foreach ( $data['projects'] as $p ) {
        $found = ctp_restore_find( 'ctp_project', $p['title'] );
        if ( $found ) { $log['kept'][] = $p['title']; ctp_restore_project_fill( $found, $p, $log ); continue; }
        $id = wp_insert_post( array( 'post_type' => 'ctp_project', 'post_status' => 'publish', 'post_title' => $p['title'], 'post_excerpt' => $p['excerpt'], 'post_content' => $p['content'], 'post_date' => $p['date'] ), true );
        if ( is_wp_error( $id ) ) { continue; }
        update_post_meta( $id, '_ctp_project_year', $p['year'] );
        update_post_meta( $id, '_ctp_project_short', $p['short'] );
        update_post_meta( $id, '_ctp_project_features', $p['features'] );
        if ( ! empty( $p['stack'] ) ) { update_post_meta( $id, '_ctp_project_stack', $p['stack'] ); }
        foreach ( (array) $p['videos'] as $slot => $v ) {
            if ( ! isset( $slots[ $slot ] ) ) { continue; }
            $att = ctp_restore_media( $v[0], $log );
            if ( $att ) { update_post_meta( $id, '_' . $slots[ $slot ]['video_key'], wp_get_attachment_url( $att ) ); }
            update_post_meta( $id, '_' . $slots[ $slot ]['label_key'], $v[1] );
        }
        if ( ! empty( $p['film_label'] ) ) { update_post_meta( $id, '_' . $slots['film']['label_key'], $p['film_label'] ); }
        if ( ! empty( $p['poster'] ) ) { $poster = ctp_restore_media( $p['poster'], $log ); if ( $poster ) { set_post_thumbnail( $id, $poster ); } }
        if ( ! empty( $p['category'] ) ) { wp_set_object_terms( $id, $p['category'], 'ctp_project_category' ); }
        ctp_restore_project_fill( $id, $p, $log );
        $log['created'][] = $p['title'];
    }

    // Contact page.
    if ( ! get_page_by_path( 'contact' ) ) {
        wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Contact', 'post_name' => 'contact', 'post_content' => '' ) );
        $log['created'][] = 'Contact page';
    }
    // Pretty links so member and project pages open.
    if ( '' === (string) get_option( 'permalink_structure' ) ) { update_option( 'permalink_structure', '/%postname%/' ); }
    flush_rewrite_rules();
    $log['missing'] = array_values( array_unique( $log['missing'] ) );
    return $log;
}

function ctp_restore_page() {
    if ( ! current_user_can( 'manage_options' ) ) { return; }
    $log = null;
    if ( isset( $_POST['ctp_restore'] ) && check_admin_referer( 'ctp_restore' ) ) { $log = ctp_restore_run(); }
    $list = function ( $items ) { return $items ? '<ul style="list-style:disc;margin-left:20px">' . implode( '', array_map( function ( $i ) { return '<li>' . esc_html( $i ) . '</li>'; }, $items ) ) . '</ul>' : '<p>' . esc_html__( 'None', 'uncrown-portfolio' ) . '</p>'; };
    ?>
    <div class="wrap">
      <h1><?php esc_html_e( 'Restore site content', 'uncrown-portfolio' ); ?></h1>
      <?php if ( is_wp_error( $log ) ) : ?>
        <div class="notice notice-error"><p><?php echo esc_html( $log->get_error_message() ); ?></p></div>
      <?php elseif ( $log ) : ?>
        <div class="notice notice-success"><p><strong><?php esc_html_e( 'Done.', 'uncrown-portfolio' ); ?></strong> <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'View the site', 'uncrown-portfolio' ); ?></a></p></div>
        <h2><?php esc_html_e( 'Created', 'uncrown-portfolio' ); ?></h2><?php echo $list( $log['created'] ); // phpcs:ignore ?>
        <h2><?php esc_html_e( 'Already there (left unchanged)', 'uncrown-portfolio' ); ?></h2><?php echo $list( $log['kept'] ); // phpcs:ignore ?>
        <h2><?php esc_html_e( 'Filled in (About me, education, certificates, videos and photos)', 'uncrown-portfolio' ); ?></h2><?php echo $list( $log['updated'] ); // phpcs:ignore ?>
        <h2><?php esc_html_e( 'Photos and videos added to the Media Library', 'uncrown-portfolio' ); ?></h2><?php echo $list( $log['media'] ); // phpcs:ignore ?>
        <h2><?php esc_html_e( 'Missing files', 'uncrown-portfolio' ); ?></h2>
        <?php if ( $log['missing'] ) : ?><p><?php esc_html_e( 'These were not found in your uploads folder. Upload them in Media → Add New, then press Restore again: it will connect them.', 'uncrown-portfolio' ); ?></p><?php endif; ?>
        <?php echo $list( $log['missing'] ); // phpcs:ignore ?>
        <h2><?php esc_html_e( 'Placeholders removed', 'uncrown-portfolio' ); ?></h2><?php echo $list( $log['removed'] ); // phpcs:ignore ?>
      <?php endif; ?>
      <p style="max-width:720px"><?php esc_html_e( 'This rebuilds the four team members (with photos, roles, bios and expertise), the five projects (with demo videos, posters, features and categories) and the Contact page. It also fills in each member’s CV About me, education and certificates, and any project video, photos or main image that are still empty. Anything that already exists is left alone, so it is safe to press more than once.', 'uncrown-portfolio' ); ?></p>
      <p style="max-width:720px"><?php esc_html_e( 'Not included, so add them again yourself: each member\'s email, skill levels, career goal and availability, the team email and social links in Customize, and the Opol film video.', 'uncrown-portfolio' ); ?></p>
      <form method="post"><?php wp_nonce_field( 'ctp_restore' ); ?><p><button type="submit" name="ctp_restore" value="1" class="button button-primary button-hero"><?php esc_html_e( 'Restore content', 'uncrown-portfolio' ); ?></button></p></form>
    </div>
    <?php
}
