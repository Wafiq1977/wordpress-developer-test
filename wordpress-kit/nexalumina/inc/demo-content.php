<?php
/**
 * Demo content seeder — runs once when the theme is activated.
 *
 * WHAT IT DOES (all idempotent — safe to re-activate):
 *  1. Creates the "Home" page using the "Homepage Sections" template.
 *  2. Fills every ACF field with the reference-design content (so the site
 *     matches the design immediately). Everything stays editable in
 *     Pages > Home — nothing is hardcoded in templates.
 *  3. Imports the bundled images into the Media Library and attaches them.
 *  4. Creates the 3 navigation menus (header + 2 footer) with anchor links.
 *  5. Sets "Home" as the static front page and friendly permalinks.
 *
 * Existing values are NEVER overwritten: seeding only runs while the Home
 * page has no Hero headline saved yet.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** Reference content used to seed the Home page. */
function nexa_demo_content() {
	return array(
		// ---------------- HERO ----------------
		'hero_eyebrow'        => '// WEB DEVELOPMENT AGENCY',
		'hero_headline'       => "WE [green]BUILD[/green], [blue]SHIP[/blue] AND\nGROW YOUR DIGITAL\nBUSINESS",
		'hero_paragraph'      => 'From company profiles to custom platforms and mobile apps — we design, develop and launch digital products engineered to convert, with fixed pricing and zero surprises.',
		'hero_bullets'        => "Fixed quote, clear timeline — live in as fast as 7 days\nDirect daily communication via WhatsApp, no middlemen\nPost-launch support & maintenance included in every build",
		'hero_cta1_label'     => 'BUY A PACKAGE NOW',
		'hero_cta1_href'      => '#pricing',
		'hero_cta2_label'     => 'TALK TO US INSTEAD',
		'hero_cta2_href'      => '#contact',
		'hero_form_title'     => 'Get Your Free Quote',
		'hero_form_subtitle'  => 'Tell us about your project and get a fixed quote within 24 hours.',
		'hero_form_urgency'   => 'We onboard max. 5 new projects per month — slots fill fast.',
		'hero_form_submit'    => 'YES, I WANT MY FREE QUOTE',
		'hero_form_disclaimer'=> 'No spam, no obligation. Your data stays private.',
		'form_interest_options' => "Company Profile Website\nE-Commerce Store\nCustom Web App / Tools\nMobile App Development\nHosting & Support\nSomething Else",

		// ---------------- SERVICES ----------------
		'services_eyebrow'    => '// WHAT WE DO',
		'services_title'      => 'End-to-end [green]builds[/green], not just design files',
		'services_subtitle'   => 'We handle strategy, design, development and launch — so you receive a finished product, not a pretty mockup.',
		'services_cards'      => array(
			array( 'icon' => 'code',       'title' => 'Custom Web Development', 'description' => 'Tailor-made websites and platforms built from scratch around your business goals.' ),
			array( 'icon' => 'globe',      'title' => 'Company Profile Sites',  'description' => 'Professional websites that make your brand look credible and win client trust.' ),
			array( 'icon' => 'cart',       'title' => 'E-Commerce Sites',       'description' => 'Online stores engineered to convert visitors into paying customers.' ),
			array( 'icon' => 'smartphone', 'title' => 'Mobile App Development', 'description' => 'iOS & Android apps your customers will love to use every day.' ),
			array( 'icon' => 'dashboard',  'title' => 'Web Apps & Tools',       'description' => 'Dashboards, portals and internal tools that automate your operations.' ),
			array( 'icon' => 'server',     'title' => 'Hosting & Support',      'description' => 'Fast, secure hosting with ongoing maintenance — we keep you online 24/7.' ),
		),

		// ---------------- PROCESS ----------------
		'process_eyebrow'     => '// OUR PROCESS',
		'process_title'       => 'From first message to [green]live site[/green]',
		'process_steps'       => array(
			array( 'icon' => 'message', 'icon2' => 'clock',  'title' => 'Discovery',          'description' => 'We listen to your goals, scope and budget in a free consultation call.' ),
			array( 'icon' => 'file',    'icon2' => 'pen',    'title' => 'Contract & Deposit', 'description' => 'Fixed quote, clear deliverables and timeline — signed and sealed.' ),
			array( 'icon' => 'palette', 'icon2' => '',       'title' => 'Design',             'description' => 'We craft your UI on-brand, then review and refine it with you.' ),
			array( 'icon' => 'code',    'icon2' => '',       'title' => 'Build & Review',     'description' => 'We develop, test and polish until every pixel works perfectly.' ),
			array( 'icon' => 'rocket',  'icon2' => '',       'title' => 'Launch',             'description' => 'Your site goes live. We monitor, support and help you grow.' ),
		),

		// ---------------- WHY US ----------------
		'whyus_eyebrow'       => '// WHY CHOOSE US',
		'whyus_title'         => 'Built for businesses that need [green]results[/green], not just a website',
		'whyus_features'      => array(
			array( 'icon' => 'lock',    'title' => 'Free SSL Included',            'description' => 'Every site ships with HTTPS and secure forms by default.' ),
			array( 'icon' => 'crown',   'title' => '10+ Years Combined Experience','description' => 'Senior engineers only — your project is never a training ground.' ),
			array( 'icon' => 'rocket',  'title' => 'Live in 3 Days',               'description' => 'Landing pages shipped fast — without cutting corners.' ),
			array( 'icon' => 'headset', 'title' => 'Ongoing Support Included',     'description' => 'Help after launch: updates, fixes and improvements.' ),
			array( 'icon' => 'shield',  'title' => "Pay When You're Happy",        'description' => 'Milestones approved by you before any invoice is paid.' ),
			array( 'icon' => 'gauge',   'title' => 'Fully Managed',                'description' => 'Hosting, backups and monitoring — all handled for you.' ),
		),

		// ---------------- PRICING ----------------
		'pricing_eyebrow'     => '// PRICING',
		'pricing_title'       => 'Pick a package, or tell us [green]what you need[/green]',
		'pricing_subtitle'    => 'Transparent packages for every stage of your business.',
		'pricing_note_green'  => 'Most clients start here — best value for growing businesses',
		'pricing_note_red'    => 'Not sure? Book a free 20-min strategy call first',
		'pricing_cc_note'     => 'Not sure which package fits?',
		'pricing_cc_label'    => "Chat with us on WhatsApp — we'll recommend the right one.",
		'pricing_plans'       => array(
			array(
				'name'     => 'Starter',
				'currency' => '$',
				'price'    => '899',
				'image'    => 'pricing-starter.png',
				'popular'  => 0,
				'features' => "Custom website design\nUp to 5 pages included\nOn-page SEO setup\nMobile responsive\nContact form + hosting setup\n1 revision round included",
				'cta_label'=> 'BUY THIS PACKAGE',
				'cta_href' => '#quote',
			),
			array(
				'name'     => 'Business',
				'currency' => '$',
				'price'    => '1,999',
				'image'    => 'pricing-business.png',
				'popular'  => 1,
				'features' => "Everything in Starter\nUp to 12 pages or custom CMS\nBlog / news section\nAdvanced SEO + schema markup\nAnalytics & conversion tracking\nPriority support — 30 days",
				'cta_label'=> 'BUY THIS PACKAGE',
				'cta_href' => '#quote',
			),
		),

		// ---------------- PORTFOLIO ----------------
		'portfolio_eyebrow'   => '// OUR WORK',
		'portfolio_title'     => "Work we've shipped — and the [green]real numbers[/green] behind it",
		'portfolio_items'     => array(
			array( 'image' => 'portfolio-finance.png',    'tag' => 'B2B TECH', 'title' => 'FinCapital',    'stat' => '+548%', 'caption' => 'Organic traffic in 6 months' ),
			array( 'image' => 'portfolio-studio.png',     'tag' => 'AGENCY',   'title' => 'Honey Studio',  'stat' => '+298%', 'caption' => 'Qualified leads per month' ),
			array( 'image' => 'portfolio-analytics.png',  'tag' => 'AI & ML',  'title' => 'Echo Analytics','stat' => '+186%', 'caption' => 'Conversion rate uplift' ),
			array( 'image' => 'portfolio-learnedge.png',  'tag' => 'ED-TECH',  'title' => 'LearnEdge',     'stat' => '+178%', 'caption' => 'Course enrollments' ),
			array( 'image' => 'portfolio-paystream.png',  'tag' => 'FINTECH',  'title' => 'PayStream',     'stat' => '+248%', 'caption' => 'Revenue growth YoY' ),
		),

		// ---------------- SECURITY ----------------
		'security_eyebrow'    => '// SECURITY & TRUST',
		'security_title'      => 'Your [green]data[/green] and [green]payment[/green] are handled properly',
		'security_subtitle'   => "We don't cut corners on the things you don't see — your project stays safe from day one.",
		'security_tiles'      => array(
			array( 'icon' => 'lock',   'title' => 'SSL Encrypted',    'description' => 'Every site ships with HTTPS by default.' ),
			array( 'icon' => 'shield', 'title' => 'GDPR Compliant',   'description' => 'Privacy-first practices on every build.' ),
			array( 'icon' => 'card',   'title' => 'Secure Payments',  'description' => 'Protected transactions you can trust.' ),
			array( 'icon' => 'file',   'title' => 'NDA Available',    'description' => 'Your idea stays yours — always.' ),
			array( 'icon' => 'cloud',  'title' => 'Daily Backups',    'description' => 'Automatic backups, never lose data.' ),
			array( 'icon' => 'chart',  'title' => '99.9% Uptime',     'description' => 'Monitored around the clock, 24/7.' ),
		),

		// ---------------- RESULTS ----------------
		'results_eyebrow'     => '// OUR RESULTS',
		'results_title'       => 'Sites we\'ve built consistently [green]rank[/green], [blue]convert[/blue], and hold up under [green]real traffic[/green]',
		'results_paragraph'   => '840+ pages delivered, 100% on-time launches — our numbers are verified by real clients,',
		'results_highlight'   => 'not just marketing claims.',
		'results_pills'       => "Performance-First Builds\nTested on Real Devices\nBuilt to Be Maintained",
		'results_stats'       => array(
			array( 'value' => '#1',    'caption' => 'Google rankings delivered', 'tone' => 'green', 'icon' => 'crown' ),
			array( 'value' => '41',    'caption' => 'Countries served',          'tone' => 'teal',  'icon' => 'globe' ),
			array( 'value' => '+156%', 'caption' => 'Avg. traffic growth',       'tone' => 'green', 'icon' => 'trending' ),
			array( 'value' => '12',    'caption' => 'Industry awards won',       'tone' => 'teal',  'icon' => 'award' ),
		),
	);
}

