<?php
/**
 * Home page. Each section is a template part in template-parts/front/ and its
 * content is edited on the Home page (Pages → Home).
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

// If the reading settings show latest posts, fall back to the blog index.
if ( 'page' !== get_option( 'show_on_front' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();

$medtrade_sections = array( 'hero', 'stats', 'about', 'marquee', 'business', 'solutions', 'guarantee', 'partners' );
foreach ( $medtrade_sections as $medtrade_section ) {
	get_template_part( 'template-parts/front/' . $medtrade_section );
}

get_template_part( 'template-parts/process' );
get_template_part( 'template-parts/front/quality' );

if ( '0' !== medtrade_field( 'show_cta' ) ) {
	get_template_part(
		'template-parts/cta-banner',
		null,
		array(
			'variant' => 'home',
			'id'      => 'contact',
		)
	);
}

get_footer();
