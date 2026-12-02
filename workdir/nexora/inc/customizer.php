<?php
/**
 * Nexora Customizer settings — site identity only: logo, colors, typography.
 *
 * @package Nexora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function nexora_customize_register( $wp_customize ) {
	$defaults = nexora_default_colors();
	$fonts    = nexora_font_choices();

	// ----- Colors -----.
	$wp_customize->add_section(
		'nexora_colors',
		array(
			'title'       => __( 'Theme Colors', 'nexora' ),
			'priority'    => 30,
			'description' => __( 'Global color scheme of the site. Applies instantly across all pages.', 'nexora' ),
		)
	);

	$color_settings = array(
		'nx_bg'      => __( 'Page Background', 'nexora' ),
		'nx_surface' => __( 'Card / Surface Background', 'nexora' ),
		'nx_accent'  => __( 'Accent (Green)', 'nexora' ),
		'nx_text'    => __( 'Text Color', 'nexora' ),
		'nx_muted'   => __( 'Muted Text', 'nexora' ),
	);

	foreach ( $color_settings as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$key,
				array(
					'label'   => $label,
					'section' => 'nexora_colors',
				)
			)
		);
	}

	// ----- Typography -----.
	$wp_customize->add_section(
		'nexora_typography',
		array(
			'title'       => __( 'Theme Typography', 'nexora' ),
			'priority'    => 31,
			'description' => __( 'Monospace typeface used across the site.', 'nexora' ),
		)
	);

	$wp_customize->add_setting(
		'nx_font',
		array(
			'default'           => 'jetbrains-mono',
			'sanitize_callback' => 'nexora_sanitize_font',
		)
	);

	$font_choices = array();
	foreach ( $fonts as $slug => $font ) {
		$font_choices[ $slug ] = $font['label'];
	}

	$wp_customize->add_control(
		'nx_font',
		array(
			'label'   => __( 'Font Family', 'nexora' ),
			'section' => 'nexora_typography',
			'type'    => 'select',
			'choices' => $font_choices,
		)
	);

	$wp_customize->add_setting(
		'nx_font_size',
		array(
			'default'           => 16,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'nx_font_size',
		array(
			'label'       => __( 'Base Font Size (px)', 'nexora' ),
			'description' => __( '14 – 19 px', 'nexora' ),
			'section'     => 'nexora_typography',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 14,
				'max'  => 19,
				'step' => 1,
			),
		)
	);

	// Live-preview refresh for colors and typography.
	foreach ( array_merge( array_keys( $color_settings ), array( 'nx_font', 'nx_font_size' ) ) as $setting_id ) {
		if ( isset( $wp_customize->get_setting( $setting_id )->transport ) ) {
			$wp_customize->get_setting( $setting_id )->transport = 'refresh';
		}
	}
}
add_action( 'customize_register', 'nexora_customize_register' );

/**
 * Sanitize font choice.
 *
 * @param string $value Value.
 * @return string
 */
function nexora_sanitize_font( $value ) {
	$fonts = nexora_font_choices();
	return isset( $fonts[ $value ] ) ? $value : 'jetbrains-mono';
}
