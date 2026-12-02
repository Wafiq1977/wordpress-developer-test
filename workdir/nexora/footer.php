<?php
/**
 * Footer template.
 *
 * @package Nexora
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="nx-footer">
	<div class="nx-footer-inner">
		<div class="nx-footer-grid">
			<div class="nx-footer-brand">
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
				<p class="nx-footer-tagline"><?php bloginfo( 'description' ); ?></p>
				<?php
				if ( has_nav_menu( 'social' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'social',
							'container'      => false,
							'menu_class'     => 'nx-social',
							'depth'          => 1,
							'walker'         => new Nexora_Social_Walker(),
						)
					);
				}
				?>
			</div>

			<div class="nx-footer-col">
				<h2 class="nx-footer-heading">QUICK LINKS</h2>
				<?php
				if ( has_nav_menu( 'footer_quick' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer_quick',
							'container'      => false,
							'menu_class'     => 'nx-footer-menu',
							'depth'          => 1,
						)
					);
				}
				?>
			</div>

			<div class="nx-footer-col">
				<h2 class="nx-footer-heading">OUR SERVICES</h2>
				<?php
				if ( has_nav_menu( 'footer_services' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer_services',
							'container'      => false,
							'menu_class'     => 'nx-footer-menu',
							'depth'          => 1,
						)
					);
				}
				?>
			</div>

			<div class="nx-footer-col">
				<h2 class="nx-footer-heading">CONTACT US</h2>
				<?php
				if ( has_nav_menu( 'footer_contact' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer_contact',
							'container'      => false,
							'menu_class'     => 'nx-footer-menu nx-contact-menu',
							'depth'          => 1,
							'walker'         => new Nexora_Contact_Walker(),
						)
					);
				}
				?>
			</div>
		</div>

		<div class="nx-footer-bottom">
			<p class="nx-copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
			<p class="nx-copy nx-copy-dim">Built with WordPress — content managed from the dashboard.</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
