<?php
/**
 * NexaLumina — functions and definitions.
 *
 * A dark terminal-style digital agency block theme.
 *
 * Architecture:
 * - All page content lives in 8 registered block patterns (patterns/*.html).
 *   Nothing is hardcoded in templates: the user inserts the patterns into a
 *   Page and every heading / paragraph / list / image becomes editable in the
 *   block editor.
 * - Global chrome (logo, nav menu, WhatsApp CTA, footer contact details) is
 *   rendered through the [nexalumina_*] shortcodes used by the header and
 *   footer template parts, driven by Customizer settings.
 * - On activation the theme auto-creates a "Home" page pre-filled with all
 *   patterns and assigns it as the static front page.
 *
 * @package NexaLumina
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit; // Direct access protection.
}

define( 'NEXALUMINA_VERSION', '1.0.0' );

/* -------------------------------------------------------------------------
 * 1. THEME SETUP
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'nexalumina_setup' ) ) {
        /**
         * Sets up theme supports, text domain and the "primary" nav menu location.
         *
         * @return void
         */
        function nexalumina_setup() {
                load_theme_textdomain( 'nexalumina', get_template_directory() . '/languages' );

                add_theme_support( 'automatic-feed-links' );
                add_theme_support( 'title-tag' );
                add_theme_support( 'post-thumbnails' );
                add_theme_support( 'responsive-embeds' );
                add_theme_support( 'align-wide' );
                add_theme_support(
                        'html5',
                        array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
                );
                add_theme_support(
                        'custom-logo',
                        array(
                                'height'      => 64,
                                'width'       => 260,
                                'flex-height' => true,
                                'flex-width'  => true,
                        )
                );

                register_nav_menus(
                        array(
                                'primary' => __( 'Primary Menu (Header)', 'nexalumina' ),
                        )
                );

                // Make the block-editor canvas use the same front-end stylesheet.
                add_editor_style( 'assets/css/main.css' );
        }
}
add_action( 'after_setup_theme', 'nexalumina_setup' );

/* -------------------------------------------------------------------------
 * 2. ASSETS (Google Fonts + main.css)
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'nexalumina_fonts_url' ) ) {
        /**
         * Google Fonts URL: JetBrains Mono (headings / buttons / nav) + Inter (body).
         *
         * @return string
         */
        function nexalumina_fonts_url() {
                return 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700;800&display=swap';
        }
}

if ( ! function_exists( 'nexalumina_enqueue_assets' ) ) {
        /**
         * Front-end stylesheets.
         *
         * @return void
         */
        function nexalumina_enqueue_assets() {
                wp_enqueue_style( 'nexalumina-fonts', nexalumina_fonts_url(), array(), null );
                wp_enqueue_style( 'nexalumina-style', get_stylesheet_uri(), array(), NEXALUMINA_VERSION );
                wp_enqueue_style(
                        'nexalumina-main',
                        get_theme_file_uri( 'assets/css/main.css' ),
                        array( 'nexalumina-fonts' ),
                        NEXALUMINA_VERSION
                );
        }
}
add_action( 'wp_enqueue_scripts', 'nexalumina_enqueue_assets' );

if ( ! function_exists( 'nexalumina_enqueue_editor_assets' ) ) {
        /**
         * Load the webfonts inside the block editor iframe so the canvas
         * matches the front end.
         *
         * @return void
         */
        function nexalumina_enqueue_editor_assets() {
                wp_enqueue_style( 'nexalumina-fonts-editor', nexalumina_fonts_url(), array(), null );
        }
}
add_action( 'enqueue_block_editor_assets', 'nexalumina_enqueue_editor_assets' );

/* -------------------------------------------------------------------------
 * 3. CUSTOMIZER — GLOBAL SETTINGS ONLY (logo comes from core "Site Identity")
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'nx_sanitize_hex' ) ) {
        /**
         * Sanitize a hex color (works outside the Customizer too).
         *
         * @param string $color Raw color value.
         * @return string Empty string when invalid.
         */
        function nx_sanitize_hex( $color ) {
                $color = trim( (string) $color );
                if ( '' === $color ) {
                        return '';
                }
                if ( preg_match( '/^#([A-Fa-f0-9]{3}){1,2}$/', $color ) ) {
                        return $color;
                }
                return '';
        }
}

if ( ! function_exists( 'nx_sanitize_whatsapp' ) ) {
        /**
         * Keep digits only (international format, e.g. 6281234567890).
         *
         * @param string $value Raw input.
         * @return string
         */
        function nx_sanitize_whatsapp( $value ) {
                return preg_replace( '/\D+/', '', (string) $value );
        }
}

