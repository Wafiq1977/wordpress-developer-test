<?php
/**
 * 404 template.
 *
 * @package Nexora
 */

get_header();
?>
<section class="nx-section nx-single">
	<div class="nx-wrap nx-head-center">
		<p class="nx-eyebrow">// ERROR 404</p>
		<h1 class="nx-h1">Page not <span class="nx-green">found</span>_</h1>
		<p class="nx-sub">The page you requested does not exist. Try the menu above or head back home.</p>
		<div class="nx-btn-row nx-center wp-block-buttons">
			<a class="nx-btn wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">BACK TO HOME</a>
		</div>
	</div>
</section>
<?php
get_footer();
