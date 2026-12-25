<?php
/**
 * Locally hosted images.
 *
 * The site's photos ship with the theme in images/stock/ and are imported into the
 * Media Library (see medtrade_import_stock_images()). Content refers to images by
 * attachment ID. Code defaults use a "stock:<key>" reference that resolves to the
 * imported attachment, so no image is ever loaded from an external host.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bundled photos: key => [ file, alt text, title ].
 *
 * @return array
 */
function medtrade_stock_images() {
	return array(
		'surgical-team'       => array( 'surgical-team.jpg', 'Surgical team in an operating theatre', 'Surgical team' ),
		'clinician-tablet'    => array( 'clinician-tablet.jpg', 'Clinician reviewing patient information on a tablet', 'Clinician with tablet' ),
		'hospital-ward'       => array( 'hospital-ward.jpg', 'Hospital ward with modern patient equipment', 'Hospital ward' ),
		'diagnostic-imaging'  => array( 'diagnostic-imaging.jpg', 'Diagnostic imaging equipment', 'Diagnostic imaging' ),
		'sterilisation-lab'   => array( 'sterilisation-lab.jpg', 'Laboratory sterilisation equipment', 'Sterilisation laboratory' ),
		'neonatal-care'       => array( 'neonatal-care.jpg', 'Clinician providing neonatal care', 'Neonatal care' ),
		'hospital-room'       => array( 'hospital-room.jpg', 'Modern private hospital room', 'Hospital room' ),
		'pharmaceuticals'     => array( 'pharmaceuticals.jpg', 'Pharmaceutical products prepared for distribution', 'Pharmaceuticals' ),
		'clinical-laboratory' => array( 'clinical-laboratory.jpg', 'Clinical laboratory research', 'Clinical laboratory' ),
		'healthcare-digital'  => array( 'healthcare-digital.jpg', 'Healthcare professional using digital systems', 'Healthcare digital systems' ),
	);
}

/**
 * Attachment ID of an imported stock image (0 if it has not been imported or was deleted).
 *
 * @param string $key Stock key.
 * @return int
 */
function medtrade_stock_id( $key ) {
	$map = get_option( 'medtrade_stock_media', array() );
	$id  = isset( $map[ $key ] ) ? (int) $map[ $key ] : 0;
	return ( $id && 'attachment' === get_post_type( $id ) ) ? $id : 0;
}

/**
 * Resolve a stored image value to an attachment ID or a local URL.
 *
 * Accepts: attachment ID, "stock:<key>", or a URL (legacy values / theme files).
 * External URLs are never returned.
 *
 * @param mixed $value Stored value.
 * @return int|string Attachment ID, local URL, or '' when nothing usable.
 */
function medtrade_resolve_image( $value ) {
	if ( is_numeric( $value ) ) {
		$id = (int) $value;
		return ( $id > 0 && wp_attachment_is_image( $id ) ) ? $id : '';
	}
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( 0 === strpos( $value, 'stock:' ) ) {
		$key = substr( $value, 6 );
		$id  = medtrade_stock_id( $key );
		if ( $id ) {
			return $id;
		}
		// Not imported yet: serve the bundled file from the theme (still local).
		$stock = medtrade_stock_images();
		return isset( $stock[ $key ] ) ? MEDTRADE_URI . '/images/stock/' . $stock[ $key ][0] : '';
	}
	// Legacy URL: allow only same-site URLs.
	$host = wp_parse_url( $value, PHP_URL_HOST );
	if ( $host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $host ) {
		$id = attachment_url_to_postid( $value );
		return $id ? $id : '';
	}
	return $value;
}

/**
 * URL of a stored image value at a given size.
 *
 * @param mixed  $value Stored value (ID, stock key or URL).
 * @param string $size  Image size.
 * @return string
 */
function medtrade_image_url( $value, $size = 'medtrade-card' ) {
	$src = medtrade_resolve_image( $value );
	if ( is_int( $src ) ) {
		$url = wp_get_attachment_image_url( $src, $size );
		return $url ? $url : '';
	}
	return (string) $src;
}

/**
 * Import any missing stock image into the Media Library.
 *
 * @return int Number of images imported.
 */
function medtrade_import_stock_images() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$map      = get_option( 'medtrade_stock_media', array() );
	$imported = 0;

	foreach ( medtrade_stock_images() as $key => $img ) {
		if ( medtrade_stock_id( $key ) ) {
			continue;
		}
		$source = MEDTRADE_DIR . '/images/stock/' . $img[0];
		if ( ! file_exists( $source ) ) {
			continue;
		}
		// media_handle_sideload() moves the file, so hand it a temporary copy.
		$tmp = wp_tempnam( $img[0] );
		if ( ! $tmp || ! copy( $source, $tmp ) ) {
			continue;
		}
		$id = media_handle_sideload(
			array(
				'name'     => 'medtrade-' . $img[0],
				'tmp_name' => $tmp,
			),
			0,
			$img[2]
		);
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			continue;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', $img[1] );
		update_post_meta( $id, '_medtrade_stock', $key );
		$map[ $key ] = $id;
		$imported++;
	}

	update_option( 'medtrade_stock_media', $map, false );
	return $imported;
}

/**
 * Sanitize an image setting/field value: attachment ID, stock key, or same-site URL.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function medtrade_sanitize_image( $value ) {
	$value = trim( wp_unslash( (string) $value ) );
	if ( '' === $value ) {
		return '';
	}
	if ( ctype_digit( $value ) ) {
		return (string) absint( $value );
	}
	if ( preg_match( '/^stock:([a-z0-9-]+)$/', $value, $m ) && isset( medtrade_stock_images()[ $m[1] ] ) ) {
		return $value;
	}
	$id = attachment_url_to_postid( $value );
	return $id ? (string) $id : '';
}
