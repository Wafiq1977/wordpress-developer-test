<?php
/**
 * Footer: brand tagline + socials (Customizer), two menus
 * (Appearance > Menus), contact info (Customizer), copyright.
 */
?>
</main>

<footer class="nx-footer" id="contact">
	<div class="nx-container nx-footer-grid">

		<div class="nx-footer-brand">
			<a class="nx-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
					<?php $brand = nexa_brand(); ?>
					<span class="nx-logo-mark"><?php echo nexa_icon( 'code', 'nx-logo-ico' ); // phpcs:ignore ?></span>
					<span class="nx-logo-text"><span class="nx-logo-green"><?php echo esc_html( $brand[0] ); ?></span><span class="nx-logo-white"><?php echo esc_html( $brand[1] ); ?></span></span>
				<?php endif; ?>
			</a>
			<p class="nx-footer-tagline"><?php echo esc_html( get_theme_mod( 'nexa_tagline' ) ); ?></p>
			<div class="nx-socials">
				<?php
				$socials = array(
					'nexa_social_fb' => array( 'label' => 'Facebook', 'icon' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>' ),
					'nexa_social_ig' => array( 'label' => 'Instagram', 'icon' => '<rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>' ),
					'nexa_social_dr' => array( 'label' => 'Dribbble', 'icon' => '<circle cx="12" cy="12" r="10"/><path d="M19.13 5.09C15.22 9.14 10 10.44 2.25 10.94"/><path d="M21.75 12.84c-6.62-1.41-12.14 1-16.38 6.32"/><path d="M8.56 2.75c4.37 6 6 9.42 8 17.72"/>' ),
					'nexa_social_li' => array( 'label' => 'LinkedIn', 'icon' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>' ),
					'nexa_social_yt' => array( 'label' => 'YouTube', 'icon' => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>' ),
				);
				foreach ( $socials as $mod => $s ) :
					?>
					<a href="<?php echo esc_url( get_theme_mod( $mod, '#' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $s['label'] ); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nx-ico-16" aria-hidden="true"><?php echo $s['icon']; // phpcs:ignore ?></svg>
					</a>
					<?php
				endforeach;
				?>
				<a href="<?php echo esc_url( nexa_wa_url() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
					<?php echo nexa_icon( 'message', 'nx-ico-16' ); // phpcs:ignore ?>
				</a>
			</div>
		</div>

		<nav class="nx-footer-col" aria-label="<?php esc_attr_e( 'Quick links', 'nexalumina' ); ?>">
			<h3><?php esc_html_e( 'QUICK LINKS', 'nexalumina' ); ?></h3>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer_quicklinks',
				'container'      => false,
				'menu_class'     => 'nx-footer-links',
				'depth'          => 1,
				'fallback_cb'    => false,
			) );
			?>
		</nav>

		<nav class="nx-footer-col" aria-label="<?php esc_attr_e( 'Our services', 'nexalumina' ); ?>">
			<h3><?php esc_html_e( 'OUR SERVICES', 'nexalumina' ); ?></h3>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer_services',
				'container'      => false,
				'menu_class'     => 'nx-footer-links',
				'depth'          => 1,
				'fallback_cb'    => false,
			) );
			?>
		</nav>

		<div class="nx-footer-col">
			<h3><?php esc_html_e( 'CONTACT US', 'nexalumina' ); ?></h3>
			<ul class="nx-footer-contact">
				<li>
					<span class="nx-fc-ico"><?php echo nexa_icon( 'mail', 'nx-ico-14' ); // phpcs:ignore ?></span>
					<span><small><?php esc_html_e( 'Email', 'nexalumina' ); ?></small><?php echo esc_html( get_theme_mod( 'nexa_email' ) ); ?></span>
				</li>
				<li>
					<span class="nx-fc-ico"><?php echo nexa_icon( 'phone', 'nx-ico-14' ); // phpcs:ignore ?></span>
					<span><small><?php esc_html_e( 'Phone / WhatsApp', 'nexalumina' ); ?></small><?php echo esc_html( get_theme_mod( 'nexa_phone' ) ); ?></span>
				</li>
				<li>
					<span class="nx-fc-ico"><?php echo nexa_icon( 'pin', 'nx-ico-14' ); // phpcs:ignore ?></span>
					<span><small><?php esc_html_e( 'Office', 'nexalumina' ); ?></small><?php echo esc_html( get_theme_mod( 'nexa_address' ) ); ?></span>
				</li>
				<li>
					<span class="nx-fc-ico"><?php echo nexa_icon( 'clock', 'nx-ico-14' ); // phpcs:ignore ?></span>
					<span><small><?php esc_html_e( 'Hours', 'nexalumina' ); ?></small><?php echo esc_html( get_theme_mod( 'nexa_hours' ) ); ?></span>
				</li>
			</ul>
		</div>
	</div>

	<div class="nx-footer-bottom">
		<div class="nx-container nx-footer-bottom-inner">
			<p><?php echo esc_html( get_theme_mod( 'nexa_copyright' ) ); ?></p>
			<p class="nx-footer-built"><?php esc_html_e( 'Built with', 'nexalumina' ); ?> <span class="nx-hl-green">&lt;/&gt;</span> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
