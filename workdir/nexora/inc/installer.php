<?php
/**
 * Demo-content installer — runs once on theme activation.
 *
 * Creates pages (content as regular blocks in the database), posts, menus,
 * uploads bundled images to the Media Library and sets site options.
 * Every step is idempotent: re-activating the theme or pressing "re-run"
 * in Tools only fills in what is missing.
 *
 * @package Nexora
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

define( 'NEXORA_CONTENT_VERSION', 7 );

/**
 * Run the installer.
 *
 * @param bool $force Update page content even when the version matches.
 */
function nx_run_installer( $force = false ) {
        $log = array();

        // Speed up sideloading: fewer intermediate sizes during install.
        $sizes_filter = function () {
                return array( 'thumbnail', 'medium', 'large' );
        };
        add_filter( 'intermediate_image_sizes', $sizes_filter );
        add_filter( 'big_image_size_threshold', '__return_false' );

        // 1. Media assets.
        $assets = array(
                'hero-bg'        => 'hero-bg.png',
                'price-starter'  => 'price-starter.png',
                'price-business' => 'price-business.png',
                'case-1'         => 'case-1.png',
                'case-2'         => 'case-2.png',
                'case-3'         => 'case-3.png',
                'case-4'         => 'case-4.png',
                'case-5'         => 'case-5.png',
                'logo'           => 'logo.png',
                'site-icon'      => 'site-icon.png',
        );

        $asset_map = get_option( 'nx_assets', array() );
        foreach ( $assets as $slug => $file ) {
                $id = nx_sideload( $slug, $file );
                if ( $id ) {
                        if ( ! isset( $asset_map[ $slug ] ) || (int) $asset_map[ $slug ] !== $id ) {
                                $log[ 'asset:' . $slug ] = 'ok';
                        } else {
                                $log[ 'asset:' . $slug ] = 'kept';
                        }
                        $asset_map[ $slug ] = $id;
                } else {
                        $log[ 'asset:' . $slug ] = 'failed';
                }
        }
        update_option( 'nx_assets', $asset_map, false );

        // 2. Pages.
        $pages = array(
                'home'      => array( 'title' => 'Home', 'content' => nx_page_home(), 'template' => '' ),
                'services'  => array( 'title' => 'Services', 'content' => nx_page_services() ),
                'portfolio' => array( 'title' => 'Portfolio', 'content' => nx_page_portfolio() ),
                'pricing'   => array( 'title' => 'Pricing', 'content' => nx_page_pricing() ),
                'about'     => array( 'title' => 'About Us', 'content' => nx_page_about() ),
                'blog'      => array( 'title' => 'Blog', 'content' => nx_page_blog() ),
                'contact'   => array( 'title' => 'Contact', 'content' => nx_page_contact() ),
        );

        $page_ids = array();
        foreach ( $pages as $slug => $data ) {
                $existing = get_page_by_path( $slug );
                $args     = array(
                        'post_type'    => 'page',
                        'post_status'  => 'publish',
                        'post_title'   => $data['title'],
                        'post_name'    => $slug,
                        'post_content' => $data['content'],
                );
                if ( $existing ) {
                        $page_ids[ $slug ] = $existing->ID;
                        $needs_update = $force || (int) get_post_meta( $existing->ID, 'nx_content_version', true ) < NEXORA_CONTENT_VERSION;
                        if ( $needs_update ) {
                                $args['ID'] = $existing->ID;
                                wp_update_post( $args );
                                update_post_meta( $existing->ID, 'nx_content_version', NEXORA_CONTENT_VERSION );
                                $log[ 'page:' . $slug ] = 'updated';
                        } else {
                                $log[ 'page:' . $slug ] = 'kept';
                        }
                } else {
                        $id = wp_insert_post( $args );
                        if ( $id ) {
                                $page_ids[ $slug ] = $id;
                                update_post_meta( $id, 'nx_content_version', NEXORA_CONTENT_VERSION );
                                $log[ 'page:' . $slug ] = 'created';
                        } else {
                                $log[ 'page:' . $slug ] = 'failed';
                        }
                }
        }

        // 3. Blog posts.
        $posts = array(
                array(
                        'slug'    => 'why-a-fast-website-prints-money',
                        'title'   => 'Why a fast website prints money',
                        'asset'   => 'case-3',
                        'excerpt' => 'Speed is not a vanity metric. Every 100 ms of load time moves conversion — here is what we measure before and after every build.',
                        'content' => "<!-- wp:paragraph -->\n<p>Every 100 milliseconds you shave off load time lifts conversions. That is not a slogan — it is the pattern we see across every audit we run.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">What we measure</h2>\n<!-- /wp:heading -->\n\n<!-- wp:list -->\n<ul class=\"wp-block-list\">\n<li>Largest Contentful Paint — under 2.5 s on 4G.</li>\n<li>Interaction to Next Paint — under 200 ms on mid-range phones.</li>\n<li>Cumulative Layout Shift — as close to zero as possible.</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:paragraph -->\n<p>When a site crosses those thresholds, paid traffic converts better, organic rankings follow, and support tickets drop. Fast is a feature — budget for it from day one.</p>\n<!-- /wp:paragraph -->",
                ),
                array(
                        'slug'    => 'from-brief-to-launch-our-5-step-pipeline',
                        'title'   => 'From brief to launch: our 5-step pipeline',
                        'asset'   => 'case-1',
                        'excerpt' => 'Discovery, intake, design, build, launch — a transparent pipeline you can watch from the first message to the live site.',
                        'content' => "<!-- wp:paragraph -->\n<p>Most agencies hide the messy middle. We do the opposite: every project runs on the same five steps, visible to you the whole way.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">The pipeline</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p><strong>01 — Discovery.</strong> One call, a written scope, and a fixed quote within 48 hours.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p><strong>02 — Contract &amp; intake.</strong> Milestones, deposit, access, and a shared board.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p><strong>03 — Design.</strong> Wireframes first, then look-and-feel — no surprises in the build phase.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p><strong>04 — Build &amp; publish.</strong> Weekly staging links, QA checklists, zero big-bang reveals.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p><strong>05 — Launch.</strong> Deploy, training, handoff docs — and support after go-live.</p>\n<!-- /wp:paragraph -->",
                ),
                array(
                        'slug'    => 'aeo-is-the-new-seo',
                        'title'   => 'AEO is the new SEO',
                        'asset'   => 'case-4',
                        'excerpt' => 'Answer-engine optimization is where search is heading. Structured, quotable content wins the citation, not just the click.',
                        'content' => "<!-- wp:paragraph -->\n<p>Half of searches now end without a click. Assistive engines summarize the web — and they cite the pages that answer cleanly.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">How to be quotable</h2>\n<!-- /wp:heading -->\n\n<!-- wp:list -->\n<ul class=\"wp-block-list\">\n<li>Answer the question in the first sentence, then elaborate.</li>\n<li>Use clean heading structure — machines read outlines.</li>\n<li>Mark up entities with schema.org data.</li>\n<li>Keep facts current — stale pages stop being cited.</li>\n</ul>\n<!-- /wp:list -->\n\n<!-- wp:paragraph -->\n<p>We treat AEO as part of the build, not an add-on. Every site we ship ships answer-ready.</p>\n<!-- /wp:paragraph -->",
                ),
        );

        foreach ( $posts as $post ) {
                $existing = get_page_by_path( $post['slug'], OBJECT, 'post' );
                $args     = array(
                        'post_type'    => 'post',
                        'post_status'  => 'publish',
                        'post_title'   => $post['title'],
                        'post_name'    => $post['slug'],
                        'post_content' => $post['content'],
                        'post_excerpt' => $post['excerpt'],
                );
                if ( $existing ) {
                        $args['ID'] = $existing->ID;
                        $post_id    = wp_update_post( $args );
                        $log[ 'post:' . $post['slug'] ] = 'updated';
                } else {
                        $post_id = wp_insert_post( $args );
                        $log[ 'post:' . $post['slug'] ] = $post_id ? 'created' : 'failed';
                }
                if ( $post_id && isset( $asset_map[ $post['asset'] ] ) ) {
                        set_post_thumbnail( $post_id, $asset_map[ $post['asset'] ] );
                }
        }

        // 4. Menus.
        $home_id = isset( $page_ids['home'] ) ? $page_ids['home'] : 0;
        nx_build_menus( $page_ids, $log );

        // 5. Site options.
        if ( $home_id ) {
                update_option( 'show_on_front', 'page' );
                update_option( 'page_on_front', $home_id );
        }
        if ( isset( $page_ids['blog'] ) ) {
                update_option( 'page_for_posts', $page_ids['blog'] );
        }

        update_option( 'blogname', 'NEXORA' );
        update_option( 'blogdescription', 'We build, ship and grow your digital business.' );
        update_option( 'timezone_string', 'Asia/Jakarta' );
        update_option( 'users_can_register', 0 );

        if ( isset( $asset_map['logo'] ) ) {
                set_theme_mod( 'custom_logo', (int) $asset_map['logo'] );
                $log['custom_logo'] = 'set';
        }
        if ( isset( $asset_map['site-icon'] ) ) {
                update_option( 'site_icon', (int) $asset_map['site-icon'] );
                $log['site_icon'] = 'set';
        }

        // 6. Permalinks.
        if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
                global $wp_rewrite;
                $wp_rewrite->set_permalink_structure( '/%postname%/' );
                flush_rewrite_rules( true );
                $log['permalinks'] = 'set';
        }

        // 7. Remove default demo content.
        $hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
        if ( $hello ) {
                wp_delete_post( $hello->ID, true );
                $log['cleanup:hello-world'] = 'deleted';
        }
        $sample = get_page_by_path( 'sample-page' );
        if ( $sample ) {
                wp_delete_post( $sample->ID, true );
                $log['cleanup:sample-page'] = 'deleted';
        }

        remove_filter( 'intermediate_image_sizes', $sizes_filter );
        remove_filter( 'big_image_size_threshold', '__return_false' );

        update_option( 'nx_content_version', NEXORA_CONTENT_VERSION, false );
        update_option( 'nx_install_log', $log, false );
}

