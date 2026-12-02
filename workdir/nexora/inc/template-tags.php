<?php
/**
 * Template tags: menu walkers and fallbacks.
 *
 * @package Nexora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Map a CSS class to an icon name.
 *
 * @param array $classes Item classes.
 * @return string
 */
function nx_class_to_icon( $classes ) {
	$map = array(
		'icon-mail'       => 'mail',
		'icon-phone'      => 'phone',
		'icon-chat'       => 'chat',
		'icon-clock'      => 'clock',
		'icon-map'        => 'map-pin',
		'social-facebook' => 'facebook',
		'social-instagram' => 'instagram',
		'social-linkedin' => 'linkedin',
		'social-youtube'  => 'youtube',
		'social-telegram' => 'send',
		'social-x'        => 'send',
		'social-whatsapp' => 'chat',
	);
	foreach ( $classes as $class ) {
		if ( isset( $map[ $class ] ) ) {
			return $map[ $class ];
		}
	}
	return '';
}

/**
 * Social menu walker: renders icon-only links.
 */
class Nexora_Social_Walker extends Walker_Nav_Menu {
	/**
	 * Start element.
	 *
	 * @param string   $output            Output.
	 * @param WP_Post  $item              Item.
	 * @param int      $depth             Depth.
	 * @param stdClass $args              Args.
	 * @param int      $current_object_id Current ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $current_object_id = 0 ) {
		$icon = nx_class_to_icon( (array) $item->classes );
		if ( ! $icon ) {
			$host = wp_parse_url( $item->url, PHP_URL_HOST );
			if ( $host && false !== strpos( $host, 'facebook' ) ) {
				$icon = 'facebook';
			} elseif ( $host && false !== strpos( $host, 'instagram' ) ) {
				$icon = 'instagram';
			} elseif ( $host && false !== strpos( $host, 'linkedin' ) ) {
				$icon = 'linkedin';
			} elseif ( $host && false !== strpos( $host, 'youtube' ) ) {
				$icon = 'youtube';
			} elseif ( $host && ( false !== strpos( $host, 't.me' ) || false !== strpos( $host, 'telegram' ) ) ) {
				$icon = 'send';
			}
		}
		$svg    = $icon ? nx_icon( $icon ) : nx_icon( 'send' );
		$output .= '<li><a href="' . esc_url( $item->url ) . '" aria-label="' . esc_attr( $item->title ) . '" target="_blank" rel="noopener noreferrer">' . $svg . '</a></li>';
	}

	/**
	 * End element.
	 *
	 * @param string   $output Output.
	 * @param WP_Post  $item   Item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

/**
 * Contact menu walker: renders icon + label rows.
 */
class Nexora_Contact_Walker extends Walker_Nav_Menu {
	/**
	 * Start element.
	 *
	 * @param string   $output            Output.
	 * @param WP_Post  $item              Item.
	 * @param int      $depth             Depth.
	 * @param stdClass $args              Args.
	 * @param int      $current_object_id Current ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $current_object_id = 0 ) {
		$icon  = nx_class_to_icon( (array) $item->classes );
		$svg   = $icon ? nx_icon( $icon ) : nx_icon( 'mail' );
		$href  = '#' === $item->url ? 'javascript:void(0)' : $item->url;
		$output .= '<li><a href="' . esc_url( $href ) . '"><span class="nx-menu-icon">' . $svg . '</span><span class="nx-menu-text">' . esc_html( $item->title ) . '</span></a></li>';
	}

	/**
	 * End element.
	 *
	 * @param string   $output Output.
	 * @param WP_Post  $item   Item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

/**
 * Primary menu fallback: page list.
 */
function nx_menu_fallback() {
	echo '<ul class="nx-menu">';
	echo '<li class="' . ( is_front_page() ? 'current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">HOME</a></li>';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
		)
	);
	echo '</ul>';
}