if ( ! function_exists( 'nexalumina_customize_register' ) ) {
        /**
         * Register the "NexaLumina: Global Settings" Customizer section.
         *
         * @param WP_Customize_Manager $wp_customize Customizer manager.
         * @return void
         */
        function nexalumina_customize_register( $wp_customize ) {
                $wp_customize->add_section(
                        'nexalumina_globals',
                        array(
                                'title'       => __( 'NexaLumina: Global Settings', 'nexalumina' ),
                                'description' => __( 'Global-only settings: accent colors and the contact details used by the header and footer. All page content is edited from Pages in the block editor.', 'nexalumina' ),
                                'priority'    => 30,
                        )
                );

                // -- Accent colors (override CSS variables) --
                $wp_customize->add_setting(
                        'nexalumina_primary_color',
                        array(
                                'default'           => '#52de4f',
                                'sanitize_callback' => 'nx_sanitize_hex',
                        )
                );
                $wp_customize->add_control(
                        new WP_Customize_Color_Control(
                                $wp_customize,
                                'nexalumina_primary_color',
                                array(
                                        'label'   => __( 'Primary Color (Neon Green)', 'nexalumina' ),
                                        'section' => 'nexalumina_globals',
                                )
                        )
                );

                $wp_customize->add_setting(
                        'nexalumina_secondary_color',
                        array(
                                'default'           => '#6bc6d2',
                                'sanitize_callback' => 'nx_sanitize_hex',
                        )
                );
                $wp_customize->add_control(
                        new WP_Customize_Color_Control(
                                $wp_customize,
                                'nexalumina_secondary_color',
                                array(
                                        'label'   => __( 'Secondary Color (Cyan)', 'nexalumina' ),
                                        'section' => 'nexalumina_globals',
                                )
                        )
                );

                // -- WhatsApp number (chat buttons + footer) --
                $wp_customize->add_setting(
                        'nexalumina_whatsapp',
                        array(
                                'default'           => '6281234567890',
                                'sanitize_callback' => 'nx_sanitize_whatsapp',
                        )
                );
                $wp_customize->add_control(
                        'nexalumina_whatsapp',
                        array(
                                'label'       => __( 'WhatsApp Number (digits only)', 'nexalumina' ),
                                'description' => __( 'International format without "+", e.g. 6281234567890.', 'nexalumina' ),
                                'section'     => 'nexalumina_globals',
                                'type'        => 'text',
                        )
                );

                // -- Footer contact details --
                $wp_customize->add_setting(
                        'nexalumina_phone',
                        array(
                                'default'           => '+62 812-3456-7890',
                                'sanitize_callback' => 'sanitize_text_field',
                        )
                );
                $wp_customize->add_control(
                        'nexalumina_phone',
                        array(
                                'label'   => __( 'Phone Number', 'nexalumina' ),
                                'section' => 'nexalumina_globals',
                                'type'    => 'text',
                        )
                );

                $wp_customize->add_setting(
                        'nexalumina_email',
                        array(
                                'default'           => 'hello@nexalumina.com',
                                'sanitize_callback' => 'sanitize_email',
                        )
                );
                $wp_customize->add_control(
                        'nexalumina_email',
                        array(
                                'label'   => __( 'Email Address', 'nexalumina' ),
                                'section' => 'nexalumina_globals',
                                'type'    => 'text',
                        )
                );

                $wp_customize->add_setting(
                        'nexalumina_address',
                        array(
                                'default'           => 'Jakarta, Indonesia',
                                'sanitize_callback' => 'sanitize_text_field',
                        )
                );
                $wp_customize->add_control(
                        'nexalumina_address',
                        array(
                                'label'   => __( 'Office Address', 'nexalumina' ),
                                'section' => 'nexalumina_globals',
                                'type'    => 'text',
                        )
                );

                $wp_customize->add_setting(
                        'nexalumina_hours',
                        array(
                                'default'           => 'Mon – Fri, 09:00 – 18:00 WIB',
                                'sanitize_callback' => 'sanitize_text_field',
                        )
                );
                $wp_customize->add_control(
                        'nexalumina_hours',
                        array(
                                'label'   => __( 'Opening Hours', 'nexalumina' ),
                                'section' => 'nexalumina_globals',
                                'type'    => 'text',
                        )
                );
        }
}
add_action( 'customize_register', 'nexalumina_customize_register' );