/**
 * Sideload a bundled theme image into the Media Library.
 *
 * @param string $slug     Asset slug.
 * @param string $filename File name inside /assets/images/.
 * @return int Attachment ID or 0.
 */
function nx_sideload( $slug, $filename ) {
        $path = get_template_directory() . '/assets/images/' . $filename;
        if ( ! file_exists( $path ) ) {
                return 0;
        }

        $hash     = md5_file( $path );
        $existing = get_posts(
                array(
                        'post_type'      => 'attachment',
                        'meta_key'       => 'nx_asset_slug',
                        'meta_value'     => $slug,
                        'posts_per_page' => 1,
                        'fields'         => 'ids',
                        'post_status'    => 'inherit',
                )
        );

        $contents = file_get_contents( $path ); // phpcs:ignore WordPressVIPMinimum
        if ( false === $contents ) {
                return 0;
        }

        if ( $existing ) {
                $attachment_id = (int) $existing[0];
                if ( get_post_meta( $attachment_id, 'nx_asset_hash', true ) === $hash ) {
                        return $attachment_id;
                }

                // Bundled file changed: point the attachment at the new upload.
                $upload = wp_upload_bits( $filename, null, $contents );
                if ( ! empty( $upload['error'] ) ) {
                        return $attachment_id;
                }
                update_post_meta( $attachment_id, '_wp_attached_file', _wp_relative_upload_path( $upload['file'] ) );
                require_once ABSPATH . 'wp-admin/includes/image.php';
                wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
                update_post_meta( $attachment_id, 'nx_asset_hash', $hash );
                return $attachment_id;
        }

        $upload = wp_upload_bits( $filename, null, $contents );
        if ( ! empty( $upload['error'] ) ) {
                return 0;
        }

        $attachment_id = wp_insert_attachment(
                array(
                        'post_mime_type' => $upload['type'],
                        'post_title'     => ucwords( str_replace( array( '-', '_' ), ' ', $slug ) ),
                        'post_content'   => '',
                        'post_status'    => 'inherit',
                ),
                $upload['file']
        );

        if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
                return 0;
        }

        require_once ABSPATH . 'wp-admin/includes/image.php';
        wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
        update_post_meta( $attachment_id, 'nx_asset_slug', $slug );
        update_post_meta( $attachment_id, 'nx_asset_hash', $hash );

        return (int) $attachment_id;
}

