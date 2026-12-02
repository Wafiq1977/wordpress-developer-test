<?php
/** Why Choose Us section — features from ACF repeater (hexagon badges). */
$features = get_field( 'whyus_features' );
if ( empty( $features ) ) return;
?>
<section class="nx-section">
	<div class="nx-container">
		<div class="nx-section-head">
			<?php if ( $e = get_field( 'whyus_eyebrow' ) ) : ?><p class="nx-eyebrow nx-center"><?php echo esc_html( $e ); ?></p><?php endif; ?>
			<?php if ( $t = get_field( 'whyus_title' ) ) : ?>
				<h2 class="nx-section-title nx-center"><?php echo wp_kses( nexa_heading( $t ), array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h2>
			<?php endif; ?>
		</div>

		<div class="nx-features-panel">
			<div class="nx-features-grid">
				<?php foreach ( $features as $f ) : ?>
					<div class="nx-feature">
						<span class="nx-hex"><?php echo nexa_icon( $f['icon'] ?? 'check', 'nx-ico-20' ); // phpcs:ignore ?></span>
						<h3 class="nx-card-title"><?php echo esc_html( $f['title'] ); ?></h3>
						<p class="nx-card-desc"><?php echo esc_html( $f['description'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