if ( ! function_exists( 'nexalumina_print_css_vars' ) ) {
        /**
         * Print the Customizer color overrides as CSS variables in <head>.
         *
         * @return void
         */
        function nexalumina_print_css_vars() {
                $primary   = nx_sanitize_hex( get_theme_mod( 'nexalumina_primary_color', '#52de4f' ) );
                $secondary = nx_sanitize_hex( get_theme_mod( 'nexalumina_secondary_color', '#6bc6d2' ) );

                $primary   = $primary ? $primary : '#52de4f';
                $secondary = $secondary ? $secondary : '#6bc6d2';

                echo '<style id="nexalumina-css-vars">:root{--nx-primary:' . esc_html( $primary ) . ';--nx-secondary:' . esc_html( $secondary ) . ';}</style>' . "\n";
        }
}
add_action( 'wp_head', 'nexalumina_print_css_vars' );

/* -------------------------------------------------------------------------
 * 4. HELPERS (WhatsApp link, inline SVG icon library)
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'nx_get_whatsapp_number' ) ) {
        /**
         * WhatsApp number from the Customizer (digits only).
         *
         * @return string
         */
        function nx_get_whatsapp_number() {
                $number = nx_sanitize_whatsapp( get_theme_mod( 'nexalumina_whatsapp', '6281234567890' ) );
                return $number ? $number : '6281234567890';
        }
}

if ( ! function_exists( 'nx_wa_link' ) ) {
        /**
         * Build a https://wa.me/ link with an optional pre-filled message.
         *
         * @param string $text Pre-filled chat message.
         * @return string Escaped URL.
         */
        function nx_wa_link( $text = '' ) {
                $url = 'https://wa.me/' . nx_get_whatsapp_number();
                if ( '' !== $text ) {
                        $url .= '?text=' . rawurlencode( $text );
                }
                return esc_url( $url );
        }
}

if ( ! function_exists( 'nx_icon' ) ) {
        /**
         * Small inline SVG icon library used by the header / footer shortcodes.
         *
         * @param string $name Icon key.
         * @param int    $size Pixel size (width & height).
         * @return string SVG markup (empty string for unknown keys).
         */
        function nx_icon( $name, $size = 16 ) {
                $size = (int) $size;

                // Lucide-style stroke icons.
                $stroke_icons = array(
                        'message' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
                        'mail'    => '<path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22,6 12,13 2,6"/>',
                        'phone'   => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
                        'pin'     => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
                        'clock'   => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
                );

                // Brand (solid) icons.
                $brand_icons = array(
                        'facebook'  => '<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>',
                        'instagram' => '<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>',
                        'dribbble'  => '<path d="M12 24C5.385 24 0 18.615 0 12S5.385 0 12 0s12 5.385 12 12-5.385 12-12 12zm10.12-10.358c-.35-.11-3.17-.953-6.384-.438 1.34 3.684 1.887 6.684 1.992 7.308 2.3-1.555 3.936-4.02 4.395-6.87zm-6.115 7.808c-.153-.9-.75-4.032-2.19-7.77l-.066.02c-5.79 2.015-7.86 6.025-8.04 6.4 1.73 1.358 3.92 2.166 6.29 2.166 1.42 0 2.77-.29 4-.814zm-11.62-2.58c.232-.4 3.045-5.055 8.332-6.765.135-.045.27-.084.405-.12-.26-.585-.54-1.167-.832-1.74C7.17 11.775 2.206 11.71 1.756 11.7l-.004.312c0 2.633.998 5.037 2.634 6.855zm-2.42-8.955c.46.008 4.683.026 9.477-1.248-1.698-3.018-3.53-5.558-3.8-5.928-2.868 1.35-5.01 3.99-5.676 7.17zM9.6 2.052c.282.38 2.145 2.914 3.822 6 3.645-1.365 5.19-3.44 5.373-3.702-1.81-1.61-4.19-2.586-6.795-2.586-.825 0-1.63.1-2.4.285zm10.335 3.483c-.218.29-1.935 2.493-5.724 4.04.24.49.47.985.68 1.486.08.18.15.36.22.53 3.41-.43 6.8.26 7.14.33-.02-2.42-.88-4.64-2.31-6.38z"/>',
                        'linkedin'  => '<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/>',
                        'youtube'   => '<path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>',
                        'whatsapp'  => '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>',
                );

                if ( isset( $stroke_icons[ $name ] ) ) {
                        return '<svg class="nx-svg nx-svg-' . esc_attr( $name ) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $stroke_icons[ $name ] . '</svg>';
                }

                if ( isset( $brand_icons[ $name ] ) ) {
                        return '<svg class="nx-svg nx-svg-' . esc_attr( $name ) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="currentColor" aria-hidden="true" focusable="false">' . $brand_icons[ $name ] . '</svg>';
                }

                return '';
        }
}

