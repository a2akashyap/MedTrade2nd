<?php
/**
 * One-time content setup: pages, solutions, menus and reading settings.
 *
 * Runs when the theme is activated, and can be re-run from Appearance → Medtrade setup.
 * It only creates what is missing and never overwrites existing pages or menus.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page definitions: slug => [ title, template, show CTA ].
 *
 * @return array
 */
function medtrade_seed_pages() {
	return array(
		'home'          => array( __( 'Home', 'medtrade' ), '', true ),
		'about'         => array( __( 'About', 'medtrade' ), 'page-templates/about.php', true ),
		'what-we-do'    => array( __( 'What we do', 'medtrade' ), 'page-templates/what-we-do.php', true ),
		'solutions'     => array( __( 'Solutions', 'medtrade' ), 'page-templates/solutions.php', true ),
		'partnerships'  => array( __( 'Partnerships', 'medtrade' ), 'page-templates/partnerships.php', true ),
		'quality'       => array( __( 'Quality', 'medtrade' ), 'page-templates/quality.php', true ),
		'contact'       => array( __( 'Contact', 'medtrade' ), 'page-templates/contact.php', false ),
		'privacy'       => array( __( 'Privacy policy', 'medtrade' ), '', false ),
		'terms'         => array( __( 'Terms of use', 'medtrade' ), '', false ),
		'accessibility' => array( __( 'Accessibility', 'medtrade' ), '', false ),
	);
}

/**
 * Placeholder body for the legal pages (as blocks).
 *
 * @param string $name Page name, e.g. "Privacy policy".
 * @return string
 */
function medtrade_legal_placeholder( $name ) {
	$email   = medtrade_opt( 'company_email' );
	$contact = '/contact/';
	return '<!-- wp:paragraph -->' . "\n" . '<p><span class="badge badge--sample">Content to be supplied</span></p>' . "\n" . '<!-- /wp:paragraph -->' . "\n\n"
		. '<!-- wp:paragraph -->' . "\n" . '<p>[' . esc_html( $name ) . ' content to be provided by Medtrade Private Limited. Have it reviewed before publishing.]</p>' . "\n" . '<!-- /wp:paragraph -->' . "\n\n"
		. '<!-- wp:heading -->' . "\n" . '<h2 class="wp-block-heading">Contact</h2>' . "\n" . '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:paragraph -->' . "\n" . '<p>Questions about this page can be sent to <a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a> or through our <a href="' . esc_url( home_url( $contact ) ) . '">contact page</a>.</p>' . "\n" . '<!-- /wp:paragraph -->';
}

/**
 * Create missing content.
 *
 * @return array Summary of what was created.
 */
