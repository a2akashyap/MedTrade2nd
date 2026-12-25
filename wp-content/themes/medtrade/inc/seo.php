<?php
/**
 * SEO: titles, meta description, Open Graph, structured data, robots, legacy redirects.
 *
 * Tag output steps aside when a dedicated SEO plugin is active.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether an SEO plugin is handling meta tags.
 *
 * @return bool
 */
function medtrade_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Title separator.
 *
 * @return string
 */
function medtrade_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'medtrade_title_separator' );

/**
 * Custom SEO title for singular content.
 *
 * @param string $title Title.
 * @return string
 */
function medtrade_document_title( $title ) {
	if ( medtrade_seo_plugin_active() || ! is_singular() ) {
		return $title;
	}
	$custom = medtrade_field( 'seo_title', get_queried_object_id() );
	return $custom ? wp_strip_all_tags( $custom ) : $title;
}
add_filter( 'pre_get_document_title', 'medtrade_document_title' );

/**
 * Meta description for the current request.
 *
 * @return string
 */
function medtrade_meta_description() {
	$desc = '';
	if ( is_singular() ) {
		$id   = get_queried_object_id();
		$desc = medtrade_field( 'seo_description', $id );
		if ( ! $desc && is_singular( 'solution' ) ) {
			$desc = medtrade_field( 'summary', $id );
		}
		if ( ! $desc && 'page' === get_post_type( $id ) && ! is_front_page() ) {
			$desc = medtrade_field( 'hero_intro', $id );
		}
		if ( ! $desc && has_excerpt( $id ) ) {
			$desc = get_the_excerpt( $id );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	}
	if ( ! $desc ) {
		$desc = get_bloginfo( 'description' );
	}
	return trim( wp_strip_all_tags( html_entity_decode( $desc, ENT_QUOTES, 'UTF-8' ) ) );
}

/**
 * Sharing image URL for the current request.
 *
 * @return string
 */
function medtrade_og_image() {
	if ( is_singular() ) {
		$id    = get_queried_object_id();
		$thumb = get_post_thumbnail_id( $id );
		if ( $thumb ) {
			$src = wp_get_attachment_image_url( $thumb, 'medtrade-card' );
			if ( $src ) {
				return $src;
			}
		}
		$field = medtrade_image_url( is_singular( 'solution' ) ? medtrade_field( 'image', $id ) : medtrade_field( 'hero_image', $id ) );
		if ( $field ) {
			return $field;
		}
	}
	return medtrade_image_url( medtrade_opt( 'og_image' ) );
}

/**
 * Print meta description and social tags.
 */
function medtrade_meta_tags() {
	if ( medtrade_seo_plugin_active() || is_404() ) {
		return;
	}

	$desc  = medtrade_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink( get_queried_object_id() ) : home_url( add_query_arg( array() ) );
	if ( is_front_page() ) {
		$url = home_url( '/' );
	}
	$image = medtrade_og_image();

	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( str_replace( '-', '_', get_bloginfo( 'language' ) ) ) );
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'medtrade_meta_tags', 2 );

/**
 * Canonical URL for archives (WordPress adds it for singular content).
 */
function medtrade_archive_canonical() {
	if ( medtrade_seo_plugin_active() || is_singular() || is_404() || is_search() ) {
		return;
	}
	if ( is_home() && ! is_front_page() ) {
		$blog = (int) get_option( 'page_for_posts' );
		$url  = $blog ? get_permalink( $blog ) : home_url( '/' );
	} elseif ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
	} else {
		return;
	}
	if ( $url && ! is_wp_error( $url ) ) {
		$paged = get_query_var( 'paged' );
		if ( $paged > 1 ) {
			$url = get_pagenum_link( $paged );
		}
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}
}
add_action( 'wp_head', 'medtrade_archive_canonical', 3 );

/**
 * Robots directives.
 *
 * @param array $robots Directives.
 * @return array
 */