if ( ! function_exists( 'nx_get_blog_url' ) ) {
        /**
         * Best URL for the "Blog" nav item: the posts page permalink when set,
         * otherwise the #blog anchor of the front page (Results section).
         *
         * @return string
         */
        function nx_get_blog_url() {
                $posts_page_id = (int) get_option( 'page_for_posts' );
                if ( $posts_page_id && get_post_status( $posts_page_id ) ) {
                        $url = get_permalink( $posts_page_id );
                        if ( $url ) {
                                return $url;
                        }
                }
                return home_url( '/#blog' );
        }
}

/* -------------------------------------------------------------------------
 * 5. BLOCK PATTERNS — definitions, registration, home-page builder
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'nexalumina_get_pattern_definitions' ) ) {
        /**
         * The 8 section patterns shipped with the theme.
         *
         * Keys are pattern slugs, values describe the markup file (inside
         * /patterns) plus the admin-facing title / description.
         *
         * @return array<int, array<string, string>>
         */
        function nexalumina_get_pattern_definitions() {
                return array(
                        array(
                                'slug'        => 'nexalumina/hero',
                                'file'        => 'hero.html',
                                'title'       => __( 'NexaLumina — Hero with Quote Form', 'nexalumina' ),
                                'description' => __( 'Big headline, checklist, CTAs and the "Get Your Free Quote" WhatsApp form card. Anchor: #home / #quote.', 'nexalumina' ),
                                'keywords'    => array( 'nexalumina', 'hero', 'quote', 'form' ),
                        ),
                        array(
                                'slug'        => 'nexalumina/services',
                                'file'        => 'services.html',
                                'title'       => __( 'NexaLumina — Services (6 Cards)', 'nexalumina' ),
                                'description' => __( '"// WHAT WE DO" — six compact service cards in one row. Anchor: #services.', 'nexalumina' ),
                                'keywords'    => array( 'nexalumina', 'services', 'cards' ),
                        ),
                        array(
                                'slug'        => 'nexalumina/process',
                                'file'        => 'process.html',
                                'title'       => __( 'NexaLumina — Process (5 Steps)', 'nexalumina' ),
                                'description' => __( '"// OUR PROCESS" — five numbered step cards with circular arrow connectors. Anchor: #about.', 'nexalumina' ),
                                'keywords'    => array( 'nexalumina', 'process', 'steps' ),
                        ),
                        array(
                                'slug'        => 'nexalumina/why-us',
                                'file'        => 'why-us.html',
                                'title'       => __( 'NexaLumina — Why Choose Us (Hex Icons)', 'nexalumina' ),
                                'description' => __( '"// WHY CHOOSE US" — six hexagon-icon feature items inside a bordered panel.', 'nexalumina' ),
                                'keywords'    => array( 'nexalumina', 'features', 'hexagon' ),
                        ),
                        array(
                                'slug'        => 'nexalumina/pricing',
                                'file'        => 'pricing.html',
                                'title'       => __( 'NexaLumina — Pricing (2 Packages)', 'nexalumina' ),
                                'description' => __( '"// PRICING" — Starter / Business cards with illustration, feature checklist and "MOST POPULAR" ribbon. Anchor: #pricing.', 'nexalumina' ),
                                'keywords'    => array( 'nexalumina', 'pricing', 'packages' ),
                        ),
                        array(
                                'slug'        => 'nexalumina/case-studies',
                                'file'        => 'case-studies.html',
                                'title'       => __( 'NexaLumina — Case Studies Carousel', 'nexalumina' ),
                                'description' => __( '"// OUR WORK" — horizontally scrollable case-study cards with arrow buttons. Anchor: #portfolio.', 'nexalumina' ),
                                'keywords'    => array( 'nexalumina', 'portfolio', 'carousel', 'case studies' ),
                        ),
                        array(
                                'slug'        => 'nexalumina/security',
                                'file'        => 'security.html',
                                'title'       => __( 'NexaLumina — Security & Trust', 'nexalumina' ),
                                'description' => __( '"// SECURITY & TRUST" — shield heading and six trust tiles inside a bordered panel.', 'nexalumina' ),
                                'keywords'    => array( 'nexalumina', 'security', 'trust' ),
                        ),
                        array(
                                'slug'        => 'nexalumina/results-kpi',
                                'file'        => 'results-kpi.html',
                                'title'       => __( 'NexaLumina — Results & KPI Stats', 'nexalumina' ),
                                'description' => __( '"// OUR RESULTS" — copy block plus a 2×2 KPI stat grid. Anchor: #blog.', 'nexalumina' ),
                                'keywords'    => array( 'nexalumina', 'results', 'stats', 'kpi' ),
                        ),
                );
        }
}

