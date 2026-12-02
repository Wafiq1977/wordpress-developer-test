<?php
/** Portfolio section — carousel from ACF repeater (browser-frame cards). */
$items = get_field( 'portfolio_items' );
if ( empty( $items ) ) return;
?>
<section id="portfolio" class="nx-section">
	<div class="nx-container">
		<div class="nx-section-head">
			<?php if ( $e = get_field( 'portfolio_eyebrow' ) ) : ?><p class="nx-eyebrow nx-center"><?php echo esc_html( $e ); ?></p><?php endif; ?>
			<?php if ( $t = get_field( 'portfolio_title' ) ) : ?>
				<h2 class="nx-section-title nx-center"><?php echo wp_kses( nexa_heading( $t ), array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h2>
			<?php endif; ?>
		</div>

		<div class="nx-carousel-wrap">
			<button class="nx-carousel-btn nx-carousel-prev" type="button" aria-label="<?php esc_attr_e( 'Previous projects', 'nexalumina' ); ?>">&lsaquo;</button>

			<div class="nx-carousel" data-nx-carousel>
				<?php foreach ( $items as $item ) : ?>
					<article class="nx-project" data-nx-card>
						<div class="nx-project-browser" aria-hidden="true">
							<span></span><span></span><span></span>
						</div>
						<figure class="nx-project-img">
							<?php if ( ! empty( $item['image'] ) ) : ?>
								<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?> project screenshot" loading="lazy">
							<?php endif; ?>
						</figure>
						<div class="nx-project-body">
							<p class="nx-project-tag"><?php echo esc_html( $item['tag'] ); ?></p>
							<h3 class="nx-project-title"><?php echo esc_html( $item['title'] ); ?></h3>
							<p class="nx-project-stat"><?php echo esc_html( $item['stat'] ); ?></p>
							<p class="nx-project-caption"><?php echo esc_html( $item['caption'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<button class="nx-carousel-btn nx-carousel-next" type="button" aria-label="<?php esc_attr_e( 'Next projects', 'nexalumina' ); ?>">&rsaquo;</button>
		</div>
	</div>
</section>
