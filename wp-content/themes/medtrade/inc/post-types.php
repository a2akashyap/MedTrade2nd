<?php
/**
 * Custom post types: Solutions (public) and Enquiries (private form submissions).
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register post types.
 */
function medtrade_register_post_types() {
	register_post_type(
		'solution',
		array(
			'labels'          => array(
				'name'               => __( 'Solutions', 'medtrade' ),
				'singular_name'      => __( 'Solution', 'medtrade' ),
				'add_new_item'       => __( 'Add new solution', 'medtrade' ),
				'edit_item'          => __( 'Edit solution', 'medtrade' ),
				'new_item'           => __( 'New solution', 'medtrade' ),
				'view_item'          => __( 'View solution', 'medtrade' ),
				'search_items'       => __( 'Search solutions', 'medtrade' ),
				'not_found'          => __( 'No solutions found', 'medtrade' ),
				'not_found_in_trash' => __( 'No solutions in the bin', 'medtrade' ),
				'all_items'          => __( 'All solutions', 'medtrade' ),
				'menu_name'          => __( 'Solutions', 'medtrade' ),
			),
			'public'          => true,
			'has_archive'     => false, // The "Solutions" page is the overview.
			'hierarchical'    => false,
			'menu_position'   => 21,
			'menu_icon'       => 'dashicons-heart',
			'show_in_rest'    => true,
			'supports'        => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'revisions' ),
			'rewrite'         => array(
				'slug'       => 'solutions',
				'with_front' => false,
			),
			'capability_type' => 'page',
		)
	);

	register_post_type(
		'mt_enquiry',
		array(
			'labels'              => array(
				'name'          => __( 'Enquiries', 'medtrade' ),
				'singular_name' => __( 'Enquiry', 'medtrade' ),
				'edit_item'     => __( 'Enquiry', 'medtrade' ),
				'search_items'  => __( 'Search enquiries', 'medtrade' ),
				'not_found'     => __( 'No enquiries yet', 'medtrade' ),
				'all_items'     => __( 'Enquiries', 'medtrade' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
				'edit_posts'   => 'edit_others_posts', // Editors and admins only: enquiries hold personal data.
			),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'medtrade_register_post_types' );

/**
 * Show the enquiry details on its edit screen.
 */
function medtrade_enquiry_meta_box() {
	add_meta_box( 'medtrade-enquiry', __( 'Enquiry details', 'medtrade' ), 'medtrade_render_enquiry', 'mt_enquiry', 'normal', 'high' );
}
add_action( 'add_meta_boxes_mt_enquiry', 'medtrade_enquiry_meta_box' );

/**
 * Enquiry field labels.
 *
 * @return array
 */
function medtrade_enquiry_fields() {
	return array(
		'name'         => __( 'Name', 'medtrade' ),
		'organisation' => __( 'Organisation', 'medtrade' ),
		'email'        => __( 'Email', 'medtrade' ),
		'phone'        => __( 'Phone', 'medtrade' ),
		'interest'     => __( 'Enquiry about', 'medtrade' ),
		'message'      => __( 'Message', 'medtrade' ),
		'page'         => __( 'Sent from', 'medtrade' ),
		'mail_sent'    => __( 'Email notification', 'medtrade' ),
	);
}

/**
 * Render enquiry details (read-only).
 *
 * @param WP_Post $post Enquiry.
 */
function medtrade_render_enquiry( $post ) {
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( medtrade_enquiry_fields() as $key => $label ) {
		$value = (string) get_post_meta( $post->ID, '_mt_enquiry_' . $key, true );
		if ( 'email' === $key && $value ) {
			$value_html = '<a href="mailto:' . esc_attr( $value ) . '">' . esc_html( $value ) . '</a>';
		} elseif ( 'page' === $key && $value ) {
			$value_html = '<a href="' . esc_url( $value ) . '">' . esc_html( $value ) . '</a>';
		} elseif ( 'mail_sent' === $key ) {
			$value_html = '1' === $value ? esc_html__( 'Sent', 'medtrade' ) : esc_html__( 'Not sent. Check the site’s email settings (an SMTP plugin is recommended).', 'medtrade' );
		} else {
			$value_html = nl2br( esc_html( $value ) );
		}
		printf( '<tr><th scope="row">%1$s</th><td>%2$s</td></tr>', esc_html( $label ), $value_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	echo '</tbody></table>';
}

/**
 * Enquiry list columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function medtrade_enquiry_columns( $columns ) {
	return array(
		'cb'          => $columns['cb'],
		'title'       => __( 'Name', 'medtrade' ),
		'mt_email'    => __( 'Email', 'medtrade' ),
		'mt_interest' => __( 'Enquiry about', 'medtrade' ),
		'date'        => __( 'Received', 'medtrade' ),
	);
}
add_filter( 'manage_mt_enquiry_posts_columns', 'medtrade_enquiry_columns' );

/**
 * Enquiry list column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function medtrade_enquiry_column_values( $column, $post_id ) {
	if ( 'mt_email' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_mt_enquiry_email', true ) );
	} elseif ( 'mt_interest' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_mt_enquiry_interest', true ) );
	}
}
add_action( 'manage_mt_enquiry_posts_custom_column', 'medtrade_enquiry_column_values', 10, 2 );

/**
 * Solutions admin list: show the order and icon.
 *
 * @param array $columns Columns.
 * @return array
 */
function medtrade_solution_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['mt_order']   = __( 'Order', 'medtrade' );
			$new['mt_summary'] = __( 'Summary', 'medtrade' );
		}
	}
	return $new;
}
add_filter( 'manage_solution_posts_columns', 'medtrade_solution_columns' );

/**
 * Solutions admin list values.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function medtrade_solution_column_values( $column, $post_id ) {
	if ( 'mt_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	} elseif ( 'mt_summary' === $column ) {
		echo esc_html( wp_trim_words( medtrade_field( 'summary', $post_id ), 14 ) );
	}
}
add_action( 'manage_solution_posts_custom_column', 'medtrade_solution_column_values', 10, 2 );

/**
 * Sort solutions by menu order in the admin list by default.
 *
 * @param WP_Query $query Query.
 */
function medtrade_solution_admin_order( $query ) {
	if ( is_admin() && $query->is_main_query() && 'solution' === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', 'menu_order title' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'medtrade_solution_admin_order' );

/**
 * Add tick icons to "spec-grid" list items and form notes in solution content,
 * so editors can write plain lists.
 *
 * @param string $content Content.
 * @return string
 */
function medtrade_content_icons( $content ) {
	if ( false === strpos( $content, 'spec-grid' ) && false === strpos( $content, 'form-note' ) ) {
		return $content;
	}
	$content = preg_replace_callback(
		'#(<ul[^>]*class="[^"]*\bspec-grid\b[^"]*"[^>]*>)(.*?)(</ul>)#s',
		static function ( $m ) {
			$items = preg_replace( '#<li([^>]*)>(?!\s*<(?:i|svg)\b)#', '<li$1>' . medtrade_icon( 'circle-check' ), $m[2] );
			return $m[1] . $items . $m[3];
		},
		$content
	);
	return preg_replace( '#(<p[^>]*class="[^"]*\bform-note\b[^"]*"[^>]*>)(?!\s*<(?:i|svg)\b)#', '$1' . medtrade_icon( 'badge-check', 'icon icon--sm' ) . ' ', $content );
}
add_filter( 'the_content', 'medtrade_content_icons', 20 );
