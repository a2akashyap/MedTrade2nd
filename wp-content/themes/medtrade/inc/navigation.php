<?php
/**
 * Menus: markup that matches the original design, current-item handling and fallbacks.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Menu settings per location.
 *
 * @return array
 */
function medtrade_menu_settings() {
	return array(
		'primary'          => array(
			'ul_class'   => 'nav__list',
			'link_class' => 'nav__link',
		),
		'mobile'           => array(
			'ul_class'   => 'mobile-nav__list',
			'link_class' => 'mobile-nav__link',
		),
		'footer_company'   => array(
			'ul_class'   => 'site-footer__links',
			'link_class' => '',
		),
		'footer_solutions' => array(
			'ul_class'   => 'site-footer__links',
			'link_class' => '',
		),
		'footer_legal'     => array(
			'ul_class'   => '',
			'link_class' => '',
		),
	);
}

/**
 * Print a menu location.
 *
 * @param string $location Theme location.
 * @param string $extra    Extra <li> markup appended inside the list (already escaped).
 */
function medtrade_menu( $location, $extra = '' ) {
	$settings = medtrade_menu_settings();
	$s        = $settings[ $location ];
	$ul_open  = $s['ul_class'] ? '<ul class="' . esc_attr( $s['ul_class'] ) . '">' : '<ul>';

	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'depth'          => 1,
			'items_wrap'     => $ul_open . '%3$s' . str_replace( '%', '%%', $extra ) . '</ul>',
			'link_class'     => $s['link_class'],
			'fallback_cb'    => 'medtrade_menu_fallback',
			'mt_extra'       => $extra,
		)
	);
}

/**
 * Mobile menu: the "Mobile" location if assigned, otherwise Primary + a contact link.
 */
function medtrade_mobile_menu() {
	if ( has_nav_menu( 'mobile' ) ) {
		medtrade_menu( 'mobile' );
		return;
	}

	$url   = medtrade_url( medtrade_opt( 'header_cta_url' ) );
	$label = medtrade_opt( 'mobile_cta_text' );
	$extra = '';
	if ( $url && $label ) {
		$current = medtrade_is_current_url( $url ) ? ' aria-current="page"' : '';
		$extra   = '<li><a class="mobile-nav__link" href="' . esc_url( $url ) . '"' . $current . '>' . esc_html( $label ) . '</a></li>';
	}

	$settings                      = medtrade_menu_settings();
	$settings_primary              = $settings['mobile'];
	$ul_open                       = '<ul class="' . esc_attr( $settings_primary['ul_class'] ) . '">';
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'depth'          => 1,
			'items_wrap'     => $ul_open . '%3$s' . str_replace( '%', '%%', $extra ) . '</ul>',
			'link_class'     => 'mobile-nav__link',
			'fallback_cb'    => 'medtrade_menu_fallback',
			'mt_extra'       => $extra,
			'mt_fallback'    => 'primary',
			'mt_ul_class'    => 'mobile-nav__list',
		)
	);
}

/**
 * Whether a URL is the current request's URL.
 *
 * @param string $url URL.
 * @return bool
 */
function medtrade_is_current_url( $url ) {
	global $wp;
	$current = trailingslashit( home_url( $wp->request ) );
	return trailingslashit( strtok( $url, '?#' ) ) === $current;
}

/**
 * Apply the link class and mark the current item.
 *
 * @param array    $atts Link attributes.
 * @param WP_Post  $item Menu item.
 * @param stdClass $args Menu args.
 * @return array
 */
