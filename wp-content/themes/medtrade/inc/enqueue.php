<?php
/**
 * Styles and scripts.
 *
 * Cache busting uses the theme version (style.css → Version), so bump it after
 * changing any CSS/JS file instead of editing ?v= strings by hand.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Front-end assets.
 */
function medtrade_enqueue_assets() {
	$ver = MEDTRADE_VERSION;
	$uri = MEDTRADE_URI;

	// Fonts (same families/weights as the original site).
	wp_enqueue_style( 'medtrade-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@500&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URL is versioned by its query.

	// Design system, in the original order.
	$styles = array( 'variables', 'base', 'components', 'layout', 'animations' );
	$prev   = array( 'medtrade-fonts' );
	foreach ( $styles as $name ) {
		wp_enqueue_style( 'medtrade-' . $name, "{$uri}/css/{$name}.css", $prev, $ver );
		$prev = array( 'medtrade-' . $name );
	}
	if ( is_front_page() ) {
		wp_enqueue_style( 'medtrade-carousel', "{$uri}/css/carousel.css", $prev, $ver );
	}
	wp_enqueue_style( 'medtrade-wordpress', "{$uri}/css/wordpress.css", $prev, $ver );

	// Load jQuery in the footer (nothing in the theme needs it earlier).
	if ( ! is_admin() ) {
		foreach ( array( 'jquery', 'jquery-core', 'jquery-migrate' ) as $handle ) {
			wp_script_add_data( $handle, 'group', 1 );
		}
	}

	wp_enqueue_script( 'lucide', "{$uri}/js/vendor/lucide.min.js", array(), '0.469.0', true );
	wp_enqueue_script( 'medtrade-main', "{$uri}/js/main.js", array( 'jquery', 'lucide' ), $ver, true );
	wp_localize_script(
		'medtrade-main',
		'medtradeData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'i18n'    => array(
				'openMenu'  => __( 'Open menu', 'medtrade' ),
				'closeMenu' => __( 'Close menu', 'medtrade' ),
				'backToTop' => __( 'Back to top', 'medtrade' ),
				'sending'   => __( 'Sending…', 'medtrade' ),
				'error'     => __( 'Sorry, your enquiry could not be sent. Please try again or email us directly.', 'medtrade' ),
			),
		)
	);

	if ( is_front_page() ) {
		wp_enqueue_script( 'medtrade-carousel', "{$uri}/js/carousel.js", array( 'jquery', 'medtrade-main' ), $ver, true );
	}

	if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'medtrade_enqueue_assets' );

/**
 * Designed templates (home, about, contact…) contain no blocks, so skip the block CSS there.
 */
function medtrade_dequeue_block_styles() {
	if ( is_singular( 'page' ) && medtrade_is_designed_context( medtrade_context( get_queried_object_id() ) ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'medtrade_dequeue_block_styles', 100 );

/**
 * Preconnect to font and image hosts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function medtrade_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'medtrade_resource_hints', 10, 2 );

/**
 * Block editor: load the fonts so content previews match the site.
 */
function medtrade_editor_assets() {
	wp_enqueue_style( 'medtrade-editor-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
}
add_action( 'enqueue_block_editor_assets', 'medtrade_editor_assets' );
