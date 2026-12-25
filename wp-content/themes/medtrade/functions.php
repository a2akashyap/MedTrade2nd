<?php
/**
 * Medtrade theme bootstrap.
 *
 * Each concern lives in its own file under /inc.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

define( 'MEDTRADE_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'MEDTRADE_DIR', get_template_directory() );
define( 'MEDTRADE_URI', get_template_directory_uri() );

$medtrade_includes = array(
	'inc/setup.php',          // Theme supports, menus, image sizes.
	'inc/media.php',          // Locally hosted images (Media Library import + resolving).
	'inc/template-tags.php',  // Output helpers used by templates.
	'inc/fields.php',         // Editable content sections (meta boxes) + getters.
	'inc/customizer.php',     // Site-wide settings (company details, CTA, footer, logos).
	'inc/post-types.php',     // Solution + Enquiry post types.
	'inc/navigation.php',     // Menu markup, fallbacks and current-item handling.
	'inc/enqueue.php',        // Styles and scripts.
	'inc/contact-form.php',   // Enquiry form handler (AJAX + no-JS fallback).
	'inc/seo.php',            // Titles, meta description, Open Graph, JSON-LD, redirects.
	'inc/content-setup.php',  // One-time creation of pages, solutions and menus.
);

foreach ( $medtrade_includes as $medtrade_file ) {
	require_once MEDTRADE_DIR . '/' . $medtrade_file;
}
unset( $medtrade_includes, $medtrade_file );