function medtrade_menu_link_attributes( $atts, $item, $args ) {
	if ( ! empty( $args->link_class ) ) {
		$atts['class'] = $args->link_class;
	}

	// A solution page lives under "Solutions", so highlight that item.
	if ( empty( $atts['aria-current'] ) && is_singular( 'solution' ) && 'page' === $item->object ) {
		$solutions = get_page_by_path( 'solutions' );
		if ( $solutions && (int) $item->object_id === (int) $solutions->ID ) {
			$atts['aria-current'] = 'page';
		}
	}

	// Blog posts highlight the posts page.
	if ( empty( $atts['aria-current'] ) && is_singular( 'post' ) && 'page' === $item->object && (int) $item->object_id === (int) get_option( 'page_for_posts' ) ) {
		$atts['aria-current'] = 'page';
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'medtrade_menu_link_attributes', 10, 3 );

/**
 * Drop the auto-generated li IDs (keeps the markup lean).
 *
 * @return string
 */
function medtrade_menu_item_id() {
	return '';
}
add_filter( 'nav_menu_item_id', 'medtrade_menu_item_id' );

/**
 * Default links for each location (used until a menu is assigned).
 *
 * @param string $location Theme location.
 * @return array[] [ label, url ].
 */
function medtrade_default_links( $location ) {
	switch ( $location ) {
		case 'primary':
			return array(
				array( __( 'Home', 'medtrade' ), home_url( '/' ) ),
				array( __( 'About', 'medtrade' ), medtrade_page_url( 'about' ) ),
				array( __( 'What we do', 'medtrade' ), medtrade_page_url( 'what-we-do' ) ),
				array( __( 'Solutions', 'medtrade' ), medtrade_page_url( 'solutions' ) ),
				array( __( 'Partnerships', 'medtrade' ), medtrade_page_url( 'partnerships' ) ),
				array( __( 'Quality', 'medtrade' ), medtrade_page_url( 'quality' ) ),
			);
		case 'footer_company':
			return array(
				array( __( 'About us', 'medtrade' ), medtrade_page_url( 'about' ) ),
				array( __( 'What we do', 'medtrade' ), medtrade_page_url( 'what-we-do' ) ),
				array( __( 'Partnerships', 'medtrade' ), medtrade_page_url( 'partnerships' ) ),
				array( __( 'Quality standards', 'medtrade' ), medtrade_page_url( 'quality' ) ),
				array( __( 'Contact', 'medtrade' ), medtrade_page_url( 'contact' ) ),
			);
		case 'footer_solutions':
			$links = array();
			foreach ( array_slice( medtrade_get_solutions(), 0, 5 ) as $solution ) {
				$links[] = array( medtrade_plain_title( $solution->ID ), get_permalink( $solution ) );
			}
			$links[] = array( __( 'All solutions', 'medtrade' ), medtrade_page_url( 'solutions' ) );
			return $links;
		case 'footer_legal':
			return array(
				array( __( 'Privacy', 'medtrade' ), medtrade_page_url( 'privacy' ) ),
				array( __( 'Terms', 'medtrade' ), medtrade_page_url( 'terms' ) ),
				array( __( 'Accessibility', 'medtrade' ), medtrade_page_url( 'accessibility' ) ),
			);
	}
	return array();
}

/**
 * Fallback when no menu is assigned: render the default links with the same markup.
 *
 * @param array $args wp_nav_menu() args.
 */
function medtrade_menu_fallback( $args ) {
	$args     = (array) $args;
	$location = ! empty( $args['mt_fallback'] ) ? $args['mt_fallback'] : $args['theme_location'];
	$settings = medtrade_menu_settings();
	$ul_class = ! empty( $args['mt_ul_class'] ) ? $args['mt_ul_class'] : ( isset( $settings[ $location ] ) ? $settings[ $location ]['ul_class'] : '' );
	$class    = isset( $args['link_class'] ) ? $args['link_class'] : '';

	echo $ul_class ? '<ul class="' . esc_attr( $ul_class ) . '">' : '<ul>';
	foreach ( medtrade_default_links( $location ) as $link ) {
		printf(
			'<li><a%1$s href="%2$s"%3$s>%4$s</a></li>',
			$class ? ' class="' . esc_attr( $class ) . '"' : '',
			esc_url( $link[1] ),
			medtrade_is_current_url( $link[1] ) || ( is_singular( 'solution' ) && medtrade_page_url( 'solutions' ) === $link[1] && in_array( $location, array( 'primary', 'mobile' ), true ) ) ? ' aria-current="page"' : '',
			esc_html( $link[0] )
		);
	}
	echo ! empty( $args['mt_extra'] ) ? $args['mt_extra'] : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built and escaped in medtrade_mobile_menu().
	echo '</ul>';
}
