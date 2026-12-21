<?php
/**
 * Contact form inbox: every message sent through the Contact page is also saved here,
 * so nothing is lost when email delivery fails. Shown in wp-admin as "Messages".
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ctp_register_messages() {
    register_post_type( 'ctp_message', array(
        'labels' => array(
            'name' => __( 'Messages', 'uncrown-portfolio' ),
            'singular_name' => __( 'Message', 'uncrown-portfolio' ),
            'menu_name' => __( 'Messages', 'uncrown-portfolio' ),
            'all_items' => __( 'All messages', 'uncrown-portfolio' ),
            'edit_item' => __( 'Message', 'uncrown-portfolio' ),
            'search_items' => __( 'Search messages', 'uncrown-portfolio' ),
            'not_found' => __( 'No messages yet. Messages sent from the Contact page appear here.', 'uncrown-portfolio' ),
            'not_found_in_trash' => __( 'No messages in the trash.', 'uncrown-portfolio' ),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'menu_position' => 26,
        'menu_icon' => 'dashicons-email-alt',
        'supports' => array( 'title' ),
        'capability_type' => 'post',
        'capabilities' => array( 'create_posts' => 'do_not_allow' ),
        'map_meta_cap' => true,
    ) );
}
add_action( 'init', 'ctp_register_messages' );

/** Save a contact form message. Returns the message ID. */
function ctp_save_message( $data ) {
    $id = wp_insert_post( array(
        'post_type' => 'ctp_message',
        'post_status' => 'private',
        'post_title' => wp_strip_all_tags( $data['subject'] ),
        'post_content' => $data['message'],
    ), true );
    if ( is_wp_error( $id ) ) { return 0; }
    foreach ( array( 'name', 'email', 'to', 'to_email' ) as $k ) {
        update_post_meta( $id, '_ctp_msg_' . $k, $data[ $k ] );
    }
    update_post_meta( $id, '_ctp_msg_read', '0' );
    return (int) $id;
}

/** Unread count bubble on the Messages menu. */
function ctp_messages_menu_badge() {
    global $menu;
    $unread = get_posts( array( 'post_type' => 'ctp_message', 'post_status' => 'private', 'posts_per_page' => 99, 'fields' => 'ids', 'meta_key' => '_ctp_msg_read', 'meta_value' => '0', 'no_found_rows' => true ) );
    $n = count( $unread );
    if ( ! $n || ! is_array( $menu ) ) { return; }
    foreach ( $menu as $i => $item ) {
        if ( isset( $item[2] ) && 'edit.php?post_type=ctp_message' === $item[2] ) {
            $menu[ $i ][0] .= ' <span class="awaiting-mod count-' . $n . '"><span class="pending-count">' . $n . '</span></span>';
        }
    }
}
add_action( 'admin_menu', 'ctp_messages_menu_badge', 99 );

/** List columns. */
function ctp_message_columns( $cols ) {
    return array(
        'cb' => $cols['cb'],
        'title' => __( 'Subject', 'uncrown-portfolio' ),
        'ctp_from' => __( 'From', 'uncrown-portfolio' ),
        'ctp_to' => __( 'Sent to', 'uncrown-portfolio' ),
        'ctp_mail' => __( 'Email', 'uncrown-portfolio' ),
        'date' => __( 'Received', 'uncrown-portfolio' ),
    );
}
add_filter( 'manage_ctp_message_posts_columns', 'ctp_message_columns' );

function ctp_message_column( $col, $id ) {
    if ( 'ctp_from' === $col ) {
        $unread = '0' === get_post_meta( $id, '_ctp_msg_read', true );
        echo ( $unread ? '<strong>' : '' ) . esc_html( get_post_meta( $id, '_ctp_msg_name', true ) ) . ( $unread ? '</strong> <span style="display:inline-block;padding:1px 7px;border-radius:9px;background:#d63638;color:#fff;font-size:11px">' . esc_html__( 'New', 'uncrown-portfolio' ) . '</span>' : '' );
        echo '<br><a href="mailto:' . esc_attr( get_post_meta( $id, '_ctp_msg_email', true ) ) . '">' . esc_html( get_post_meta( $id, '_ctp_msg_email', true ) ) . '</a>';
    } elseif ( 'ctp_to' === $col ) {
        echo esc_html( get_post_meta( $id, '_ctp_msg_to', true ) );
    } elseif ( 'ctp_mail' === $col ) {
        $sent = get_post_meta( $id, '_ctp_msg_sent', true );
        echo '1' === $sent ? '<span style="color:#008a20">' . esc_html__( 'Sent', 'uncrown-portfolio' ) . '</span>' : '<span style="color:#b32d2e">' . esc_html__( 'Not sent', 'uncrown-portfolio' ) . '</span>';
    }
}
add_action( 'manage_ctp_message_posts_custom_column', 'ctp_message_column', 10, 2 );

