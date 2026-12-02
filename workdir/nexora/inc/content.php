<?php
/**
 * Content builders — every section as reusable block markup.
 *
 * The same builders power (a) the block patterns visible in the editor
 * and (b) the demo-content installer. All content lives in the database
 * as regular blocks once inserted, so nothing is hardcoded in templates.
 *
 * @package Nexora
 */

if ( ! defined( 'ABSPATH' ) ) {
        exit;
}

/**
 * Icon library (inline SVG, stroke-based, inherits currentColor).
 *
 * @param string $name Icon name.
 * @return string
 */
function nx_icon( $name ) {
        $icons = array(
                'code'          => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
                'building'      => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>',
                'cart'          => '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>',
                'smartphone'    => '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>',
                'gauge'         => '<path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/>',
                'server'        => '<rect width="20" height="8" x="2" y="2" rx="2" ry="2"/><rect width="20" height="8" x="2" y="14" rx="2" ry="2"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/>',
                'compass'       => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
                'file-check'    => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="m9 15 2 2 4-4"/>',
                'pen-tool'      => '<path d="m12 19 7-7 3 3-7 7-3-3z"/><path d="m18 13-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="m2 2 7.586 7.586"/><circle cx="11" cy="11" r="2"/>',
                'terminal'      => '<polyline points="4 17 10 11 4 5"/><line x1="12" x2="20" y1="19" y2="19"/>',
                'rocket'        => '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>',
                'zap'           => '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>',
                'calendar'      => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="m9 16 2 2 4-4"/>',
                'trending-up'   => '<polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>',
                'refresh'       => '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>',
                'key'           => '<path d="m15.5 7.5 2.3 2.3a1 1 0 0 0 1.4 0l2.1-2.1a1 1 0 0 0 0-1.4L19 4"/><path d="m21 2-9.6 9.6"/><circle cx="7.5" cy="15.5" r="5.5"/>',
                'shield-check'  => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
                'lock'          => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
                'user-check'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/>',
                'credit-card'   => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
                'file'          => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/>',
                'landmark'      => '<line x1="3" x2="21" y1="22" y2="22"/><line x1="6" x2="6" y1="18" y2="11"/><line x1="10" x2="10" y1="18" y2="11"/><line x1="14" x2="14" y1="18" y2="11"/><line x1="18" x2="18" y1="18" y2="11"/><polygon points="12 2 20 7 4 7"/>',
                'activity'      => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
                'crown'         => '<path d="M11.562 3.266a.5.5 0 0 1 .876 0L15.39 8.87a1 1 0 0 0 1.516.294L21.183 5.5a.5.5 0 0 1 .798.519l-2.834 10.246a1 1 0 0 1-.956.735H5.81a1 1 0 0 1-.957-.735L2.02 6.02a.5.5 0 0 1 .798-.519l4.276 3.664a1 1 0 0 0 1.516-.294z"/><path d="M5 21h14"/>',
                'globe'         => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
                'bar-chart'     => '<path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>',
                'cpu'           => '<rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/>',
                'mail'          => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
                'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
                'chat'          => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
                'clock'         => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
                'map-pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
                'check'         => '<path d="M20 6 9 17l-5-5"/>',
                'alert'         => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
                'facebook'      => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
                'instagram'     => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
                'linkedin'      => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>',
                'youtube'       => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
                'send'          => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
                'arrow-right'   => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
                'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
                'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
                'box'           => '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
        );

        if ( ! isset( $icons[ $name ] ) ) {
                return '';
        }

        return '<svg class="nx-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/**
 * Icon box (HTML block content).
 *
 * @param string $icon Icon name.
 * @return string
 */
function nx_icon_box( $icon ) {
        return '<div class="nx-icon-box">' . nx_icon( $icon ) . '</div>';
}

/**
 * Attachment ID for a bundled asset slug.
 *
 * @param string $slug Asset slug.
 * @return int
 */
function nx_asset_id( $slug ) {
        $assets = get_option( 'nx_assets', array() );
        return isset( $assets[ $slug ] ) ? (int) $assets[ $slug ] : 0;
}

/**
 * Attachment URL for a bundled asset slug.
 *
 * @param string $slug Asset slug.
 * @return string
 */
function nx_asset_url( $slug ) {
        $id = nx_asset_id( $slug );
        if ( $id ) {
                $url = wp_get_attachment_url( $id );
                if ( $url ) {
                        return $url;
                }
        }
        return get_template_directory_uri() . '/assets/images/' . $slug . '.png';
}

/**
 * Image block markup for a bundled asset.
 *
 * @param string $slug    Asset slug.
 * @param string $class   Extra class.
 * @param string $alt     Alt text.
 * @return string
 */
function nx_image_block( $slug, $class = '', $alt = '' ) {
        $id  = nx_asset_id( $slug );
        $url = nx_asset_url( $slug );
        $cls = trim( 'nx-asset ' . $class );
        if ( $id ) {
                return '<!-- wp:image {"id":' . (int) $id . ',"sizeSlug":"full","linkDestination":"none","className":"' . $class . '"} --><figure class="wp-block-image size-full ' . $class . '"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . (int) $id . '"/></figure><!-- /wp:image -->';
        }
        return '<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"' . $class . '"} --><figure class="wp-block-image size-full ' . $class . '"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"/></figure><!-- /wp:image -->';
}

/**
 * Section wrapper open helper.
 *
 * @param string $classes Extra classes.
 * @return string
 */
function nx_section_open( $classes = '' ) {
        $classes = trim( 'nx-section ' . $classes );
        return '<!-- wp:group {"className":"' . $classes . '"} --><div class="wp-block-group ' . $classes . '">';
}

/**
 * Wrap open (constrained 1200px inner container).
 *
 * @return string
 */
function nx_wrap_open() {
        return '<!-- wp:group {"className":"nx-wrap","layout":{"type":"constrained","contentSize":"1200px"}} --><div class="wp-block-group nx-wrap">';
}

/**
 * Quote form card (HTML block).
 *
 * @return string
 */
function nx_form_quote() {
        $endpoint = esc_url( rest_url( 'nexora/v1/quote' ) );

        $form = '<form class="nx-quote-form" method="post" action="' . $endpoint . '">';
        $form .= '<input type="text" name="nx_company" class="nx-hp" tabindex="-1" autocomplete="off" aria-hidden="true" />';
        $form .= '<div class="nx-form-head"><p class="nx-form-tag">BOOK A CALL / GET A QUOTE</p><h3 class="nx-form-title">Get Your Free Quote</h3><p class="nx-form-note nx-green">Typical reply time — hours (not days).</p><p class="nx-form-sub">No agency red tape, just straight answers.</p></div>';
        $form .= '<div class="nx-field"><label for="nx-name">NAME <span class="nx-req">*</span></label><input type="text" id="nx-name" name="nx_name" required placeholder="John Carter" /></div>';
        $form .= '<div class="nx-field"><label for="nx-phone">PHONE (WHATSAPP) <span class="nx-req">*</span></label><input type="tel" id="nx-phone" name="nx_phone" required placeholder="+62 812 3456 7890" /></div>';
        $form .= '<div class="nx-field"><label for="nx-email">EMAIL ADDRESS</label><input type="email" id="nx-email" name="nx_email" placeholder="you@company.com" /></div>';
        $form .= '<div class="nx-field"><label for="nx-project">WHAT PROJECT ARE YOU INTERESTED IN?</label><select id="nx-project" name="nx_project"><option value="">Select a project type…</option><option>Company / Profile Website</option><option>E-Commerce Store</option><option>Mobile App</option><option>Custom Web Platform</option><option>SEO &amp; Technical Clean-Up</option><option>Hosting &amp; Support</option><option>Something else</option></select></div>';
        $form .= '<div class="nx-field"><label for="nx-message">MESSAGE</label><textarea id="nx-message" name="nx_message" rows="3" placeholder="Tell us about your goals, timeline and budget…"></textarea></div>';
        $form .= '<p class="nx-form-privacy">' . nx_icon( 'lock' ) . ' Your data stays private — no spam, no sharing.</p>';
        $form .= '<button type="submit" class="nx-btn nx-btn-block">YES, I WANT MY FREE QUOTE ' . nx_icon( 'arrow-right' ) . '</button>';
        $form .= '<p class="nx-form-legal">By submitting you agree to our privacy policy.</p>';
        $form .= '</form>';

        return '<!-- wp:html -->' . $form . '<!-- /wp:html -->';
}

/**
 * HERO section.
 *
 * @return string
 */
function nx_section_hero() {
        $img = nx_image_block( 'hero-bg', 'nx-hero-art', 'Dark digital landscape with glowing green grid' );

        $check = '<!-- wp:list {"className":"nx-check-list"} --><ul class="wp-block-list nx-check-list">'
                . '<!-- wp:list-item --><li>10+ engineers, quick scoping, start in 7–10 days</li><!-- /wp:list-item -->'
                . '<!-- wp:list-item --><li>Trusted, transparent, on-time builds</li><!-- /wp:list-item -->'
                . '<!-- wp:list-item --><li>99% of work completed in-house</li><!-- /wp:list-item -->'
                . '</ul><!-- /wp:list -->';

        $buttons = '<!-- wp:buttons {"className":"nx-btn-row"} --><div class="wp-block-buttons nx-btn-row">'
                . '<!-- wp:button {"className":"nx-btn"} --><div class="wp-block-button nx-btn"><a class="wp-block-button__link wp-element-button" href="/#pricing">GET A PACKAGE NOW</a></div><!-- /wp:button -->'
                . '<!-- wp:button {"className":"nx-btn-outline"} --><div class="wp-block-button nx-btn-outline"><a class="wp-block-button__link wp-element-button" href="https://wa.me/6281234567890">TALK TO US ON WHATSAPP</a></div><!-- /wp:button -->'
                . '</div><!-- /wp:buttons -->';

        $left = '<!-- wp:group {"className":"nx-hero-copy"} --><div class="wp-block-group nx-hero-copy">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">// DIGITAL AGENCY — ACCEPTING NEW PROJECTS_</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"level":1,"className":"nx-hero-title"} --><h1 class="wp-block-heading nx-hero-title">WE <span class="nx-green">BUILD,</span> <span class="nx-green">SHIP</span> AND <span class="nx-underline">GROW</span> YOUR DIGITAL BUSINESS</h1><!-- /wp:heading -->'
                . '<!-- wp:paragraph {"className":"nx-lead"} --><p class="nx-lead">Business applications, custom platforms and mobile apps — engineered with a security-first stack and an AI-assisted agile pipeline, delivered end-to-end by our in-house team.</p><!-- /wp:paragraph -->'
                . $check . $buttons
                . '</div><!-- /wp:group -->';

        $right = '<!-- wp:group {"className":"nx-quote-card"} --><div class="wp-block-group nx-quote-card" id="quote">' . nx_form_quote() . '</div><!-- /wp:group -->';

        $out  = nx_section_open( 'nx-hero nx-hero-home' );
        $out .= $img;
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-hero-grid"} --><div class="wp-block-group nx-hero-grid">' . $left . $right . '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * SERVICES section.
 *
 * @return string
 */
function nx_section_services() {
        $cards = array(
                array( 'code', 'Custom Web Development', 'Tailored platforms and business apps built on a modern, secure stack.', 'svc-web' ),
                array( 'building', 'Corporate Profile Sites', 'Fast, credible company sites that turn visitors into enquiries.', 'svc-corporate' ),
                array( 'cart', 'E-Commerce Systems', 'Storefronts with payments, inventory and analytics wired in from day one.', 'svc-ecommerce' ),
                array( 'smartphone', 'Mobile App Development', 'iOS and Android apps shipped from a single codebase, tested on real devices.', 'svc-mobile' ),
                array( 'gauge', 'SEO &amp; Technical Clean-Ups', 'Speed, structure and search fixes that recover lost rankings.', 'svc-seo' ),
                array( 'server', 'Hosting &amp; Support', 'Managed hosting, backups and monitoring — we keep you online 24/7.', 'svc-hosting' ),
        );

        $cols = '';
        foreach ( $cards as $card ) {
                $cols .= '<!-- wp:column --><div class="wp-block-column">'
                        . '<!-- wp:html --><div class="nx-card" id="' . $card[3] . '">' . nx_icon_box( $card[0] ) . '<h3 class="nx-card-title">' . $card[1] . '</h3><p class="nx-card-text">' . $card[2] . '</p></div><!-- /wp:html -->'
                        . '</div><!-- /wp:column -->';
        }

        $out  = nx_section_open( 'nx-section-services' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-head-center"} --><div class="wp-block-group nx-head-center">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">// WHAT WE DO</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"className":"nx-h2"} --><h2 class="wp-block-heading nx-h2"><span class="nx-green">End-to-End</span> build, not just design files</h2><!-- /wp:heading -->'
                . '<!-- wp:paragraph {"className":"nx-sub"} --><p class="nx-sub">We do design and development, DevOps, QA and post-launch support — one accountable team, end to end.</p><!-- /wp:paragraph -->'
                . '</div><!-- /wp:group -->';
        $out .= '<!-- wp:columns {"className":"nx-grid-6"} --><div class="wp-block-columns nx-grid-6">' . $cols . '</div><!-- /wp:columns -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * PROCESS section.
 *
 * @return string
 */
function nx_section_process() {
        $steps = array(
                array( 'compass', '01', 'Discovery', 'We map your goals, requirements and priorities into a quick, clear scope.' ),
                array( 'file-check', '02', 'Contract &amp; Intake', 'Fixed milestones, transparent pricing and a deposit to lock your slot.' ),
                array( 'pen-tool', '03', 'Design', 'Wireframes and look-and-feel directions, refined with your feedback.' ),
                array( 'terminal', '04', 'Build &amp; Publish', 'Development, integrations and QA on a staging link you can watch live.' ),
                array( 'rocket', '05', 'Launch', 'Deploy, training and handoff docs — plus support after go-live.' ),
        );

        $cols = '';
        foreach ( $steps as $i => $step ) {
                $extra = ( $i < 4 ) ? '<span class="nx-step-arrow" aria-hidden="true">' . nx_icon( 'chevron-right' ) . '</span>' : '';
                $cols .= '<!-- wp:column --><div class="wp-block-column">'
                        . '<!-- wp:html --><div class="nx-step"><span class="nx-step-num">' . $step[1] . '</span>' . nx_icon_box( $step[0] ) . '<h3 class="nx-card-title">' . $step[2] . '</h3><p class="nx-card-text">' . $step[3] . '</p>' . $extra . '</div><!-- /wp:html -->'
                        . '</div><!-- /wp:column -->';
        }

        $out  = nx_section_open( 'nx-section-process' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-head-center"} --><div class="wp-block-group nx-head-center">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">HOW WE WORK</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"className":"nx-h2"} --><h2 class="wp-block-heading nx-h2">From first message to <span class="nx-green">live site</span><span class="nx-cursor" aria-hidden="true"></span></h2><!-- /wp:heading -->'
                . '<!-- wp:paragraph {"className":"nx-sub nx-mono-flow"} --><p class="nx-sub nx-mono-flow">scoping → design → build → QA → launch</p><!-- /wp:paragraph -->'
                . '</div><!-- /wp:group -->';
        $out .= '<!-- wp:columns {"className":"nx-grid-5 nx-steps"} --><div class="wp-block-columns nx-grid-5 nx-steps">' . $cols . '</div><!-- /wp:columns -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * BENEFITS band.
 *
 * @return string
 */
function nx_section_benefits() {
        $items = array(
                array( 'zap', 'Fast MVP', 'First working version in weeks, not quarters.' ),
                array( 'calendar', 'Fixed Days, Definite Deadlines', 'Committed timelines with weekly progress reports.' ),
                array( 'trending-up', 'Leads &amp; Sales', 'Built to convert — CTAs, funnels and tracking included.' ),
                array( 'refresh', 'Growth Support (Monthly)', 'Iterate with real data after launch, month after month.' ),
                array( 'key', 'Owner-Friendly', 'Everything documented and handed over — you stay in control.' ),
                array( 'shield-check', 'Fully Managed', 'Hosting, backups, updates and monitoring — all on us.' ),
        );

        $cols = '';
        foreach ( $items as $item ) {
                $cols .= '<!-- wp:column --><div class="wp-block-column">'
                        . '<!-- wp:html --><div class="nx-benefit">' . nx_icon_box( $item[0] ) . '<h3 class="nx-benefit-title">' . $item[1] . '</h3><p class="nx-card-text">' . $item[2] . '</p></div><!-- /wp:html -->'
                        . '</div><!-- /wp:column -->';
        }

        $out  = nx_section_open( 'nx-section-benefits' );
        $out .= '<!-- wp:group {"className":"nx-panel"} --><div class="wp-block-group nx-panel">';
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-head-center"} --><div class="wp-block-group nx-head-center">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">BUILT FOR REVENUE</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"className":"nx-h2"} --><h2 class="wp-block-heading nx-h2">Built for businesses that need <span class="nx-green">results</span>, not just a website</h2><!-- /wp:heading -->'
                . '</div><!-- /wp:group -->';
        $out .= '<!-- wp:columns {"className":"nx-grid-6 nx-benefits"} --><div class="wp-block-columns nx-grid-6 nx-benefits">' . $cols . '</div><!-- /wp:columns -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * PRICING section.
 *
 * @return string
 */
function nx_section_pricing() {
        $check = nx_icon( 'check' );

        $starter_items = 'Custom 5-page site|10 custom components|All founding pages|Mobile responsive|On-page SEO setup|Blog or CMS (up to 10 pages)';
        $starter_list  = '';
        foreach ( explode( '|', $starter_items ) as $item ) {
                $starter_list .= '<li><span class="nx-check">' . $check . '</span>' . $item . '</li>';
        }

        $business_items = 'Full multi-page, mobile|10+ custom components|3 design directions|Motion &amp; animations|Faster dev + QA|Copy review (SEO)|2 weeks of revision|Booking, revenue features';
        $business_list  = '';
        foreach ( explode( '|', $business_items ) as $item ) {
                $business_list .= '<li><span class="nx-check">' . $check . '</span>' . $item . '</li>';
        }

        $card1  = '<!-- wp:group {"className":"nx-price-card"} --><div class="wp-block-group nx-price-card">'
                . nx_image_block( 'price-starter', 'nx-price-art', 'Isometric glowing stack of layers' )
                . '<!-- wp:html --><div class="nx-price-top"><p class="nx-price-tag">STARTER</p><p class="nx-price">$899</p></div>'
                . '<ul class="nx-price-list">' . $starter_list . '</ul>'
                . '<a class="nx-btn nx-btn-block nx-price-btn" href="/#quote"><span class="nx-check">' . $check . '</span>GET THIS PACKAGE ' . nx_icon( 'arrow-right' ) . '</a><!-- /wp:html -->'
                . '</div><!-- /wp:group -->';

        $card2  = '<!-- wp:group {"className":"nx-price-card nx-price-featured"} --><div class="wp-block-group nx-price-card nx-price-featured">'
                . '<!-- wp:html --><span class="nx-ribbon">MOST PICKED</span><!-- /wp:html -->'
                . nx_image_block( 'price-business', 'nx-price-art', 'Isometric glowing bar chart with upward arrow' )
                . '<!-- wp:html --><div class="nx-price-top"><p class="nx-price-tag">BUSINESS</p><p class="nx-price">$1,999</p></div>'
                . '<ul class="nx-price-list">' . $business_list . '</ul>'
                . '<a class="nx-btn nx-btn-block nx-price-btn" href="/#quote"><span class="nx-check">' . $check . '</span>GET THIS PACKAGE ' . nx_icon( 'arrow-right' ) . '</a><!-- /wp:html -->'
                . '</div><!-- /wp:group -->';

        $cta = '<!-- wp:group {"className":"nx-quote-mini"} --><div class="wp-block-group nx-quote-mini">'
                . '<!-- wp:html --><div class="nx-quote-mini-inner">' . nx_icon_box( 'phone' ) . '<div><p class="nx-mini-note">Usually replies within one hour</p><p class="nx-mini-cta">Book a 15-min call ' . nx_icon( 'arrow-right' ) . '</p></div></div><!-- /wp:html -->'
                . '</div><!-- /wp:group -->';

        $out  = nx_section_open( 'nx-section-pricing' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-pricing-head"} --><div class="wp-block-group nx-pricing-head">'
                . '<!-- wp:group {"className":"nx-pricing-head-copy"} --><div class="wp-block-group nx-pricing-head-copy">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">// PRICING</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"className":"nx-h2"} --><h2 class="wp-block-heading nx-h2">Pick a package, or tell us <span class="nx-green">what you need</span></h2><!-- /wp:heading -->'
                . '<!-- wp:paragraph {"className":"nx-sub"} --><p class="nx-sub">Need something else? We do hourly work, fixed-scope builds and full-stack retainers — see what fits and get a fast quote.</p><!-- /wp:paragraph -->'
                . '<!-- wp:html --><ul class="nx-pricing-notes"><li class="nx-ok">' . nx_icon( 'check' ) . 'One-time payments — no hidden costs</li><li class="nx-warn">' . nx_icon( 'alert' ) . 'All add-ons billed at cost, not marked up</li></ul><!-- /wp:html -->'
                . '</div><!-- /wp:group -->'
                . $cta
                . '</div><!-- /wp:group -->';
        $out .= '<!-- wp:group {"className":"nx-pricing-grid"} --><div class="wp-block-group nx-pricing-grid">' . $card1 . $card2 . '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * CASE STUDIES section.
 *
 * @return string
 */
function nx_section_cases() {
        $cases = array(
                array( 'case-1', 'WEBSITE &amp; CONTENT', 'REGENERATION LEADS', '+560%', 'in just 3 months' ),
                array( 'case-2', 'CAMPAIGN / LANDING', 'NOBODY PITCH GROUP', '+238%', 'more qualified leads' ),
                array( 'case-3', 'ANALYTICS / DASHBOARD', 'LUMEN TECHNOLOGY', '+160%', 'faster reporting' ),
                array( 'case-4', 'EDUCATION / E-COURSE', 'PROUDENTIA CLOUD', '+120%', 'bookings increase' ),
                array( 'case-5', 'TECH / B2B SITE', 'ENTREPRENEUR WORK', '+110%', 'organic enquiries' ),
        );

        $cards = '';
        foreach ( $cases as $case ) {
                $cards .= '<div class="nx-case-card">'
                        . '<figure class="nx-case-img">' . '<img src="' . esc_url( nx_asset_url( $case[0] ) ) . '" alt="' . esc_attr( $case[1 ] . ' — ' . $case[2] ) . '" />' . '</figure>'
                        . '<p class="nx-case-tag">' . $case[1] . '</p>'
                        . '<h3 class="nx-case-title">' . $case[2] . '</h3>'
                        . '<p class="nx-case-stat nx-green">' . $case[3] . '</p>'
                        . '<p class="nx-case-cap">' . $case[4] . '</p>'
                        . '</div>';
        }

        $carousel = '<!-- wp:html -->'
                . '<div class="nx-carousel" data-carousel>'
                . '<button class="nx-carousel-prev" type="button" aria-label="Previous case studies">' . nx_icon( 'chevron-left' ) . '</button>'
                . '<div class="nx-carousel-track">' . $cards . '</div>'
                . '<button class="nx-carousel-next" type="button" aria-label="Next case studies">' . nx_icon( 'chevron-right' ) . '</button>'
                . '</div>'
                . '<!-- /wp:html -->';

        $out  = nx_section_open( 'nx-section-cases' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-head-center"} --><div class="wp-block-group nx-head-center">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">// RESULTS</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"className":"nx-h2"} --><h2 class="wp-block-heading nx-h2">Real case studies — <span class="nx-green">more traffic, more leads</span> at lower ad spend</h2><!-- /wp:heading -->'
                . '</div><!-- /wp:group -->';
        $out .= $carousel;
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * SECURITY section.
 *
 * @return string
 */
function nx_section_security() {
        $tiles = array(
                array( 'lock', 'SSL Encrypted', 'Every request and transaction runs over HTTPS.' ),
                array( 'user-check', 'KYC Compliant', 'Verified identity on both sides of every deal.' ),
                array( 'credit-card', 'Secure Payments', 'Cards tokenized — we never see your number.' ),
                array( 'file', 'NDA Available', 'Your ideas stay confidential, on paper.' ),
                array( 'landmark', 'Milestone Escrow', 'Funds released only after your approval.' ),
                array( 'activity', '24/7 System Checks', 'Monitoring, backups and alerts around the clock.' ),
        );

        $cols = '';
        foreach ( $tiles as $tile ) {
                $cols .= '<!-- wp:column --><div class="wp-block-column">'
                        . '<!-- wp:html --><div class="nx-tile">' . nx_icon_box( $tile[0] ) . '<h3 class="nx-tile-title">' . $tile[1] . '</h3><p class="nx-card-text">' . $tile[2] . '</p></div><!-- /wp:html -->'
                        . '</div><!-- /wp:column -->';
        }

        $out  = nx_section_open( 'nx-section-security' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-head-center"} --><div class="wp-block-group nx-head-center">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">// SECURITY &amp; PAYMENTS</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"className":"nx-h2 nx-with-icon"} --><h2 class="wp-block-heading nx-h2 nx-with-icon"><span class="nx-h-icon">' . nx_icon( 'shield-check' ) . '</span>Your <span class="nx-green">data</span> and <span class="nx-green">payment</span> are handled properly</h2><!-- /wp:heading -->'
                . '<!-- wp:paragraph {"className":"nx-sub"} --><p class="nx-sub">No shortcuts — SSL enforced, cards tokenized, verified providers only, and NDA on request.</p><!-- /wp:paragraph -->'
                . '</div><!-- /wp:group -->';
        $out .= '<!-- wp:columns {"className":"nx-grid-6 nx-tiles"} --><div class="wp-block-columns nx-grid-6 nx-tiles">' . $cols . '</div><!-- /wp:columns -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * STATS section.
 *
 * @return string
 */
function nx_section_stats() {
        $badges = '<li>' . nx_icon( 'check' ) . 'Multi-page, AEO-friendly</li><li>' . nx_icon( 'check' ) . 'Fast-loading, cloud stack</li><li>' . nx_icon( 'check' ) . 'Built to scale, 2 GB+ ready</li>';

        $tiles = array(
                array( 'crown', '#1', 'GOOGLE MAP PACK RANK' ),
                array( 'globe', '41', 'CLIENTS GLOBALLY' ),
                array( 'bar-chart', '+156%', 'AVG. ORGANIC LIFT' ),
                array( 'cpu', '12', 'TECHNOLOGY PARTNERS' ),
        );

        $tiles_html = '';
        foreach ( $tiles as $tile ) {
                $tiles_html .= '<div class="nx-stat-tile">' . nx_icon_box( $tile[0] ) . '<p class="nx-stat-num">' . $tile[1] . '</p><p class="nx-stat-label">' . $tile[2] . '</p></div>';
        }

        $left = '<!-- wp:group {"className":"nx-stats-copy"} --><div class="wp-block-group nx-stats-copy">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">// REAL TRAFFIC</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"className":"nx-h2 nx-left"} --><h2 class="wp-block-heading nx-h2 nx-left">Sites we\'ve built consistently <span class="nx-green">rank, convert,</span> and hold up under <span class="nx-green">real traffic</span></h2><!-- /wp:heading -->'
                . '<!-- wp:paragraph {"className":"nx-sub nx-left"} --><p class="nx-sub nx-left">Every site we ship is coded to be fast, search-friendly and stable under load. Monthly or one-time SEO — Top-3 results on 2,900+ keywords.</p><!-- /wp:paragraph -->'
                . '<!-- wp:html --><ul class="nx-badges">' . $badges . '</ul><!-- /wp:html -->'
                . '</div><!-- /wp:group -->';

        $right = '<!-- wp:html --><div class="nx-stats-grid">' . $tiles_html . '</div><!-- /wp:html -->';

        $out  = nx_section_open( 'nx-section-stats' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-stats-split"} --><div class="wp-block-group nx-stats-split">' . $left . $right . '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * Small page hero for subpages.
 *
 * @param string $eyebrow Eyebrow text.
 * @param string $title   Title (may contain spans).
 * @param string $sub     Sub text.
 * @return string
 */
function nx_page_hero( $eyebrow, $title, $sub ) {
        $out  = nx_section_open( 'nx-hero nx-page-hero' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-head-center"} --><div class="wp-block-group nx-head-center">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">' . $eyebrow . '</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"level":1,"className":"nx-h1"} --><h1 class="wp-block-heading nx-h1">' . $title . '</h1><!-- /wp:heading -->'
                . '<!-- wp:paragraph {"className":"nx-sub"} --><p class="nx-sub">' . $sub . '</p><!-- /wp:paragraph -->'
                . '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * CTA band (reused on subpages).
 *
 * @return string
 */
function nx_section_cta() {
        $buttons = '<!-- wp:buttons {"className":"nx-btn-row nx-center"} --><div class="wp-block-buttons nx-btn-row nx-center">'
                . '<!-- wp:button {"className":"nx-btn"} --><div class="wp-block-button nx-btn"><a class="wp-block-button__link wp-element-button" href="/#quote">GET A FREE QUOTE</a></div><!-- /wp:button -->'
                . '<!-- wp:button {"className":"nx-btn-outline"} --><div class="wp-block-button nx-btn-outline"><a class="wp-block-button__link wp-element-button" href="/contact">TALK TO US</a></div><!-- /wp:button -->'
                . '</div><!-- /wp:buttons -->';

        $out  = nx_section_open( 'nx-section-cta' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-head-center"} --><div class="wp-block-group nx-head-center">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">// READY WHEN YOU ARE</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"className":"nx-h2"} --><h2 class="wp-block-heading nx-h2">Let\'s <span class="nx-green">build</span> something that ships.</h2><!-- /wp:heading -->'
                . '<!-- wp:paragraph {"className":"nx-sub"} --><p class="nx-sub">Tell us what you need — typical reply time is hours, not days.</p><!-- /wp:paragraph -->'
                . $buttons
                . '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * CONTACT section (info + form).
 *
 * @return string
 */
function nx_section_contact() {
        $rows = array(
                array( 'mail', 'EMAIL', 'hello@nexora.dev', 'mailto:hello@nexora.dev' ),
                array( 'phone', 'PHONE / WHATSAPP', '+62 812 3456 7890', 'https://wa.me/6281234567890' ),
                array( 'map-pin', 'LOCATION', 'Jakarta, Indonesia — working worldwide', '#' ),
                array( 'clock', 'WORKING HOURS', 'Mon–Fri, 09:00–18:00 WIB', '#' ),
        );

        $rows_html = '';
        foreach ( $rows as $row ) {
                $rows_html .= '<div class="nx-contact-row">' . nx_icon_box( $row[0] ) . '<div><p class="nx-contact-label">' . $row[1] . '</p><p class="nx-contact-value"><a href="' . $row[3] . '">' . $row[2] . '</a></p></div></div>';
        }

        $left = '<!-- wp:html --><div class="nx-contact-info">' . $rows_html . '</div><!-- /wp:html -->';
        $right = '<!-- wp:group {"className":"nx-quote-card"} --><div class="wp-block-group nx-quote-card" id="quote">' . nx_form_quote() . '</div><!-- /wp:group -->';

        $out  = nx_section_open( 'nx-section-contact' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-hero-grid"} --><div class="wp-block-group nx-hero-grid">' . $left . $right . '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * ABOUT story section.
 *
 * @return string
 */
function nx_section_about() {
        $left = '<!-- wp:group {"className":"nx-stats-copy"} --><div class="wp-block-group nx-stats-copy">'
                . '<!-- wp:paragraph {"className":"nx-eyebrow"} --><p class="nx-eyebrow">// WHO WE ARE</p><!-- /wp:paragraph -->'
                . '<!-- wp:heading {"className":"nx-h2 nx-left"} --><h2 class="wp-block-heading nx-h2 nx-left">A small, senior team that <span class="nx-green">ships</span> like a studio</h2><!-- /wp:heading -->'
                . '<!-- wp:paragraph {"className":"nx-body"} --><p class="nx-body">NEXORA is a digital product studio for businesses that need results, not just a website. We scope fast, design in the open, and build on a security-first stack.</p><!-- /wp:paragraph -->'
                . '<!-- wp:paragraph {"className":"nx-body"} --><p class="nx-body">Ten-plus engineers, designers and strategists — 99% of the work completed in-house, from the first wireframe to the last deploy.</p><!-- /wp:paragraph -->'
                . '</div><!-- /wp:group -->';

        $out  = nx_section_open( 'nx-section-about' );
        $out .= nx_wrap_open();
        $out .= '<!-- wp:group {"className":"nx-stats-split"} --><div class="wp-block-group nx-stats-split">' . $left . '<!-- wp:html --><div class="nx-stats-grid">' . nx_stat_tiles_static() . '</div><!-- /wp:html -->' . '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';
        $out .= '</div><!-- /wp:group -->';

        return $out;
}

/**
 * Static stat tiles (for reuse).
 *
 * @return string
 */
function nx_stat_tiles_static() {
        $tiles = array(
                array( 'crown', '#1', 'GOOGLE MAP PACK RANK' ),
                array( 'globe', '41', 'CLIENTS GLOBALLY' ),
                array( 'bar-chart', '+156%', 'AVG. ORGANIC LIFT' ),
                array( 'cpu', '12', 'TECHNOLOGY PARTNERS' ),
        );
        $html = '';
        foreach ( $tiles as $tile ) {
                $html .= '<div class="nx-stat-tile">' . nx_icon_box( $tile[0] ) . '<p class="nx-stat-num">' . $tile[1] . '</p><p class="nx-stat-label">' . $tile[2] . '</p></div>';
        }
        return $html;
}

/* -------------------------------------------------------------------------
 * Full page contents.
 * ---------------------------------------------------------------------- */

/**
 * Homepage content.
 *
 * @return string
 */
function nx_page_home() {
        return nx_section_hero()
                . nx_section_services()
                . nx_section_process()
                . nx_section_benefits()
                . nx_section_pricing()
                . nx_section_cases()
                . nx_section_security()
                . nx_section_stats();
}

/**
 * Services page content.
 *
 * @return string
 */
function nx_page_services() {
        return nx_page_hero( '// SERVICES', 'Services that <span class="nx-green">ship</span>', 'One accountable team for design, development, DevOps, QA and post-launch support.' )
                . nx_section_services()
                . nx_section_process()
                . nx_section_cta();
}

/**
 * Portfolio page content.
 *
 * @return string
 */
function nx_page_portfolio() {
        return nx_page_hero( '// PORTFOLIO', 'Work that <span class="nx-green">performs</span>', 'A selection of recent builds — more traffic, more leads, lower ad spend.' )
                . nx_section_cases()
                . nx_section_stats()
                . nx_section_cta();
}

/**
 * Pricing page content.
 *
 * @return string
 */
function nx_page_pricing() {
        return nx_page_hero( '// PACKAGES', 'Simple packages, <span class="nx-green">no surprises</span>', 'Pick a package, or tell us what you need — one-time payments, no hidden costs.' )
                . nx_section_pricing()
                . nx_section_security()
                . nx_section_cta();
}

/**
 * About page content.
 *
 * @return string
 */
function nx_page_about() {
        return nx_page_hero( '// ABOUT US', 'We build, ship and <span class="nx-green">grow</span>', 'A senior, in-house team engineered for businesses that need results, not just a website.' )
                . nx_section_about()
                . nx_section_benefits()
                . nx_section_cta();
}

/**
 * Contact page content.
 *
 * @return string
 */
function nx_page_contact() {
        return nx_page_hero( '// CONTACT', 'Say <span class="nx-green">hello</span>_', 'Typical reply time — hours, not days. No agency red tape, just straight answers.' )
                . nx_section_contact();
}

/**
 * Blog page content (page_for_posts just needs to exist).
 *
 * @return string
 */
function nx_page_blog() {
        return '';
}