function medtrade_install_content() {
	$seed    = require MEDTRADE_DIR . '/inc/data/seed.php';
	$created = array(
		'pages'     => 0,
		'solutions' => 0,
		'menus'     => 0,
		'images'    => medtrade_import_stock_images(), // Photos into the Media Library first.
	);
	$ids     = array();

	// Pages.
	$legacy = array(
		'home'          => 'index',
		'privacy'       => 'privacy',
		'terms'         => 'terms',
		'accessibility' => 'accessibility',
	);
	foreach ( medtrade_seed_pages() as $slug => $def ) {
		$existing = get_page_by_path( $slug );
		if ( $existing && 'trash' !== $existing->post_status ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$is_legal = in_array( $slug, array( 'privacy', 'terms', 'accessibility' ), true );
		$id       = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $def[0],
				'post_name'    => $slug,
				'post_content' => $is_legal ? medtrade_legal_placeholder( $def[0] ) : '',
				'menu_order'   => count( $ids ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			continue;
		}
		$ids[ $slug ] = $id;
		$created['pages']++;

		if ( $def[1] ) {
			update_post_meta( $id, '_wp_page_template', $def[1] );
		}
		update_post_meta( $id, '_mt_show_cta', $def[2] ? '1' : '0' );
		if ( 'partnerships' === $slug ) {
			update_post_meta( $id, '_mt_cta_title', 'Interested in partnering with Medtrade?' );
			update_post_meta( $id, '_mt_cta_intro', 'We are always looking for new challenges and new markets. Get in touch to discuss partnership opportunities.' );
		}

		$key = isset( $legacy[ $slug ] ) ? $legacy[ $slug ] : $slug;
		if ( isset( $seed['pages'][ $key ] ) ) {
			$p = $seed['pages'][ $key ];
			foreach ( array( 'seo_title', 'seo_description' ) as $field ) {
				update_post_meta( $id, '_mt_' . $field, $p[ $field ] );
			}
			if ( 'home' !== $slug ) {
				update_post_meta( $id, '_mt_hero_eyebrow', $p['hero_eyebrow'] );
				update_post_meta( $id, '_mt_hero_intro', $p['hero_intro'] );
				medtrade_set_featured_image( $id, $p['hero_image'] );
				// Only store a heading when it differs from the page title.
				if ( wp_strip_all_tags( $p['hero_heading'] ) !== $def[0] ) {
					update_post_meta( $id, '_mt_hero_heading', $p['hero_heading'] );
				}
			}
		}
	}

	// Solutions.
	foreach ( $seed['solutions'] as $s ) {
		$existing = get_page_by_path( $s['slug'], OBJECT, 'solution' );
		if ( $existing ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'solution',
				'post_status'  => 'publish',
				'post_title'   => $s['title'],
				'post_name'    => $s['slug'],
				'post_content' => $s['content'],
				'menu_order'   => $s['order'],
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			continue;
		}
		foreach ( $s['meta'] as $key => $value ) {
			if ( 'image' === $key ) {
				medtrade_set_featured_image( $id, $value );
				continue;
			}
			update_post_meta( $id, '_mt_' . $key, $value );
		}
		$created['solutions']++;
	}

	// Static front page.
	if ( ! empty( $ids['home'] ) && ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	// Privacy policy page (Settings → Privacy).
	$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( ! empty( $ids['privacy'] ) && ( ! $privacy_id || 'publish' !== get_post_status( $privacy_id ) ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
	}

	// Menus.
	$created['menus'] = medtrade_install_menus( $ids );

	// Pretty permalinks are needed for /solutions/… URLs.
	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	// Site name and tagline, only if they are still the installer defaults.
	$name = get_option( 'blogname' );
	if ( '' === $name || 'med-trade' === strtolower( $name ) || 'my wordpress website' === strtolower( $name ) ) {
		update_option( 'blogname', 'Medtrade' );
	}
	$tagline = get_option( 'blogdescription' );
	if ( '' === $tagline || 'Just another WordPress site' === $tagline ) {
		update_option( 'blogdescription', 'Healthcare solutions & medical supplies in the Maldives' );
	}

	medtrade_migrate_external_images();

	medtrade_register_post_types();
	flush_rewrite_rules();
	update_option( 'medtrade_content_installed', MEDTRADE_VERSION );

	return $created;
}

/**
 * Set a post's Featured image from a stock key or attachment ID (only if it has none).
 *
 * @param int    $post_id Post ID.
 * @param string $value   "stock:<key>" or attachment ID.
 */
function medtrade_set_featured_image( $post_id, $value ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return;
	}
	$src = medtrade_resolve_image( $value );
	if ( is_int( $src ) ) {
		set_post_thumbnail( $post_id, $src );
	}
}

/**
 * Stock key for an Unsplash URL used by the original site (or '' if unknown).
 *
 * @param string $url URL.
 * @return string
 */
function medtrade_stock_key_for_url( $url ) {
	$photos = array(
		'1551190822-a9333d879b1f' => 'surgical-team',
		'1576091160550-2173dba999ef' => 'clinician-tablet',
		'1516549655169-df83a0774514' => 'hospital-ward',
		'1579684385127-1ef15d508118' => 'diagnostic-imaging',
		'1581595219315-a187dd40c322' => 'sterilisation-lab',
		'1584982751601-97dcc096659c' => 'neonatal-care',
		'1586773860418-d37222d8fce3' => 'hospital-room',
		'1587854692152-cbe660dbde88' => 'pharmaceuticals',
		'1530497610245-94d3c16cda28' => 'clinical-laboratory',
		'1631217868264-e5b90bb7e133' => 'healthcare-digital',
	);
	return ( preg_match( '/photo-([0-9a-f]+-[0-9a-f]+)/', (string) $url, $m ) && isset( $photos[ $m[1] ] ) ) ? $photos[ $m[1] ] : '';
}

/**
 * Replace stored external image URLs with Media Library attachments.
 *
 * Page/solution photos become Featured images; any other image field gets the attachment ID.
 *
 * @return int Number of values converted.
 */
function medtrade_migrate_external_images() {
	global $wpdb;
	medtrade_import_stock_images();

	$rows  = $wpdb->get_results( "SELECT meta_id, post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE meta_key LIKE '\\_mt\\_%' AND ( meta_value LIKE 'http%' OR meta_value LIKE 'stock:%' )" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$count = 0;
	foreach ( $rows as $row ) {
		$value = $row->meta_value;
		$key   = 0 === strpos( $value, 'stock:' ) ? substr( $value, 6 ) : medtrade_stock_key_for_url( $value );
		$id    = $key ? medtrade_stock_id( $key ) : 0;
		if ( ! $id ) {
			continue;
		}
		if ( in_array( $row->meta_key, array( '_mt_hero_image', '_mt_image' ), true ) ) {
			medtrade_set_featured_image( (int) $row->post_id, $id );
			delete_post_meta( (int) $row->post_id, $row->meta_key );
		} else {
			update_post_meta( (int) $row->post_id, $row->meta_key, (string) $id );
		}
		$count++;
	}

	// Customizer images saved as URLs.
	foreach ( array( 'cta_image', 'og_image' ) as $mod ) {
		$value = get_theme_mod( $mod );
		if ( $value && ! ctype_digit( (string) $value ) ) {
			$key = medtrade_stock_key_for_url( $value );
			if ( $key && medtrade_stock_id( $key ) ) {
				set_theme_mod( $mod, (string) medtrade_stock_id( $key ) );
				$count++;
			}
		}
	}

	update_option( 'medtrade_media_version', 1 );
	return $count;
}

/**
 * Run the image migration once on existing installs (admin only).
 */
function medtrade_maybe_migrate_images() {
	if ( current_user_can( 'manage_options' ) && get_option( 'medtrade_content_installed' ) && (int) get_option( 'medtrade_media_version' ) < 1 ) {
		medtrade_migrate_external_images();
	}
}
add_action( 'admin_init', 'medtrade_maybe_migrate_images' );

/**
 * Create and assign menus for empty locations.
 *
 * @param array $ids Page IDs by slug.
 * @return int Menus created.
 */
function medtrade_install_menus( $ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$count     = 0;

	$solutions = array();
	foreach ( array_slice( medtrade_get_solutions_uncached(), 0, 5 ) as $solution ) {
		$solutions[] = array( 'solution', $solution->ID, '' );
	}
	$solutions[] = array( 'page', 'solutions', __( 'All solutions', 'medtrade' ) );

	$menus = array(
		'primary'          => array(
			__( 'Main menu', 'medtrade' ),
			array(
				array( 'page', 'home', __( 'Home', 'medtrade' ) ),
				array( 'page', 'about', '' ),
				array( 'page', 'what-we-do', '' ),
				array( 'page', 'solutions', '' ),
				array( 'page', 'partnerships', '' ),
				array( 'page', 'quality', '' ),
			),
		),
		'footer_company'   => array(
			__( 'Footer: Company', 'medtrade' ),
			array(
				array( 'page', 'about', __( 'About us', 'medtrade' ) ),
				array( 'page', 'what-we-do', '' ),
				array( 'page', 'partnerships', '' ),
				array( 'page', 'quality', __( 'Quality standards', 'medtrade' ) ),
				array( 'page', 'contact', '' ),
			),
		),
		'footer_solutions' => array( __( 'Footer: Solutions', 'medtrade' ), $solutions ),
		'footer_legal'     => array(
			__( 'Footer: Legal', 'medtrade' ),
			array(
				array( 'page', 'privacy', __( 'Privacy', 'medtrade' ) ),
				array( 'page', 'terms', __( 'Terms', 'medtrade' ) ),
				array( 'page', 'accessibility', '' ),
			),
		),
	);

	foreach ( $menus as $location => $menu ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			continue;
		}
		$obj     = wp_get_nav_menu_object( $menu[0] );
		$menu_id = $obj ? (int) $obj->term_id : wp_create_nav_menu( $menu[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		if ( ! $obj ) {
			$position = 1;
			foreach ( $menu[1] as $item ) {
				list( $type, $ref, $title ) = $item;
				$object_id                  = 'page' === $type ? ( isset( $ids[ $ref ] ) ? $ids[ $ref ] : 0 ) : (int) $ref;
				if ( ! $object_id ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $title,
						'menu-item-object'    => $type,
						'menu-item-object-id' => $object_id,
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $position++,
					)
				);
			}
			$count++;
		}
		$locations[ $location ] = $menu_id;
	}

	set_theme_mod( 'nav_menu_locations', $locations );
	return $count;
}

/**
 * Solutions without the static cache (used right after inserting them).
 *
 * @return WP_Post[]
 */
function medtrade_get_solutions_uncached() {
	return get_posts(
		array(
			'post_type'   => 'solution',
			'post_status' => 'publish',
			'numberposts' => 50,
			'orderby'     => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
}

/**
 * Install on first activation.
 */
function medtrade_on_activation() {
	if ( ! get_option( 'medtrade_content_installed' ) ) {
		$created = medtrade_install_content();
		set_transient( 'medtrade_setup_notice', $created, MINUTE_IN_SECONDS * 10 );
	} else {
		flush_rewrite_rules();
	}
}
add_action( 'after_switch_theme', 'medtrade_on_activation' );

/**
 * Admin page: Appearance → Medtrade setup.
 */
function medtrade_setup_menu() {
	add_theme_page( __( 'Medtrade setup', 'medtrade' ), __( 'Medtrade setup', 'medtrade' ), 'manage_options', 'medtrade-setup', 'medtrade_render_setup_page' );
}
add_action( 'admin_menu', 'medtrade_setup_menu' );

/**
 * Render the setup page.
 */
function medtrade_render_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$links = array(
		admin_url( 'edit.php?post_type=page' )             => __( 'Pages: each page has its own editable sections', 'medtrade' ),
		admin_url( 'edit.php?post_type=solution' )         => __( 'Solutions: the nine solution pages, home carousel and Solutions cards', 'medtrade' ),
		admin_url( 'customize.php?autofocus[panel]=medtrade' ) => __( 'Customize: company details, logos, header button, CTA banner, footer, enquiry email', 'medtrade' ),
		admin_url( 'nav-menus.php' )                       => __( 'Menus: header, footer and legal links', 'medtrade' ),
		admin_url( 'edit.php?post_type=mt_enquiry' )       => __( 'Enquiries: messages sent through the contact form', 'medtrade' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Medtrade setup', 'medtrade' ); ?></h1>
		<p><?php esc_html_e( 'Where to edit the website:', 'medtrade' ); ?></p>
		<ul style="list-style:disc;padding-left:20px">
			<?php foreach ( $links as $url => $label ) : ?>
				<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
			<?php endforeach; ?>
		</ul>
		<h2><?php esc_html_e( 'Restore missing content', 'medtrade' ); ?></h2>
		<p><?php esc_html_e( 'Creates any of the standard pages, solutions and menus that are missing. Existing pages, solutions and menus are never changed.', 'medtrade' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="medtrade_install">
			<?php wp_nonce_field( 'medtrade_install' ); ?>
			<?php submit_button( __( 'Create missing content', 'medtrade' ), 'secondary' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the "Create missing content" button.
 */
function medtrade_handle_install() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'medtrade' ), 403 );
	}
	check_admin_referer( 'medtrade_install' );
	$created = medtrade_install_content();
	set_transient( 'medtrade_setup_notice', $created, MINUTE_IN_SECONDS * 10 );
	wp_safe_redirect( admin_url( 'themes.php?page=medtrade-setup' ) );
	exit;
}
add_action( 'admin_post_medtrade_install', 'medtrade_handle_install' );

/**
 * Notice after setup.
 */
function medtrade_setup_notice() {
	$created = get_transient( 'medtrade_setup_notice' );
	if ( ! $created || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	delete_transient( 'medtrade_setup_notice' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
		esc_html(
			sprintf(
				/* translators: 1: pages, 2: solutions, 3: menus. */
				__( 'Medtrade setup complete: %1$d pages, %2$d solutions and %3$d menus created.', 'medtrade' ),
				(int) $created['pages'],
				(int) $created['solutions'],
				(int) $created['menus']
			)
		)
	);
}
add_action( 'admin_notices', 'medtrade_setup_notice' );
