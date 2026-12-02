<?php
/** Services section — cards from ACF repeater. */
$cards = get_field( 'services_cards' );
if ( empty( $cards ) ) return;
?>
<section id="services" class="nx-section">
	<div class="nx-container">
		<div class="nx-section-head">
			<?php if ( $e = get_field( 'services_eyebrow' ) ) : ?><p class="nx-eyebrow nx-center"><?php echo esc_html( $e ); ?></p><?php endif; ?>
			<?php if ( $t = get_field( 'services_title' ) ) : ?>
				<h2 class="nx-section-title nx-center"><?php echo wp_kses( nexa_heading( $t ), array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h2>
			<?php endif; ?>
			<?php if ( $s = get_field( 'services_subtitle' ) ) : ?><p class="nx-section-sub nx-center"><?php echo esc_html( $s ); ?></p><?php endif; ?>
		</div>

		<div class="nx-cards-6">
			<?php foreach ( $cards as $card ) : ?>
				<article class="nx-card">
					<span class="nx-card-icon"><?php echo nexa_icon( $card['icon'] ?? 'check', 'nx-ico-20' ); // phpcs:ignore ?></span>
					<h3 class="nx-card-title"><?php echo esc_html( $card['title'] ); ?></h3>
					<p class="nx-card-desc"><?php echo esc_html( $card['description'] ); ?></p>
					<span class="nx-card-arrow" aria-hidden="true">&nearr;</span>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
