<?php
/** Theme functions for Uncrown Portfolio. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'CTP_VERSION', '1.34.0' );

function ctp_theme_setup() {
    load_theme_textdomain( 'uncrown-portfolio', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'responsive-embeds' );
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'uncrown-portfolio' ),
        'footer'  => __( 'Footer Menu', 'uncrown-portfolio' ),
    ) );
}
add_action( 'after_setup_theme', 'ctp_theme_setup' );

/** Whether the Christmas look is offered in the mode button. */
function ctp_xmas_enabled() {
    return (bool) get_theme_mod( 'ctp_xmas', true );
}

function ctp_enqueue_assets() {
    wp_enqueue_style( 'ctp-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wdth,wght@75..100,400..700&family=Instrument+Serif:ital@0;1&family=Outfit:wght@300..700&display=swap', array(), null );
    wp_enqueue_style( 'ctp-style', get_stylesheet_uri(), array( 'ctp-fonts' ), CTP_VERSION );
    wp_enqueue_script( 'ctp-scenes', get_template_directory_uri() . '/assets/js/scenes.js', array(), CTP_VERSION, true );
    wp_enqueue_script( 'ctp-main', get_template_directory_uri() . '/assets/js/main.js', array( 'ctp-scenes' ), CTP_VERSION, true );
    if ( ctp_xmas_enabled() ) {
        wp_enqueue_script( 'ctp-christmas', get_template_directory_uri() . '/assets/js/christmas.js', array( 'ctp-main' ), CTP_VERSION, true );
    }
    if ( ctp_is_home_layout() && 'flythrough' === ctp_work_style() ) {
        wp_enqueue_script( 'ctp-flythrough', get_template_directory_uri() . '/assets/js/flythrough.js', array(), CTP_VERSION, true );
    }
}
add_action( 'wp_enqueue_scripts', 'ctp_enqueue_assets' );

function ctp_register_team_member_cpt() {
    $labels = array(
        'name' => __( 'Team Members', 'uncrown-portfolio' ),
        'singular_name' => __( 'Team Member', 'uncrown-portfolio' ),
        'add_new_item' => __( 'Add New Team Member', 'uncrown-portfolio' ),
        'edit_item' => __( 'Edit Team Member', 'uncrown-portfolio' ),
        'new_item' => __( 'New Team Member', 'uncrown-portfolio' ),
        'view_item' => __( 'View Team Member', 'uncrown-portfolio' ),
        'search_items' => __( 'Search Team Members', 'uncrown-portfolio' ),
        'not_found' => __( 'No team members found.', 'uncrown-portfolio' ),
        'menu_name' => __( 'Team Members', 'uncrown-portfolio' ),
    );
    register_post_type( 'ctp_member', array(
        'labels' => $labels,
        'public' => true,
        'show_in_rest' => true,
        'has_archive' => false,
        'menu_icon' => 'dashicons-groups',
        'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
        'rewrite' => array( 'slug' => 'team-member' ),
    ) );
}
add_action( 'init', 'ctp_register_team_member_cpt' );

function ctp_add_member_meta_box() {
    add_meta_box( 'ctp_member_details', __( 'Member Details', 'uncrown-portfolio' ), 'ctp_member_meta_box_html', 'ctp_member', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'ctp_add_member_meta_box' );

function ctp_member_meta_box_html( $post ) {
    wp_nonce_field( 'ctp_save_member_details', 'ctp_member_nonce' );
    $role = get_post_meta( $post->ID, '_ctp_member_role', true );
    $skills = get_post_meta( $post->ID, '_ctp_member_skills', true );
    $order = get_post_meta( $post->ID, '_ctp_member_order', true );
    $email = get_post_meta( $post->ID, '_ctp_member_email', true );
    $levels = get_post_meta( $post->ID, '_ctp_member_skill_levels', true );
    ?>
    <p><label for="ctp_member_role"><strong><?php esc_html_e( 'Role / Position', 'uncrown-portfolio' ); ?></strong></label><br><input type="text" id="ctp_member_role" name="ctp_member_role" value="<?php echo esc_attr( $role ); ?>" class="widefat" placeholder="e.g. Project Manager"></p>
    <p><label for="ctp_member_skills"><strong><?php esc_html_e( 'Skills / Specialization', 'uncrown-portfolio' ); ?></strong></label><br><input type="text" id="ctp_member_skills" name="ctp_member_skills" value="<?php echo esc_attr( $skills ); ?>" class="widefat" placeholder="e.g. UI/UX Design, Research, Programming"></p>
    <p><label for="ctp_member_expertise"><strong><?php esc_html_e( 'Expertise cards', 'uncrown-portfolio' ); ?></strong></label><br><textarea id="ctp_member_expertise" name="ctp_member_expertise" class="widefat" rows="6" placeholder="Requirements Gathering: Interviews users to define what the system needs.&#10;ERD &amp; DFD: Maps data and process flow before coding starts.&#10;UML Diagrams: Draws use case and class diagrams for the developers."><?php echo esc_textarea( get_post_meta( $post->ID, '_ctp_member_expertise', true ) ); ?></textarea><span class="description"><?php esc_html_e( 'One per line as Title: short description. Shown as icon cards in the Expertise section and on this member’s profile; the titles also appear as tags on the member card. An icon is picked from the title.', 'uncrown-portfolio' ); ?></span></p>
    <p><label for="ctp_member_skill_levels"><strong><?php esc_html_e( 'Skill levels for the charts (0–100)', 'uncrown-portfolio' ); ?></strong></label><br><textarea id="ctp_member_skill_levels" name="ctp_member_skill_levels" class="widefat" rows="6" placeholder="Java: 80&#10;HTML: 95&#10;CSS: 90&#10;JavaScript: 75&#10;PHP: 70"><?php echo esc_textarea( $levels ); ?></textarea><span class="description"><?php esc_html_e( 'One skill per line as Name: level. Shown as bars on this member’s profile and combined into the Team skills chart on the homepage. Leave empty to hide.', 'uncrown-portfolio' ); ?></span></p>
    <p><label for="ctp_member_goal"><strong><?php esc_html_e( 'Aiming for (career goal)', 'uncrown-portfolio' ); ?></strong></label><br><input type="text" id="ctp_member_goal" name="ctp_member_goal" value="<?php echo esc_attr( get_post_meta( $post->ID, '_ctp_member_goal', true ) ); ?>" class="widefat" placeholder="e.g. Cloud Engineer"><span class="description"><?php esc_html_e( 'The job this member is working towards. Shown on the profile and the team card.', 'uncrown-portfolio' ); ?></span></p>
    <p><label for="ctp_member_about"><strong><?php esc_html_e( 'About me (CV)', 'uncrown-portfolio' ); ?></strong></label><br><textarea id="ctp_member_about" name="ctp_member_about" class="widefat" rows="4" placeholder="I am a motivated and hardworking BSIT student who enjoys learning new technologies and solving problems. …"><?php echo esc_textarea( get_post_meta( $post->ID, '_ctp_member_about', true ) ); ?></textarea><span class="description"><?php esc_html_e( 'The About me from the member’s CV, shown on the profile page. Leave empty to use the main editor text instead. The excerpt is only for the homepage team card.', 'uncrown-portfolio' ); ?></span></p>
    <p><label for="ctp_member_education"><strong><?php esc_html_e( 'Education', 'uncrown-portfolio' ); ?></strong></label><br><textarea id="ctp_member_education" name="ctp_member_education" class="widefat" rows="5" placeholder="Present | Opol Community College | BS Information Technology&#10;2022–2023 | Molugan National High School | Senior High School&#10;2016–2017 | Taytay Elementary School | Elementary"><?php echo esc_textarea( get_post_meta( $post->ID, '_ctp_member_education', true ) ); ?></textarea><span class="description"><?php esc_html_e( 'One school per line as Years | School | Level, newest first. Shown as a timeline on the profile. Leave empty to hide.', 'uncrown-portfolio' ); ?></span></p>
    <p><label for="ctp_member_certs"><strong><?php esc_html_e( 'Certificates & achievements', 'uncrown-portfolio' ); ?></strong></label><br><textarea id="ctp_member_certs" name="ctp_member_certs" class="widefat" rows="4" placeholder="Certificate of Presentation | Research paper title | ITRC ONE 2026, Opol Community College | December 18, 2026 | https://…/certificate.jpg"><?php echo esc_textarea( get_post_meta( $post->ID, '_ctp_member_certs', true ) ); ?></textarea><span class="description"><?php esc_html_e( 'One per line as Type | Title | Event or issuer | Date | Image. The image is optional: upload the photo in Media, then paste its File URL (or its ID). Leave empty to hide.', 'uncrown-portfolio' ); ?></span></p>
    <p><strong><?php esc_html_e( 'Open to', 'uncrown-portfolio' ); ?></strong><br><?php $ctp_open = ctp_member_open( $post->ID ); foreach ( ctp_open_options() as $key => $label ) : ?><label style="display:inline-block;margin:6px 16px 0 0"><input type="checkbox" name="ctp_member_open[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( isset( $ctp_open[ $key ] ) ); ?>> <?php echo esc_html( $label ); ?></label><?php endforeach; ?><br><span class="description"><?php esc_html_e( 'Ticked items show as availability badges on the profile, team card and contact form. Untick everything to hide them.', 'uncrown-portfolio' ); ?></span></p>
    <p><label for="ctp_member_order"><strong><?php esc_html_e( 'Display order', 'uncrown-portfolio' ); ?></strong></label><br><input type="number" min="1" id="ctp_member_order" name="ctp_member_order" value="<?php echo esc_attr( $order ); ?>" style="width:100px"></p>
    <p><label for="ctp_member_email"><strong><?php esc_html_e( 'Contact email (private)', 'uncrown-portfolio' ); ?></strong></label><br><input type="email" id="ctp_member_email" name="ctp_member_email" value="<?php echo esc_attr( $email ); ?>" class="widefat" placeholder="member@example.com"><span class="description"><?php esc_html_e( 'Used only to route contact form messages. This address is never displayed publicly.', 'uncrown-portfolio' ); ?></span></p>
    <p class="description"><?php esc_html_e( 'Use the Featured image box to add this member’s photo. The excerpt is the short bio on the homepage team card. The main editor text is the About me on the profile page.', 'uncrown-portfolio' ); ?></p>
    <?php
}

function ctp_save_member_details( $post_id ) {
    if ( ! isset( $_POST['ctp_member_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ctp_member_nonce'] ) ), 'ctp_save_member_details' ) ) { return; }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
    if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
    if ( get_post_type( $post_id ) !== 'ctp_member' ) { return; }
    $fields = array(
        'ctp_member_role' => '_ctp_member_role',
        'ctp_member_skills' => '_ctp_member_skills',
        'ctp_member_order' => '_ctp_member_order',
        'ctp_member_email' => '_ctp_member_email',
        'ctp_member_goal' => '_ctp_member_goal',
    );
    // Open to: only known keys are kept; no boxes ticked means none.
    $open = ( isset( $_POST['ctp_member_open'] ) && is_array( $_POST['ctp_member_open'] ) ) ? array_map( 'sanitize_key', wp_unslash( $_POST['ctp_member_open'] ) ) : array();
    update_post_meta( $post_id, '_ctp_member_open', implode( ',', array_values( array_intersect( array_keys( ctp_open_options() ), $open ) ) ) );
    foreach ( $fields as $input => $meta_key ) {
        if ( isset( $_POST[ $input ] ) && is_scalar( $_POST[ $input ] ) ) {
            if ( 'ctp_member_order' === $input ) {
                $value = absint( $_POST[ $input ] );
            } elseif ( 'ctp_member_email' === $input ) {
                $value = sanitize_email( wp_unslash( $_POST[ $input ] ) );
            } else {
                $value = sanitize_text_field( wp_unslash( $_POST[ $input ] ) );
            }
            update_post_meta( $post_id, $meta_key, $value );
        }
    }
    foreach ( array( 'ctp_member_education' => '_ctp_member_education', 'ctp_member_certs' => '_ctp_member_certs', 'ctp_member_about' => '_ctp_member_about' ) as $input => $meta_key ) {
        if ( isset( $_POST[ $input ] ) && is_scalar( $_POST[ $input ] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input ] ) ) );
        }
    }
    if ( isset( $_POST['ctp_member_expertise'] ) && is_scalar( $_POST['ctp_member_expertise'] ) ) {
        update_post_meta( $post_id, '_ctp_member_expertise', sanitize_textarea_field( wp_unslash( $_POST['ctp_member_expertise'] ) ) );
    }
    if ( isset( $_POST['ctp_member_skill_levels'] ) && is_scalar( $_POST['ctp_member_skill_levels'] ) ) {
        $clean = array();
        foreach ( ctp_parse_skill_levels( sanitize_textarea_field( wp_unslash( $_POST['ctp_member_skill_levels'] ) ) ) as $name => $level ) {
            $clean[] = $name . ': ' . $level;
        }
        update_post_meta( $post_id, '_ctp_member_skill_levels', implode( "\n", $clean ) );
    }
}
add_action( 'save_post', 'ctp_save_member_details' );

