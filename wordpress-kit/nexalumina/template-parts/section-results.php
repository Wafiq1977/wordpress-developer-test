<?php
/** Results section — stats + pills from ACF. Icon sits in the top-right corner of each tile. */
$stats = get_field( 'results_stats' );
$paragraph = get_field( 'results_paragraph' );
if ( empty( $stats ) && ! $paragraph ) return;
?>
<section id="blog" class="nx-section">
	<div class="nx-container">
		<div class="nx-results-panel">
			<div class="nx-results-copy">
				<?php if ( $e = get_field( 'results_eyebrow' ) ) : ?><p class="nx-eyebrow"><?php echo esc_html( $e ); ?></p><?php endif; ?>
				<?php if ( $t = get_field( 'results_title' ) ) : ?>
					<h2 class="nx-section-title nx-left"><?php echo wp_kses( nexa_heading( $t ), array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h2>
				<?php endif; ?>

				<?php if ( $paragraph ) : ?>
					<p class="nx-section-sub">
						<?php echo esc_html( $paragraph ); ?>
						<?php if ( $h = get_field( 'results_highlight' ) ) : ?>
							<strong class="nx-hl-green"><?php echo esc_html( $h ); ?></strong>
						<?php endif; ?>
					</p>
				<?php endif; ?>

				<?php
				$pills = nexa_lines( (string) get_field( 'results_pills' ) );
				if ( $pills ) :
					$pill_icons = array( 'zap', 'smartphone', 'check' );
					?>
					<div class="nx-pills">
						<?php foreach ( $pills as $i => $pill ) : ?>
							<span class="nx-pill">
								<?php echo nexa_icon( $pill_icons[ $i % 3 ], 'nx-ico-14' ); // phpcs:ignore ?>
								<?php echo esc_html( $pill ); ?>
							</span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $stats ) : ?>
				<div class="nx-stats-grid">
					<?php foreach ( $stats as $s ) : ?>
						<div class="nx-stat nx-stat-<?php echo esc_attr( $s['tone'] ?? 'green' ); ?>">
							<span class="nx-stat-icon"><?php echo nexa_icon( $s['icon'] ?? 'chart', 'nx-ico-20' ); // phpcs:ignore ?></span>
							<p class="nx-stat-value"><?php echo esc_html( $s['value'] ); ?></p>
							<p class="nx-stat-caption"><?php echo esc_html( $s['caption'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
