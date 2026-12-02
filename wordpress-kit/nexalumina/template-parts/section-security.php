<?php
/** Security & Trust section — tiles from ACF repeater. */
$tiles = get_field( 'security_tiles' );
if ( empty( $tiles ) ) return;
?>
<section class="nx-section nx-divider-top">
        <div class="nx-container">
                <div class="nx-section-head">
                        <span class="nx-shield-badge"><?php echo nexa_icon( 'shield', 'nx-ico-32' ); // phpcs:ignore ?></span>
                        <?php if ( $e = get_field( 'security_eyebrow' ) ) : ?><p class="nx-eyebrow nx-center"><?php echo esc_html( $e ); ?></p><?php endif; ?>
                        <?php if ( $t = get_field( 'security_title' ) ) : ?>
                                <h2 class="nx-section-title nx-center"><?php echo wp_kses( nexa_heading( $t ), array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h2>
                        <?php endif; ?>
                        <?php if ( $s = get_field( 'security_subtitle' ) ) : ?><p class="nx-section-sub nx-center"><?php echo esc_html( $s ); ?></p><?php endif; ?>
                </div>

                <div class="nx-tiles-panel">
                <div class="nx-tiles">
                        <?php foreach ( $tiles as $tile ) : ?>
                                <div class="nx-tile">
                                        <span class="nx-card-icon"><?php echo nexa_icon( $tile['icon'] ?? 'check', 'nx-ico-20' ); // phpcs:ignore ?></span>
                                        <h3 class="nx-tile-title"><?php echo esc_html( $tile['title'] ); ?></h3>
                                        <p class="nx-card-desc"><?php echo esc_html( $tile['description'] ); ?></p>
                                </div>
                        <?php endforeach; ?>
                                </div>
                </div>
        </div>
</section>
