<?php
/**
 * Site-wide settings in Appearance → Customize.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default image setting: the imported Media Library attachment, or the stock key before import.
 *
 * @param string $key Stock image key.
 * @return string
 */
function medtrade_default_image( $key ) {
	$id = medtrade_stock_id( $key );
	return $id ? (string) $id : 'stock:' . $key;
}

/**
 * Defaults for every theme option (the original website's content).
 *
 * @return array
 */
function medtrade_option_defaults() {
	return array(
		'logo_light'       => MEDTRADE_URI . '/images/logo-white.png',
		'logo_dark'        => MEDTRADE_URI . '/images/logo-green.png',
		'company_name'     => 'Medtrade Private Limited',
		'company_address'  => "Lot No: 10392, Hirundhu Magu\nHulhumalé, Malé City\nMaldives",
		'company_country'  => 'MV',
		'company_email'    => 'info@medtradehealth.com',
		'company_phone'    => '',
		'company_website'  => 'https://www.medtradehealth.com',
		'company_slogan'   => 'A single window sourcing option to all your healthcare needs',
		'header_cta_text'  => 'Contact us',
		'header_cta_url'   => '/contact/',
		'mobile_cta_text'  => 'Contact',
		'cta_eyebrow'      => 'Get in touch',
		'cta_title'        => 'Let’s talk about your healthcare needs',
		'cta_intro'        => 'Tell us what you’re looking for, from a single product to a complete hospital solution, and our team will get back to you.',
		'cta_image'        => medtrade_default_image( 'healthcare-digital' ),
		'cta_btn_text'     => 'Send an enquiry',
		'cta_btn_url'      => '/contact/',
		'cta_email_text'   => 'Email us',
		'footer_tagline'   => 'A single window sourcing option for all your healthcare needs in the Maldives.',
		'footer_motto'     => '“Experience is better when shared.”',
		'footer_copyright' => 'Medtrade Private Limited. All rights reserved.',
		'form_recipient'   => '',
		'og_image'         => medtrade_default_image( 'surgical-team' ),
	);
}

/**
 * Get a theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function medtrade_opt( $key ) {
	$defaults = medtrade_option_defaults();
	return (string) get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Address lines.
 *
 * @return string[]
 */
function medtrade_address_lines() {
	return medtrade_split_lines( medtrade_opt( 'company_address' ) );
}

