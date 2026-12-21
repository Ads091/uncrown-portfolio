<?php
/**
 * Page layouts for copies of the Home and Contact pages.
 * A page cloned with Yoast Duplicate Post automatically uses the same layout as the page it was copied from.
 * Any page can also pick a layout under Page → Template: "Homepage layout" or "Contact page layout".
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ctp_page_layouts() {
    return array(
        'ctp-layout-home'    => __( 'Homepage layout', 'uncrown-portfolio' ),
        'ctp-layout-contact' => __( 'Contact page layout', 'uncrown-portfolio' ),
        'ctp-layout-about'   => __( 'About page layout', 'uncrown-portfolio' ),
    );
}

/** Show the layouts in the page editor's Template menu. */
function ctp_register_page_layouts( $templates ) {
    return array_merge( $templates, ctp_page_layouts() );
}
add_filter( 'theme_page_templates', 'ctp_register_page_layouts' );

/** Which layout a page should use: its chosen template, or the layout of the page it was copied from. */
function ctp_page_layout( $page_id = 0 ) {
    $page_id = $page_id ? (int) $page_id : (int) get_queried_object_id();
    if ( ! $page_id || 'page' !== get_post_type( $page_id ) ) { return ''; }
    $chosen = (string) get_page_template_slug( $page_id );
    if ( isset( ctp_page_layouts()[ $chosen ] ) ) { return $chosen; }
    $original = (int) get_post_meta( $page_id, '_dp_original', true );
    for ( $i = 0; $original && $i < 5; $i++ ) {
        if ( $original === (int) get_option( 'page_on_front' ) ) { return 'ctp-layout-home'; }
        if ( 'contact' === get_post_field( 'post_name', $original ) ) { return 'ctp-layout-contact'; }
        if ( 'about-our-team' === get_post_field( 'post_name', $original ) ) { return 'ctp-layout-about'; }
        $original = (int) get_post_meta( $original, '_dp_original', true );
    }
    return '';
}

/** True on the real homepage and on pages that use the homepage layout. */
function ctp_is_home_layout() {
    return is_front_page() || ( is_page() && 'ctp-layout-home' === ctp_page_layout() );
}

function ctp_use_page_layout( $template ) {
    if ( ! is_page() || is_front_page() ) { return $template; }
    $layout = ctp_page_layout();
    if ( 'ctp-layout-home' === $layout ) { return get_template_directory() . '/front-page.php'; }
    if ( 'ctp-layout-contact' === $layout ) { return get_template_directory() . '/page-contact.php'; }
    if ( 'ctp-layout-about' === $layout ) { return get_template_directory() . '/page-about-our-team.php'; }
    return $template;
}
add_filter( 'template_include', 'ctp_use_page_layout', 20 );

/** Keep these copies out of search engines so the site is not listed twice. */
function ctp_layout_copy_noindex() {
    if ( is_page() && ! is_front_page() && ctp_page_layout() && ! in_array( get_post_field( 'post_name', get_queried_object_id() ), array( 'contact', 'about-our-team' ), true ) ) {
        echo '<meta name="robots" content="noindex, follow">' . "\n";
    }
}
add_action( 'wp_head', 'ctp_layout_copy_noindex', 1 );
