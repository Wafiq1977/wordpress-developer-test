<?php
/**
 * NexaLumina theme functions.
 *
 * ARCHITECTURE (no hardcoding):
 * - All section content  -> ACF fields on the "Home" page (Pages > Home).
 * - Global appearance    -> WordPress Customizer (logo, colors, fonts, CTA, footer).
 * - Navigation menus     -> Appearance > Menus.
 * - Images               -> Media Library (bundled demo images imported on activation).
 * - Quote form           -> Built into the theme (AJAX, saved to DB, listed under
 *                           "Quote Requests" in the admin — no external plugin needed).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'NEXA_VERSION', '1.1.0' );

/* -------------------------------------------------------------------------
 * 1. THEME SETUP
 * ---------------------------------------------------------------------- */
function nexa_setup() {
	load_theme_textdomain( 'nexalumina', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'primary'           => __( 'Primary Menu (Header)', 'nexalumina' ),
		'footer_quicklinks' => __( 'Footer — Quick Links', 'nexalumina' ),
		'footer_services'   => __( 'Footer — Our Services', 'nexalumina' ),
	) );
}
add_action( 'after_setup_theme', 'nexa_setup' );

/* -------------------------------------------------------------------------
 * 2. ASSETS (Google Fonts + CSS + JS)
 * ---------------------------------------------------------------------- */
