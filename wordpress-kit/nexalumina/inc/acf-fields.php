<?php
/**
 * ACF field groups — registered via PHP.
 * Requires the free ACF plugin (v6.3+ includes repeater fields for free).
 * After activating ACF, edit Pages > Home and every section becomes editable.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** Shared icon choices for select fields. */
function nexa_acf_icon_choices() {
        return array(
                'code' => 'Code', 'globe' => 'Globe', 'cart' => 'Shopping Cart', 'smartphone' => 'Smartphone',
                'dashboard' => 'Dashboard', 'server' => 'Server', 'message' => 'Message', 'clock' => 'Clock',
                'file' => 'File', 'pen' => 'Pen Tool', 'palette' => 'Palette', 'rocket' => 'Rocket',
                'zap' => 'Lightning', 'shield' => 'Shield', 'gauge' => 'Gauge', 'headset' => 'Headset',
                'lock' => 'Lock', 'tag' => 'Price Tag', 'trophy' => 'Trophy', 'trending' => 'Trending Up',
                'users' => 'Users', 'card' => 'Credit Card', 'cloud' => 'Cloud', 'chart' => 'Bar Chart',
                'mail' => 'Mail', 'phone' => 'Phone', 'pin' => 'Map Pin', 'check' => 'Check',
                'crown' => 'Crown', 'award' => 'Award',
        );
}

