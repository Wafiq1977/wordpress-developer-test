<?php
/** Hero section — content from ACF (Pages > Home > "Hero Section"). */
$headline = get_field( 'hero_headline' );
if ( ! $headline ) return; // No content saved yet -> render nothing (proves nothing is hardcoded).

$interest_options = nexa_lines( (string) get_field( 'form_interest_options' ) );
if ( ! $interest_options ) {
	$interest_options = array( 'Company Profile Website', 'E-Commerce Store', 'Custom Web App / Tools', 'Mobile App Development', 'Hosting & Support', 'Something Else' );
}
?>
<section id="home" class="nx-hero">
	<div class="nx-hero-bg" aria-hidden="true"></div>
	<div class="nx-hero-burst" aria-hidden="true"></div>
	<div class="nx-hero-grid-bg" aria-hidden="true"></div>
	<div class="nx-hero-scanlines" aria-hidden="true"></div>
	<div class="nx-hero-horizon" aria-hidden="true"></div>

	<div class="nx-container nx-hero-grid">

		<div class="nx-hero-copy">
			<?php if ( $eyebrow = get_field( 'hero_eyebrow' ) ) : ?>
				<p class="nx-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>

			<h1 class="nx-hero-title"><?php echo wp_kses( nexa_heading( $headline ), array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h1>

			<?php if ( $paragraph = get_field( 'hero_paragraph' ) ) : ?>
				<p class="nx-hero-paragraph"><?php echo esc_html( $paragraph ); ?></p>
			<?php endif; ?>

			<?php
			$bullets = nexa_lines( (string) get_field( 'hero_bullets' ) );
			if ( $bullets ) :
				?>
				<ul class="nx-hero-bullets">
					<?php foreach ( $bullets as $bullet ) : ?>
						<li>
							<span class="nx-check-circle"><?php echo nexa_icon( 'check', 'nx-ico-12' ); // phpcs:ignore ?></span>
							<?php echo esc_html( $bullet ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div class="nx-hero-ctas">
				<?php if ( $l = get_field( 'hero_cta1_label' ) ) : ?>
					<a class="nx-btn nx-btn-primary" href="<?php echo esc_url( get_field( 'hero_cta1_href' ) ?: '#pricing' ); ?>"><?php echo esc_html( $l ); ?> &rarr;</a>
				<?php endif; ?>
				<?php if ( $l2 = get_field( 'hero_cta2_label' ) ) : ?>
					<a class="nx-btn nx-btn-ghost" href="<?php echo esc_url( get_field( 'hero_cta2_href' ) ?: '#contact' ); ?>"><?php echo esc_html( $l2 ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="nx-hero-form-wrap" id="quote">
			<div class="nx-quote-card">
				<?php if ( $t = get_field( 'hero_form_title' ) ) : ?>
					<h2 class="nx-quote-title"><?php echo esc_html( $t ); ?></h2>
				<?php endif; ?>
				<?php if ( $s = get_field( 'hero_form_subtitle' ) ) : ?>
					<p class="nx-quote-sub"><?php echo esc_html( $s ); ?></p>
				<?php endif; ?>
				<?php if ( $u = get_field( 'hero_form_urgency' ) ) : ?>
					<p class="nx-quote-urgency"><?php echo esc_html( $u ); ?></p>
				<?php endif; ?>

				<form class="nx-quote-form" id="nx-quote-form" method="post" novalidate>
					<div class="nx-field">
						<label for="nx-name"><?php esc_html_e( 'NAME', 'nexalumina' ); ?> <span class="nx-req">*</span></label>
						<input type="text" id="nx-name" name="name" required placeholder="<?php esc_attr_e( 'Your full name', 'nexalumina' ); ?>">
					</div>
					<div class="nx-field">
						<label for="nx-email"><?php esc_html_e( 'EMAIL', 'nexalumina' ); ?> <span class="nx-req">*</span></label>
						<input type="email" id="nx-email" name="email" required placeholder="you@company.com">
					</div>
					<div class="nx-field">
						<label for="nx-phone"><?php esc_html_e( 'PHONE / WHATSAPP', 'nexalumina' ); ?></label>
						<input type="tel" id="nx-phone" name="phone" placeholder="+62 8xx xxxx xxxx">
					</div>
					<div class="nx-field">
						<label for="nx-interest"><?php esc_html_e( 'WHAT ARE YOU LOOKING FOR?', 'nexalumina' ); ?> <span class="nx-req">*</span></label>
						<select id="nx-interest" name="interest" required>
							<option value="" disabled selected><?php esc_html_e( 'Select a service', 'nexalumina' ); ?></option>
							<?php foreach ( $interest_options as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="nx-field">
						<label for="nx-message"><?php esc_html_e( 'MESSAGE', 'nexalumina' ); ?></label>
						<textarea id="nx-message" name="message" rows="3" placeholder="<?php esc_attr_e( 'Tell us a bit about your project...', 'nexalumina' ); ?>"></textarea>
					</div>

					<button type="submit" class="nx-btn nx-btn-primary nx-btn-block">
						<?php echo esc_html( get_field( 'hero_form_submit' ) ?: __( 'YES, I WANT MY FREE QUOTE', 'nexalumina' ) ); ?> &rarr;
					</button>

					<p class="nx-form-status" role="status" aria-live="polite"></p>
				</form>

				<?php if ( $d = get_field( 'hero_form_disclaimer' ) ) : ?>
					<p class="nx-quote-disclaimer"><?php echo esc_html( $d ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="nx-hero-beam" aria-hidden="true"></div>
</section>
