<?php
/**
 * Enquiry form handler.
 *
 * The form posts to admin-ajax.php (JavaScript) or admin-post.php (no JavaScript).
 * Each enquiry is validated, rate-limited, saved as a private "Enquiry" post and
 * emailed to the address set in the Customizer.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Process a submission.
 *
 * @param array $data Raw POST data (unslashed).
 * @return true|WP_Error
 */
function medtrade_process_enquiry( $data ) {
	if ( empty( $data['medtrade_enquiry_nonce'] ) || ! wp_verify_nonce( $data['medtrade_enquiry_nonce'], 'medtrade_enquiry' ) ) {
		return new WP_Error( 'nonce', __( 'Your session has expired. Please reload the page and try again.', 'medtrade' ) );
	}

	// Honeypot: real visitors never fill this hidden field.
	if ( ! empty( $data['company_website'] ) ) {
		return true; // Pretend success so bots don't retry.
	}

	// Simple rate limit: 5 enquiries per 10 minutes per IP.
	$ip_raw = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_key = 'medtrade_enq_' . md5( $ip_raw );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		return new WP_Error( 'rate', __( 'Too many enquiries were sent from your connection. Please try again in a few minutes or email us directly.', 'medtrade' ) );
	}

	$fields = array(
		'name'         => isset( $data['name'] ) ? sanitize_text_field( $data['name'] ) : '',
		'organisation' => isset( $data['organisation'] ) ? sanitize_text_field( $data['organisation'] ) : '',
		'email'        => isset( $data['email'] ) ? sanitize_email( $data['email'] ) : '',
		'phone'        => isset( $data['phone'] ) ? sanitize_text_field( $data['phone'] ) : '',
		'interest'     => isset( $data['interest'] ) ? sanitize_text_field( $data['interest'] ) : '',
		'message'      => isset( $data['message'] ) ? sanitize_textarea_field( $data['message'] ) : '',
		'page'         => '',
	);

	// The page the form was sent from (the referer field is root-relative, e.g. /med-trade/contact/).
	$referer = isset( $data['_wp_http_referer'] ) ? sanitize_text_field( $data['_wp_http_referer'] ) : '';
	if ( '' !== $referer && '/' === $referer[0] ) {
		$home            = wp_parse_url( home_url() );
		$fields['page'] = esc_url_raw( $home['scheme'] . '://' . $home['host'] . ( isset( $home['port'] ) ? ':' . $home['port'] : '' ) . $referer );
	}

	$errors = array();
	if ( '' === $fields['name'] ) {
		$errors['name'] = __( 'Please enter your name.', 'medtrade' );
	}
	if ( ! is_email( $fields['email'] ) ) {
		$errors['email'] = __( 'Please enter a valid email address.', 'medtrade' );
	}
	if ( '' === $fields['message'] ) {
		$errors['message'] = __( 'Please tell us how we can help.', 'medtrade' );
	}
	if ( empty( $data['consent'] ) ) {
		$errors['consent'] = __( 'Please confirm you agree to be contacted.', 'medtrade' );
	}
	foreach ( array( 'name' => 200, 'organisation' => 200, 'phone' => 50, 'interest' => 200, 'message' => 5000 ) as $key => $max ) {
		if ( mb_strlen( $fields[ $key ] ) > $max ) {
			$errors[ $key ] = __( 'This field is too long.', 'medtrade' );
		}
	}
	if ( $errors ) {
		return new WP_Error( 'invalid', __( 'Please check the highlighted fields.', 'medtrade' ), array( 'fields' => $errors ) );
	}

	set_transient( $ip_key, $count + 1, 10 * MINUTE_IN_SECONDS );

	// Save.
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'mt_enquiry',
			'post_status' => 'private',
			'post_title'  => $fields['name'] . ( $fields['organisation'] ? ' (' . $fields['organisation'] . ')' : '' ),
		),
		true
	);
	if ( ! is_wp_error( $post_id ) ) {
		foreach ( $fields as $key => $value ) {
			update_post_meta( $post_id, '_mt_enquiry_' . $key, $value );
		}
	}

	// Email.
	$to = medtrade_opt( 'form_recipient' );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}
	/* translators: 1: site name, 2: sender name. */
	$subject = sprintf( __( '[%1$s] New enquiry from %2$s', 'medtrade' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $fields['name'] );
	$lines   = array();
	foreach ( medtrade_enquiry_fields() as $key => $label ) {
		if ( isset( $fields[ $key ] ) && '' !== $fields[ $key ] ) {
			$lines[] = $label . ': ' . ( 'message' === $key ? "\n" : '' ) . $fields[ $key ];
		}
	}
	if ( ! is_wp_error( $post_id ) ) {
		$lines[] = '';
		$lines[] = __( 'View in the dashboard:', 'medtrade' ) . ' ' . admin_url( 'post.php?post=' . $post_id . '&action=edit' );
	}
	$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n", '"' ), '', $fields['name'] ) . ' <' . $fields['email'] . '>' );
	$sent    = wp_mail( $to, $subject, implode( "\n", $lines ), $headers );

	if ( ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_mt_enquiry_mail_sent', $sent ? '1' : '0' );
	}

	// The enquiry is stored even if the email fails, so the visitor still sees success.
	return true;
}

/**
 * AJAX endpoint.
 */
function medtrade_ajax_enquiry() {
	$result = medtrade_process_enquiry( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified in medtrade_process_enquiry().
	if ( is_wp_error( $result ) ) {
		$data = $result->get_error_data();
		wp_send_json_error(
			array(
				'message' => $result->get_error_message(),
				'fields'  => isset( $data['fields'] ) ? $data['fields'] : array(),
			),
			400
		);
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_medtrade_enquiry', 'medtrade_ajax_enquiry' );
add_action( 'wp_ajax_nopriv_medtrade_enquiry', 'medtrade_ajax_enquiry' );

/**
 * No-JavaScript endpoint: process, then redirect back to the form.
 */
function medtrade_post_enquiry() {
	$result   = medtrade_process_enquiry( wp_unslash( $_POST ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified in medtrade_process_enquiry().
	$back     = wp_get_referer();
	$back     = $back ? $back : medtrade_page_url( 'contact' );
	$back     = remove_query_arg( array( 'enquiry', 'enquiry_error' ), $back );
	$redirect = is_wp_error( $result )
		? add_query_arg( 'enquiry_error', rawurlencode( $result->get_error_code() ), $back )
		: add_query_arg( 'enquiry', 'sent', $back );
	wp_safe_redirect( $redirect . '#enquiry' );
	exit;
}
add_action( 'admin_post_medtrade_enquiry', 'medtrade_post_enquiry' );
add_action( 'admin_post_nopriv_medtrade_enquiry', 'medtrade_post_enquiry' );

/**
 * Message for a no-JS error redirect.
 *
 * @return string
 */
function medtrade_enquiry_error_message() {
	$code = isset( $_GET['enquiry_error'] ) ? sanitize_key( wp_unslash( $_GET['enquiry_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	switch ( $code ) {
		case '':
			return '';
		case 'nonce':
			return __( 'Your session has expired. Please try again.', 'medtrade' );
		case 'rate':
			return __( 'Too many enquiries were sent from your connection. Please try again in a few minutes.', 'medtrade' );
		default:
			return __( 'Please fill in your name, a valid email address and your message, and tick the consent box.', 'medtrade' );
	}
}