if ( ! function_exists( 'nexalumina_pattern_content' ) ) {
        /**
         * Read a pattern markup file and resolve its URL tokens:
         *   {{NX_IMG}}  -> theme assets/images URL (screenshots & illustrations)
         *   {{NX_HOME}} -> site home URL (used for #anchor links)
         *   {{NX_WA}}   -> WhatsApp number from the Customizer
         *
         * @param string $file File name inside the /patterns folder.
         * @return string Block markup (empty string when the file is missing).
         */
        function nexalumina_pattern_content( $file ) {
                $path = get_theme_file_path( 'patterns/' . $file );
                if ( ! $path || ! file_exists( $path ) ) {
                        return '';
                }

                $content = (string) file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
                if ( '' === $content ) {
                        return '';
                }

                $tokens = array(
                        '{{NX_IMG}}'  => get_theme_file_uri( 'assets/images' ),
                        '{{NX_HOME}}' => home_url( '/' ),
                        '{{NX_WA}}'   => nx_get_whatsapp_number(),
                );

                return str_replace( array_keys( $tokens ), array_values( $tokens ), $content );
        }
}

if ( ! function_exists( 'nexalumina_register_block_patterns' ) ) {
        /**
         * Register the "nexalumina" pattern category and all 8 section patterns.
         *
         * @return void
         */
        function nexalumina_register_block_patterns() {
                if ( function_exists( 'register_block_pattern_category' ) ) {
                        register_block_pattern_category(
                                'nexalumina',
                                array( 'label' => __( 'NexaLumina Sections', 'nexalumina' ) )
                        );
                }

                if ( ! function_exists( 'register_block_pattern' ) ) {
                        return;
                }

                foreach ( nexalumina_get_pattern_definitions() as $definition ) {
                        $content = nexalumina_pattern_content( $definition['file'] );
                        if ( '' === $content ) {
                                continue;
                        }

                        register_block_pattern(
                                $definition['slug'],
                                array(
                                        'title'       => $definition['title'],
                                        'description' => $definition['description'],
                                        'categories'  => array( 'nexalumina' ),
                                        'keywords'    => $definition['keywords'],
                                        'inserter'    => true,
                                        'content'     => $content,
                                )
                        );
                }
        }
}
add_action( 'init', 'nexalumina_register_block_patterns' );

if ( ! function_exists( '_nx_build_pattern_content' ) ) {
        /**
         * Concatenate every section pattern into one block-markup string.
         * Used to pre-fill the auto-created "Home" page, so the whole
         * landing page lives in the database and stays editable.
         *
         * @return string
         */
        function _nx_build_pattern_content() {
                $parts = array();

                foreach ( nexalumina_get_pattern_definitions() as $definition ) {
                        $content = nexalumina_pattern_content( $definition['file'] );
                        if ( '' !== $content ) {
                                $parts[] = $content;
                        }
                }

                return implode( "\n\n", $parts );
        }
}

if ( ! function_exists( 'nexalumina_maybe_create_home_page' ) ) {
        /**
         * After switching to the theme: create a "Home" page pre-filled with all
         * section patterns and assign it as the static front page — but only when
         * no static front page exists yet.
         *
         * @return void
         */
        function nexalumina_maybe_create_home_page() {
                // 1. Never hijack an existing static front page.
                $front_id = (int) get_option( 'page_on_front' );
                if ( $front_id && 'publish' === get_post_status( $front_id ) ) {
                        return;
                }

                $content = _nx_build_pattern_content();
                if ( '' === $content ) {
                        return;
                }

                // 2. Reuse an existing (empty) Home page when possible.
                $existing = get_page_by_path( 'home', OBJECT, 'page' );
                if ( $existing instanceof WP_Post ) {
                        if ( '' === trim( (string) $existing->post_content ) ) {
                                wp_update_post(
                                        array(
                                                'ID'           => $existing->ID,
                                                'post_content' => $content,
                                                'post_status'  => 'publish',
                                        )
                                );
                        }
                        $new_id = (int) $existing->ID;
                } else {
                        // 3. Otherwise insert a brand-new pre-filled Home page.
                        $new_id = (int) wp_insert_post(
                                array(
                                        'post_title'   => __( 'Home', 'nexalumina' ),
                                        'post_name'    => 'home',
                                        'post_status'  => 'publish',
                                        'post_type'    => 'page',
                                        'post_content' => $content,
                                )
                        );
                }

                if ( $new_id < 1 ) {
                        return;
                }

                // 4. Make it the static front page.
                update_option( 'show_on_front', 'page' );
                update_option( 'page_on_front', $new_id );
        }
}
add_action( 'after_switch_theme', 'nexalumina_maybe_create_home_page' );