/**
 * Create the navigation menus.
 *
 * @param array $page_ids Map of slug => page ID.
 * @param array $log     Log collector (by reference).
 */
function nx_build_menus( $page_ids, &$log ) {
        $menus = array(
                'primary'         => array(
                        'title'    => 'Primary Menu',
                        'location' => 'primary',
                ),
                'footer_quick'    => array(
                        'title'    => 'Footer — Quick Links',
                        'location' => 'footer_quick',
                ),
                'footer_services' => array(
                        'title'    => 'Footer — Services',
                        'location' => 'footer_services',
                ),
                'footer_contact'  => array(
                        'title'    => 'Footer — Contact',
                        'location' => 'footer_contact',
                ),
                'social'          => array(
                        'title'    => 'Footer — Social',
                        'location' => 'social',
                ),
        );

        $locations = get_theme_mod( 'nav_menu_locations', array() );

        foreach ( $menus as $key => $menu ) {
                $menu_obj = wp_get_nav_menu_object( $menu['title'] );
                if ( ! $menu_obj ) {
                        $menu_id = wp_create_nav_menu( $menu['title'] );
                        if ( is_wp_error( $menu_id ) ) {
                                $log[ 'menu:' . $key ] = 'failed';
                                continue;
                        }
                        $log[ 'menu:' . $key ] = 'created';
                } else {
                        $menu_id = $menu_obj->term_id;
                        $log[ 'menu:' . $key ] = 'exists';
                }

                $items = nx_menu_items( $key, $page_ids );
                if ( 'created' === $log[ 'menu:' . $key ] && ! empty( $items ) ) {
                        foreach ( $items as $item ) {
                                wp_update_nav_menu_item( $menu_id, 0, $item );
                        }
                }

                $locations[ $menu['location'] ] = $menu_id;
        }

        set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Menu item definitions per location.
 *
 * @param string $key      Location key.
 * @param array  $page_ids Page ID map.
 * @return array
 */
function nx_menu_items( $key, $page_ids ) {
        $page_slugs = array(
                'home'      => 'Home',
                'services'  => 'Services',
                'portfolio' => 'Portfolio',
                'pricing'   => 'Pricing',
                'about'     => 'About Us',
                'blog'      => 'Blog',
                'contact'   => 'Contact',
        );

        if ( 'primary' === $key || 'footer_quick' === $key ) {
                $items = array();
                foreach ( $page_slugs as $slug => $title ) {
                        if ( isset( $page_ids[ $slug ] ) ) {
                                $items[] = array(
                                        'menu-item-title'     => $title,
                                        'menu-item-object'    => 'page',
                                        'menu-item-object-id' => $page_ids[ $slug ],
                                        'menu-item-type'      => 'post_type',
                                        'menu-item-status'    => 'publish',
                                );
                        }
                }
                return $items;
        }

        if ( 'footer_services' === $key ) {
                $links = array(
                        'Custom Web Development' => '/services/#svc-web',
                        'E-Commerce Solutions'   => '/services/#svc-ecommerce',
                        'Mobile App Development' => '/services/#svc-mobile',
                        'Full-Stack Development' => '/services/#svc-web',
                        'Web & Interactive'      => '/services/#svc-corporate',
                        'UI/UX Design'           => '/services/',
                        'Digital Marketing'      => '/services/#svc-seo',
                        'Cloud & DevOps'         => '/services/#svc-hosting',
                );
                $items = array();
                foreach ( $links as $title => $url ) {
                        $items[] = array(
                                'menu-item-title'  => $title,
                                'menu-item-url'    => home_url( $url ),
                                'menu-item-type'   => 'custom',
                                'menu-item-status' => 'publish',
                        );
                }
                return $items;
        }

        if ( 'footer_contact' === $key ) {
                $links = array(
                        'hello@nexora.dev'         => array( 'mailto:hello@nexora.dev', 'icon-mail' ),
                        '+62 812 3456 7890'        => array( 'tel:+6281234567890', 'icon-phone' ),
                        'WhatsApp / Telegram'      => array( 'https://wa.me/6281234567890', 'icon-chat' ),
                        'Mon–Fri, 09:00–18:00 WIB' => array( '#', 'icon-clock' ),
                );
                $items = array();
                foreach ( $links as $title => $data ) {
                        $items[] = array(
                                'menu-item-title'  => $title,
                                'menu-item-url'    => $data[0],
                                'menu-item-type'   => 'custom',
                                'menu-item-status' => 'publish',
                                'menu-item-classes' => $data[1],
                        );
                }
                return $items;
        }

        if ( 'social' === $key ) {
                $links = array(
                        'Facebook'  => array( 'https://facebook.com/', 'social-facebook' ),
                        'Instagram' => array( 'https://instagram.com/', 'social-instagram' ),
                        'LinkedIn'  => array( 'https://linkedin.com/', 'social-linkedin' ),
                        'YouTube'   => array( 'https://youtube.com/', 'social-youtube' ),
                        'Telegram'  => array( 'https://t.me/', 'social-telegram' ),
                );
                $items = array();
                foreach ( $links as $title => $data ) {
                        $items[] = array(
                                'menu-item-title'   => $title,
                                'menu-item-url'     => $data[0],
                                'menu-item-type'    => 'custom',
                                'menu-item-status'  => 'publish',
                                'menu-item-classes' => $data[1],
                        );
                }
                return $items;
        }

        return array();
}

/**
 * Run installer on theme activation.
 */
function nx_after_switch_theme() {
        nx_run_installer( false );
}
add_action( 'after_switch_theme', 'nx_after_switch_theme' );

/**
 * "Re-run setup" action from Tools.
 */
function nx_rerun_setup_handler() {
        if ( ! current_user_can( 'manage_options' ) ) {
                wp_die( 'Insufficient permissions.' );
        }
        check_admin_referer( 'nexora_rerun_setup' );
        nx_run_installer( true );
        wp_safe_redirect( admin_url( 'tools.php?page=nexora-setup&rerun=1' ) );
        exit;
}
add_action( 'admin_post_nexora_rerun_setup', 'nx_rerun_setup_handler' );

/**
 * Tools page: Site Setup.
 */
function nx_setup_admin_menu() {
        add_management_page(
                __( 'Site Setup', 'nexora' ),
                __( 'Site Setup', 'nexora' ),
                'manage_options',
                'nexora-setup',
                'nexora_setup_admin_page'
        );
}
add_action( 'admin_menu', 'nx_setup_admin_menu' );

/**
 * Render the Site Setup page.
 */
function nexora_setup_admin_page() {
        $log = get_option( 'nx_install_log', array() );
        $url = wp_nonce_url( admin_url( 'admin-post.php?action=nexora_rerun_setup' ), 'nexora_rerun_setup' );
        ?>
        <div class="wrap">
                <h1><?php esc_html_e( 'Site Setup', 'nexora' ); ?></h1>
                <p><?php esc_html_e( 'This theme ships with a one-time setup that creates the pages, menus and demo images. Everything it creates is regular content — editable under Pages, Posts, Appearance and Media.', 'nexora' ); ?></p>
                <p>
                        <a href="<?php echo esc_url( $url ); ?>" class="button button-primary" onclick="return confirm('Re-run setup? Existing pages will be refreshed to the latest demo content.');"><?php esc_html_e( 'Re-run Demo Setup', 'nexora' ); ?></a>
                </p>
                <?php if ( isset( $_GET['rerun'] ) ) : ?>
                        <div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Setup re-run complete.', 'nexora' ); ?></p></div>
                <?php endif; ?>
                <h2><?php esc_html_e( 'Setup log', 'nexora' ); ?></h2>
                <table class="widefat striped">
                        <thead><tr><th><?php esc_html_e( 'Step', 'nexora' ); ?></th><th><?php esc_html_e( 'Status', 'nexora' ); ?></th></tr></thead>
                        <tbody>
                        <?php if ( empty( $log ) ) : ?>
                                <tr><td colspan="2"><?php esc_html_e( 'Setup has not run yet.', 'nexora' ); ?></td></tr>
                        <?php else : ?>
                                <?php foreach ( $log as $step => $status ) : ?>
                                        <tr><td><?php echo esc_html( $step ); ?></td><td><?php echo esc_html( $status ); ?></td></tr>
                                <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                </table>
        </div>
        <?php
}