function nexa_assets() {
	$heading_font = get_theme_mod( 'nexa_heading_font', 'JetBrains Mono' );
	$body_font    = get_theme_mod( 'nexa_body_font', 'Inter' );

	wp_enqueue_style(
		'nexa-google-fonts',
		'https://fonts.googleapis.com/css2?family=' . rawurlencode( $heading_font ) . ':wght@400;500;600;700;800&family=' . rawurlencode( $body_font ) . ':wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'nexa-main', get_template_directory_uri() . '/assets/css/main.css', array(), NEXA_VERSION );
	wp_enqueue_script( 'nexa-main', get_template_directory_uri() . '/assets/js/main.js', array(), NEXA_VERSION, true );

	// Expose Customizer colors as CSS variables.
	$css = sprintf(
		':root{--nx-green:%s;--nx-blue:%s;--nx-teal:%s;--nx-bg:%s;--nx-panel:%s;--nx-heading-font:%s;--nx-body-font:%s;}',
		esc_attr( get_theme_mod( 'nexa_color_green', '#3ee66a' ) ),
		esc_attr( get_theme_mod( 'nexa_color_blue', '#4da6ff' ) ),
		esc_attr( get_theme_mod( 'nexa_color_teal', '#2dd4bf' ) ),
		esc_attr( get_theme_mod( 'nexa_color_bg', '#050807' ) ),
		esc_attr( get_theme_mod( 'nexa_color_panel', '#0b120e' ) ),
		wp_kses( $heading_font, array() ),
		wp_kses( $body_font, array() )
	);
	wp_add_inline_style( 'nexa-main', $css );

	// AJAX url + nonce for the built-in quote form.
	wp_localize_script( 'nexa-main', 'nexaData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'nexa_quote_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'nexa_assets' );

/* -------------------------------------------------------------------------
 * 3. CUSTOMIZER — GLOBAL THEME SETTINGS ONLY
 * ---------------------------------------------------------------------- */
function nexa_customize_register( $wp_customize ) {

	// ----- Section: Brand (two-tone wordmark) -----
	$wp_customize->add_section( 'nexa_brand', array(
		'title'       => __( 'Nexa — Brand Wordmark', 'nexalumina' ),
		'description' => __( 'The two-color logo text shown in the header and footer (used when no logo image is set).', 'nexalumina' ),
		'priority'    => 29,
	) );
	foreach ( array(
		'nexa_brand_green' => array( 'label' => __( 'Green part (e.g. NEXA)', 'nexalumina' ), 'default' => 'NEXA' ),
		'nexa_brand_white' => array( 'label' => __( 'White part (e.g. LUMINA)', 'nexalumina' ), 'default' => 'LUMINA' ),
	) as $key => $args ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $args['default'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $args['label'],
			'section' => 'nexa_brand',
		) );
	}

	// ----- Section: Colors -----
	$wp_customize->add_section( 'nexa_colors', array(
		'title'    => __( 'Nexa — Colors', 'nexalumina' ),
		'priority' => 30,
	) );

	$colors = array(
		'nexa_color_green' => array( 'label' => __( 'Primary Green (accent)', 'nexalumina' ), 'default' => '#3ee66a' ),
		'nexa_color_blue'  => array( 'label' => __( 'Secondary Blue (SHIP word)', 'nexalumina' ), 'default' => '#4da6ff' ),
		'nexa_color_teal'  => array( 'label' => __( 'Teal (secondary accents)', 'nexalumina' ), 'default' => '#2dd4bf' ),
		'nexa_color_bg'    => array( 'label' => __( 'Page Background', 'nexalumina' ), 'default' => '#050807' ),
		'nexa_color_panel' => array( 'label' => __( 'Card / Panel Background', 'nexalumina' ), 'default' => '#0b120e' ),
	);
	foreach ( $colors as $key => $args ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $args['default'],
			'sanitize_callback' => 'sanitize_hex_color',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $key, array(
			'label'   => $args['label'],
			'section' => 'nexa_colors',
		) ) );
	}

	// ----- Section: Typography -----
	$wp_customize->add_section( 'nexa_typography', array(
		'title'    => __( 'Nexa — Typography', 'nexalumina' ),
		'priority' => 31,
	) );

	$fonts = array( 'JetBrains Mono' => 'JetBrains Mono', 'Space Mono' => 'Space Mono', 'IBM Plex Mono' => 'IBM Plex Mono', 'Fira Code' => 'Fira Code', 'Inter' => 'Inter', 'Poppins' => 'Poppins', 'DM Sans' => 'DM Sans' );
	foreach ( array(
		'nexa_heading_font' => __( 'Heading Font (mono style recommended)', 'nexalumina' ),
		'nexa_body_font'    => __( 'Body Font', 'nexalumina' ),
	) as $key => $label ) {
		$wp_customize->add_setting( $key, array(
			'default'           => 'nexa_heading_font' === $key ? 'JetBrains Mono' : 'Inter',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'nexa_typography',
			'type'    => 'select',
			'choices' => $fonts,
		) );
	}

	// ----- Section: Global CTA & Contact -----
	$wp_customize->add_section( 'nexa_global', array(
		'title'    => __( 'Nexa — Global CTA & Contact', 'nexalumina' ),
		'priority' => 32,
	) );

	$fields = array(
		'nexa_cta_label'   => array( 'label' => __( 'Header CTA label', 'nexalumina' ), 'default' => 'GET A QUOTE' ),
		'nexa_cta_href'    => array( 'label' => __( 'Header CTA link', 'nexalumina' ), 'default' => '#quote' ),
		'nexa_whatsapp'    => array( 'label' => __( 'WhatsApp number (format: 62812xxxxxxx)', 'nexalumina' ), 'default' => '6281234567890' ),
		'nexa_email'       => array( 'label' => __( 'Footer email', 'nexalumina' ), 'default' => 'hello@nexalumina.com' ),
		'nexa_phone'       => array( 'label' => __( 'Footer phone', 'nexalumina' ), 'default' => '+62 812-3456-7890' ),
		'nexa_address'     => array( 'label' => __( 'Footer address', 'nexalumina' ), 'default' => 'Jakarta, Indonesia' ),
		'nexa_hours'       => array( 'label' => __( 'Footer business hours', 'nexalumina' ), 'default' => 'Mon – Sat: 09:00 – 18:00 WIB' ),
		'nexa_tagline'     => array( 'label' => __( 'Footer brand tagline', 'nexalumina' ), 'default' => 'We design, we build, we grow. We help businesses dominate the digital world with websites that actually perform.', 'type' => 'textarea' ),
		'nexa_copyright'   => array( 'label' => __( 'Footer copyright', 'nexalumina' ), 'default' => '© 2025 NexaLumina. All rights reserved.' ),
		'nexa_social_fb'   => array( 'label' => __( 'Facebook URL', 'nexalumina' ), 'default' => '#' ),
		'nexa_social_ig'   => array( 'label' => __( 'Instagram URL', 'nexalumina' ), 'default' => '#' ),
		'nexa_social_li'   => array( 'label' => __( 'LinkedIn URL', 'nexalumina' ), 'default' => '#' ),
		'nexa_social_yt'   => array( 'label' => __( 'YouTube URL', 'nexalumina' ), 'default' => '#' ),
		'nexa_social_dr'   => array( 'label' => __( 'Dribbble URL', 'nexalumina' ), 'default' => '#' ),
	);
	foreach ( $fields as $key => $args ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $args['default'],
			'sanitize_callback' => 'textarea' === ( $args['type'] ?? '' ) ? 'sanitize_textarea_field' : 'sanitize_text_field',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $args['label'],
			'section' => 'nexa_global',
			'type'    => $args['type'] ?? 'text',
		) );
	}
}
add_action( 'customize_register', 'nexa_customize_register' );

