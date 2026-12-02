<?php
/**
 * Nexora Terminal theme bootstrap.
 *
 * @package Nexora
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

define( 'NEXORA_VERSION', '1.0.9' );

/**
 * Theme setup.
 */
function nexora_setup() {
        load_theme_textdomain( 'nexora', get_template_directory() . '/languages' );

        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'responsive-embeds' );
        add_theme_support( 'align-wide' );
        add_theme_support( 'customize-selective-refresh-widgets' );
        add_theme_support(
                'html5',
                array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
        );
        add_theme_support(
                'custom-logo',
                array(
                        'height'      => 96,
                        'width'       => 480,
                        'flex-height' => true,
                        'flex-width'  => true,
                )
        );

        register_nav_menus(
                array(
                        'primary'         => __( 'Primary Menu (Header)', 'nexora' ),
                        'footer_quick'    => __( 'Footer — Quick Links', 'nexora' ),
                        'footer_services' => __( 'Footer — Our Services', 'nexora' ),
                        'footer_contact'  => __( 'Footer — Contact', 'nexora' ),
                        'social'          => __( 'Footer — Social Links', 'nexora' ),
                )
        );

        add_editor_style(
                array(
                        'assets/css/main.css',
                        'assets/css/editor.css',
                )
        );
}
add_action( 'after_setup_theme', 'nexora_setup' );

/**
 * Content width.
 */
function nexora_content_width() {
        $GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'nexora_content_width', 0 );

/**
 * Google Fonts options (Customizer typography choices).
 *
 * @return array
 */
function nexora_font_choices() {
        return array(
                'jetbrains-mono' => array(
                        'label'  => 'JetBrains Mono',
                        'family' => "'JetBrains Mono', ui-monospace, monospace",
                        'google' => 'family=JetBrains+Mono:ital,wght@0,400;0,500;0,700;0,800;1,400',
                ),
                'fira-code'      => array(
                        'label'  => 'Fira Code',
                        'family' => "'Fira Code', ui-monospace, monospace",
                        'google' => 'family=Fira+Code:wght@400;500;700',
                ),
                'space-mono'     => array(
                        'label'  => 'Space Mono',
                        'family' => "'Space Mono', ui-monospace, monospace",
                        'google' => 'family=Space+Mono:ital,wght@0,400;0,700;1,400',
                ),
                'ibm-plex-mono'  => array(
                        'label'  => 'IBM Plex Mono',
                        'family' => "'IBM Plex Mono', ui-monospace, monospace",
                        'google' => 'family=IBM+Plex+Mono:wght@400;500;700',
                ),
                'source-code'    => array(
                        'label'  => 'Source Code Pro',
                        'family' => "'Source Code Pro', ui-monospace, monospace",
                        'google' => 'family=Source+Code+Pro:wght@400;500;700',
                ),
                'system'         => array(
                        'label'  => 'System Monospace',
                        'family' => "ui-monospace, SFMono-Regular, Menlo, Consolas, 'Liberation Mono', monospace",
                        'google' => '',
                ),
        );
}

/**
 * Default theme colors.
 *
 * @return array
 */
function nexora_default_colors() {
        return array(
                'nx_bg'     => '#070d08',
                'nx_surface' => '#0d160e',
                'nx_accent' => '#4ade80',
                'nx_text'   => '#e8f2ea',
                'nx_muted'  => '#8fa392',
        );
}

/**
 * Build the CSS custom properties from Customizer settings.
 *
 * @return string
 */
function nexora_css_vars() {
        $defaults = nexora_default_colors();
        $colors   = array();
        foreach ( $defaults as $key => $value ) {
                $colors[ $key ] = get_theme_mod( $key, $value );
        }

        $font_key  = get_theme_mod( 'nx_font', 'jetbrains-mono' );
        $fonts     = nexora_font_choices();
        $font      = isset( $fonts[ $font_key ] ) ? $fonts[ $font_key ] : $fonts['jetbrains-mono'];
        $font_size = (int) get_theme_mod( 'nx_font_size', 16 );

        $css  = ':root{';
        $css .= '--nx-bg:' . $colors['nx_bg'] . ';';
        $css .= '--nx-surface:' . $colors['nx_surface'] . ';';
        $css .= '--nx-accent:' . $colors['nx_accent'] . ';';
        $css .= '--nx-text:' . $colors['nx_text'] . ';';
        $css .= '--nx-muted:' . $colors['nx_muted'] . ';';
        $css .= '--nx-font-family:' . $font['family'] . ';';
        $css .= '--nx-font-size:' . $font_size . 'px;';
        $css .= '}';

        return $css;
}