/** Remove "Edit" and "Quick Edit" from the row actions; keep View-style open and Trash. */
function ctp_message_row_actions( $actions, $post ) {
    if ( 'ctp_message' !== $post->post_type ) { return $actions; }
    unset( $actions['inline hide-if-no-js'] );
    if ( isset( $actions['edit'] ) ) { $actions['edit'] = '<a href="' . esc_url( get_edit_post_link( $post->ID ) ) . '">' . esc_html__( 'Open', 'uncrown-portfolio' ) . '</a>'; }
    return $actions;
}
add_filter( 'post_row_actions', 'ctp_message_row_actions', 10, 2 );

/** The message screen: read-only details with a Reply button. Opening it marks the message as read. */
function ctp_message_boxes() {
    remove_meta_box( 'submitdiv', 'ctp_message', 'side' );
    remove_meta_box( 'slugdiv', 'ctp_message', 'normal' );
    add_meta_box( 'ctp_message_view', __( 'Message', 'uncrown-portfolio' ), 'ctp_message_view_html', 'ctp_message', 'normal', 'high' );
    add_meta_box( 'ctp_message_actions', __( 'Actions', 'uncrown-portfolio' ), 'ctp_message_actions_html', 'ctp_message', 'side', 'high' );
}
add_action( 'add_meta_boxes_ctp_message', 'ctp_message_boxes' );

function ctp_message_view_html( $post ) {
    update_post_meta( $post->ID, '_ctp_msg_read', '1' );
    $email = get_post_meta( $post->ID, '_ctp_msg_email', true );
    $rows = array(
        __( 'From', 'uncrown-portfolio' ) => esc_html( get_post_meta( $post->ID, '_ctp_msg_name', true ) ),
        __( 'Email', 'uncrown-portfolio' ) => '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>',
        __( 'Sent to', 'uncrown-portfolio' ) => esc_html( get_post_meta( $post->ID, '_ctp_msg_to', true ) ),
        __( 'Received', 'uncrown-portfolio' ) => esc_html( get_the_date( 'F j, Y g:i a', $post ) ),
    );
    echo '<table class="form-table" role="presentation"><tbody>';
    foreach ( $rows as $label => $value ) { echo '<tr><th scope="row" style="width:110px;padding:8px 10px 8px 0">' . esc_html( $label ) . '</th><td style="padding:8px 10px">' . $value . '</td></tr>'; } // phpcs:ignore
    echo '</tbody></table>';
    echo '<div style="margin-top:12px;padding:16px 18px;border:1px solid #dcdcde;border-radius:8px;background:#f6f7f7;font-size:14px;line-height:1.6;white-space:pre-wrap">' . esc_html( $post->post_content ) . '</div>';
}

function ctp_message_actions_html( $post ) {
    $email = get_post_meta( $post->ID, '_ctp_msg_email', true );
    $subject = 'Re: ' . $post->post_title;
    echo '<p><a class="button button-primary button-large" style="width:100%;text-align:center" href="mailto:' . esc_attr( $email ) . '?subject=' . rawurlencode( $subject ) . '">' . esc_html__( 'Reply by email', 'uncrown-portfolio' ) . '</a></p>';
    $sent = get_post_meta( $post->ID, '_ctp_msg_sent', true );
    echo '<p style="margin:10px 0 0;color:#50575e">' . ( '1' === $sent ? esc_html__( 'A copy was emailed to the team inbox.', 'uncrown-portfolio' ) : esc_html__( 'The email copy could not be sent. Set up WP Mail SMTP so messages also reach Gmail.', 'uncrown-portfolio' ) ) . '</p>';
    echo '<p style="margin:14px 0 0"><a class="submitdelete" style="color:#b32d2e" href="' . esc_url( get_delete_post_link( $post->ID ) ) . '">' . esc_html__( 'Move to Trash', 'uncrown-portfolio' ) . '</a></p>';
}

/** Hide the title box on the message screen (the subject shows as the page heading). */
function ctp_message_admin_css() {
    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    if ( $screen && 'ctp_message' === $screen->post_type ) {
        echo '<style>#titlediv,.page-title-action{display:none}</style>';
    }
}
add_action( 'admin_head', 'ctp_message_admin_css' );

function ctp_message_screen_title( $title ) {
    global $post;
    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    if ( $screen && 'ctp_message' === $screen->post_type && 'post' === $screen->base && $post ) { return $post->post_title; }
    return $title;
}
add_filter( 'admin_title', 'ctp_message_screen_title' );
