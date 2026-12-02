<?php
/** Pricing section — plans from ACF repeater. */
$plans = get_field( 'pricing_plans' );
if ( empty( $plans ) ) return;
?>
<section id="pricing" class="nx-section nx-divider-top">
	<div class="nx-container">

		<div class="nx-pricing-head">
			<div>
				<?php if ( $e = get_field( 'pricing_eyebrow' ) ) : ?><p class="nx-eyebrow"><?php echo esc_html( $e ); ?></p><?php endif; ?>
				<?php if ( $t = get_field( 'pricing_title' ) ) : ?>
					<h2 class="nx-section-title"><?php echo wp_kses( nexa_heading( $t ), array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h2>
				<?php endif; ?>
				<?php if ( $s = get_field( 'pricing_subtitle' ) ) : ?><p class="nx-section-sub"><?php echo esc_html( $s ); ?></p><?php endif; ?>
				<ul class="nx-pricing-notes">
					<?php if ( $g = get_field( 'pricing_note_green' ) ) : ?><li class="nx-note-green">&#10003; <?php echo esc_html( $g ); ?></li><?php endif; ?>
					<?php if ( $r = get_field( 'pricing_note_red' ) ) : ?><li class="nx-note-red">&#9888; <?php echo esc_html( $r ); ?></li><?php endif; ?>
				</ul>
			</div>

			<?php if ( get_field( 'pricing_cc_label' ) ) : ?>
				<a class="nx-contact-card" href="<?php echo esc_url( nexa_wa_url() ); ?>" target="_blank" rel="noopener">
					<span class="nx-card-icon"><?php echo nexa_icon( 'message', 'nx-ico-20' ); // phpcs:ignore ?></span>
					<span>
						<span class="nx-contact-note"><?php echo esc_html( get_field( 'pricing_cc_note' ) ); ?></span>
						<strong class="nx-contact-label"><?php echo esc_html( get_field( 'pricing_cc_label' ) ); ?></strong>
					</span>
				</a>
			<?php endif; ?>
		</div>

		<div class="nx-pricing-grid">
			<?php foreach ( $plans as $plan ) : ?>
				<article class="nx-plan<?php echo ! empty( $plan['popular'] ) ? ' nx-plan-popular' : ''; ?>">
					<?php if ( ! empty( $plan['popular'] ) ) : ?>
						<span class="nx-popular-badge"><?php esc_html_e( 'MOST POPULAR', 'nexalumina' ); ?></span>
					<?php endif; ?>

					<div class="nx-plan-top">
						<?php if ( ! empty( $plan['image'] ) ) : ?>
							<figure class="nx-plan-img">
								<img src="<?php echo esc_url( $plan['image'] ); ?>" alt="<?php echo esc_attr( $plan['name'] ); ?> package illustration" loading="lazy">
							</figure>
						<?php endif; ?>
						<div class="nx-plan-price-wrap">
							<p class="nx-plan-name"><?php echo esc_html( $plan['name'] ); ?></p>
							<p class="nx-plan-price"><?php echo esc_html( $plan['currency'] ); ?><?php echo esc_html( $plan['price'] ); ?></p>
							<p class="nx-plan-once"><?php esc_html_e( 'one-time payment', 'nexalumina' ); ?></p>
						</div>
					</div>

					<?php
					$features = nexa_lines( $plan['features'] );
					if ( $features ) :
						?>
						<ul class="nx-plan-features">
							<?php foreach ( $features as $f ) : ?>
								<li>
									<span class="nx-check-circle"><?php echo nexa_icon( 'check', 'nx-ico-12' ); // phpcs:ignore ?></span>
									<?php echo esc_html( $f ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<a class="nx-btn nx-btn-primary nx-btn-block" href="<?php echo esc_url( $plan['cta_href'] ); ?>"><?php echo esc_html( $plan['cta_label'] ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
