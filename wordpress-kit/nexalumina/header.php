<?php
/**
 * Header: fixed navbar with logo (Customizer), menu (Appearance > Menus),
 * CTA button + WhatsApp (Customizer). Nothing hardcoded.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="nx-skip" href="#nx-main"><?php esc_html_e( 'Skip to content', 'nexalumina' ); ?></a>

<header class="nx-header<?php echo is_front_page() ? '' : ' nx-scrolled'; ?>" id="nx-header">
        <nav class="nx-container nx-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'nexalumina' ); ?>">

                <a class="nx-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
                                <?php $brand = nexa_brand(); ?>
                                <span class="nx-logo-mark"><?php echo nexa_icon( 'code', 'nx-logo-ico' ); // phpcs:ignore ?></span>
                                <span class="nx-logo-text"><span class="nx-logo-green"><?php echo esc_html( $brand[0] ); ?></span><span class="nx-logo-white"><?php echo esc_html( $brand[1] ); ?></span></span>
                        <?php endif; ?>
                </a>

                <?php
                wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'nx-menu',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                ) );
                ?>

                <div class="nx-nav-actions">
                        <a class="nx-wa-btn" href="<?php echo esc_url( nexa_wa_url() ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'nexalumina' ); ?>">
                                <?php echo nexa_icon( 'message', 'nx-ico-16' ); // phpcs:ignore ?>
                        </a>
                        <a class="nx-btn nx-btn-primary nx-btn-sm" href="<?php echo esc_url( get_theme_mod( 'nexa_cta_href', '#quote' ) ); ?>">
                                <?php echo esc_html( get_theme_mod( 'nexa_cta_label', 'GET A QUOTE' ) ); ?> &rarr;
                        </a>
                        <button class="nx-burger" id="nx-burger" aria-expanded="false" aria-controls="nx-mobile-menu" aria-label="<?php esc_attr_e( 'Open menu', 'nexalumina' ); ?>">
                                <span></span><span></span><span></span>
                        </button>
                </div>
        </nav>

        <div class="nx-mobile-menu" id="nx-mobile-menu" hidden>
                <?php
                wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'nx-mobile-links',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                ) );
                ?>
                <div class="nx-mobile-cta">
                        <a class="nx-btn nx-btn-primary" href="<?php echo esc_url( get_theme_mod( 'nexa_cta_href', '#quote' ) ); ?>">
                                <?php echo esc_html( get_theme_mod( 'nexa_cta_label', 'GET A QUOTE' ) ); ?> &rarr;
                        </a>
                </div>
        </div>
</header>

<main id="nx-main" class="nx-main">