function nexa_acf_register_fields() {
        if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

        $icon_choices = nexa_acf_icon_choices();

        /* ============================ HERO ============================ */
        acf_add_local_field_group( array(
                'key'      => 'group_nexa_hero',
                'title'    => 'Hero Section',
                'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-home.php' ) ) ),
                'position' => 'acf_after_title',
                'fields'   => array(
                        array( 'key' => 'f_hero_eyebrow', 'label' => 'Eyebrow (small green label)', 'name' => 'hero_eyebrow', 'type' => 'text', 'default_value' => '// WEB DEVELOPMENT AGENCY' ),
                        array( 'key' => 'f_hero_headline', 'label' => 'Headline', 'name' => 'hero_headline', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'Wrap words with [green]...[/green] or [blue]...[/blue] to color them. Example: WE [green]BUILD[/green], [blue]SHIP[/blue] AND GROW YOUR DIGITAL BUSINESS', 'required' => 1 ),
                        array( 'key' => 'f_hero_paragraph', 'label' => 'Paragraph', 'name' => 'hero_paragraph', 'type' => 'textarea', 'rows' => 3 ),
                        array( 'key' => 'f_hero_bullets', 'label' => 'Bullet Points', 'name' => 'hero_bullets', 'type' => 'textarea', 'rows' => 4, 'instructions' => 'One bullet per line (checkmark icon added automatically).' ),
                        array( 'key' => 'f_hero_cta1', 'label' => 'Primary Button Label', 'name' => 'hero_cta1_label', 'type' => 'text', 'default_value' => 'BUY A PACKAGE NOW' ),
                        array( 'key' => 'f_hero_cta1h', 'label' => 'Primary Button Link', 'name' => 'hero_cta1_href', 'type' => 'text', 'default_value' => '#pricing' ),
                        array( 'key' => 'f_hero_cta2', 'label' => 'Secondary Button Label', 'name' => 'hero_cta2_label', 'type' => 'text', 'default_value' => 'TALK TO US INSTEAD' ),
                        array( 'key' => 'f_hero_cta2h', 'label' => 'Secondary Button Link', 'name' => 'hero_cta2_href', 'type' => 'text', 'default_value' => '#contact' ),
                        array( 'key' => 'f_hero_form_title', 'label' => 'Form — Title', 'name' => 'hero_form_title', 'type' => 'text', 'default_value' => 'Get Your Free Quote' ),
                        array( 'key' => 'f_hero_form_sub', 'label' => 'Form — Subtitle', 'name' => 'hero_form_subtitle', 'type' => 'text' ),
                        array( 'key' => 'f_hero_form_urg', 'label' => 'Form — Red Urgency Note', 'name' => 'hero_form_urgency', 'type' => 'text' ),
                        array( 'key' => 'f_hero_form_submit', 'label' => 'Form — Submit Button Label', 'name' => 'hero_form_submit', 'type' => 'text', 'default_value' => 'YES, I WANT MY FREE QUOTE' ),
                        array( 'key' => 'f_form_interests', 'label' => 'Form — Dropdown Options ("What are you looking for?")', 'name' => 'form_interest_options', 'type' => 'textarea', 'rows' => 6, 'instructions' => 'One option per line.' ),
                        array( 'key' => 'f_hero_form_disc', 'label' => 'Form — Disclaimer', 'name' => 'hero_form_disclaimer', 'type' => 'text' ),
                ),
        ) );

        /* ========================== SERVICES ========================== */
        acf_add_local_field_group( array(
                'key'      => 'group_nexa_services',
                'title'    => 'Services Section',
                'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-home.php' ) ) ),
                'fields'   => array(
                        array( 'key' => 'f_svc_eyebrow', 'label' => 'Eyebrow', 'name' => 'services_eyebrow', 'type' => 'text' ),
                        array( 'key' => 'f_svc_title', 'label' => 'Title', 'name' => 'services_title', 'type' => 'textarea', 'rows' => 2, 'instructions' => 'Use [green]...[/green] to highlight words.' ),
                        array( 'key' => 'f_svc_sub', 'label' => 'Subtitle', 'name' => 'services_subtitle', 'type' => 'textarea', 'rows' => 2 ),
                        array( 'key' => 'f_svc_cards', 'label' => 'Service Cards', 'name' => 'services_cards', 'type' => 'repeater', 'button_label' => 'Add Card', 'layout' => 'block', 'fields' => array(
                                array( 'key' => 'f_svc_icon', 'label' => 'Icon', 'name' => 'icon', 'type' => 'select', 'choices' => $icon_choices ),
                                array( 'key' => 'f_svc_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
                                array( 'key' => 'f_svc_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 3 ),
                        ) ),
                ),
        ) );

        /* =========================== PROCESS =========================== */
        acf_add_local_field_group( array(
                'key'      => 'group_nexa_process',
                'title'    => 'Process Section (Our Process)',
                'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-home.php' ) ) ),
                'fields'   => array(
                        array( 'key' => 'f_prc_eyebrow', 'label' => 'Eyebrow', 'name' => 'process_eyebrow', 'type' => 'text' ),
                        array( 'key' => 'f_prc_title', 'label' => 'Title', 'name' => 'process_title', 'type' => 'text' ),
                        array( 'key' => 'f_prc_steps', 'label' => 'Steps', 'name' => 'process_steps', 'type' => 'repeater', 'button_label' => 'Add Step', 'layout' => 'block', 'fields' => array(
                                array( 'key' => 'f_prc_icon', 'label' => 'Icon', 'name' => 'icon', 'type' => 'select', 'choices' => $icon_choices ),
                                array( 'key' => 'f_prc_icon2', 'label' => 'Second Icon (optional)', 'name' => 'icon2', 'type' => 'select', 'choices' => array( '' => '— None —' ) + $icon_choices ),
                                array( 'key' => 'f_prc_title', 'label' => 'Step Title', 'name' => 'title', 'type' => 'text' ),
                                array( 'key' => 'f_prc_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 3 ),
                        ) ),
                ),
        ) );

        /* ============================ WHY US ============================ */
        acf_add_local_field_group( array(
                'key'      => 'group_nexa_whyus',
                'title'    => 'Why Choose Us Section',
                'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-home.php' ) ) ),
                'fields'   => array(
                        array( 'key' => 'f_why_eyebrow', 'label' => 'Eyebrow', 'name' => 'whyus_eyebrow', 'type' => 'text' ),
                        array( 'key' => 'f_why_title', 'label' => 'Title', 'name' => 'whyus_title', 'type' => 'textarea', 'rows' => 2 ),
                        array( 'key' => 'f_why_features', 'label' => 'Features', 'name' => 'whyus_features', 'type' => 'repeater', 'button_label' => 'Add Feature', 'layout' => 'block', 'fields' => array(
                                array( 'key' => 'f_why_icon', 'label' => 'Icon', 'name' => 'icon', 'type' => 'select', 'choices' => $icon_choices ),
                                array( 'key' => 'f_why_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
                                array( 'key' => 'f_why_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'rows' => 2 ),
                        ) ),
                ),
        ) );

        /* =========================== PRICING =========================== */
        acf_add_local_field_group( array(
                'key'      => 'group_nexa_pricing',
                'title'    => 'Pricing Section',
                'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-home.php' ) ) ),
                'fields'   => array(
                        array( 'key' => 'f_pri_eyebrow', 'label' => 'Eyebrow', 'name' => 'pricing_eyebrow', 'type' => 'text' ),
                        array( 'key' => 'f_pri_title', 'label' => 'Title', 'name' => 'pricing_title', 'type' => 'textarea', 'rows' => 2 ),
                        array( 'key' => 'f_pri_sub', 'label' => 'Subtitle', 'name' => 'pricing_subtitle', 'type' => 'text' ),
                        array( 'key' => 'f_pri_note_g', 'label' => 'Green Note', 'name' => 'pricing_note_green', 'type' => 'text' ),
                        array( 'key' => 'f_pri_note_r', 'label' => 'Red Note', 'name' => 'pricing_note_red', 'type' => 'text' ),
                        array( 'key' => 'f_pri_cc_note', 'label' => 'Contact Card — Note', 'name' => 'pricing_cc_note', 'type' => 'text' ),
                        array( 'key' => 'f_pri_cc_label', 'label' => 'Contact Card — Link Label', 'name' => 'pricing_cc_label', 'type' => 'text' ),
                        array( 'key' => 'f_pri_plans', 'label' => 'Pricing Plans', 'name' => 'pricing_plans', 'type' => 'repeater', 'button_label' => 'Add Plan', 'layout' => 'block', 'fields' => array(
                                array( 'key' => 'f_pri_name', 'label' => 'Plan Name', 'name' => 'name', 'type' => 'text' ),
                                array( 'key' => 'f_pri_currency', 'label' => 'Currency Symbol', 'name' => 'currency', 'type' => 'text', 'default_value' => '$' ),
                                array( 'key' => 'f_pri_price', 'label' => 'Price', 'name' => 'price', 'type' => 'text' ),
                                array( 'key' => 'f_pri_image', 'label' => 'Illustration Image', 'name' => 'image', 'type' => 'image', 'preview_size' => 'thumbnail', 'return_format' => 'url' ),
                                array( 'key' => 'f_pri_popular', 'label' => 'Mark as MOST POPULAR', 'name' => 'popular', 'type' => 'true_false', 'ui' => 1 ),
                                array( 'key' => 'f_pri_features', 'label' => 'Features', 'name' => 'features', 'type' => 'textarea', 'rows' => 6, 'instructions' => 'One feature per line (checkmark added automatically).' ),
                                array( 'key' => 'f_pri_cta', 'label' => 'Button Label', 'name' => 'cta_label', 'type' => 'text', 'default_value' => 'BUY THIS PACKAGE' ),
                                array( 'key' => 'f_pri_ctah', 'label' => 'Button Link', 'name' => 'cta_href', 'type' => 'text', 'default_value' => '#quote' ),
                        ) ),
                ),
        ) );

        /* ========================== PORTFOLIO ========================== */
        acf_add_local_field_group( array(
                'key'      => 'group_nexa_portfolio',
                'title'    => 'Portfolio Section (Our Work)',
                'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-home.php' ) ) ),
                'fields'   => array(
                        array( 'key' => 'f_por_eyebrow', 'label' => 'Eyebrow', 'name' => 'portfolio_eyebrow', 'type' => 'text' ),
                        array( 'key' => 'f_por_title', 'label' => 'Title', 'name' => 'portfolio_title', 'type' => 'textarea', 'rows' => 2 ),
                        array( 'key' => 'f_por_items', 'label' => 'Projects', 'name' => 'portfolio_items', 'type' => 'repeater', 'button_label' => 'Add Project', 'layout' => 'block', 'fields' => array(
                                array( 'key' => 'f_por_image', 'label' => 'Screenshot Image', 'name' => 'image', 'type' => 'image', 'return_format' => 'url', 'preview_size' => 'medium' ),
                                array( 'key' => 'f_por_tag', 'label' => 'Category Tag (e.g. FINANCE)', 'name' => 'tag', 'type' => 'text' ),
                                array( 'key' => 'f_por_title', 'label' => 'Project Title', 'name' => 'title', 'type' => 'text' ),
                                array( 'key' => 'f_por_stat', 'label' => 'Big Stat (e.g. +548%)', 'name' => 'stat', 'type' => 'text' ),
                                array( 'key' => 'f_por_caption', 'label' => 'Stat Caption', 'name' => 'caption', 'type' => 'text' ),
                        ) ),
                ),
        ) );

        /* ========================== SECURITY ========================== */
        acf_add_local_field_group( array(
                'key'      => 'group_nexa_security',
                'title'    => 'Security & Trust Section',
                'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-home.php' ) ) ),
                'fields'   => array(
                        array( 'key' => 'f_sec_eyebrow', 'label' => 'Eyebrow', 'name' => 'security_eyebrow', 'type' => 'text' ),
                        array( 'key' => 'f_sec_title', 'label' => 'Title', 'name' => 'security_title', 'type' => 'textarea', 'rows' => 2 ),
                        array( 'key' => 'f_sec_sub', 'label' => 'Subtitle', 'name' => 'security_subtitle', 'type' => 'textarea', 'rows' => 2 ),
                        array( 'key' => 'f_sec_tiles', 'label' => 'Trust Tiles', 'name' => 'security_tiles', 'type' => 'repeater', 'button_label' => 'Add Tile', 'layout' => 'block', 'fields' => array(
                                array( 'key' => 'f_sec_icon', 'label' => 'Icon', 'name' => 'icon', 'type' => 'select', 'choices' => $icon_choices ),
                                array( 'key' => 'f_sec_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
                                array( 'key' => 'f_sec_desc', 'label' => 'Description', 'name' => 'description', 'type' => 'text' ),
                        ) ),
                ),
        ) );

        /* =========================== RESULTS =========================== */
        acf_add_local_field_group( array(
                'key'      => 'group_nexa_results',
                'title'    => 'Results Section (Stats)',
                'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-home.php' ) ) ),
                'fields'   => array(
                        array( 'key' => 'f_res_eyebrow', 'label' => 'Eyebrow', 'name' => 'results_eyebrow', 'type' => 'text' ),
                        array( 'key' => 'f_res_title', 'label' => 'Title', 'name' => 'results_title', 'type' => 'textarea', 'rows' => 3 ),
                        array( 'key' => 'f_res_para', 'label' => 'Paragraph', 'name' => 'results_paragraph', 'type' => 'textarea', 'rows' => 3 ),
                        array( 'key' => 'f_res_highlight', 'label' => 'Green Highlight Phrase', 'name' => 'results_highlight', 'type' => 'text' ),
                        array( 'key' => 'f_res_pills', 'label' => 'Pill Badges', 'name' => 'results_pills', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'One pill per line.' ),
                        array( 'key' => 'f_res_stats', 'label' => 'Stat Cards', 'name' => 'results_stats', 'type' => 'repeater', 'button_label' => 'Add Stat', 'layout' => 'block', 'fields' => array(
                                array( 'key' => 'f_res_value', 'label' => 'Value (e.g. #1, 41, +156%)', 'name' => 'value', 'type' => 'text' ),
                                array( 'key' => 'f_res_caption', 'label' => 'Caption', 'name' => 'caption', 'type' => 'text' ),
                                array( 'key' => 'f_res_tone', 'label' => 'Color Tone', 'name' => 'tone', 'type' => 'select', 'choices' => array( 'green' => 'Green', 'teal' => 'Teal' ), 'default_value' => 'green' ),
                                array( 'key' => 'f_res_icon', 'label' => 'Icon', 'name' => 'icon', 'type' => 'select', 'choices' => $icon_choices ),
                        ) ),
                ),
        ) );
}
add_action( 'acf/init', 'nexa_acf_register_fields' );