function ctp_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'ctp_homepage', array( 'title' => __( 'Uncrown Homepage', 'uncrown-portfolio' ), 'priority' => 30 ) );
    $settings = array(
        'ctp_brand_name' => array( 'label' => 'Team name (header, footer and browser tab)', 'default' => 'Uncrown' ),
        'ctp_eyebrow' => array( 'label' => 'Hero label (leave empty to show the team name)', 'default' => '' ),
        'ctp_hero_title' => array( 'label' => 'Hero headline', 'default' => 'Earn every crown.' ),
        'ctp_hero_description' => array( 'label' => 'Hero description', 'default' => 'We are Uncrown, a team that treats every title as something to earn. Meet the people, see the process and explore the work.' ),
        'ctp_about_title' => array( 'label' => 'About us headline', 'default' => 'No titles. Only the work.' ),
        'ctp_about_text' => array( 'label' => 'About us text', 'default' => 'Uncrown is a team of BSIT students who build systems for real people: a hardware store, a campus election and a barangay. We do not lean on titles. We earn trust by listening first and shipping work that holds up.', 'type' => 'textarea' ),
        'ctp_about_mission' => array( 'label' => 'Mission (leave empty to hide)', 'default' => 'Build software that solves a real problem for the people who use it every day.', 'type' => 'textarea' ),
        'ctp_about_vision' => array( 'label' => 'Vision (leave empty to hide)', 'default' => 'Be the team people trust to turn a messy process into a system that simply works.', 'type' => 'textarea' ),
        'ctp_about_values' => array( 'label' => 'Values (leave empty to hide)', 'default' => 'Listen first. Keep it simple. Test with real users. Finish what we start.', 'type' => 'textarea' ),
        'ctp_project_title' => array( 'label' => 'Work section headline', 'default' => 'Things we have made.' ),
        'ctp_project_description' => array( 'label' => 'Work section description', 'default' => 'Every system we built, from the first screen to the finished product. Keep scrolling.' ),
        'ctp_contact_email' => array( 'label' => 'Contact email', 'default' => get_option( 'admin_email' ) ),
    );
    foreach ( $settings as $id => $args ) {
        $wp_customize->add_setting( $id, array( 'default' => $args['default'], 'sanitize_callback' => ( 'ctp_contact_email' === $id ) ? 'sanitize_email' : ( isset( $args['type'] ) && 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' ) ) );
        $wp_customize->add_control( $id, array( 'label' => $args['label'], 'section' => 'ctp_homepage', 'type' => ( 'ctp_contact_email' === $id ) ? 'email' : ( isset( $args['type'] ) ? $args['type'] : 'text' ), 'description' => ( 'ctp_contact_email' === $id ) ? __( 'Team inbox for contact form inquiries. Individual member addresses are managed under Team Members.', 'uncrown-portfolio' ) : '' ) );
    }

    // Cinematic hero background video.
    $wp_customize->add_setting( 'ctp_hero_video', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'ctp_hero_video', array(
        'label' => __( 'Hero background video', 'uncrown-portfolio' ),
        'description' => __( 'Optional. Short silent MP4 (5–15 s, under ~8 MB). With the scroll intro on, it plays behind the first scene; otherwise it loops behind the simple hero.', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'mime_type' => 'video',
    ) ) );
    $wp_customize->add_setting( 'ctp_hero_poster', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'ctp_hero_poster', array(
        'label' => __( 'Hero video still image', 'uncrown-portfolio' ),
        'description' => __( 'Shown while the video loads, and instead of it for visitors who reduce motion or save data.', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'mime_type' => 'image',
    ) ) );
    // Cinematic scroll story.
    // Social links (leave empty to hide).
    $wp_customize->add_section( 'ctp_social', array( 'title' => __( 'Uncrown Social Links', 'uncrown-portfolio' ), 'priority' => 31, 'description' => __( 'Paste the full address of each profile. Empty ones are hidden.', 'uncrown-portfolio' ) ) );
    foreach ( ctp_social_networks() as $key => $net ) {
        $wp_customize->add_setting( 'ctp_social_' . $key, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
        $wp_customize->add_control( 'ctp_social_' . $key, array( 'label' => $net['label'], 'section' => 'ctp_social', 'type' => 'url', 'input_attrs' => array( 'placeholder' => $net['placeholder'] ) ) );
    }
    $wp_customize->add_setting( 'ctp_work_style', array( 'default' => 'flythrough', 'sanitize_callback' => 'ctp_sanitize_work_style' ) );
    $wp_customize->add_control( 'ctp_work_style', array(
        'label' => __( 'Work section style', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'type' => 'select',
        'choices' => array(
            'flythrough' => __( 'Fly-through: glass project cards in gold particles', 'uncrown-portfolio' ),
            'chapters' => __( 'Chapters: one project after another (previous design)', 'uncrown-portfolio' ),
        ),
    ) );
    $wp_customize->add_setting( 'ctp_flythrough_sub', array( 'default' => 'built to be used.', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'ctp_flythrough_sub', array(
        'label' => __( 'Fly-through: line under the big title', 'uncrown-portfolio' ),
        'description' => __( 'The big title is the number of projects, like FIVE PROJECTS.', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'type' => 'text',
    ) );
    $wp_customize->add_setting( 'ctp_home_hero', array( 'default' => 'spotlight', 'sanitize_callback' => 'ctp_sanitize_home_hero' ) );
    $wp_customize->add_control( 'ctp_home_hero', array(
        'label' => __( 'Top of the homepage', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'type' => 'select',
        'choices' => array(
            'spotlight' => __( 'Spotlight hero (logo in the middle with labels)', 'uncrown-portfolio' ),
            'film' => __( 'Cinematic intro film', 'uncrown-portfolio' ),
            'classic' => __( 'Simple hero', 'uncrown-portfolio' ),
        ),
    ) );
    $wp_customize->add_setting( 'ctp_hero_callouts', array( 'default' => ctp_default_hero_callouts(), 'sanitize_callback' => 'sanitize_textarea_field' ) );
    $wp_customize->add_control( 'ctp_hero_callouts', array(
        'label' => __( 'Spotlight hero labels', 'uncrown-portfolio' ),
        'description' => __( 'Up to four lines, written as Title | small text. They sit around the logo: top left, top right, right, bottom left.', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'type' => 'textarea',
    ) );
    $wp_customize->add_setting( 'ctp_intro_style', array( 'default' => 'random', 'sanitize_callback' => 'ctp_sanitize_intro_style' ) );
    $wp_customize->add_control( 'ctp_intro_style', array(
        'label' => __( 'Intro style (scenes 1–5 before the spotlight hero)', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'type' => 'select',
        'choices' => array(
            'random' => __( 'Mix it up: a different style each visit', 'uncrown-portfolio' ),
            'dark' => __( 'A: dark with gold line drawings, curtain lifts', 'uncrown-portfolio' ),
            'colour' => __( 'B: colour wipes with big type, circle opens', 'uncrown-portfolio' ),
            'mix' => __( 'C: colour wipes with line drawings, circle opens', 'uncrown-portfolio' ),
        ),
    ) );
    $wp_customize->add_setting( 'ctp_intro_seconds', array( 'default' => 3, 'sanitize_callback' => 'ctp_sanitize_intro_seconds' ) );
    $wp_customize->add_control( 'ctp_intro_seconds', array(
        'label' => __( 'Seconds per intro scene', 'uncrown-portfolio' ),
        'description' => __( 'How long each of scenes 1–5 stays before the next one (2 to 10).', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'type' => 'number',
        'input_attrs' => array( 'min' => 2, 'max' => 10, 'step' => 0.5 ),
    ) );
    $wp_customize->add_setting( 'ctp_xmas', array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );
    $wp_customize->add_control( 'ctp_xmas', array(
        'label' => __( 'Christmas mode', 'uncrown-portfolio' ),
        'description' => __( 'Adds a third look to the mode button (Dark → Light → Christmas): falling snow, Christmas lights, a Santa hat on the logo and a holiday greeting. Untick it after the holidays.', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'type' => 'checkbox',
    ) );
    $wp_customize->add_setting( 'ctp_intro_play', array( 'default' => 'session', 'sanitize_callback' => 'ctp_sanitize_intro_play' ) );
    $wp_customize->add_control( 'ctp_intro_play', array(
        'label' => __( 'When the intro plays', 'uncrown-portfolio' ),
        'section' => 'ctp_homepage',
        'type' => 'select',
        'choices' => array(
            'session' => __( 'Once per visit (recommended)', 'uncrown-portfolio' ),
            'always' => __( 'Every time the homepage opens', 'uncrown-portfolio' ),
            'button' => __( 'Only when someone presses Play intro', 'uncrown-portfolio' ),
            'off' => __( 'Never (hide the Play intro button too)', 'uncrown-portfolio' ),
        ),
    ) );
    $wp_customize->add_setting( 'ctp_story_autoplay', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    $wp_customize->add_control( 'ctp_story_autoplay', array( 'label' => __( 'Play the intro when the homepage opens (scenes 1–6 play on their own, then stop on the final scene). Untick to always open on the final scene.', 'uncrown-portfolio' ), 'section' => 'ctp_homepage', 'type' => 'checkbox' ) );
    $wp_customize->add_setting( 'ctp_story_off', array( 'default' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    $wp_customize->add_control( 'ctp_story_off', array( 'label' => __( 'Turn off the cinematic scroll intro (show the simple hero instead)', 'uncrown-portfolio' ), 'section' => 'ctp_homepage', 'type' => 'checkbox' ) );
    foreach ( ctp_story_chapters( true ) as $n => $chapter ) {
        $wp_customize->add_setting( 'ctp_story_line_' . ( $n + 1 ), array( 'default' => $chapter['line'], 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( 'ctp_story_line_' . ( $n + 1 ), array( 'label' => sprintf( __( 'Scroll intro — scene %d headline', 'uncrown-portfolio' ), $n + 1 ), 'section' => 'ctp_homepage', 'type' => 'text' ) );
    }
    $wp_customize->add_setting( 'ctp_hero_video_off', array( 'default' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    $wp_customize->add_control( 'ctp_hero_video_off', array( 'label' => __( 'Turn off the hero video (use the animated signal lines only)', 'uncrown-portfolio' ), 'section' => 'ctp_homepage', 'type' => 'checkbox' ) );
}
add_action( 'customize_register', 'ctp_customize_register' );

function ctp_get_option( $key, $default = '' ) {
    return get_theme_mod( $key, $default );
}

/** Which hero the homepage opens with: spotlight, film or classic. */
function ctp_sanitize_home_hero( $value ) {
    return in_array( $value, array( 'spotlight', 'film', 'classic' ), true ) ? $value : 'spotlight';
}
function ctp_home_hero_mode() {
    $mode = ctp_sanitize_home_hero( ctp_get_option( 'ctp_home_hero', 'spotlight' ) );
    if ( 'film' === $mode && ctp_get_option( 'ctp_story_off', false ) ) { $mode = 'classic'; }
    return $mode;
}

function ctp_sanitize_intro_style( $value ) {
    return in_array( $value, array( 'random', 'dark', 'colour', 'mix' ), true ) ? $value : 'random';
}
function ctp_sanitize_intro_play( $value ) {
    return in_array( $value, array( 'session', 'always', 'button', 'off' ), true ) ? $value : 'session';
}
function ctp_sanitize_intro_seconds( $value ) {
    $value = (float) $value;
    return $value < 2 ? 2 : ( $value > 10 ? 10 : $value );
}
function ctp_intro_play_mode() {
    return ctp_sanitize_intro_play( ctp_get_option( 'ctp_intro_play', 'session' ) );
}

function ctp_default_hero_callouts() {
    return "Four roles | One team, no titles\nWeb · Mobile · IoT | and one infomercial film\nLive demos | for every project\nBuilt to be used | by stores, schools, barangays";
}

/** Spotlight hero labels as [ [title, sub], ... ], at most four. */
function ctp_hero_callouts() {
    $raw = (string) ctp_get_option( 'ctp_hero_callouts', ctp_default_hero_callouts() );
    $out = array();
    foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
        $line = trim( $line );
        if ( '' === $line ) { continue; }
        $parts = array_map( 'trim', explode( '|', $line, 2 ) );
        $out[] = array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
        if ( count( $out ) >= 4 ) { break; }
    }
    return $out;
}

/** Headline with the last word set in the serif accent. */
function ctp_hero_title_html( $text ) {
    $words = preg_split( '/\s+/', trim( (string) $text ) );
    if ( count( $words ) < 2 ) { return esc_html( implode( ' ', $words ) ); }
    $last = array_pop( $words );
    return esc_html( implode( ' ', $words ) ) . ' <em class="spot-accent">' . esc_html( $last ) . '</em>';
}

function ctp_default_content_setup() {
    if ( get_option( 'ctp_default_content_created' ) ) { return; }
    $pages = array(
        'Home' => array( 'slug' => 'home', 'content' => '' ),
        'About Our Team' => array( 'slug' => 'about-our-team', 'content' => '<!-- wp:paragraph --><p>Introduce your team, your academic program, and the shared goals that brought you together.</p><!-- /wp:paragraph -->' ),
        'Contact' => array( 'slug' => 'contact', 'content' => '<!-- wp:paragraph --><p>Add your team’s official contact information here.</p><!-- /wp:paragraph -->' ),
    );
    $home_id = 0;
    foreach ( $pages as $title => $data ) {
        $existing = get_page_by_path( $data['slug'] );
        if ( $existing ) { $page_id = $existing->ID; }
        else {
            $page_id = wp_insert_post( array( 'post_title' => $title, 'post_name' => $data['slug'], 'post_content' => $data['content'], 'post_status' => 'publish', 'post_type' => 'page' ) );
        }
        if ( 'Home' === $title && ! is_wp_error( $page_id ) ) { $home_id = (int) $page_id; }
    }
    if ( $home_id ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_id );
    }
    $sample_members = array(
        array( 'Member 1', 'Team Leader / Project Manager', 1 ),
        array( 'Member 2', 'Research and Documentation', 2 ),
        array( 'Member 3', 'Design and Development', 3 ),
        array( 'Member 4', 'Testing and Quality Assurance', 4 ),
    );
    foreach ( $sample_members as $member ) {
        $existing = get_page_by_title( $member[0], OBJECT, 'ctp_member' );
        if ( ! $existing ) {
            $member_id = wp_insert_post( array( 'post_type' => 'ctp_member', 'post_status' => 'publish', 'post_title' => $member[0], 'post_excerpt' => 'Replace this text with a short introduction describing this team member’s background and contribution.' ) );
            if ( $member_id && ! is_wp_error( $member_id ) ) {
                update_post_meta( $member_id, '_ctp_member_role', $member[1] );
                update_post_meta( $member_id, '_ctp_member_order', $member[2] );
            }
        }
    }
    update_option( 'ctp_default_content_created', 1 );
}
add_action( 'after_switch_theme', 'ctp_default_content_setup' );

function ctp_member_query() {
    return new WP_Query( array(
        'post_type' => 'ctp_member',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_key' => '_ctp_member_order',
        'orderby' => array( 'meta_value_num' => 'ASC', 'date' => 'ASC' ),
    ) );
}

/** Register the portfolio project content type and its filterable categories. */
function ctp_register_project_content() {
    register_post_type( 'ctp_project', array(
        'labels' => array(
            'name' => __( 'Projects', 'uncrown-portfolio' ),
            'singular_name' => __( 'Project', 'uncrown-portfolio' ),
            'add_new_item' => __( 'Add New Project', 'uncrown-portfolio' ),
            'edit_item' => __( 'Edit Project', 'uncrown-portfolio' ),
            'view_item' => __( 'View Project', 'uncrown-portfolio' ),
            'search_items' => __( 'Search Projects', 'uncrown-portfolio' ),
            'not_found' => __( 'No projects found.', 'uncrown-portfolio' ),
            'menu_name' => __( 'Projects', 'uncrown-portfolio' ),
        ),
        'public' => true,
        'show_in_rest' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
        'rewrite' => array( 'slug' => 'projects' ),
    ) );

    register_taxonomy( 'ctp_project_category', 'ctp_project', array(
        'labels' => array(
            'name' => __( 'Project Categories', 'uncrown-portfolio' ),
            'singular_name' => __( 'Project Category', 'uncrown-portfolio' ),
            'add_new_item' => __( 'Add Project Category', 'uncrown-portfolio' ),
        ),
        'public' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => array( 'slug' => 'project-category' ),
    ) );
}
add_action( 'init', 'ctp_register_project_content', 11 );

/** Add project details used by the project cards and single-project page. */
function ctp_add_project_meta_box() {
    add_meta_box( 'ctp_project_details', __( 'Project Details', 'uncrown-portfolio' ), 'ctp_project_meta_box_html', 'ctp_project', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'ctp_add_project_meta_box' );

function ctp_project_meta_box_html( $post ) {
    wp_nonce_field( 'ctp_save_project_details', 'ctp_project_nonce' );
    $year = get_post_meta( $post->ID, '_ctp_project_year', true );
    $url = get_post_meta( $post->ID, '_ctp_project_url', true );
    $video = get_post_meta( $post->ID, '_ctp_project_video', true );
    $stack = get_post_meta( $post->ID, '_ctp_project_stack', true );
    $features = get_post_meta( $post->ID, '_ctp_project_features', true );
    ?>
    <p><label for="ctp_project_year"><strong><?php esc_html_e( 'Year', 'uncrown-portfolio' ); ?></strong></label><br><input class="widefat" type="text" id="ctp_project_year" name="ctp_project_year" value="<?php echo esc_attr( $year ); ?>" placeholder="2026"></p>
    <p><label for="ctp_project_short"><strong><?php esc_html_e( 'Short name (optional)', 'uncrown-portfolio' ); ?></strong></label><br><input class="widefat" type="text" id="ctp_project_short" name="ctp_project_short" value="<?php echo esc_attr( get_post_meta( $post->ID, '_ctp_project_short', true ) ); ?>" placeholder="e.g. 5C Electrical"><span class="description"><?php esc_html_e( 'Shown on the big glass card in the fly-through Work section. Leave empty to use the full title.', 'uncrown-portfolio' ); ?></span></p>
    <p><label for="ctp_project_url"><strong><?php esc_html_e( 'External project link (optional)', 'uncrown-portfolio' ); ?></strong></label><br><input class="widefat" type="url" id="ctp_project_url" name="ctp_project_url" value="<?php echo esc_url( $url ); ?>" placeholder="https://"></p>
    <hr>
    <p class="description"><?php esc_html_e( 'App screens: add up to three short, silent MP4 recordings. Each one appears in a matching device frame (browser, tablet, phone) on the project page. For the labels, write "Title: one-sentence description".', 'uncrown-portfolio' ); ?></p>
    <?php foreach ( ctp_project_platform_slots() as $slot => $info ) : $v = get_post_meta( $post->ID, '_' . $info['video_key'], true ); $l = get_post_meta( $post->ID, '_' . $info['label_key'], true ); ?>
    <p><label for="<?php echo esc_attr( $info['video_key'] ); ?>"><strong><?php echo esc_html( $info['name'] ); ?></strong></label><br>
      <input class="widefat" type="url" id="<?php echo esc_attr( $info['video_key'] ); ?>" name="<?php echo esc_attr( $info['video_key'] ); ?>" value="<?php echo esc_url( $v ); ?>" placeholder="https://…/video.mp4">
      <button type="button" class="button ctp-pick-video" data-target="<?php echo esc_attr( $info['video_key'] ); ?>" style="margin:6px 0"><?php esc_html_e( 'Choose from Media Library', 'uncrown-portfolio' ); ?></button>
      <input class="widefat" type="text" name="<?php echo esc_attr( $info['label_key'] ); ?>" value="<?php echo esc_attr( $l ); ?>" placeholder="<?php echo esc_attr( $info['placeholder'] ); ?>"></p>
    <?php endforeach; ?>
    <p><label for="ctp_project_stack"><strong><?php esc_html_e( 'Built with', 'uncrown-portfolio' ); ?></strong></label><br><input class="widefat" type="text" id="ctp_project_stack" name="ctp_project_stack" value="<?php echo esc_attr( $stack ); ?>" placeholder="PHP, Laravel, MySQL, JavaScript"><span class="description"><?php esc_html_e( 'Comma-separated.', 'uncrown-portfolio' ); ?></span></p>
    <p><label for="ctp_project_features"><strong><?php esc_html_e( 'Key features', 'uncrown-portfolio' ); ?></strong></label><br><textarea class="widefat" rows="7" id="ctp_project_features" name="ctp_project_features" placeholder="Point of sale&#10;Inventory management&#10;Delivery tracking"><?php echo esc_textarea( $features ); ?></textarea><span class="description"><?php esc_html_e( 'One per line. Write "Title: short explanation" to add a description under the title.', 'uncrown-portfolio' ); ?></span></p>
    <p><label for="ctp_project_photos"><strong><?php esc_html_e( 'Device / behind-the-scenes photos (optional)', 'uncrown-portfolio' ); ?></strong></label><br><textarea class="widefat" rows="3" id="ctp_project_photos" name="ctp_project_photos" placeholder="https://…/device-front.jpg | The sensor node with its OLED screen&#10;https://…/inside.jpg | Inside the enclosure"><?php echo esc_textarea( get_post_meta( $post->ID, '_ctp_project_photos', true ) ); ?></textarea><span class="description"><?php esc_html_e( 'One photo per line as Image | caption. Upload the photo in Media, then paste its File URL (or its ID). Shown as a photo gallery on the project page. Leave empty to hide.', 'uncrown-portfolio' ); ?></span></p>
    <?php
}

function ctp_save_project_details( $post_id ) {
    if ( ! isset( $_POST['ctp_project_nonce'] ) || ! is_scalar( $_POST['ctp_project_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ctp_project_nonce'] ) ), 'ctp_save_project_details' ) ) { return; }
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) { return; }
    if ( ! current_user_can( 'edit_post', $post_id ) || 'ctp_project' !== get_post_type( $post_id ) ) { return; }
    if ( isset( $_POST['ctp_project_year'] ) && is_scalar( $_POST['ctp_project_year'] ) ) {
        update_post_meta( $post_id, '_ctp_project_year', sanitize_text_field( wp_unslash( $_POST['ctp_project_year'] ) ) );
    }
    if ( isset( $_POST['ctp_project_url'] ) && is_scalar( $_POST['ctp_project_url'] ) ) {
        update_post_meta( $post_id, '_ctp_project_url', esc_url_raw( wp_unslash( $_POST['ctp_project_url'] ) ) );
    }
    if ( isset( $_POST['ctp_project_short'] ) && is_scalar( $_POST['ctp_project_short'] ) ) {
        update_post_meta( $post_id, '_ctp_project_short', sanitize_text_field( wp_unslash( $_POST['ctp_project_short'] ) ) );
    }
    foreach ( ctp_project_platform_slots() as $info ) {
        if ( isset( $_POST[ $info['video_key'] ] ) && is_scalar( $_POST[ $info['video_key'] ] ) ) {
            update_post_meta( $post_id, '_' . $info['video_key'], esc_url_raw( wp_unslash( $_POST[ $info['video_key'] ] ) ) );
        }
        if ( isset( $_POST[ $info['label_key'] ] ) && is_scalar( $_POST[ $info['label_key'] ] ) ) {
            update_post_meta( $post_id, '_' . $info['label_key'], sanitize_text_field( wp_unslash( $_POST[ $info['label_key'] ] ) ) );
        }
    }
    if ( isset( $_POST['ctp_project_stack'] ) && is_scalar( $_POST['ctp_project_stack'] ) ) {
        update_post_meta( $post_id, '_ctp_project_stack', sanitize_text_field( wp_unslash( $_POST['ctp_project_stack'] ) ) );
    }
    if ( isset( $_POST['ctp_project_photos'] ) && is_scalar( $_POST['ctp_project_photos'] ) ) {
        update_post_meta( $post_id, '_ctp_project_photos', sanitize_textarea_field( wp_unslash( $_POST['ctp_project_photos'] ) ) );
    }
    if ( isset( $_POST['ctp_project_features'] ) && is_scalar( $_POST['ctp_project_features'] ) ) {
        update_post_meta( $post_id, '_ctp_project_features', sanitize_textarea_field( wp_unslash( $_POST['ctp_project_features'] ) ) );
    }
}

/** Media Library picker for the project demo video. */
function ctp_project_admin_scripts( $hook ) {
    if ( ( 'post.php' === $hook || 'post-new.php' === $hook ) && 'ctp_project' === get_post_type() ) {
        wp_enqueue_media();
        wp_enqueue_script( 'ctp-admin-media', get_template_directory_uri() . '/assets/js/admin-media.js', array( 'jquery' ), CTP_VERSION, true );
    }
}
add_action( 'admin_enqueue_scripts', 'ctp_project_admin_scripts' );

/** The three app-screen slots a project can show, each with its own device frame. */
function ctp_project_platform_slots() {
    return array(
        'web' => array( 'name' => __( 'Web app video (browser frame)', 'uncrown-portfolio' ), 'video_key' => 'ctp_project_video', 'label_key' => 'ctp_project_video_label', 'placeholder' => __( 'Web dashboard: Owners track sales, stock and reports in real time.', 'uncrown-portfolio' ), 'device' => 'browser' ),
        'tablet' => array( 'name' => __( 'Tablet app video (tablet frame)', 'uncrown-portfolio' ), 'video_key' => 'ctp_project_tablet', 'label_key' => 'ctp_project_tablet_label', 'placeholder' => __( 'POS tablet app: Cashiers ring up sales and take cash, QR Ph or card.', 'uncrown-portfolio' ), 'device' => 'tablet' ),
        'phone' => array( 'name' => __( 'Phone app video (phone frame)', 'uncrown-portfolio' ), 'video_key' => 'ctp_project_phone', 'label_key' => 'ctp_project_phone_label', 'placeholder' => __( 'Delivery app: Drivers follow the route and capture proof of delivery.', 'uncrown-portfolio' ), 'device' => 'phone' ),
        'film' => array( 'name' => __( 'Film / infomercial video (cinema frame, with sound)', 'uncrown-portfolio' ), 'video_key' => 'ctp_project_film', 'label_key' => 'ctp_project_film_label', 'placeholder' => __( 'Infomercial: A tour of the places, history and people of our town.', 'uncrown-portfolio' ), 'device' => 'cinema' ),
    );
}

/** Platforms that have a video, with title and description split from "Title: description". */
function ctp_project_platforms( $post_id ) {
    $out = array();
    foreach ( ctp_project_platform_slots() as $slot => $info ) {
        $video = esc_url( get_post_meta( $post_id, '_' . $info['video_key'], true ) );
        if ( ! $video ) { continue; }
        $label = (string) get_post_meta( $post_id, '_' . $info['label_key'], true );
        $parts = preg_split( '/\s*:\s*/', $label, 2 );
        $defaults = array( 'web' => __( 'Web app', 'uncrown-portfolio' ), 'tablet' => __( 'Tablet app', 'uncrown-portfolio' ), 'phone' => __( 'Mobile app', 'uncrown-portfolio' ), 'film' => __( 'Film', 'uncrown-portfolio' ) );
        $out[ $slot ] = array( 'video' => $video, 'device' => $info['device'], 'title' => '' !== trim( $parts[0] ) ? $parts[0] : $defaults[ $slot ], 'text' => isset( $parts[1] ) ? $parts[1] : '' );
    }
    return $out;
}

/** Project helpers: main demo video URL, tech stack list and key features (title => description). */
function ctp_project_video( $post_id ) {
    $platforms = ctp_project_platforms( $post_id );
    return $platforms ? reset( $platforms )['video'] : '';
}
function ctp_project_stack( $post_id ) {
    return array_values( array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $post_id, '_ctp_project_stack', true ) ) ) ) );
}
function ctp_project_features( $post_id ) {
    $out = array();
    foreach ( preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $post_id, '_ctp_project_features', true ) ) as $line ) {
        $line = trim( $line, " \t-•*" );
        if ( '' === $line ) { continue; }
        $parts = preg_split( '/\s*:\s*/', $line, 2 );
        $out[] = array( 'title' => $parts[0], 'text' => isset( $parts[1] ) ? $parts[1] : '' );
    }
    return $out;
}
add_action( 'save_post', 'ctp_save_project_details' );

/** Resolve the team inbox, falling back to the WordPress administrator email. */
function ctp_get_team_contact_email() {
    $email = sanitize_email( get_theme_mod( 'ctp_contact_email', get_option( 'admin_email' ) ) );
    if ( ! is_email( $email ) ) {
        $email = sanitize_email( get_option( 'admin_email' ) );
    }
    return is_email( $email ) ? $email : '';
}

/** Route individual inquiries to a published member; otherwise use the team inbox. */
function ctp_get_contact_recipient( $contact_type, $member_id = 0 ) {
    $team_email = ctp_get_team_contact_email();
    if ( 'individual' !== sanitize_text_field( $contact_type ) ) {
        return $team_email;
    }

    $member_id = absint( $member_id );
    $member = $member_id ? get_post( $member_id ) : null;
    if ( $member && isset( $member->post_type, $member->post_status ) && 'ctp_member' === $member->post_type && 'publish' === $member->post_status ) {
        $member_email = sanitize_email( get_post_meta( $member_id, '_ctp_member_email', true ) );
        if ( is_email( $member_email ) ) {
            return $member_email;
        }
    }

    return $team_email;
}

/** Return the editable Contact page URL, or a stable fallback URL. */
function ctp_get_contact_page_url() {
    $contact_page = get_page_by_path( 'contact' );
    return $contact_page ? get_permalink( $contact_page->ID ) : home_url( '/contact/' );
}

/** Render the contact form. Email recipients are resolved only on the server. */
function ctp_render_contact_form() {
    $members = get_posts( array(
        'post_type' => 'ctp_member',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_key' => '_ctp_member_order',
        'orderby' => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ),
    ) );
    $selected_member = ( isset( $_GET['member'] ) && is_scalar( $_GET['member'] ) ) ? absint( wp_unslash( $_GET['member'] ) ) : 0;
    $status = ( isset( $_GET['ctp_contact'] ) && is_scalar( $_GET['ctp_contact'] ) ) ? sanitize_text_field( wp_unslash( $_GET['ctp_contact'] ) ) : '';
    $topics = array( __( 'OJT / Internship', 'uncrown-portfolio' ), __( 'Freelance project', 'uncrown-portfolio' ), __( 'Collaboration', 'uncrown-portfolio' ), __( 'Project idea', 'uncrown-portfolio' ), __( 'Question', 'uncrown-portfolio' ), __( 'Feedback', 'uncrown-portfolio' ) );
    $team_label = sprintf( __( 'The whole %s team', 'uncrown-portfolio' ), ctp_brand_name() );
    ob_start();
    ?>
    <div class="contact-form-wrap" id="contact-form">
        <?php if ( 'sent' === $status ) : ?>
            <div class="form-success" role="status">
                <span class="form-success-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
                <h3><?php esc_html_e( 'Message sent!', 'uncrown-portfolio' ); ?></h3>
                <p><?php esc_html_e( 'Thank you for getting in touch. We will reply to the email address you gave us.', 'uncrown-portfolio' ); ?></p>
                <a class="button button-ghost" href="<?php echo esc_url( remove_query_arg( 'ctp_contact' ) ); ?>#contact-form"><?php esc_html_e( 'Send another message', 'uncrown-portfolio' ); ?></a>
            </div>
        <?php else : ?>
        <?php if ( 'error' === $status ) : ?><div class="form-notice form-notice-error" role="alert"><?php esc_html_e( 'We could not send your message. Please check the fields and try again.', 'uncrown-portfolio' ); ?></div><?php endif; ?>
        <form class="ctp-contact-form composer" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-composer>
            <input type="hidden" name="action" value="ctp_submit_contact">
            <?php wp_nonce_field( 'ctp_submit_contact', 'ctp_contact_nonce' ); ?>
            <input type="hidden" name="contact_type" value="<?php echo $selected_member ? 'individual' : 'team'; ?>" data-contact-type>
            <input type="hidden" name="member_id" value="<?php echo $selected_member ? (int) $selected_member : ''; ?>" data-member-id>

            <fieldset class="composer-step composer-to">
                <legend><span class="step-num">1</span><?php esc_html_e( 'Who is your message for?', 'uncrown-portfolio' ); ?></legend>
                <div class="recipient-list">
                    <label class="recipient is-team">
                        <input type="radio" name="recipient" value="team" <?php checked( ! $selected_member ); ?> data-recipient-name="<?php echo esc_attr( $team_label ); ?>">
                        <span class="recipient-avatar is-crown" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 8l4.5 4L12 5l4.5 7L21 8l-2 10H5z"/></svg></span>
                        <span class="recipient-text"><strong><?php esc_html_e( 'Whole team', 'uncrown-portfolio' ); ?></strong><small><?php esc_html_e( 'Everyone reads it', 'uncrown-portfolio' ); ?></small></span>
                        <span class="recipient-check" aria-hidden="true"></span>
                    </label>
                    <?php foreach ( $members as $member ) :
                        $photo = has_post_thumbnail( $member->ID ) ? get_the_post_thumbnail_url( $member->ID, 'thumbnail' ) : '';
                        $role = (string) get_post_meta( $member->ID, '_ctp_member_role', true );
                        $mname = get_the_title( $member ); ?>
                        <label class="recipient">
                            <input type="radio" name="recipient" value="<?php echo (int) $member->ID; ?>" <?php checked( $selected_member, $member->ID ); ?> data-recipient-name="<?php echo esc_attr( $mname ); ?>">
                            <span class="recipient-avatar" aria-hidden="true"><?php if ( $photo ) : ?><img src="<?php echo esc_url( $photo ); ?>" alt="" loading="lazy"><?php else : echo esc_html( ctp_member_initials( $mname ) ); endif; ?></span>
                            <span class="recipient-text"><strong><?php echo esc_html( $mname ); ?></strong><?php if ( $role ) : ?><small><?php echo esc_html( $role ); ?></small><?php endif; ?><?php echo ctp_open_badge( ctp_member_open( $member->ID ), 'is-mini' ); // phpcs:ignore -- escaped in helper ?></span>
                            <span class="recipient-check" aria-hidden="true"></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <div class="composer-step composer-body">
                <p class="composer-legend"><span class="step-num">2</span><?php esc_html_e( 'Write your message', 'uncrown-portfolio' ); ?></p>
                <p class="composer-to-line"><span><?php esc_html_e( 'To:', 'uncrown-portfolio' ); ?></span> <strong data-to-name><?php echo esc_html( $team_label ); ?></strong></p>
                <div class="form-grid">
                    <div class="form-field float"><input id="ctp_contact_name" name="contact_name" type="text" autocomplete="name" maxlength="120" required placeholder=" "><label for="ctp_contact_name"><?php esc_html_e( 'Your name', 'uncrown-portfolio' ); ?></label></div>
                    <div class="form-field float"><input id="ctp_contact_email" name="contact_email" type="email" autocomplete="email" maxlength="190" required placeholder=" "><label for="ctp_contact_email"><?php esc_html_e( 'Your email address', 'uncrown-portfolio' ); ?></label></div>
                </div>
                <div class="topic-chips" role="group" aria-label="<?php esc_attr_e( 'Pick a topic', 'uncrown-portfolio' ); ?>">
                    <span class="topic-label"><?php esc_html_e( 'Topic:', 'uncrown-portfolio' ); ?></span>
                    <?php foreach ( $topics as $topic ) : ?><button type="button" class="topic-chip" data-topic="<?php echo esc_attr( $topic ); ?>"><?php echo esc_html( $topic ); ?></button><?php endforeach; ?>
                </div>
                <div class="form-field float"><input id="ctp_contact_subject" name="contact_subject" type="text" maxlength="180" required placeholder=" "><label for="ctp_contact_subject"><?php esc_html_e( 'Subject', 'uncrown-portfolio' ); ?></label></div>
                <div class="form-field float"><textarea id="ctp_contact_message" name="contact_message" rows="6" maxlength="5000" required placeholder=" " data-counted></textarea><label for="ctp_contact_message"><?php esc_html_e( 'Your message', 'uncrown-portfolio' ); ?></label><span class="char-count" aria-hidden="true"><span data-count>0</span> / 5000</span></div>
                <div class="ctp-honeypot" aria-hidden="true"><label for="ctp_website"><?php esc_html_e( 'Leave this field empty', 'uncrown-portfolio' ); ?></label><input id="ctp_website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
                <button class="button button-primary composer-send" type="submit"><span data-send-label><?php esc_html_e( 'Send message', 'uncrown-portfolio' ); ?></span><span class="send-plane" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 11.5L21 3l-6.5 18-3.2-7.3z"/><path d="M11.3 13.7L21 3"/></svg></span></button>
                <p class="form-privacy-note"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg><?php esc_html_e( 'Your email is used only to reply to you. Team members’ addresses are never shown.', 'uncrown-portfolio' ); ?></p>
            </div>
        </form>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

function ctp_contact_redirect( $status ) {
    $redirect = wp_get_referer();
    if ( ! $redirect ) {
        $redirect = ctp_get_contact_page_url();
    }
    $redirect = remove_query_arg( 'ctp_contact', $redirect );
    wp_safe_redirect( add_query_arg( 'ctp_contact', $status, $redirect ) . '#contact-form' );
    exit;
}

/** Validate and send contact submissions using WordPress mail configuration. */
function ctp_handle_contact_submission() {
    if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
        ctp_contact_redirect( 'error' );
    }
    if ( ! isset( $_POST['ctp_contact_nonce'] ) || ! is_scalar( $_POST['ctp_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ctp_contact_nonce'] ) ), 'ctp_submit_contact' ) ) {
        ctp_contact_redirect( 'error' );
    }

    $honeypot = ( isset( $_POST['website'] ) && is_scalar( $_POST['website'] ) ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '';
    if ( '' !== $honeypot ) {
        ctp_contact_redirect( 'sent' );
    }

    $contact_type = ( isset( $_POST['contact_type'] ) && is_scalar( $_POST['contact_type'] ) ) ? sanitize_text_field( wp_unslash( $_POST['contact_type'] ) ) : 'team';
    $member_id = ( isset( $_POST['member_id'] ) && is_scalar( $_POST['member_id'] ) ) ? absint( wp_unslash( $_POST['member_id'] ) ) : 0;
    // The recipient cards post "recipient" (team or a member ID); it works even without JavaScript.
    if ( isset( $_POST['recipient'] ) && is_scalar( $_POST['recipient'] ) ) {
        $recipient = sanitize_text_field( wp_unslash( $_POST['recipient'] ) );
        if ( 'team' === $recipient ) { $contact_type = 'team'; $member_id = 0; }
        elseif ( absint( $recipient ) > 0 ) { $contact_type = 'individual'; $member_id = absint( $recipient ); }
    }
    $name = ( isset( $_POST['contact_name'] ) && is_scalar( $_POST['contact_name'] ) ) ? sanitize_text_field( wp_unslash( $_POST['contact_name'] ) ) : '';
    $email = ( isset( $_POST['contact_email'] ) && is_scalar( $_POST['contact_email'] ) ) ? sanitize_email( wp_unslash( $_POST['contact_email'] ) ) : '';
    $subject = ( isset( $_POST['contact_subject'] ) && is_scalar( $_POST['contact_subject'] ) ) ? sanitize_text_field( wp_unslash( $_POST['contact_subject'] ) ) : '';
    $message = ( isset( $_POST['contact_message'] ) && is_scalar( $_POST['contact_message'] ) ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

    if ( ! in_array( $contact_type, array( 'team', 'individual' ), true ) || '' === $name || strlen( $name ) > 120 || ! is_email( $email ) || strlen( $email ) > 190 || '' === $subject || strlen( $subject ) > 180 || '' === $message || strlen( $message ) > 5000 ) {
        ctp_contact_redirect( 'error' );
    }
    if ( 'individual' === $contact_type ) {
        $member = $member_id ? get_post( $member_id ) : null;
        if ( ! $member || 'ctp_member' !== $member->post_type || 'publish' !== $member->post_status ) {
            ctp_contact_redirect( 'error' );
        }
    }

    $recipient = ctp_get_contact_recipient( $contact_type, $member_id );
    if ( ! is_email( $recipient ) ) {
        ctp_contact_redirect( 'error' );
    }

    $member_name = ( 'individual' === $contact_type ) ? get_the_title( $member_id ) : __( 'Entire team', 'uncrown-portfolio' );
    $body = sprintf(
        "New portfolio inquiry\n\nTo: %s\nFrom: %s\nEmail: %s\nSubject: %s\n\nMessage:\n%s\n",
        $member_name,
        $name,
        $email,
        $subject,
        $message
    );
    // Save to wp-admin → Messages first, so the message is kept even if the email fails.
    $saved = ctp_save_message( array( 'name' => $name, 'email' => $email, 'subject' => $subject, 'message' => $message, 'to' => $member_name, 'to_email' => $recipient ) );
    $headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
    $sent = wp_mail( $recipient, '[Portfolio Contact] ' . $subject, $body, $headers );
    if ( $saved ) { update_post_meta( $saved, '_ctp_msg_sent', $sent ? '1' : '0' ); }
    ctp_contact_redirect( ( $sent || $saved ) ? 'sent' : 'error' );
}
add_action( 'admin_post_nopriv_ctp_submit_contact', 'ctp_handle_contact_submission' );
add_action( 'admin_post_ctp_submit_contact', 'ctp_handle_contact_submission' );

/** Dashboard overview for editors and administrators. */
function ctp_register_dashboard_widget() {
    if ( current_user_can( 'edit_posts' ) ) {
        wp_add_dashboard_widget( 'ctp_portfolio_overview', __( 'Portfolio Overview', 'uncrown-portfolio' ), 'ctp_dashboard_widget_html' );
    }
}
add_action( 'wp_dashboard_setup', 'ctp_register_dashboard_widget' );

function ctp_dashboard_widget_html() {
    $member_counts = wp_count_posts( 'ctp_member' );
    $project_counts = wp_count_posts( 'ctp_project' );
    $members = isset( $member_counts->publish ) ? (int) $member_counts->publish : 0;
    $projects = isset( $project_counts->publish ) ? (int) $project_counts->publish : 0;
    ?>
    <div class="ctp-admin-overview">
        <div><strong><?php echo esc_html( number_format_i18n( $members ) ); ?></strong><span><?php esc_html_e( 'Published team members', 'uncrown-portfolio' ); ?></span></div>
        <div><strong><?php echo esc_html( number_format_i18n( $projects ) ); ?></strong><span><?php esc_html_e( 'Published projects', 'uncrown-portfolio' ); ?></span></div>
    </div>
    <p class="ctp-admin-actions"><a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=ctp_member' ) ); ?>"><?php esc_html_e( 'Add team member', 'uncrown-portfolio' ); ?></a> <a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=ctp_project' ) ); ?>"><?php esc_html_e( 'Add project', 'uncrown-portfolio' ); ?></a></p>
    <p><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=ctp_homepage' ) ); ?>"><?php esc_html_e( 'Edit homepage and team inbox settings', 'uncrown-portfolio' ); ?> →</a></p>
    <?php
}

function ctp_admin_enqueue_assets( $hook ) {
    if ( 'index.php' === $hook || 'edit.php' === $hook || 'post.php' === $hook || 'post-new.php' === $hook ) {
        wp_enqueue_style( 'ctp-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), CTP_VERSION );
    }
}
add_action( 'admin_enqueue_scripts', 'ctp_admin_enqueue_assets' );

/** Add useful content columns without exposing private member emails publicly. */
function ctp_member_admin_columns( $columns ) {
    $updated = array();
    foreach ( $columns as $key => $label ) {
        $updated[ $key ] = $label;
        if ( 'title' === $key ) {
            $updated['ctp_member_role'] = __( 'Role', 'uncrown-portfolio' );
            $updated['ctp_member_email'] = __( 'Private contact email', 'uncrown-portfolio' );
        }
    }
    return $updated;
}
add_filter( 'manage_ctp_member_posts_columns', 'ctp_member_admin_columns' );

function ctp_member_admin_column_content( $column, $post_id ) {
    if ( 'ctp_member_role' === $column ) {
        echo esc_html( get_post_meta( $post_id, '_ctp_member_role', true ) ?: '—' );
    } elseif ( 'ctp_member_email' === $column ) {
        $email = get_post_meta( $post_id, '_ctp_member_email', true );
        echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '<span class="description">' . esc_html__( 'Team inbox fallback', 'uncrown-portfolio' ) . '</span>';
    }
}
add_action( 'manage_ctp_member_posts_custom_column', 'ctp_member_admin_column_content', 10, 2 );

function ctp_project_admin_columns( $columns ) {
    $updated = array();
    foreach ( $columns as $key => $label ) {
        $updated[ $key ] = $label;
        if ( 'title' === $key ) {
            $updated['ctp_project_year'] = __( 'Year', 'uncrown-portfolio' );
            $updated['ctp_project_categories'] = __( 'Categories', 'uncrown-portfolio' );
        }
    }
    return $updated;
}
add_filter( 'manage_ctp_project_posts_columns', 'ctp_project_admin_columns' );

function ctp_project_admin_column_content( $column, $post_id ) {
    if ( 'ctp_project_year' === $column ) {
        echo esc_html( get_post_meta( $post_id, '_ctp_project_year', true ) ?: '—' );
    } elseif ( 'ctp_project_categories' === $column ) {
        $terms = get_the_term_list( $post_id, 'ctp_project_category', '', ', ' );
        echo $terms ? wp_kses_post( $terms ) : '—';
    }
}
add_action( 'manage_ctp_project_posts_custom_column', 'ctp_project_admin_column_content', 10, 2 );

/** Count only real content for the homepage statistics. */
function ctp_get_portfolio_stats() {
    $member_counts = wp_count_posts( 'ctp_member' );
    $project_counts = wp_count_posts( 'ctp_project' );
    $member_ids = get_posts( array( 'post_type' => 'ctp_member', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids' ) );
    // Unique skills across the team, from both the skill tags and the skill levels.
    $unique = array();
    foreach ( $member_ids as $member_id ) {
        $skills = get_post_meta( $member_id, '_ctp_member_skills', true );
        foreach ( array_filter( array_map( 'trim', explode( ',', (string) $skills ) ) ) as $skill ) { $unique[ strtolower( $skill ) ] = true; }
        foreach ( array_keys( ctp_member_skill_levels( $member_id ) ) as $skill ) { $unique[ strtolower( $skill ) ] = true; }
    }
    $skill_count = count( $unique );
    return array(
        'members' => isset( $member_counts->publish ) ? (int) $member_counts->publish : 0,
        'projects' => isset( $project_counts->publish ) ? (int) $project_counts->publish : 0,
        'skills' => $skill_count,
    );
}

/** Rewrites are flushed by WordPress on theme activation; project URLs remain stable afterwards. */

add_shortcode( 'ctp_contact_form', 'ctp_render_contact_form' );

/** Preconnect to Google Fonts for faster type loading. */
function ctp_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'ctp_resource_hints', 10, 2 );

/* Uncrown is a dark-only theme: the logo is designed for a black stage. */

/** Wrap each word of a heading in spans so it can animate in word by word. */
function ctp_split_words( $text, $accent_last = true ) {
    $words = preg_split( '/\s+/', trim( (string) $text ) );
    $out = array();
    $last = count( $words ) - 1;
    foreach ( $words as $i => $word ) {
        $class = ( $accent_last && $i === $last && $last > 0 ) ? 'word is-accent' : 'word';
        $out[] = '<span class="' . $class . '" style="--i:' . (int) $i . '"><span class="word-inner">' . esc_html( $word ) . '</span></span>';
    }
    return implode( ' ', $out );
}

/** Unique skills across all published members, for the homepage ticker. */
function ctp_get_all_skills() {
    $ids = get_posts( array( 'post_type' => 'ctp_member', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids' ) );
    $all = array();
    foreach ( $ids as $id ) {
        $skills = get_post_meta( $id, '_ctp_member_skills', true );
        if ( ! $skills ) { continue; }
        foreach ( array_filter( array_map( 'trim', explode( ',', $skills ) ) ) as $skill ) {
            $all[ strtolower( $skill ) ] = $skill;
        }
    }
    return array_values( $all );
}


/** Team name shown in the header, footer, page labels and browser tab. */
function ctp_brand_name() {
    $name = trim( (string) ctp_get_option( 'ctp_brand_name', 'Uncrown' ) );
    return '' !== $name ? $name : 'Uncrown';
}

/** Small label above the homepage headline; replaces the old default with the team name. */
function ctp_hero_eyebrow() {
    $eyebrow = trim( (string) ctp_get_option( 'ctp_eyebrow', '' ) );
    if ( '' === $eyebrow ) {
        return strtoupper( ctp_brand_name() );
    }
    return $eyebrow;
}

/** Use the team name in the browser tab title instead of the WordPress Site Title. */
function ctp_document_title_parts( $parts ) {
    if ( isset( $parts['site'] ) ) { $parts['site'] = ctp_brand_name(); }
    if ( ( is_front_page() || is_home() ) && isset( $parts['title'] ) && $parts['title'] === get_bloginfo( 'name' ) ) { $parts['title'] = ctp_brand_name(); }
    return $parts;
}
add_filter( 'document_title_parts', 'ctp_document_title_parts' );


/** Hero video sources: Customizer upload first, then the clip bundled with the theme. */
function ctp_hero_video() {
    if ( ctp_get_option( 'ctp_hero_video_off', false ) ) { return null; }
    $video = '';
    $poster = '';
    $video_id = absint( ctp_get_option( 'ctp_hero_video', 0 ) );
    $poster_id = absint( ctp_get_option( 'ctp_hero_poster', 0 ) );
    if ( $video_id ) { $video = wp_get_attachment_url( $video_id ); }
    if ( $poster_id ) { $poster = wp_get_attachment_image_url( $poster_id, 'full' ); }
    if ( ! $poster && file_exists( get_theme_file_path( '/assets/images/story-poster.jpg' ) ) ) {
        $poster = get_theme_file_uri( '/assets/images/story-poster.jpg' );
    }
    if ( ! $video && ! $poster ) { return null; }
    return array( 'video' => $video, 'poster' => $poster );
}


/** Scenes for the cinematic scroll intro. Headlines are editable in the Customizer. */
function ctp_story_chapters( $defaults_only = false ) {
    $chapters = array(
        array( 'kicker' => sprintf( __( 'Uncrown %s', 'uncrown-portfolio' ), gmdate( 'Y' ) ), 'line' => __( 'No titles. Only the work.', 'uncrown-portfolio' ), 'sub' => __( 'A team that earns its place one project at a time.', 'uncrown-portfolio' ), 'scene' => 'dust', 'pos' => 'left-bottom' ),
        array( 'kicker' => __( '01 — Discover', 'uncrown-portfolio' ), 'line' => __( 'We listen before we build.', 'uncrown-portfolio' ), 'sub' => __( 'Interviews, surveys and related studies come first.', 'uncrown-portfolio' ), 'scene' => 'orbits', 'pos' => 'left-top' ),
        array( 'kicker' => __( '02 — Define', 'uncrown-portfolio' ), 'line' => __( 'One problem, clearly framed.', 'uncrown-portfolio' ), 'sub' => __( 'Scope, objectives and how we will measure success.', 'uncrown-portfolio' ), 'scene' => 'peaks', 'pos' => 'right-bottom' ),
        array( 'kicker' => __( '03 — Build', 'uncrown-portfolio' ), 'line' => __( 'Then we build it, piece by piece.', 'uncrown-portfolio' ), 'sub' => __( 'Short cycles, shared reviews, steady progress.', 'uncrown-portfolio' ), 'scene' => 'arena', 'pos' => 'right-top' ),
        array( 'kicker' => __( '04 — Test & refine', 'uncrown-portfolio' ), 'line' => __( 'And test it until it holds.', 'uncrown-portfolio' ), 'sub' => __( 'Real users, real results, real fixes.', 'uncrown-portfolio' ), 'scene' => 'embers', 'pos' => 'left-bottom' ),
    );
    if ( $defaults_only ) { return $chapters; }
    foreach ( $chapters as $n => $chapter ) {
        $line = trim( (string) ctp_get_option( 'ctp_story_line_' . ( $n + 1 ), '' ) );
        if ( '' !== $line ) { $chapters[ $n ]['line'] = $line; }
    }
    return $chapters;
}

/** Split text into per-character spans (words kept together) for the scroll reveal. */
function ctp_split_chars( $text ) {
    $chars = preg_split( '//u', trim( (string) $text ), -1, PREG_SPLIT_NO_EMPTY );
    $total = max( 1, count( $chars ) );
    $html = '<span class="sw">';
    foreach ( $chars as $i => $char ) {
        if ( ' ' === $char ) { $html .= '</span> <span class="sw">'; continue; }
        $html .= '<span class="ch" style="--d:' . round( $i / $total, 3 ) . '">' . esc_html( $char ) . '</span>';
    }
    return $html . '</span>';
}


/** Intro headlines: each word sits behind a mask and slides up into view; the last word is the gold accent. */
function ctp_split_masked( $text ) {
    $words = preg_split( '/\s+/u', trim( (string) $text ), -1, PREG_SPLIT_NO_EMPTY );
    $total = max( 1, count( $words ) );
    $out = array();
    foreach ( $words as $i => $word ) {
        $out[] = '<span class="mw' . ( $i === $total - 1 ? ' is-last' : '' ) . '" style="--w:' . round( $i / $total, 3 ) . '"><span class="mwi">' . esc_html( $word ) . '</span></span>';
    }
    return implode( ' ', $out );
}

/** Parse "Name: level" lines (or comma-separated pairs) into name => 0–100, in the order written. */
function ctp_parse_skill_levels( $raw ) {
    $out = array();
    foreach ( preg_split( '/[\r\n,]+/', (string) $raw ) as $line ) {
        if ( ! preg_match( '/^\s*(.+?)\s*[:=\-]\s*(\d{1,3})\s*%?\s*$/u', $line, $m ) ) { continue; }
        $name = sanitize_text_field( $m[1] );
        if ( '' === $name ) { continue; }
        $out[ $name ] = max( 0, min( 100, (int) $m[2] ) );
    }
    return $out;
}

/** One member's skill levels. */
function ctp_member_skill_levels( $post_id ) {
    return ctp_parse_skill_levels( get_post_meta( $post_id, '_ctp_member_skill_levels', true ) );
}

/** Team-wide skill stats: for each skill, the average of members who listed it, plus each member's level. */
function ctp_team_skill_stats( $limit = 10 ) {
    $ids = get_posts( array( 'post_type' => 'ctp_member', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_ctp_member_order', 'orderby' => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ) ) );
    $stats = array();
    foreach ( $ids as $id ) {
        foreach ( ctp_member_skill_levels( $id ) as $name => $level ) {
            $key = strtolower( $name );
            if ( ! isset( $stats[ $key ] ) ) { $stats[ $key ] = array( 'name' => $name, 'members' => array() ); }
            $stats[ $key ]['members'][] = array( 'id' => $id, 'name' => get_the_title( $id ), 'level' => $level );
        }
    }
    foreach ( $stats as $key => $row ) {
        $sum = 0;
        foreach ( $row['members'] as $m ) { $sum += $m['level']; }
        $stats[ $key ]['average'] = (int) round( $sum / count( $row['members'] ) );
    }
    uasort( $stats, function ( $a, $b ) {
        if ( $a['average'] === $b['average'] ) { return count( $b['members'] ) - count( $a['members'] ); }
        return $b['average'] - $a['average'];
    } );
    return array_slice( array_values( $stats ), 0, $limit );
}


/** Members who have skill levels, in team order, for the skill matrix columns. */
function ctp_team_skill_members() {
    $ids = get_posts( array( 'post_type' => 'ctp_member', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_ctp_member_order', 'orderby' => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ) ) );
    $out = array();
    foreach ( $ids as $id ) {
        if ( ! ctp_member_skill_levels( $id ) ) { continue; }
        $out[] = array(
            'id'       => $id,
            'name'     => get_the_title( $id ),
            'short'    => ctp_member_short_name( get_the_title( $id ) ),
            'initials' => ctp_member_initials( get_the_title( $id ) ),
            'role'     => (string) get_post_meta( $id, '_ctp_member_role', true ),
            'photo'    => has_post_thumbnail( $id ) ? get_the_post_thumbnail_url( $id, 'thumbnail' ) : '',
            'url'      => get_permalink( $id ),
        );
    }
    return $out;
}

/** "Namoc, Christopher Rhey" → "Christopher"; "Andrea Santos" → "Andrea". */
function ctp_member_short_name( $name ) {
    $name = trim( (string) $name );
    if ( false !== strpos( $name, ',' ) ) { $name = trim( substr( $name, strpos( $name, ',' ) + 1 ) ); }
    $parts = preg_split( '/\s+/', $name );
    return $parts ? $parts[0] : $name;
}

/** "Namoc, Christopher Rhey" → "CN"; "Andrea Santos" → "AS". */
function ctp_member_initials( $name ) {
    $name = trim( (string) $name );
    if ( false !== strpos( $name, ',' ) ) {
        $last = trim( substr( $name, 0, strpos( $name, ',' ) ) );
        $first = ctp_member_short_name( $name );
    } else {
        $parts = preg_split( '/\s+/', $name );
        $first = $parts[0];
        $last = count( $parts ) > 1 ? end( $parts ) : '';
    }
    return strtoupper( mb_substr( $first, 0, 1 ) . mb_substr( $last, 0, 1 ) );
}

/** Social networks the theme can link to, with simple monochrome icons. */
function ctp_social_networks() {
    return array(
        'facebook' => array( 'label' => 'Facebook', 'placeholder' => 'https://facebook.com/yourpage', 'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21z"/></svg>' ),
        'instagram' => array( 'label' => 'Instagram', 'placeholder' => 'https://instagram.com/yourname', 'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.3" cy="6.7" r="1.1" fill="currentColor"/></svg>' ),
        'x' => array( 'label' => 'X (Twitter)', 'placeholder' => 'https://x.com/yourname', 'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.6 3.5h3l-6.6 7.5 7.8 9.5h-6.1l-4.8-6-5.5 6H2.4l7-8L2 3.5h6.2l4.3 5.5zm-1 15.3h1.7L7.5 5.1H5.7z"/></svg>' ),
        'github' => array( 'label' => 'GitHub', 'placeholder' => 'https://github.com/yourname', 'icon' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2.5a9.7 9.7 0 0 0-3.1 18.9c.5.1.7-.2.7-.5v-1.7c-2.7.6-3.3-1.2-3.3-1.2-.4-1.1-1.1-1.4-1.1-1.4-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.3 1.1 2.9.8.1-.6.3-1.1.6-1.3-2.2-.2-4.4-1.1-4.4-4.8 0-1.1.4-1.9 1-2.6-.1-.3-.4-1.2.1-2.6 0 0 .8-.3 2.7 1a9.3 9.3 0 0 1 4.9 0c1.9-1.3 2.7-1 2.7-1 .5 1.4.2 2.3.1 2.6.6.7 1 1.5 1 2.6 0 3.7-2.3 4.6-4.4 4.8.4.3.7.9.7 1.8v2.7c0 .3.2.6.7.5A9.7 9.7 0 0 0 12 2.5z"/></svg>' ),
    );
}

/** Render the filled-in social links as round icon buttons. $class adds a modifier, e.g. "is-large". */
function ctp_social_links_html( $class = '' ) {
    $items = '';
    foreach ( ctp_social_networks() as $key => $net ) {
        $url = esc_url( ctp_get_option( 'ctp_social_' . $key, '' ) );
        if ( ! $url ) { continue; }
        $items .= '<li><a class="social-link social-' . esc_attr( $key ) . '" href="' . $url . '" target="_blank" rel="noopener noreferrer me" aria-label="' . esc_attr( sprintf( __( '%1$s on %2$s (opens in a new tab)', 'uncrown-portfolio' ), ctp_brand_name(), $net['label'] ) ) . '">' . $net['icon'] . '</a></li>';
    }
    return $items ? '<ul class="social-links ' . esc_attr( $class ) . '">' . $items . '</ul>' : '';
}

/* ------------------------------------------------------------------
 * Team profiles: one JSON file per member in teamprofile/.
 * Team Members → Team Profiles lets you download the members as
 * files (for GitHub) or load the files back into the site.
 * Private emails are never written to these files.
 * ------------------------------------------------------------------ */

function ctp_teamprofile_dir() {
    return trailingslashit( get_template_directory() ) . 'teamprofile/';
}

/** Turn one member post into the profile array written to teamprofile/<slug>.json. */
function ctp_member_to_profile( $post ) {
    $photo = '';
    $thumb = get_post_thumbnail_id( $post->ID );
    if ( $thumb ) { $photo = wp_basename( (string) get_attached_file( $thumb ) ); }
    $tags = array_values( array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $post->ID, '_ctp_member_skills', true ) ) ) ) );
    return array(
        'name'         => get_the_title( $post ),
        'role'         => (string) get_post_meta( $post->ID, '_ctp_member_role', true ),
        'order'        => (int) get_post_meta( $post->ID, '_ctp_member_order', true ),
        'short_bio'    => (string) $post->post_excerpt,
        'description'  => trim( wp_strip_all_tags( (string) $post->post_content ) ),
        'skills'       => $tags,
        'skill_levels' => ctp_member_skill_levels( $post->ID ),
        'goal'         => ctp_member_goal( $post->ID ),
        'open_to'      => array_keys( ctp_member_open( $post->ID ) ),
        'photo'        => $photo,
    );
}

/** Read every teamprofile/*.json file. Returns slug => profile array. */
function ctp_read_team_profiles() {
    $out = array();
    foreach ( (array) glob( ctp_teamprofile_dir() . '*.json' ) as $file ) {
        $data = json_decode( (string) file_get_contents( $file ), true );
        if ( is_array( $data ) && ! empty( $data['name'] ) ) { $out[ basename( $file, '.json' ) ] = $data; }
    }
    uasort( $out, function ( $a, $b ) { return (int) ( $a['order'] ?? 0 ) - (int) ( $b['order'] ?? 0 ); } );
    return $out;
}

function ctp_team_profiles_menu() {
    add_submenu_page( 'edit.php?post_type=ctp_member', __( 'Team Profiles', 'uncrown-portfolio' ), __( 'Team Profiles', 'uncrown-portfolio' ), 'edit_others_posts', 'ctp-team-profiles', 'ctp_team_profiles_page' );
}
add_action( 'admin_menu', 'ctp_team_profiles_menu' );

function ctp_team_profiles_page() {
    $profiles = ctp_read_team_profiles();
    $notice   = isset( $_GET['ctp_done'] ) ? sanitize_text_field( wp_unslash( $_GET['ctp_done'] ) ) : '';
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Team Profiles', 'uncrown-portfolio' ); ?></h1>
        <?php if ( $notice ) : ?><div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div><?php endif; ?>
        <p><?php esc_html_e( 'Your members are stored in the WordPress database. This page copies them to and from the theme’s teamprofile folder, one file per member, so the details can live in GitHub too. Private emails are never included.', 'uncrown-portfolio' ); ?></p>

        <h2><?php esc_html_e( '1. Download profiles', 'uncrown-portfolio' ); ?></h2>
        <p><?php esc_html_e( 'Saves every published member (name, role, short bio, description, skills, skill levels, photo file name) as a zip of JSON files. Unzip it into wp-content/themes/uncrown-portfolio/teamprofile/ in your repository.', 'uncrown-portfolio' ); ?></p>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="ctp_export_team_profiles">
            <?php wp_nonce_field( 'ctp_team_profiles' ); ?>
            <?php submit_button( __( 'Download team profiles', 'uncrown-portfolio' ), 'primary', 'submit', false ); ?>
        </form>

        <h2><?php esc_html_e( '2. Load profiles into the site', 'uncrown-portfolio' ); ?></h2>
        <?php if ( $profiles ) : ?>
            <p><?php esc_html_e( 'These files are in the theme’s teamprofile folder. Loading them updates members with the same name and creates any that are missing. Emails and photos already set are kept.', 'uncrown-portfolio' ); ?></p>
            <ul style="list-style:disc;padding-left:20px">
                <?php foreach ( $profiles as $slug => $p ) : ?>
                    <li><strong><?php echo esc_html( $p['name'] ); ?></strong> — <?php echo esc_html( $p['role'] ?? '' ); ?> <code><?php echo esc_html( $slug ); ?>.json</code></li>
                <?php endforeach; ?>
            </ul>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="ctp_import_team_profiles">
                <?php wp_nonce_field( 'ctp_team_profiles' ); ?>
                <?php submit_button( __( 'Load profiles into Team Members', 'uncrown-portfolio' ), 'secondary', 'submit', false ); ?>
            </form>
        <?php else : ?>
            <p><em><?php esc_html_e( 'No profile files found in the teamprofile folder yet.', 'uncrown-portfolio' ); ?></em></p>
        <?php endif; ?>
    </div>
    <?php
}

function ctp_export_team_profiles() {
    if ( ! current_user_can( 'edit_others_posts' ) ) { wp_die( esc_html__( 'Not allowed.', 'uncrown-portfolio' ) ); }
    check_admin_referer( 'ctp_team_profiles' );
    $members = get_posts( array( 'post_type' => 'ctp_member', 'post_status' => 'publish', 'posts_per_page' => -1, 'meta_key' => '_ctp_member_order', 'orderby' => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ) ) );
    $files = array();
    foreach ( $members as $m ) {
        $slug = sanitize_title( get_the_title( $m ) ) ?: 'member-' . $m->ID;
        $files[ $slug . '.json' ] = wp_json_encode( ctp_member_to_profile( $m ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n";
    }
    nocache_headers();
    if ( class_exists( 'ZipArchive' ) ) {
        $tmp = wp_tempnam( 'teamprofile' );
        $zip = new ZipArchive();
        $zip->open( $tmp, ZipArchive::OVERWRITE );
        foreach ( $files as $name => $json ) { $zip->addFromString( 'teamprofile/' . $name, $json ); }
        $zip->close();
        header( 'Content-Type: application/zip' );
        header( 'Content-Disposition: attachment; filename="teamprofile.zip"' );
        header( 'Content-Length: ' . filesize( $tmp ) );
        readfile( $tmp );
        @unlink( $tmp );
        exit;
    }
    // No zip support on the server: send one combined file instead.
    $all = array();
    foreach ( $files as $name => $json ) { $all[ basename( $name, '.json' ) ] = json_decode( $json, true ); }
    header( 'Content-Type: application/json; charset=utf-8' );
    header( 'Content-Disposition: attachment; filename="teamprofile.json"' );
    echo wp_json_encode( $all, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
    exit;
}
add_action( 'admin_post_ctp_export_team_profiles', 'ctp_export_team_profiles' );

function ctp_import_team_profiles() {
    if ( ! current_user_can( 'edit_others_posts' ) ) { wp_die( esc_html__( 'Not allowed.', 'uncrown-portfolio' ) ); }
    check_admin_referer( 'ctp_team_profiles' );
    $created = 0; $updated = 0;
    foreach ( ctp_read_team_profiles() as $p ) {
        $name = sanitize_text_field( $p['name'] );
        $found = get_posts( array( 'post_type' => 'ctp_member', 'post_status' => 'any', 'title' => $name, 'posts_per_page' => 1, 'fields' => 'ids' ) );
        $post = array(
            'post_type'    => 'ctp_member',
            'post_status'  => 'publish',
            'post_title'   => $name,
            'post_excerpt' => sanitize_textarea_field( $p['short_bio'] ?? '' ),
            'post_content' => wp_kses_post( wpautop( (string) ( $p['description'] ?? '' ) ) ),
        );
        if ( $found ) { $post['ID'] = (int) $found[0]; $id = wp_update_post( $post, true ); $updated++; }
        else { $id = wp_insert_post( $post, true ); $created++; }
        if ( ! $id || is_wp_error( $id ) ) { continue; }
        update_post_meta( $id, '_ctp_member_role', sanitize_text_field( $p['role'] ?? '' ) );
        update_post_meta( $id, '_ctp_member_order', (int) ( $p['order'] ?? 0 ) );
        update_post_meta( $id, '_ctp_member_skills', implode( ', ', array_map( 'sanitize_text_field', (array) ( $p['skills'] ?? array() ) ) ) );
        $lines = array();
        foreach ( (array) ( $p['skill_levels'] ?? array() ) as $skill => $level ) { $lines[] = sanitize_text_field( $skill ) . ': ' . max( 0, min( 100, (int) $level ) ); }
        update_post_meta( $id, '_ctp_member_skill_levels', implode( "\n", $lines ) );
        if ( isset( $p['goal'] ) ) { update_post_meta( $id, '_ctp_member_goal', sanitize_text_field( $p['goal'] ) ); }
        if ( isset( $p['open_to'] ) ) { update_post_meta( $id, '_ctp_member_open', implode( ',', array_values( array_intersect( array_keys( ctp_open_options() ), array_map( 'sanitize_key', (array) $p['open_to'] ) ) ) ) ); }
        // Use the photo named in the file if the member has none yet and it is in the Media Library.
        if ( ! has_post_thumbnail( $id ) && ! empty( $p['photo'] ) ) {
            $att = get_posts( array( 'post_type' => 'attachment', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_wp_attached_file', 'value' => sanitize_file_name( $p['photo'] ), 'compare' => 'LIKE' ) ) ) );
            if ( $att ) { set_post_thumbnail( $id, (int) $att[0] ); }
        }
    }
    $msg = sprintf( __( 'Profiles loaded: %1$d updated, %2$d created.', 'uncrown-portfolio' ), $updated, $created );
    wp_safe_redirect( add_query_arg( array( 'post_type' => 'ctp_member', 'page' => 'ctp-team-profiles', 'ctp_done' => rawurlencode( $msg ) ), admin_url( 'edit.php' ) ) );
    exit;
}
add_action( 'admin_post_ctp_import_team_profiles', 'ctp_import_team_profiles' );

/**
 * Rebuild WordPress's address list (permalinks) after the theme is activated or updated, so member
 * and project pages (/team-member/…, /projects/…) open instead of showing the 404 page.
 */
function ctp_maybe_flush_rewrites() {
    if ( get_option( 'ctp_rewrite_version' ) !== CTP_VERSION ) {
        flush_rewrite_rules( false );
        update_option( 'ctp_rewrite_version', CTP_VERSION );
    }
}
add_action( 'init', 'ctp_maybe_flush_rewrites', 99 );
add_action( 'after_switch_theme', function () { delete_option( 'ctp_rewrite_version' ); } );

/** True when a project's only video is a film (an infomercial or documentary rather than an app). */
function ctp_project_is_film( $post_id ) {
    $platforms = ctp_project_platforms( $post_id );
    return $platforms && array( 'film' ) === array_keys( $platforms );
}

/** Split a member's name into first and last: "Sumaria, Goven Gil" → [Goven Gil, Sumaria]; "Andrea Santos" → [Andrea, Santos]. */
function ctp_member_name_parts( $name ) {
    $name = trim( (string) $name );
    if ( false !== strpos( $name, ',' ) ) {
        return array( trim( substr( $name, strpos( $name, ',' ) + 1 ) ), trim( substr( $name, 0, strpos( $name, ',' ) ) ) );
    }
    $parts = preg_split( '/\s+/', $name );
    if ( count( $parts ) < 2 ) { return array( $name, '' ); }
    $last = array_pop( $parts );
    return array( implode( ' ', $parts ), $last );
}

/** All published members in team order (IDs). */
function ctp_member_ids_in_order() {
    return get_posts( array( 'post_type' => 'ctp_member', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_ctp_member_order', 'orderby' => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ) ) );
}

/** A member's expertise cards: "Title: description" per line → list of [title, text]. */
function ctp_member_expertise( $post_id ) {
    $out = array();
    foreach ( preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $post_id, '_ctp_member_expertise', true ) ) as $line ) {
        $line = trim( $line );
        if ( '' === $line ) { continue; }
        $parts = preg_split( '/\s*:\s*/', $line, 2 );
        $out[] = array( 'title' => trim( $parts[0] ), 'text' => isset( $parts[1] ) ? trim( $parts[1] ) : '' );
    }
    return $out;
}

/** Pick a line icon for an expertise title from its words. */
function ctp_expertise_icon( $title ) {
    $t = strtolower( (string) $title );
    $map = array(
        'risk|security|secur|safety' => '<path d="M12 3l8 3.5v5.3c0 4.4-3.3 8.3-8 9.7-4.7-1.4-8-5.3-8-9.7V6.5z"/><path d="M12 8.5v4.5M12 16.2h.01"/>',
        'progress|track|monitor|metric|kpi' => '<path d="M4 19h16"/><path d="M6 16l4-5 3 3 5-7"/><path d="M15 7h3v3"/>',
        'requirement|interview|gather|elicit' => '<rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h3"/>',
        'erd|dfd|flow|process|workflow' => '<rect x="3" y="4" width="6" height="5" rx="1"/><rect x="15" y="4" width="6" height="5" rx="1"/><rect x="9" y="15" width="6" height="5" rx="1"/><path d="M9 6.5h6M6 9v3.5h6V15M18 9v3.5h-6"/>',
        'uml|diagram|model|architecture|structure' => '<rect x="9" y="3" width="6" height="5" rx="1"/><rect x="3" y="16" width="6" height="5" rx="1"/><rect x="15" y="16" width="6" height="5" rx="1"/><path d="M12 8v4M6 16v-4h12v4"/>',
        'sql|database|data|mysql|firebase' => '<ellipse cx="12" cy="5.5" rx="7" ry="2.5"/><path d="M5 5.5v13c0 1.4 3.1 2.5 7 2.5s7-1.1 7-2.5v-13M5 12c0 1.4 3.1 2.5 7 2.5s7-1.1 7-2.5"/>',
        'problem|solution|idea|critical|think' => '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/>',
        'program|code|coding|develop|java|php|javascript|backend|frontend|web' => '<path d="M8 8l-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"/>',
        'test|quality|debug|qa' => '<path d="M9 12l2 2 4-4"/><path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6z"/>',
        'document|writ|manual|report|paper|technical' => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
        'research|study|survey|analysis|analy' => '<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.3-4.3"/>',
        'lead|manag|coordinat|team|supervis' => '<path d="M5 21V4M5 4h11l-2 4 2 4H5"/>',
        'plan|schedule|timeline|organiz' => '<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4M16 3v4M4 10h16M8 14h3M8 17h6"/>',
        'design|ui|ux|figma|layout|graphic' => '<path d="M12 3a9 9 0 1 0 0 18c1 0 1.5-.7 1.5-1.5 0-.9-.7-1.3-.7-2.1 0-.9.8-1.4 1.7-1.4H17a4 4 0 0 0 4-4C21 6.7 17 3 12 3z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10" cy="7" r="1"/><circle cx="14.5" cy="7" r="1"/>',
        'network|server|cloud|host|deploy|iot|hardware|esp32' => '<rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="13" width="18" height="7" rx="2"/><path d="M7 7.5h.01M7 16.5h.01"/>',
        'communicat|present|client|meeting|speak' => '<path d="M4 5h16v10H9l-5 4z"/>',
        'video|film|edit|camera' => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10l5-3v10l-5-3"/>',
    );
    $path = '<path d="M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.6 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z"/>';
    foreach ( $map as $keys => $svg ) {
        if ( preg_match( '/(' . $keys . ')/', $t ) ) { $path = $svg; break; }
    }
    return '<svg viewBox="0 0 24 24" aria-hidden="true">' . $path . '</svg>';
}


/* ---------- Career goal and availability ---------- */
function ctp_open_options() {
    return array(
        'ojt'       => __( 'OJT / Internship', 'uncrown-portfolio' ),
        'freelance' => __( 'Freelance', 'uncrown-portfolio' ),
        'collab'    => __( 'Collaborations', 'uncrown-portfolio' ),
        'fulltime'  => __( 'Full-time work', 'uncrown-portfolio' ),
    );
}
/** Ticked "Open to" items for a member: key => label, in option order. */
function ctp_member_open( $id ) {
    $keys = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $id, '_ctp_member_open', true ) ) ) );
    $out = array();
    foreach ( ctp_open_options() as $key => $label ) { if ( in_array( $key, $keys, true ) ) { $out[ $key ] = $label; } }
    return $out;
}
function ctp_member_goal( $id ) {
    return trim( (string) get_post_meta( $id, '_ctp_member_goal', true ) );
}
/** Short line like "Open for OJT & freelance", or '' when nothing is ticked. */
function ctp_open_line( $open ) {
    if ( ! $open ) { return ''; }
    $short = array( 'ojt' => __( 'OJT', 'uncrown-portfolio' ), 'freelance' => __( 'freelance', 'uncrown-portfolio' ), 'collab' => __( 'collaborations', 'uncrown-portfolio' ), 'fulltime' => __( 'full-time work', 'uncrown-portfolio' ) );
    $words = array();
    foreach ( array_keys( $open ) as $k ) { if ( isset( $short[ $k ] ) ) { $words[] = $short[ $k ]; } }
    $last = array_pop( $words );
    $list = $words ? implode( ', ', $words ) . ' & ' . $last : $last;
    return sprintf( __( 'Open for %s', 'uncrown-portfolio' ), $list );
}
/** Everything any published member is open to, for the hero pill and footer. */
function ctp_team_open() {
    $all = array();
    foreach ( ctp_member_ids_in_order() as $id ) { $all += ctp_member_open( $id ); }
    $ordered = array();
    foreach ( ctp_open_options() as $key => $label ) { if ( isset( $all[ $key ] ) ) { $ordered[ $key ] = $label; } }
    return $ordered;
}
/** Availability badge: green dot + "Open for OJT & freelance". */
function ctp_open_badge( $open, $class = '' ) {
    $line = ctp_open_line( $open );
    if ( '' === $line ) { return ''; }
    return '<span class="open-badge' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '"><span class="open-dot" aria-hidden="true"></span>' . esc_html( $line ) . '</span>';
}


/* ---------- Fly-through Work section ---------- */
function ctp_sanitize_work_style( $value ) {
    return in_array( $value, array( 'flythrough', 'chapters' ), true ) ? $value : 'flythrough';
}
function ctp_work_style() {
    return ctp_sanitize_work_style( ctp_get_option( 'ctp_work_style', 'flythrough' ) );
}
/** "FIVE PROJECTS" for the big fly-through title. */
function ctp_count_words( $n ) {
    $w = array( 1 => __( 'One', 'uncrown-portfolio' ), __( 'Two', 'uncrown-portfolio' ), __( 'Three', 'uncrown-portfolio' ), __( 'Four', 'uncrown-portfolio' ), __( 'Five', 'uncrown-portfolio' ), __( 'Six', 'uncrown-portfolio' ), __( 'Seven', 'uncrown-portfolio' ), __( 'Eight', 'uncrown-portfolio' ), __( 'Nine', 'uncrown-portfolio' ), __( 'Ten', 'uncrown-portfolio' ), __( 'Eleven', 'uncrown-portfolio' ), __( 'Twelve', 'uncrown-portfolio' ) );
    return isset( $w[ $n ] ) ? $w[ $n ] : (string) $n;
}
/** Project data for the fly-through, as plain text and URLs (the script escapes everything it shows). */
function ctp_flythrough_data( $ids ) {
    $out = array();
    $n = count( $ids );
    foreach ( array_values( $ids ) as $i => $id ) {
        $platforms = ctp_project_platforms( $id );
        $main = '';
        foreach ( array( 'web', 'tablet', 'film', 'phone' ) as $slot ) { if ( isset( $platforms[ $slot ] ) ) { $main = $slot; break; } }
        $terms = get_the_terms( $id, 'ctp_project_category' );
        $kind = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
        if ( '' === $kind && $platforms ) { $kind = reset( $platforms )['title']; }
        $excerpt = trim( (string) get_the_excerpt( $id ) );
        $content = wp_trim_words( wp_strip_all_tags( (string) get_post_field( 'post_content', $id ) ), 45 );
        $short = trim( (string) get_post_meta( $id, '_ctp_project_short', true ) );
        $out[] = array(
            'num'       => sprintf( '%02d', $i + 1 ),
            'kind'      => '' !== $kind ? $kind : __( 'Project', 'uncrown-portfolio' ),
            'short'     => '' !== $short ? $short : get_the_title( $id ),
            'title'     => get_the_title( $id ),
            'tagline'   => '' !== $excerpt ? wp_trim_words( $excerpt, 22 ) : wp_trim_words( $content, 22 ),
            'desc'      => '' !== $excerpt ? $excerpt : $content,
            'platforms' => implode( ' · ', wp_list_pluck( $platforms, 'title' ) ),
            'year'      => (string) get_post_meta( $id, '_ctp_project_year', true ),
            'features'  => wp_list_pluck( ctp_project_features( $id ), 'title' ),
            'image'     => has_post_thumbnail( $id ) ? (string) get_the_post_thumbnail_url( $id, 'large' ) : '',
            'video'     => ( $main && 'phone' !== $main ) ? $platforms[ $main ]['video'] : '',
            'phone'     => isset( $platforms['phone'] ) ? $platforms['phone']['video'] : '',
            'film'      => ctp_project_is_film( $id ),
            'url'       => get_permalink( $id ),
        );
    }
    return array(
        'titleTop'  => strtoupper( sprintf( _n( '%s project', '%s projects', $n, 'uncrown-portfolio' ), ctp_count_words( $n ) ) ),
        'titleSub'  => (string) ctp_get_option( 'ctp_flythrough_sub', 'built to be used.' ),
        'railStart' => __( 'Start', 'uncrown-portfolio' ),
        'railEnd'   => __( 'Next', 'uncrown-portfolio' ),
        'logo'      => get_theme_file_uri( '/assets/images/uncrown-mark.png' ),
        'logoLight' => get_theme_file_uri( '/assets/images/uncrown-mark-light.png' ),
        't'         => array( 'platforms' => __( 'Platforms', 'uncrown-portfolio' ), 'year' => __( 'Year', 'uncrown-portfolio' ), 'open' => __( 'Open case study', 'uncrown-portfolio' ), 'project' => __( 'Project', 'uncrown-portfolio' ) ),
        'projects'  => $out,
    );
}

/** Full display name: "Sumaria, Goven Gil" becomes "Goven Gil Sumaria". */
function ctp_member_full_name( $title ) {
    list( $first, $last ) = ctp_member_name_parts( $title );
    return trim( $first . ' ' . $last );
}

/** About me split for the CV sheet: the first sentence becomes the quote (its last two words highlighted), the rest stays as text. */
function ctp_member_about_parts( $html ) {
    $text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $html ) ) );
    $out = array( 'lead' => '', 'lead_a' => '', 'lead_b' => '', 'rest' => '' );
    if ( '' === $text ) { return $out; }
    $parts = preg_split( '/(?<=[.!?])\s+/', $text, 2 );
    $lead = $parts[0];
    if ( count( $parts ) < 2 || mb_strlen( $lead ) > 170 ) {
        // One long sentence or a single block: keep it all as text, no quote.
        $out['rest'] = $text;
        return $out;
    }
    $words = explode( ' ', $lead );
    $out['lead'] = $lead;
    $out['lead_b'] = count( $words ) > 4 ? implode( ' ', array_slice( $words, -2 ) ) : '';
    $out['lead_a'] = $out['lead_b'] ? implode( ' ', array_slice( $words, 0, -2 ) ) : $lead;
    $out['rest'] = $parts[1];
    return $out;
}

/** Split a "a | b | c" meta textarea into rows of trimmed cells. */
function ctp_pipe_rows( $raw, $cols ) {
    $rows = array();
    foreach ( preg_split( '/\r\n|\r|\n/', (string) $raw ) as $line ) {
        $line = trim( $line );
        if ( '' === $line ) { continue; }
        $cells = array_map( 'trim', explode( '|', $line ) );
        $rows[] = array_pad( array_slice( $cells, 0, $cols ), $cols, '' );
    }
    return $rows;
}

/** Education rows: years, school, level. */
function ctp_member_education( $id ) {
    $out = array();
    foreach ( ctp_pipe_rows( get_post_meta( $id, '_ctp_member_education', true ), 3 ) as $r ) {
        if ( '' === $r[1] ) { continue; }
        $out[] = array( 'years' => $r[0], 'school' => $r[1], 'level' => $r[2], 'now' => (bool) preg_match( '/present|now|current/i', $r[0] ) );
    }
    return $out;
}

/** Turn an image reference (attachment ID or URL) into full + display URLs. */
function ctp_image_ref( $ref, $size = 'medium_large' ) {
    $ref = trim( (string) $ref );
    if ( '' === $ref ) { return array( '', '' ); }
    if ( ctype_digit( $ref ) ) {
        $full = (string) wp_get_attachment_url( (int) $ref );
        $src = wp_get_attachment_image_src( (int) $ref, $size );
        return array( $full, $src ? $src[0] : $full );
    }
    $url = esc_url_raw( $ref );
    return array( $url, $url );
}

/** Project photo gallery rows: image + caption. */
function ctp_project_photos( $id ) {
    $out = array();
    foreach ( ctp_pipe_rows( get_post_meta( $id, '_ctp_project_photos', true ), 2 ) as $r ) {
        list( $full, $thumb ) = ctp_image_ref( $r[0], 'large' );
        if ( '' === $full ) { continue; }
        $out[] = array( 'full' => $full, 'thumb' => $thumb, 'caption' => $r[1] );
    }
    return $out;
}

/** Certificate rows: type, title, event, date, image (URL or attachment ID resolved to full + medium URLs). */
function ctp_member_certs( $id ) {
    $out = array();
    foreach ( ctp_pipe_rows( get_post_meta( $id, '_ctp_member_certs', true ), 5 ) as $r ) {
        if ( '' === $r[1] && '' === $r[0] ) { continue; }
        $full = ''; $thumb = '';
        if ( ctype_digit( $r[4] ) ) {
            $full = (string) wp_get_attachment_url( (int) $r[4] );
            $med = wp_get_attachment_image_src( (int) $r[4], 'medium_large' );
            $thumb = $med ? $med[0] : $full;
        } elseif ( '' !== $r[4] ) {
            $full = $thumb = esc_url_raw( $r[4] );
        }
        $out[] = array( 'type' => $r[0], 'title' => $r[1] ?: $r[0], 'event' => $r[2], 'date' => $r[3], 'full' => $full, 'thumb' => $thumb );
    }
    return $out;
}

require_once get_template_directory() . '/inc/restore.php';
require_once get_template_directory() . '/inc/messages.php';
require_once get_template_directory() . '/inc/cv-pdf.php';
require_once get_template_directory() . '/inc/page-layouts.php';


/* ---------- Team card: everything under the name as one paragraph ---------- */
/** "a Front-End Developer" / "an IT Project Manager". */
function ctp_with_article( $title ) {
    $title = trim( (string) $title );
    if ( '' === $title ) { return ''; }
    $an = (bool) preg_match( '/^(?:[aeiou]|IT\b|UX\b|UI\b|SEO\b|SQL\b|HTML\b|MySQL\b)/i', $title ) && ! preg_match( '/^(?:uni|use|usa|one)/i', $title );
    return ( $an ? __( 'an', 'uncrown-portfolio' ) : __( 'a', 'uncrown-portfolio' ) ) . ' ' . $title;
}
/** Goal, availability, bio and top skills joined into one readable paragraph (escaped HTML). */
function ctp_member_story_html( $id, $skills = '' ) {
    $parts = array();
    $goal = ctp_member_goal( $id );
    $open = ctp_member_open( $id );
    $lead = '';
    if ( $goal ) { $lead .= '<strong class="ms-goal">' . esc_html( sprintf( __( 'Aiming to become %s', 'uncrown-portfolio' ), ctp_with_article( $goal ) ) ) . '</strong>'; }
    if ( $open ) {
        $line = ctp_open_line( $open );
        $and = '';
        if ( $lead ) { $and = esc_html__( 'and', 'uncrown-portfolio' ) . ' '; $line = function_exists( 'mb_strtolower' ) ? mb_strtolower( mb_substr( $line, 0, 1 ) ) . mb_substr( $line, 1 ) : lcfirst( $line ); }
        $lead .= ( $lead ? ' ' : '' ) . $and . '<span class="ms-open"><span class="open-dot" aria-hidden="true"></span>' . esc_html( $line ) . '</span>';
    }
    if ( $lead ) { $parts[] = $lead . '.'; }
    $bio = trim( (string) get_the_excerpt( $id ) );
    if ( '' !== $bio ) { $parts[] = esc_html( rtrim( $bio, " \t." ) . '.' ); }
    $tags = wp_list_pluck( ctp_member_expertise( $id ), 'title' );
    if ( ! $tags ) { $tags = array_values( array_filter( array_map( 'trim', explode( ',', (string) $skills ) ) ) ); }
    $tags = array_slice( $tags, 0, 5 );
    if ( $tags ) {
        $bold = array_map( function ( $t ) { return '<b class="ms-skill">' . esc_html( $t ) . '</b>'; }, $tags );
        $last = array_pop( $bold );
        $list = $bold ? implode( ', ', $bold ) . ' ' . esc_html__( 'and', 'uncrown-portfolio' ) . ' ' . $last : $last;
        $parts[] = esc_html__( 'Strong in', 'uncrown-portfolio' ) . ' ' . $list . '.';
    }
    return implode( ' ', $parts );
}

/** Short availability label for card chips. */
function ctp_open_short( $key ) {
    $m = array( 'ojt' => __( 'OJT', 'uncrown-portfolio' ), 'freelance' => __( 'Freelance', 'uncrown-portfolio' ), 'collab' => __( 'Collab', 'uncrown-portfolio' ), 'fulltime' => __( 'Full-time', 'uncrown-portfolio' ) );
    return isset( $m[ $key ] ) ? $m[ $key ] : $key;
}