function medtrade_robots( $robots ) {
	if ( medtrade_seo_plugin_active() ) {
		return $robots;
	}
	if ( is_404() || is_search() || ( is_singular() && '1' === medtrade_field( 'seo_noindex', get_queried_object_id() ) ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'medtrade_robots' );

/**
 * JSON-LD: Organization (home page) and BreadcrumbList (inner pages).
 */
function medtrade_structured_data() {
	if ( medtrade_seo_plugin_active() || is_404() ) {
		return;
	}

	$graph = array();

	if ( is_front_page() ) {
		$address = medtrade_address_lines();
		$org     = array(
			'@type'         => 'Organization',
			'name'          => medtrade_opt( 'company_name' ),
			'alternateName' => get_bloginfo( 'name' ),
			'url'           => home_url( '/' ),
			'logo'          => medtrade_opt( 'logo_dark' ),
		);
		if ( medtrade_opt( 'company_email' ) ) {
			$org['email'] = medtrade_opt( 'company_email' );
		}
		if ( medtrade_opt( 'company_phone' ) ) {
			$org['telephone'] = medtrade_opt( 'company_phone' );
		}
		if ( medtrade_opt( 'company_slogan' ) ) {
			$org['slogan'] = medtrade_opt( 'company_slogan' );
		}
		if ( $address ) {
			$org['address'] = array_filter(
				array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => isset( $address[0] ) ? $address[0] : '',
					'addressLocality' => isset( $address[1] ) ? $address[1] : '',
					'addressCountry'  => medtrade_opt( 'company_country' ),
				)
			);
		}
		$graph[] = $org;
	} else {
		$items = medtrade_breadcrumb_items();
		if ( count( $items ) > 1 ) {
			$list = array();
			foreach ( $items as $i => $item ) {
				$list[] = array_filter(
					array(
						'@type'    => 'ListItem',
						'position' => $i + 1,
						'name'     => $item[0],
						'item'     => $item[1] ? $item[1] : ( is_singular() ? get_permalink() : '' ),
					)
				);
			}
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $list,
			);
		}
	}

	if ( ! $graph ) {
		return;
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'medtrade_structured_data', 20 );

/**
 * Keep author archives out of the XML sitemap (they're not part of this site).
 *
 * @param WP_Sitemaps_Provider $provider Provider.
 * @param string               $name     Name.
 * @return WP_Sitemaps_Provider|false
 */
function medtrade_sitemap_providers( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'medtrade_sitemap_providers', 10, 2 );

/**
 * Leave noindexed pages out of the XML sitemap.
 *
 * @param array  $args      Query args.
 * @param string $post_type Post type.
 * @return array
 */
function medtrade_sitemap_exclude_noindex( $args, $post_type ) {
	if ( in_array( $post_type, array( 'page', 'solution', 'post' ), true ) ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- sitemap only, cached by WP.
			'relation' => 'OR',
			array(
				'key'     => '_mt_seo_noindex',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'   => '_mt_seo_noindex',
				'value' => '0',
			),
		);
	}
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'medtrade_sitemap_exclude_noindex', 10, 2 );

/**
 * 301-redirect the old static URLs (about.html, solutions/neonatal-care.html …)
 * to their WordPress pages, so existing links and search rankings carry over.
 */
function medtrade_legacy_redirects() {
	if ( ! is_404() ) {
		return;
	}
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH );
	if ( ! $path || ! preg_match( '#(?:^|/)(solutions/)?([a-z0-9-]+)\.html?$#i', $path, $m ) ) {
		return;
	}
	$slug   = strtolower( $m[2] );
	$target = '';

	if ( 'index' === $slug && ! $m[1] ) {
		$target = home_url( '/' );
	} elseif ( $m[1] ) {
		$solution = get_page_by_path( $slug, OBJECT, 'solution' );
		$target   = $solution ? get_permalink( $solution ) : medtrade_page_url( 'solutions' );
	} else {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$target = get_permalink( $page );
		}
	}

	if ( $target ) {
		wp_safe_redirect( $target, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'medtrade_legacy_redirects', 1 );