/* -------------------------------------------------------------------------
 * 6. HEADER / FOOTER SHORTCODES (used by parts/header.html & parts/footer.html)
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'nx_render_brand' ) ) {
        /**
         * Site brand: the Customizer logo when set, otherwise the default
         * NexaLumina terminal logo ( ">_" chip + NEXA green + LUMINA white ).
         *
         * @return string
         */
        function nx_render_brand() {
                if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
                        $logo = get_custom_logo(); // Already escaped by core.
                        if ( $logo ) {
                                return $logo;
                        }
                }

                return sprintf(
                        '<a class="nx-logo" href="%1$s" rel="home" aria-label="%2$s">' .
                        '<span class="nx-logo-mark" aria-hidden="true">&gt;_</span>' .
                        '<span class="nx-logo-text"><span class="nx-logo-green">NEXA</span><span class="nx-logo-white">LUMINA</span></span>' .
                        '</a>',
                        esc_url( home_url( '/' ) ),
                        esc_attr( get_bloginfo( 'name' ) )
                );
        }
}

if ( ! function_exists( 'nx_fallback_menu' ) ) {
        /**
         * Demo menu used until the admin assigns a real menu to "primary":
         * the 7 one-page anchors of the landing page.
         *
         * @param array $args wp_nav_menu() arguments.
         * @return void
         */
        function nx_fallback_menu( $args = array() ) {
                $menu_class = isset( $args['menu_class'] ) && $args['menu_class'] ? $args['menu_class'] : 'nx-menu';

                $items = array(
                        __( 'HOME', 'nexalumina' )      => home_url( '/' ),
                        __( 'SERVICES', 'nexalumina' )  => home_url( '/#services' ),
                        __( 'PORTFOLIO', 'nexalumina' ) => home_url( '/#portfolio' ),
                        __( 'PRICING', 'nexalumina' )   => home_url( '/#pricing' ),
                        __( 'ABOUT US', 'nexalumina' )  => home_url( '/#about' ),
                        __( 'BLOG', 'nexalumina' )      => nx_get_blog_url(),
                        __( 'CONTACT', 'nexalumina' )   => home_url( '/#contact' ),
                );

                echo '<ul class="' . esc_attr( $menu_class ) . '">';
                $index = 0;
                foreach ( $items as $label => $url ) {
                        $active = ( 0 === $index && is_front_page() ) ? ' class="nx-active"' : '';
                        echo '<li' . $active . '><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
                        $index++;
                }
                echo '</ul>';
        }
}

if ( ! function_exists( 'nx_render_nav' ) ) {
        /**
         * Primary navigation: wp_nav_menu( 'primary' ) with a demo-menu fallback,
         * wrapped in a CSS-only (checkbox hack) mobile toggle — no JS required.
         *
         * @return string
         */
        function nx_render_nav() {
                $out = '<input type="checkbox" id="nx-nav-toggle" class="nx-nav-toggle" aria-label="' . esc_attr__( 'Toggle navigation menu', 'nexalumina' ) . '">';
                $out .= '<div class="nx-nav-wrap">';

                $out .= '<label for="nx-nav-toggle" class="nx-burger" aria-label="' . esc_attr__( 'Menu', 'nexalumina' ) . '">';
                $out .= '<span class="nx-burger-box" aria-hidden="true"><span class="nx-burger-line"></span><span class="nx-burger-line"></span><span class="nx-burger-line"></span></span>';
                $out .= '</label>';

                ob_start();
                wp_nav_menu(
                        array(
                                'theme_location'  => 'primary',
                                'container'       => 'nav',
                                'container_class' => 'nx-nav',
                                'container_aria_label' => __( 'Primary navigation', 'nexalumina' ),
                                'menu_class'      => 'nx-menu',
                                'fallback_cb'     => 'nx_fallback_menu',
                                'depth'           => 1,
                                'echo'            => true,
                        )
                );
                $out .= ob_get_clean();

                $out .= '</div>';

                return $out;
        }
}

