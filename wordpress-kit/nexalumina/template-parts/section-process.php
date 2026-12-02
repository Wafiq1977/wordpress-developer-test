<?php
/** Process section — steps from ACF repeater (with arrow connectors). */
$steps = get_field( 'process_steps' );
if ( empty( $steps ) ) return;
$total = count( $steps );
?>
<section id="about" class="nx-section nx-divider-top">
	<div class="nx-container">
		<div class="nx-section-head">
			<?php if ( $e = get_field( 'process_eyebrow' ) ) : ?><p class="nx-eyebrow nx-center"><?php echo esc_html( $e ); ?></p><?php endif; ?>
			<?php if ( $t = get_field( 'process_title' ) ) : ?>
				<h2 class="nx-section-title nx-center">
					<?php echo wp_kses( nexa_heading( $t ), array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?>
					<span class="nx-cursor" aria-hidden="true"></span>
				</h2>
			<?php endif; ?>
		</div>

		<ol class="nx-steps">
			<?php foreach ( $steps as $i => $step ) : ?>
				<li class="nx-step">
					<div class="nx-step-icons">
						<span class="nx-step-icon"><?php echo nexa_icon( $step['icon'] ?? 'check', 'nx-ico-16' ); // phpcs:ignore ?></span>
						<?php if ( ! empty( $step['icon2'] ) ) : ?>
							<span class="nx-step-icon"><?php echo nexa_icon( $step['icon2'], 'nx-ico-16' ); // phpcs:ignore ?></span>
						<?php endif; ?>
					</div>
					<h3 class="nx-step-title"><?php echo esc_html( $step['title'] ); ?></h3>
					<p class="nx-card-desc"><?php echo esc_html( $step['description'] ); ?></p>
					<?php if ( $i < $total - 1 ) : ?>
						<span class="nx-step-arrow" aria-hidden="true">
							<svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M2 8h11M9 4l4 4-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