/**
 * Front-end assets.
 */
function nexora_assets() {
        $font_key = get_theme_mod( 'nx_font', 'jetbrains-mono' );
        $fonts    = nexora_font_choices();
        $font     = isset( $fonts[ $font_key ] ) ? $fonts[ $font_key ] : $fonts['jetbrains-mono'];

        if ( ! empty( $font['google'] ) ) {
                wp_enqueue_style(
                        'nexora-fonts',
                        'https://fonts.googleapis.com/css2?' . $font['google'] . '&display=swap',
                        array(),
                        null
                );
        }

        wp_enqueue_style( 'nexora-style', get_template_directory_uri() . '/assets/css/main.css', array( 'wp-block-library' ), NEXORA_VERSION );
        wp_add_inline_style( 'nexora-style', nexora_css_vars() );
        wp_enqueue_script( 'nexora-script', get_template_directory_uri() . '/assets/js/main.js', array(), NEXORA_VERSION, true );

        if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
                wp_enqueue_script( 'comment-reply' );
        }
}
add_action( 'wp_enqueue_scripts', 'nexora_assets' );

/**
 * Block editor assets (so the editor canvas uses the same typeface).
 */
function nexora_editor_assets() {
        $font_key = get_theme_mod( 'nx_font', 'jetbrains-mono' );
        $fonts    = nexora_font_choices();
        $font     = isset( $fonts[ $font_key ] ) ? $fonts[ $font_key ] : $fonts['jetbrains-mono'];

        if ( ! empty( $font['google'] ) ) {
                wp_enqueue_style(
                        'nexora-editor-fonts',
                        'https://fonts.googleapis.com/css2?' . $font['google'] . '&display=swap',
                        array(),
                        null
                );
        }
}
add_action( 'enqueue_block_editor_assets', 'nexora_editor_assets' );

/**
 * Body classes.
 *
 * @param array $classes Body classes.
 * @return array
 */
function nexora_body_classes( $classes ) {
        if ( ! is_singular() ) {
                $classes[] = 'hfeed';
        }
        return $classes;
}
add_filter( 'body_class', 'nexora_body_classes' );

/**
 * Excerpt length.
 *
 * @param int $length Length.
 * @return int
 */
function nexora_excerpt_length( $length ) {
        return 26;
}
add_filter( 'excerpt_length', 'nexora_excerpt_length' );

/**
 * Excerpt "more".
 *
 * @param string $more More string.
 * @return string
 */
function nexora_excerpt_more( $more ) {
        return ' …';
}
add_filter( 'excerpt_more', 'nexora_excerpt_more' );

/**
 * Quote form handler (front-end form posts here via AJAX).
 */