if ( ! function_exists( 'nx_render_header_actions' ) ) {
        /**
         * Header right side: square WhatsApp chat icon button + the green
         * "GET A QUOTE" button pointing at the #quote form on the front page.
         *
         * @return string
         */
        function nx_render_header_actions() {
                $out = '<div class="nx-header-actions">';

                $out .= '<a class="nx-icon-btn" href="' . nx_wa_link( __( 'Hello NexaLumina! I would like to chat.', 'nexalumina' ) ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr__( 'Chat with us on WhatsApp', 'nexalumina' ) . '">';
                $out .= nx_icon( 'message', 16 );
                $out .= '</a>';

                $out .= '<a class="nx-btn nx-btn-solid nx-btn-sm" href="' . esc_url( home_url( '/#quote' ) ) . '">' . esc_html__( 'GET A QUOTE', 'nexalumina' ) . ' &rarr;</a>';

                $out .= '</div>';

                return $out;
        }
}

if ( ! function_exists( 'nx_render_footer' ) ) {
        /**
         * The 4-column footer (brand + socials, quick links, services, contact)
         * and the bottom bar. Contact values come from the Customizer theme mods.
         *
         * @return string
         */
        function nx_render_footer() {
                $phone    = get_theme_mod( 'nexalumina_phone', '+62 812-3456-7890' );
                $email    = get_theme_mod( 'nexalumina_email', 'hello@nexalumina.com' );
                $address  = get_theme_mod( 'nexalumina_address', 'Jakarta, Indonesia' );
                $hours    = get_theme_mod( 'nexalumina_hours', 'Mon – Fri, 09:00 – 18:00 WIB' );
                $home     = home_url( '/' );
                $blog_url = nx_get_blog_url();
                $wa_link  = nx_wa_link( __( 'Hello NexaLumina!', 'nexalumina' ) );

                $socials = array(
                        'facebook'  => array( __( 'Facebook', 'nexalumina' ), '#' ),
                        'instagram' => array( __( 'Instagram', 'nexalumina' ), '#' ),
                        'dribbble'  => array( __( 'Dribbble', 'nexalumina' ), '#' ),
                        'linkedin'  => array( __( 'LinkedIn', 'nexalumina' ), '#' ),
                        'youtube'   => array( __( 'YouTube', 'nexalumina' ), '#' ),
                        'whatsapp'  => array( __( 'WhatsApp', 'nexalumina' ), $wa_link ),
                );

                $quick_links = array(
                        __( 'Home', 'nexalumina' )      => $home,
                        __( 'Services', 'nexalumina' )  => $home . '#services',
                        __( 'Portfolio', 'nexalumina' ) => $home . '#portfolio',
                        __( 'Pricing', 'nexalumina' )   => $home . '#pricing',
                        __( 'About Us', 'nexalumina' )  => $home . '#about',
                        __( 'Blog', 'nexalumina' )      => $blog_url,
                        __( 'Contact', 'nexalumina' )   => $home . '#contact',
                );

                $service_links = array(
                        __( 'Web Development', 'nexalumina' )          => $home . '#services',
                        __( 'E-Commerce Solutions', 'nexalumina' )     => $home . '#services',
                        __( 'Mobile App Development', 'nexalumina' )   => $home . '#services',
                        __( 'Web Apps & Tools', 'nexalumina' )         => $home . '#services',
                        __( 'UI/UX Design', 'nexalumina' )             => $home . '#services',
                        __( 'SEO Optimization', 'nexalumina' )         => $home . '#services',
                        __( 'Hosting & Support', 'nexalumina' )        => $home . '#services',
                );

                ob_start();
                ?>
                <div class="nx-footer">
                        <div class="nx-footer-inner nx-container">

                                <div class="nx-footer-grid">
                                        <div class="nx-footer-col nx-footer-brand">
                                                <?php echo nx_render_brand(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                                                <p class="nx-footer-tagline"><?php esc_html_e( 'We design, we build, we grow. We help businesses dominate the digital world with websites that actually perform.', 'nexalumina' ); ?></p>
                                                <div class="nx-socials">
                                                        <?php foreach ( $socials as $icon => $social ) : ?>
                                                                <a class="nx-social" href="<?php echo esc_url( $social[1] ); ?>"<?php echo 0 === strpos( $social[1], 'http' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> aria-label="<?php echo esc_attr( $social[0] ); ?>">
                                                                        <?php echo nx_icon( $icon, 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                                                                </a>
                                                        <?php endforeach; ?>
                                                </div>
                                        </div>

                                        <nav class="nx-footer-col" aria-label="<?php esc_attr_e( 'Quick links', 'nexalumina' ); ?>">
                                                <h3 class="nx-footer-heading"><?php esc_html_e( 'QUICK LINKS', 'nexalumina' ); ?></h3>
                                                <ul class="nx-footer-links">
                                                        <?php foreach ( $quick_links as $label => $url ) : ?>
                                                                <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
                                                        <?php endforeach; ?>
                                                </ul>
                                        </nav>

                                        <nav class="nx-footer-col" aria-label="<?php esc_attr_e( 'Our services', 'nexalumina' ); ?>">
                                                <h3 class="nx-footer-heading"><?php esc_html_e( 'OUR SERVICES', 'nexalumina' ); ?></h3>
                                                <ul class="nx-footer-links">
                                                        <?php foreach ( $service_links as $label => $url ) : ?>
                                                                <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
                                                        <?php endforeach; ?>
                                                </ul>
                                        </nav>

                                        <div class="nx-footer-col">
                                                <h3 class="nx-footer-heading"><?php esc_html_e( 'CONTACT US', 'nexalumina' ); ?></h3>
                                                <ul class="nx-footer-contact">
                                                        <li>
                                                                <span class="nx-contact-ico"><?php echo nx_icon( 'mail', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                                                                <span class="nx-contact-text">
                                                                        <span class="nx-contact-label"><?php esc_html_e( 'Email', 'nexalumina' ); ?></span>
                                                                        <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                                                                </span>
                                                        </li>
                                                        <li>
                                                                <span class="nx-contact-ico"><?php echo nx_icon( 'phone', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                                                                <span class="nx-contact-text">
                                                                        <span class="nx-contact-label"><?php esc_html_e( 'Phone / WhatsApp', 'nexalumina' ); ?></span>
                                                                        <a href="tel:<?php echo esc_attr( preg_replace( '/\D+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
                                                                </span>
                                                        </li>
                                                        <li>
                                                                <span class="nx-contact-ico"><?php echo nx_icon( 'pin', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                                                                <span class="nx-contact-text">
                                                                        <span class="nx-contact-label"><?php esc_html_e( 'Office', 'nexalumina' ); ?></span>
                                                                        <span class="nx-contact-value"><?php echo esc_html( $address ); ?></span>
                                                                </span>
                                                        </li>
                                                        <li>
                                                                <span class="nx-contact-ico"><?php echo nx_icon( 'clock', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                                                                <span class="nx-contact-text">
                                                                        <span class="nx-contact-label"><?php esc_html_e( 'Hours', 'nexalumina' ); ?></span>
                                                                        <span class="nx-contact-value"><?php echo esc_html( $hours ); ?></span>
                                                                </span>
                                                        </li>
                                                </ul>
                                        </div>
                                </div>

                                <div class="nx-footer-bottom">
                                        <p class="nx-copyright">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'NexaLumina. All rights reserved.', 'nexalumina' ); ?></p>
                                        <p class="nx-legal">
                                                <a href="#"><?php esc_html_e( 'Privacy Policy', 'nexalumina' ); ?></a>
                                                <span class="nx-legal-sep" aria-hidden="true">&middot;</span>
                                                <a href="#"><?php esc_html_e( 'Terms of Service', 'nexalumina' ); ?></a>
                                        </p>
                                </div>

                        </div>
                </div>
                <?php
                return ob_get_clean();
        }
}

if ( ! function_exists( 'nexalumina_register_shortcodes' ) ) {
        /**
         * Register the shortcodes consumed by the header / footer template parts.
         *
         * @return void
         */
        function nexalumina_register_shortcodes() {
                add_shortcode( 'nexalumina_brand', 'nx_render_brand' );
                add_shortcode( 'nexalumina_nav', 'nx_render_nav' );
                add_shortcode( 'nexalumina_actions', 'nx_render_header_actions' );
                add_shortcode( 'nexalumina_footer', 'nx_render_footer' );
        }
}
add_action( 'init', 'nexalumina_register_shortcodes' );
