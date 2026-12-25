<?php
/**
 * Theme supports, menu locations and image sizes.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function medtrade_setup() {
	load_theme_textdomain( 'medtrade', MEDTRADE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Editor styles so the block editor previews content with the site's typography.
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'css/variables.css', 'css/base.css', 'css/components.css', 'css/layout.css', 'css/editor.css' ) );

	add_image_size( 'medtrade-hero', 2000, 0 );
	add_image_size( 'medtrade-card', 1200, 0 );

	register_nav_menus(
		array(
			'primary'          => __( 'Primary (header)', 'medtrade' ),
			'mobile'           => __( 'Mobile menu (falls back to Primary + Contact)', 'medtrade' ),
			'footer_company'   => __( 'Footer: Company', 'medtrade' ),
			'footer_solutions' => __( 'Footer: Solutions', 'medtrade' ),
			'footer_legal'     => __( 'Footer: Legal (bottom bar)', 'medtrade' ),
		)
	);
}
add_action( 'after_setup_theme', 'medtrade_setup' );

/**
 * Content width for embeds.
 */
function medtrade_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'medtrade_content_width', 0 );

/**
 * Head cleanup and small performance wins.
 */
function medtrade_head_cleanup() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'medtrade_head_cleanup' );

/**
 * Add the `js` class to <html> before paint (the reveal animations rely on it).
 */
function medtrade_js_class() {
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');" );
}
add_action( 'wp_head', 'medtrade_js_class', 0 );

/**
 * Brand colour for mobile browser UI.
 */
function medtrade_theme_color() {
	echo '<meta name="theme-color" content="#0a1c2e">' . "\n";
}
add_action( 'wp_head', 'medtrade_theme_color', 1 );

/**
 * Body classes.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function medtrade_body_class( $classes ) {
	if ( is_singular() && ! is_front_page() ) {
		$classes[] = 'has-page-hero';
	}
	return $classes;
}
add_filter( 'body_class', 'medtrade_body_class' );

/**
 * Plain "…" excerpt ending.
 *
 * @return string
 */
function medtrade_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'medtrade_excerpt_more' );