function nexora_handle_quote() {
        check_ajax_referer( 'nx_quote', 'nx_nonce' );

        // Honeypot: real users never fill this hidden field.
        if ( ! empty( $_POST['nx_company'] ) ) {
                wp_send_json_success( array( 'message' => 'OK' ) );
        }

        $name    = isset( $_POST['nx_name'] ) ? sanitize_text_field( wp_unslash( $_POST['nx_name'] ) ) : '';
        $phone   = isset( $_POST['nx_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['nx_phone'] ) ) : '';
        $email   = isset( $_POST['nx_email'] ) ? sanitize_email( wp_unslash( $_POST['nx_email'] ) ) : '';
        $project = isset( $_POST['nx_project'] ) ? sanitize_text_field( wp_unslash( $_POST['nx_project'] ) ) : '';
        $message = isset( $_POST['nx_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['nx_message'] ) ) : '';

        if ( '' === $name || '' === $phone ) {
                wp_send_json_error( array( 'message' => __( 'Please fill in your name and phone number.', 'nexora' ) ) );
        }

        $quotes   = get_option( 'nx_quotes', array() );
        $quotes[] = array(
                'time'    => current_time( 'mysql' ),
                'name'    => $name,
                'phone'   => $phone,
                'email'   => $email,
                'project' => $project,
                'message' => $message,
        );
        if ( count( $quotes ) > 200 ) {
                $quotes = array_slice( $quotes, -200 );
        }
        update_option( 'nx_quotes', $quotes, false );

        wp_send_json_success(
                array(
                        'message' => __( 'Quote request received — we usually reply within hours, not days.', 'nexora' ),
                )
        );
}
add_action( 'wp_ajax_nx_quote', 'nexora_handle_quote' );
add_action( 'wp_ajax_nopriv_nx_quote', 'nexora_handle_quote' );

/**
 * REST endpoint for the quote form (works for logged-out visitors on hosts
 * where admin-ajax.php is restricted, e.g. InfinityFree).
 *
 * @param WP_REST_Request $request Request.
 * @return array
 */
function nexora_rest_quote( $request ) {
        // Honeypot: real users never fill this hidden field.
        if ( $request->get_param( 'nx_company' ) ) {
                return array(
                        'success' => true,
                        'data'    => array( 'message' => 'OK' ),
                );
        }

        $name    = sanitize_text_field( (string) $request->get_param( 'nx_name' ) );
        $phone   = sanitize_text_field( (string) $request->get_param( 'nx_phone' ) );
        $email   = sanitize_email( (string) $request->get_param( 'nx_email' ) );
        $project = sanitize_text_field( (string) $request->get_param( 'nx_project' ) );
        $message = sanitize_textarea_field( (string) $request->get_param( 'nx_message' ) );

        if ( '' === $name || '' === $phone ) {
                return array(
                        'success' => false,
                        'data'    => array( 'message' => __( 'Please fill in your name and phone number.', 'nexora' ) ),
                );
        }

        $quotes   = get_option( 'nx_quotes', array() );
        $quotes[] = array(
                'time'    => current_time( 'mysql' ),
                'name'    => $name,
                'phone'   => $phone,
                'email'   => $email,
                'project' => $project,
                'message' => $message,
        );
        if ( count( $quotes ) > 200 ) {
                $quotes = array_slice( $quotes, -200 );
        }
        update_option( 'nx_quotes', $quotes, false );

        return array(
                'success' => true,
                'data'    => array( 'message' => __( 'Quote request received — we usually reply within hours, not days.', 'nexora' ) ),
        );
}

/**
 * Register the REST route.
 */
function nexora_register_rest_routes() {
        register_rest_route(
                'nexora/v1',
                '/quote',
                array(
                        'methods'             => 'POST',
                        'permission_callback' => '__return_true',
                        'callback'            => 'nexora_rest_quote',
                )
        );
}
add_action( 'rest_api_init', 'nexora_register_rest_routes' );

/**
 * Admin page: quote requests under Tools.
 */
function nexora_quote_admin_menu() {
        add_management_page(
                __( 'Quote Requests', 'nexora' ),
                __( 'Quote Requests', 'nexora' ),
                'manage_options',
                'nexora-quotes',
                'nexora_quote_admin_page'
        );
}
add_action( 'admin_menu', 'nexora_quote_admin_menu' );

/**
 * Render the quote requests admin page.
 */
function nexora_quote_admin_page() {
        $quotes = array_reverse( get_option( 'nx_quotes', array() ) );
        echo '<div class="wrap"><h1>' . esc_html__( 'Quote Requests', 'nexora' ) . '</h1>';
        if ( empty( $quotes ) ) {
                echo '<p>' . esc_html__( 'No quote requests yet. Requests submitted through the quote form will appear here.', 'nexora' ) . '</p></div>';
                return;
        }
        echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Date', 'nexora' ) . '</th><th>' . esc_html__( 'Name', 'nexora' ) . '</th><th>' . esc_html__( 'Phone', 'nexora' ) . '</th><th>' . esc_html__( 'Email', 'nexora' ) . '</th><th>' . esc_html__( 'Project', 'nexora' ) . '</th><th>' . esc_html__( 'Message', 'nexora' ) . '</th></tr></thead><tbody>';
        foreach ( $quotes as $q ) {
                echo '<tr><td>' . esc_html( $q['time'] ) . '</td><td>' . esc_html( $q['name'] ) . '</td><td>' . esc_html( $q['phone'] ) . '</td><td>' . esc_html( $q['email'] ) . '</td><td>' . esc_html( $q['project'] ) . '</td><td>' . esc_html( $q['message'] ) . '</td></tr>';
        }
        echo '</tbody></table></div>';
}

/**
 * Include Customizer settings, content builders and the demo installer.
 */
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/content.php';
require get_template_directory() . '/inc/installer.php';