/**
 * Register Customizer panels, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function medtrade_customize_register( $wp_customize ) {
	$d = medtrade_option_defaults();

	$wp_customize->add_panel(
		'medtrade',
		array(
			'title'       => __( 'Medtrade theme', 'medtrade' ),
			'priority'    => 30,
			'description' => __( 'Site-wide content. Page sections are edited on each page.', 'medtrade' ),
		)
	);

	$sections = array(
		'medtrade_company' => __( 'Company details', 'medtrade' ),
		'medtrade_header'  => __( 'Header', 'medtrade' ),
		'medtrade_cta'     => __( 'Call-to-action banner', 'medtrade' ),
		'medtrade_footer'  => __( 'Footer', 'medtrade' ),
		'medtrade_form'    => __( 'Enquiry form', 'medtrade' ),
		'medtrade_seo'     => __( 'Social sharing', 'medtrade' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'medtrade' ) );
	}

	// Logos live in Site Identity (theme files by default, or any Media Library image).
	foreach ( array(
		'logo_light' => __( 'Logo on dark backgrounds (white)', 'medtrade' ),
		'logo_dark'  => __( 'Logo on light backgrounds (green, shown once scrolled)', 'medtrade' ),
	) as $key => $label ) {
		$wp_customize->add_setting( $key, array( 'default' => $d[ $key ], 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, array( 'label' => $label, 'section' => 'title_tagline', 'priority' => 8 ) ) );
	}

	$fields = array(
		// key => [ section, label, type, description ].
		'company_name'     => array( 'medtrade_company', __( 'Company name', 'medtrade' ), 'text' ),
		'company_address'  => array( 'medtrade_company', __( 'Address (one line per row)', 'medtrade' ), 'textarea' ),
		'company_country'  => array( 'medtrade_company', __( 'Country code (for search engines)', 'medtrade' ), 'text', __( 'Two letters, e.g. MV.', 'medtrade' ) ),
		'company_email'    => array( 'medtrade_company', __( 'Email', 'medtrade' ), 'email' ),
		'company_phone'    => array( 'medtrade_company', __( 'Phone (optional)', 'medtrade' ), 'text' ),
		'company_website'  => array( 'medtrade_company', __( 'Website', 'medtrade' ), 'url' ),
		'company_slogan'   => array( 'medtrade_company', __( 'Slogan (for search engines)', 'medtrade' ), 'text' ),
		'header_cta_text'  => array( 'medtrade_header', __( 'Header button text', 'medtrade' ), 'text' ),
		'header_cta_url'   => array( 'medtrade_header', __( 'Header button link', 'medtrade' ), 'text', __( 'A full URL, or a path such as /contact/.', 'medtrade' ) ),
		'mobile_cta_text'  => array( 'medtrade_header', __( 'Mobile menu: last item text', 'medtrade' ), 'text', __( 'Added to the end of the mobile menu, linking to the header button link. Not used when a “Mobile menu” is assigned in Menus.', 'medtrade' ) ),
		'cta_eyebrow'      => array( 'medtrade_cta', __( 'Eyebrow', 'medtrade' ), 'text' ),
		'cta_title'        => array( 'medtrade_cta', __( 'Heading', 'medtrade' ), 'text' ),
		'cta_intro'        => array( 'medtrade_cta', __( 'Text', 'medtrade' ), 'textarea' ),
		'cta_btn_text'     => array( 'medtrade_cta', __( 'Button text', 'medtrade' ), 'text' ),
		'cta_btn_url'      => array( 'medtrade_cta', __( 'Button link', 'medtrade' ), 'text' ),
		'cta_email_text'   => array( 'medtrade_cta', __( 'Email button text (inner pages)', 'medtrade' ), 'text', __( 'The home page shows the email address itself.', 'medtrade' ) ),
		'footer_tagline'   => array( 'medtrade_footer', __( 'Tagline', 'medtrade' ), 'textarea' ),
		'footer_motto'     => array( 'medtrade_footer', __( 'Motto (italic)', 'medtrade' ), 'text' ),
		'footer_copyright' => array( 'medtrade_footer', __( 'Copyright text (after © year)', 'medtrade' ), 'text' ),
		'form_recipient'   => array( 'medtrade_form', __( 'Send enquiries to', 'medtrade' ), 'email', __( 'Leave empty to use the site administration email address.', 'medtrade' ) ),
	);

	foreach ( $fields as $key => $f ) {
		switch ( $f[2] ) {
			case 'email':
				$sanitize = 'sanitize_email';
				break;
			case 'url':
				$sanitize = 'esc_url_raw';
				break;
			case 'textarea':
				$sanitize = 'sanitize_textarea_field';
				break;
			default:
				$sanitize = 'sanitize_text_field';
		}
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $d[ $key ],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'       => $f[1],
				'section'     => $f[0],
				'type'        => $f[2],
				'description' => isset( $f[3] ) ? $f[3] : '',
			)
		);
	}

	// Photos are Media Library attachments (stored as attachment IDs).
	foreach ( array(
		'cta_image' => array( 'medtrade_cta', __( 'Background image', 'medtrade' ) ),
		'og_image'  => array( 'medtrade_seo', __( 'Default sharing image', 'medtrade' ) ),
	) as $key => $f ) {
		$wp_customize->add_setting( $key, array( 'default' => $d[ $key ], 'sanitize_callback' => 'medtrade_sanitize_image' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$key,
				array(
					'label'     => $f[1],
					'section'   => $f[0],
					'mime_type' => 'image',
				)
			)
		);
	}
}
add_action( 'customize_register', 'medtrade_customize_register' );
