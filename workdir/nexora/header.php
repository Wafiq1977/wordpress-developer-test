<?php
/**
 * Header template.
 *
 * @package Nexora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="profile" href="https://gmpg.org/xfn/11" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#nx-content"><?php esc_html_e( 'Skip to content', 'nexora' ); ?></a>

<header class="nx-header">
	<div class="nx-header-inner">
		<div class="nx-brand">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<a class="nx-brand-fallback" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="nx-brand-cube" aria-hidden="true"><?php echo nx_icon( 'box' ); // phpcs:ignore ?></span>
					<span class="nx-brand-name"><?php bloginfo( 'name' ); ?></span>
				</a>
				<?php
			}
			?>
		</div>

		<nav class="nx-nav" id="nx-nav" aria-label="<?php esc_attr_e( 'Primary menu', 'nexora' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nx-menu',
					'depth'          => 1,
					'fallback_cb'    => 'nx_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="nx-header-actions">
			<a class="nx-header-cta" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>">GET A QUOTE <?php echo nx_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			<a class="nx-header-icon" href="<?php echo esc_url( home_url( '/contact' ) ); ?>" aria-label="<?php esc_attr_e( 'Contact us', 'nexora' ); ?>"><?php echo nx_icon( 'mail' ); // phpcs:ignore ?></a>
			<button class="nx-burger" type="button" aria-expanded="false" aria-controls="nx-nav" aria-label="<?php esc_attr_e( 'Toggle menu', 'nexora' ); ?>">
				<span class="nx-burger-open"><?php echo nx_icon( 'terminal' ); // phpcs:ignore ?></span>
				<span class="nx-burger-close"><?php echo nx_icon( 'chevron-right' ); // phpcs:ignore ?></span>
			</button>
		</div>
	</div>
</header>

<main id="nx-content" class="nx-main">