/** Import a bundled theme image into the Media Library (idempotent by filename). */
function nexa_sideload_theme_image( $filename ) {
	$source = get_template_directory() . '/assets/images/' . $filename;

	// Already imported?
	$existing = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_nx_source_file',
		'meta_value'  => $filename,
	) );
	if ( $existing ) return (int) $existing[0];

	if ( ! file_exists( $source ) ) return 0;

	$upload = wp_upload_bits( $filename, null, file_get_contents( $source ) );
	if ( ! empty( $upload['error'] ) ) return 0;

	$attachment_id = wp_insert_attachment( array(
		'post_mime_type' => $upload['type'],
		'post_title'     => pathinfo( $filename, PATHINFO_FILENAME ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	), $upload['file'] );
	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) return 0;

	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $attachment_id, '_nx_source_file', $filename );
	return (int) $attachment_id;
}

/** Main seeder — hooked on theme activation. */
function nexa_seed_demo_content() {
	// 1. Submissions table for the built-in quote form.
	nexa_create_quotes_table();

	// 2. Find or create the Home page.
	$home = get_posts( array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_wp_page_template',
		'meta_value'  => 'template-home.php',
	) );

	if ( $home ) {
		$home_id = (int) $home[0];
	} else {
		$home_id = wp_insert_post( array(
			'post_title'   => 'Home',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'page_template'=> 'template-home.php',
		) );
		if ( ! $home_id || is_wp_error( $home_id ) ) return;
		update_post_meta( $home_id, '_wp_page_template', 'template-home.php' );
	}

	// 3. Seed ACF values — only while the hero headline is still empty.
	if ( ! get_post_meta( $home_id, 'hero_headline', true ) ) {
		$demo = nexa_demo_content();

		// Import images first so repeaters can reference attachment IDs.
		$image_map = array();
		foreach ( array( 'pricing-starter.png', 'pricing-business.png', 'portfolio-finance.png', 'portfolio-studio.png', 'portfolio-analytics.png', 'portfolio-learnedge.png', 'portfolio-paystream.png' ) as $img ) {
			$aid = nexa_sideload_theme_image( $img );
			if ( $aid ) $image_map[ $img ] = $aid;
		}

		// Swap image filenames for attachment IDs in repeater rows.
		foreach ( array( 'pricing_plans', 'portfolio_items' ) as $repeater ) {
			foreach ( $demo[ $repeater ] as $i => $row ) {
				if ( ! empty( $row['image'] ) && isset( $image_map[ $row['image'] ] ) ) {
					$demo[ $repeater ][ $i ]['image'] = $image_map[ $row['image'] ];
				}
			}
		}

		// Field key references so ACF recognises the values in the editor.
		$key_map = array(
			'hero_eyebrow'         => 'f_hero_eyebrow',
			'hero_headline'        => 'f_hero_headline',
			'hero_paragraph'       => 'f_hero_paragraph',
			'hero_bullets'         => 'f_hero_bullets',
			'hero_cta1_label'      => 'f_hero_cta1',
			'hero_cta1_href'       => 'f_hero_cta1h',
			'hero_cta2_label'      => 'f_hero_cta2',
			'hero_cta2_href'       => 'f_hero_cta2h',
			'hero_form_title'      => 'f_hero_form_title',
			'hero_form_subtitle'   => 'f_hero_form_sub',
			'hero_form_urgency'    => 'f_hero_form_urg',
			'hero_form_submit'     => 'f_hero_form_submit',
			'hero_form_disclaimer' => 'f_hero_form_disc',
			'form_interest_options'=> 'f_form_interests',
			'services_eyebrow'     => 'f_svc_eyebrow',
			'services_title'       => 'f_svc_title',
			'services_subtitle'    => 'f_svc_sub',
			'services_cards'       => 'f_svc_cards',
			'process_eyebrow'      => 'f_prc_eyebrow',
			'process_title'        => 'f_prc_title',
			'process_steps'        => 'f_prc_steps',
			'whyus_eyebrow'        => 'f_why_eyebrow',
			'whyus_title'          => 'f_why_title',
			'whyus_features'       => 'f_why_features',
			'pricing_eyebrow'      => 'f_pri_eyebrow',
			'pricing_title'        => 'f_pri_title',
			'pricing_subtitle'     => 'f_pri_sub',
			'pricing_note_green'   => 'f_pri_note_g',
			'pricing_note_red'     => 'f_pri_note_r',
			'pricing_cc_note'      => 'f_pri_cc_note',
			'pricing_cc_label'     => 'f_pri_cc_label',
			'pricing_plans'        => 'f_pri_plans',
			'portfolio_eyebrow'    => 'f_por_eyebrow',
			'portfolio_title'      => 'f_por_title',
			'portfolio_items'      => 'f_por_items',
			'security_eyebrow'     => 'f_sec_eyebrow',
			'security_title'       => 'f_sec_title',
			'security_subtitle'    => 'f_sec_sub',
			'security_tiles'       => 'f_sec_tiles',
			'results_eyebrow'      => 'f_res_eyebrow',
			'results_title'        => 'f_res_title',
			'results_paragraph'    => 'f_res_para',
			'results_highlight'    => 'f_res_highlight',
			'results_pills'        => 'f_res_pills',
			'results_stats'        => 'f_res_stats',
		);

		foreach ( $demo as $name => $value ) {
			update_post_meta( $home_id, $name, $value );
			if ( isset( $key_map[ $name ] ) ) {
				update_post_meta( $home_id, '_' . $name, $key_map[ $name ] );
			}
		}
	}

	// 4. Front page = Home.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );

	// 5. Friendly permalinks.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules();
	}

	// 6. Menus (only if a location is still empty).
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	$header_items = array(
		'Home' => '#home', 'Services' => '#services', 'Portfolio' => '#portfolio',
		'Pricing' => '#pricing', 'About Us' => '#about', 'Blog' => '#blog', 'Contact' => '#contact',
	);
	$footer_services_items = array(
		'Web Development' => '#services', 'E-Commerce Solutions' => '#services',
		'Mobile App Development' => '#services', 'Web Apps & Tools' => '#services',
		'UI/UX Design' => '#services', 'SEO Optimization' => '#services', 'Hosting & Support' => '#services',
	);

	$menus = array(
		'primary'           => array( 'name' => 'Header Menu',       'items' => $header_items ),
		'footer_quicklinks' => array( 'name' => 'Footer Quick Links','items' => $header_items ),
		'footer_services'   => array( 'name' => 'Footer Services',   'items' => $footer_services_items ),
	);

	foreach ( $menus as $location => $spec ) {
		if ( ! empty( $locations[ $location ] ) ) continue;

		$menu_id = wp_create_nav_menu( $spec['name'] );
		if ( is_wp_error( $menu_id ) ) {
			$existing = wp_get_nav_menus( array( 'name' => $spec['name'] ) );
			if ( $existing ) { $menu_id = $existing[0]->term_id; } else { continue; }
		}

		foreach ( $spec['items'] as $label => $href ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'  => $label,
				'menu-item-url'    => home_url( '/' ) . $href,
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			) );
		}

		$locations[ $location ] = (int) $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}
add_action( 'after_switch_theme', 'nexa_seed_demo_content' );