/* -------------------------------------------------------------------------
 * 4. BUILT-IN QUOTE FORM (no plugin required)
 *    Frontend form -> AJAX -> saved to DB -> listed in admin.
 * ---------------------------------------------------------------------- */

/** Create the submissions table (runs on theme activation). */
function nexa_create_quotes_table() {
	global $wpdb;
	$table = $wpdb->prefix . 'nexa_quote_requests';
	$charset = $wpdb->get_charset_collate();
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( "CREATE TABLE {$table} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		name VARCHAR(191) NOT NULL DEFAULT '',
		email VARCHAR(191) NOT NULL DEFAULT '',
		phone VARCHAR(60) NOT NULL DEFAULT '',
		interest VARCHAR(191) NOT NULL DEFAULT '',
		message TEXT NULL,
		created_at DATETIME NOT NULL,
		PRIMARY KEY (id)
	) {$charset};" );
}

/** AJAX handler: validate, store, (try to) notify admin. */
function nexa_ajax_quote() {
	check_ajax_referer( 'nexa_quote_nonce', 'nonce' );

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$interest= sanitize_text_field( wp_unslash( $_POST['interest'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( empty( $name ) || empty( $interest ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in your name and tell us what you need.', 'nexalumina' ) ), 400 );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'nexalumina' ) ), 400 );
	}

	global $wpdb;
	$wpdb->insert(
		$wpdb->prefix . 'nexa_quote_requests',
		array(
			'name'     => $name,
			'email'    => $email,
			'phone'    => $phone,
			'interest' => $interest,
			'message'  => $message,
			'created_at' => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	// Best-effort email notification (some free hosts disable mail — entries
	// are always safely stored and visible under "Quote Requests").
	$admin_email = get_option( 'admin_email' );
	wp_mail(
		$admin_email,
		sprintf( '[%s] New quote request from %s', get_bloginfo( 'name' ), $name ),
		"Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nInterested in: {$interest}\n\nMessage:\n{$message}"
	);

	wp_send_json_success( array( 'message' => __( 'Quote request sent! We will get back to you within 24 hours.', 'nexalumina' ) ) );
}
add_action( 'wp_ajax_nopriv_nexa_quote', 'nexa_ajax_quote' );
add_action( 'wp_ajax_nexa_quote', 'nexa_ajax_quote' );

/** Admin page: list submissions. */
function nexa_quotes_admin_menu() {
	add_menu_page(
		__( 'Quote Requests', 'nexalumina' ),
		__( 'Quote Requests', 'nexalumina' ),
		'manage_options',
		'nexa-quotes',
		'nexa_quotes_admin_page',
		'dashicons-email-alt',
		26
	);
}
add_action( 'admin_menu', 'nexa_quotes_admin_menu' );

function nexa_quotes_admin_page() {
	global $wpdb;
	$table = $wpdb->prefix . 'nexa_quote_requests';

	// Delete a single entry (with nonce check).
	if ( isset( $_GET['delete'], $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'nexa_delete_quote' ) ) {
		$wpdb->delete( $table, array( 'id' => absint( $_GET['delete'] ) ), array( '%d' ) );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Entry deleted.', 'nexalumina' ) . '</p></div>';
	}

	$rows = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC LIMIT 200" );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Quote Requests', 'nexalumina' ); ?></h1>
		<p class="description"><?php esc_html_e( 'Submissions from the homepage "Get Your Free Quote" form.', 'nexalumina' ); ?></p>
		<table class="wp-list-table widefat fixed striped" style="max-width:1100px">
			<thead>
				<tr>
					<th style="width:60px">ID</th>
					<th><?php esc_html_e( 'Name', 'nexalumina' ); ?></th>
					<th><?php esc_html_e( 'Email', 'nexalumina' ); ?></th>
					<th><?php esc_html_e( 'Phone', 'nexalumina' ); ?></th>
					<th><?php esc_html_e( 'Interested In', 'nexalumina' ); ?></th>
					<th><?php esc_html_e( 'Message', 'nexalumina' ); ?></th>
					<th><?php esc_html_e( 'Date', 'nexalumina' ); ?></th>
					<th></th>
				</tr>
			</thead>
			<tbody>
			<?php if ( $rows ) : foreach ( $rows as $r ) : ?>
				<tr>
					<td><?php echo esc_html( $r->id ); ?></td>
					<td><strong><?php echo esc_html( $r->name ); ?></strong></td>
					<td><a href="mailto:<?php echo esc_attr( $r->email ); ?>"><?php echo esc_html( $r->email ); ?></a></td>
					<td><?php echo esc_html( $r->phone ); ?></td>
					<td><?php echo esc_html( $r->interest ); ?></td>
					<td><?php echo esc_html( wp_trim_words( $r->message, 18 ) ); ?></td>
					<td><?php echo esc_html( $r->created_at ); ?></td>
					<td>
						<a class="submitdelete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=nexa-quotes&delete=' . $r->id ), 'nexa_delete_quote' ) ); ?>"><?php esc_html_e( 'Delete', 'nexalumina' ); ?></a>
					</td>
				</tr>
			<?php endforeach; else : ?>
				<tr><td colspan="8"><?php esc_html_e( 'No quote requests yet.', 'nexalumina' ); ?></td></tr>
			<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * 5. ACF FIELD GROUPS (registered via PHP — auto-appear after plugin active)
 * ---------------------------------------------------------------------- */
require get_template_directory() . '/inc/acf-fields.php';

/* -------------------------------------------------------------------------
 * 6. DEMO CONTENT SEEDER (runs once on theme activation)
 *    Creates the Home page, fills every ACF field with the reference-design
 *    content, imports images to the Media Library, builds the menus and sets
 *    the front page. All values remain 100% editable via Pages > Home.
 * ---------------------------------------------------------------------- */
require get_template_directory() . '/inc/demo-content.php';

/* -------------------------------------------------------------------------
 * 7. HELPERS
 * ---------------------------------------------------------------------- */

/** Icon name -> inline SVG (lucide-style outline icons). */
function nexa_icon( $name, $class = '' ) {
	$icons = array(
		'code'      => '<path d="m18 16 4-4-4-4M6 8l-4 4 4 4m8.5-12-5 16"/>',
		'globe'     => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20"/>',
		'cart'      => '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>',
		'smartphone'=> '<rect width="14" height="20" x="5" y="2" rx="2"/><path d="M12 18h.01"/>',
		'dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
		'server'    => '<rect width="20" height="8" x="2" y="2" rx="2"/><rect width="20" height="8" x="2" y="14" rx="2"/><path d="M6 6h.01M6 18h.01"/>',
		'message'   => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
		'clock'     => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'file'      => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/>',
		'pen'       => '<path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/>',
		'palette'   => '<circle cx="13.5" cy="6.5" r=".5"/><circle cx="17.5" cy="10.5" r=".5"/><circle cx="8.5" cy="7.5" r=".5"/><circle cx="6.5" cy="12.5" r=".5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/>',
		'rocket'    => '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>',
		'zap'       => '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>',
		'shield'    => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
		'gauge'     => '<path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/>',
		'headset'   => '<path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm18 0h-3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-5Z"/><path d="M21 11a9 9 0 0 0-9-9 9 9 0 0 0-9 9m18 3v2a4 4 0 0 1-4 4h-5"/>',
		'lock'      => '<rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
		'tag'       => '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>',
		'trophy'    => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>',
		'crown'     => '<path d="M11.562 3.266a.5.5 0 0 1 .876 0L15.39 8.87a1 1 0 0 0 1.516.294L21.183 5.5a.5.5 0 0 1 .798.519l-2.834 10.246a1 1 0 0 1-.956.735H5.81a1 1 0 0 1-.957-.735L2.02 6.02a.5.5 0 0 1 .798-.519l4.276 3.664a1 1 0 0 0 1.516-.294z"/><path d="M5 21h14"/>',
		'award'     => '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>',
		'trending'  => '<polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>',
		'users'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'card'      => '<rect width="20" height="14" x="2" y="5" rx="2"/><path d="M2 10h20"/>',
		'cloud'     => '<path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>',
		'chart'     => '<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9M13 17V5M8 17v-3"/>',
		'mail'      => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'check'     => '<path d="M20 6 9 17l-5-5"/>',
		'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'instagram' => '<rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>',
		'dribbble'  => '<circle cx="12" cy="12" r="10"/><path d="M19.13 5.09C15.22 9.14 10 10.44 2.25 10.94"/><path d="M21.75 12.84c-6.62-1.41-12.14 1-16.38 6.32"/><path d="M8.56 2.75c4.37 6 6 9.42 8 17.72"/>',
		'linkedin'  => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>',
		'youtube'   => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
		'whatsapp'  => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><path d="M9.5 9.5a3 3 0 0 0 0 5 3 3 0 0 0 5 0"/>',
	);
	$path = $icons[ $name ] ?? $icons['check'];
	return sprintf(
		'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="%s" aria-hidden="true">%s</svg>',
		esc_attr( $class ),
		$path
	);
}

/** Allowed highlight markup inside editable headings: [green]word[/green], [blue]word[/blue] */
function nexa_heading( $raw ) {
	$out = wptexturize( $raw );
	$out = preg_replace( '/\[green\](.*?)\[\/green\]/s', '<span class="nx-hl-green">$1</span>', $out );
	$out = preg_replace( '/\[blue\](.*?)\[\/blue\]/s', '<span class="nx-hl-blue">$1</span>', $out );
	$out = preg_replace( '/\[teal\](.*?)\[\/teal\]/s', '<span class="nx-hl-teal">$1</span>', $out );
	return nl2br( $out );
}

/** Split a textarea into lines (for simple lists). */
function nexa_lines( $raw ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	return array_values( array_filter( array_map( 'trim', $lines ) ) );
}

/** WhatsApp URL from Customizer number. */
function nexa_wa_url() {
	$no = preg_replace( '/\D+/', '', get_theme_mod( 'nexa_whatsapp', '6281234567890' ) );
	return 'https://wa.me/' . $no;
}

/** Two-tone brand wordmark (Customizer) with blogname fallback. */
function nexa_brand() {
	$green = get_theme_mod( 'nexa_brand_green', 'NEXA' );
	$white = get_theme_mod( 'nexa_brand_white', 'LUMINA' );
	if ( '' === $green && '' === $white ) {
		$green = get_bloginfo( 'name' );
		$white = '';
	}
	return array( $green, $white );
}

/** Admin notice if ACF is missing (fields live in Pages > Home). */
function nexa_acf_notice() {
	if ( function_exists( 'get_field' ) ) return;
	echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'NexaLumina theme:', 'nexalumina' ) . '</strong> ' . esc_html__( 'please install and activate the free "Advanced Custom Fields" plugin — every homepage section is edited via Pages > Home with its custom fields.', 'nexalumina' ) . ' <a href="' . esc_url( admin_url( 'plugin-install.php?s=advanced+custom+fields&tab=search&type=term' ) ) . '">' . esc_html__( 'Install now', 'nexalumina' ) . '</a></p></div>';
}
add_action( 'admin_notices', 'nexa_acf_notice' );
