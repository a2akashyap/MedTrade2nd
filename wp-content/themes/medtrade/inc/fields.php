<?php
/**
 * Editable content sections.
 *
 * Each page template gets meta boxes ("sections") defined in inc/field-config.php.
 * Values are stored as post meta prefixed with `_mt_`. When a value has never been
 * saved, the default from the config (the original website copy) is used, so the
 * site looks complete straight after activation.
 *
 * Field types: text, textarea, url, image, icon, number, checkbox, select, lines, repeater.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field groups (meta boxes), loaded once.
 *
 * @return array
 */
function medtrade_field_groups() {
	static $groups = null;
	if ( null === $groups ) {
		$groups = require MEDTRADE_DIR . '/inc/field-config.php';
		/**
		 * Filter the editable content sections.
		 *
		 * @param array $groups Field groups.
		 */
		$groups = apply_filters( 'medtrade_field_groups', $groups );
	}
	return $groups;
}

/**
 * Page templates provided by the theme => field context.
 *
 * @return array
 */
function medtrade_template_contexts() {
	return array(
		'page-templates/about.php'        => 'about',
		'page-templates/what-we-do.php'   => 'what-we-do',
		'page-templates/solutions.php'    => 'solutions',
		'page-templates/partnerships.php' => 'partnerships',
		'page-templates/quality.php'      => 'quality',
		'page-templates/contact.php'      => 'contact',
	);
}

/**
 * Work out which set of fields applies to a post.
 *
 * @param int|WP_Post|null $post     Post.
 * @param string|null      $template Template override (used while saving).
 * @return string Context key, or '' when no fields apply.
 */
function medtrade_context( $post = null, $template = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( 'solution' === $post->post_type ) {
		return 'solution';
	}
	if ( 'post' === $post->post_type ) {
		return 'post';
	}
	if ( 'page' !== $post->post_type ) {
		return '';
	}
	if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
		return 'front';
	}
	if ( null === $template ) {
		$template = get_page_template_slug( $post );
	}
	$map = medtrade_template_contexts();
	return isset( $map[ $template ] ) ? $map[ $template ] : 'page';
}

/**
 * Whether the context is a fully designed template (sections come from fields, not the editor).
 *
 * @param string $context Context.
 * @return bool
 */
function medtrade_is_designed_context( $context ) {
	return 'front' === $context || in_array( $context, medtrade_template_contexts(), true );
}

/**
 * Groups that apply to a context.
 *
 * @param string $context Context.
 * @return array
 */
function medtrade_groups_for( $context ) {
	$out = array();
	foreach ( medtrade_field_groups() as $id => $group ) {
		if ( in_array( $context, $group['contexts'], true ) ) {
			$out[ $id ] = $group;
		}
	}
	return $out;
}

/**
 * Field definition for a key in a context.
 *
 * @param string $key     Field key.
 * @param string $context Context.
 * @return array|null
 */
function medtrade_field_def( $key, $context ) {
	foreach ( medtrade_groups_for( $context ) as $group ) {
		if ( isset( $group['fields'][ $key ] ) ) {
			return $group['fields'][ $key ];
		}
	}
	return null;
}

/**
 * Get a field value (saved value, or the default).
 *
 * @param string   $key     Field key.
 * @param int|null $post_id Post ID (defaults to the queried object).
 * @return mixed
 */
function medtrade_field( $key, $post_id = null ) {
	if ( null === $post_id ) {
		$post_id = get_queried_object_id();
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}
	}
	$post_id = (int) $post_id;

	if ( $post_id && metadata_exists( 'post', $post_id, '_mt_' . $key ) ) {
		return get_post_meta( $post_id, '_mt_' . $key, true );
	}

	$def = medtrade_field_def( $key, medtrade_context( $post_id ) );
	return ( $def && isset( $def['default'] ) ) ? $def['default'] : '';
}

/**
 * Get a repeater field as an array of rows.
 *
 * @param string   $key     Field key.
 * @param int|null $post_id Post ID.
 * @return array[]
 */
function medtrade_rows( $key, $post_id = null ) {
	$rows = medtrade_field( $key, $post_id );
	return is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : array();
}

/**
 * Get a "lines" field as an array of non-empty strings.
 *
 * @param string   $key     Field key.
 * @param int|null $post_id Post ID.
 * @return string[]
 */
function medtrade_lines( $key, $post_id = null ) {
	return medtrade_split_lines( medtrade_field( $key, $post_id ) );
}

/**
 * Split text into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function medtrade_split_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/* -------------------------------------------------------------------------
 * Sanitizing
 * ---------------------------------------------------------------------- */

/**
 * Sanitize one value by field type.
 *
 * @param mixed $value Raw value.
 * @param array $def   Field definition.
 * @return mixed
 */
function medtrade_sanitize_value( $value, $def ) {
	$type = isset( $def['type'] ) ? $def['type'] : 'text';

	switch ( $type ) {
		case 'repeater':
			$rows = array();
			if ( is_array( $value ) ) {
				foreach ( $value as $row ) {
					if ( ! is_array( $row ) ) {
						continue;
					}
					$clean = array();
					$empty = true;
					foreach ( $def['sub'] as $sub_key => $sub_def ) {
						$clean[ $sub_key ] = medtrade_sanitize_value( isset( $row[ $sub_key ] ) ? $row[ $sub_key ] : '', $sub_def );
						if ( '' !== $clean[ $sub_key ] && 'select' !== $sub_def['type'] ) {
							$empty = false;
						}
					}
					if ( ! $empty ) {
						$rows[] = $clean;
					}
				}
			}
			return $rows;

		case 'checkbox':
			return empty( $value ) ? '0' : '1';

		case 'number':
			return ( '' === trim( (string) $value ) ) ? '' : (string) absint( $value );

		case 'url':
			$value = trim( wp_unslash( (string) $value ) );
			return ( '' !== $value && ( '/' === $value[0] || '#' === $value[0] ) ) ? sanitize_text_field( $value ) : esc_url_raw( $value );

		case 'image':
			return medtrade_sanitize_image( $value );

		case 'icon':
			return sanitize_html_class( strtolower( trim( wp_unslash( (string) $value ) ) ) );

		case 'select':
			$value = sanitize_key( wp_unslash( (string) $value ) );
			return array_key_exists( $value, $def['options'] ) ? $value : (string) key( $def['options'] );

		case 'textarea':
			return trim( wp_kses_post( wp_unslash( (string) $value ) ) );

		case 'lines':
			return implode( "\n", array_map( 'medtrade_inline', medtrade_split_lines( wp_unslash( (string) $value ) ) ) );

		case 'text':
		default:
			return trim( medtrade_inline( wp_unslash( (string) $value ) ) );
	}
}

/* -------------------------------------------------------------------------
 * Admin: meta boxes
 * ---------------------------------------------------------------------- */

/**
 * Register a meta box per section.
 *
 * @param string  $post_type Post type.
 * @param WP_Post $post      Post.
 */
function medtrade_add_meta_boxes( $post_type, $post ) {
	if ( ! in_array( $post_type, array( 'page', 'solution', 'post' ), true ) ) {
		return;
	}
	$context = medtrade_context( $post );
	$groups  = medtrade_groups_for( $context );

	foreach ( $groups as $id => $group ) {
		add_meta_box(
			'medtrade-' . $id,
			$group['title'],
			'medtrade_render_meta_box',
			$post_type,
			isset( $group['position'] ) ? $group['position'] : 'normal',
			'high',
			array(
				'group_id' => $id,
				'group'    => $group,
			)
		);
	}

	// Designed pages are built entirely from sections, so the content editor is not used.
	if ( 'page' === $post_type && medtrade_is_designed_context( $context ) ) {
		remove_post_type_support( 'page', 'editor' );
		add_meta_box( 'medtrade-template-note', __( 'How this page is edited', 'medtrade' ), 'medtrade_render_template_note', 'page', 'side', 'high' );
	}
}
add_action( 'add_meta_boxes', 'medtrade_add_meta_boxes', 10, 2 );

/**
 * Use the classic edit screen for designed pages so all sections show as clear panels.
 *
 * @param bool    $use  Whether to use the block editor.
 * @param WP_Post $post Post.
 * @return bool
 */
function medtrade_use_block_editor( $use, $post ) {
	if ( $post && 'page' === $post->post_type && medtrade_is_designed_context( medtrade_context( $post ) ) ) {
		return false;
	}
	return $use;
}
add_filter( 'use_block_editor_for_post', 'medtrade_use_block_editor', 10, 2 );

/**
 * Side note on designed pages.
 */
function medtrade_render_template_note() {
	echo '<p>' . esc_html__( 'This page uses a designed template. Edit each section in the panels below. Leave a field empty to hide that element. Change the page template under "Page Attributes", then click Update to load the matching sections.', 'medtrade' ) . '</p>';
	echo '<p>' . wp_kses_post(
		sprintf(
			/* translators: %s: Customizer URL. */
			__( 'Company details, logos, the call-to-action banner and the footer are edited in <a href="%s">Appearance → Customize</a>.', 'medtrade' ),
			esc_url( admin_url( 'customize.php' ) )
		)
	) . '</p>';
}

/**
 * Render a section's fields.
 *
 * @param WP_Post $post Post.
 * @param array   $box  Meta box args.
 */
function medtrade_render_meta_box( $post, $box ) {
	$group_id = $box['args']['group_id'];
	$group    = $box['args']['group'];

	wp_nonce_field( 'medtrade_save_fields', 'medtrade_fields_nonce' );
	echo '<input type="hidden" name="medtrade_groups[]" value="' . esc_attr( $group_id ) . '">';

	if ( ! empty( $group['description'] ) ) {
		echo '<p class="mt-group-desc">' . wp_kses_post( $group['description'] ) . '</p>';
	}

	echo '<div class="mt-fields">';
	foreach ( $group['fields'] as $key => $def ) {
		$value = medtrade_field( $key, $post->ID );
		medtrade_render_field( 'medtrade_fields[' . $key . ']', $key, $def, $value );
	}
	echo '</div>';
}

/**
 * Render one field row.
 *
 * @param string $name  Input name.
 * @param string $key   Field key.
 * @param array  $def   Definition.
 * @param mixed  $value Value.
 */
function medtrade_render_field( $name, $key, $def, $value ) {
	$id   = 'mt-' . $key;
	$type = $def['type'];
	echo '<div class="mt-field mt-field--' . esc_attr( $type ) . '">';
	echo '<label class="mt-field__label" for="' . esc_attr( $id ) . '">' . esc_html( $def['label'] ) . '</label>';
	echo '<div class="mt-field__control">';

	if ( 'repeater' === $type ) {
		medtrade_render_repeater( $name, $key, $def, is_array( $value ) ? $value : array() );
	} else {
		medtrade_render_input( $name, $id, $def, $value );
	}

	if ( ! empty( $def['help'] ) ) {
		echo '<p class="description">' . wp_kses_post( $def['help'] ) . '</p>';
	}
	echo '</div></div>';
}

/**
 * Render a single input.
 *
 * @param string $name  Input name.
 * @param string $id    Input ID.
 * @param array  $def   Definition.
 * @param mixed  $value Value.
 */
function medtrade_render_input( $name, $id, $def, $value ) {
	$value = is_array( $value ) ? '' : (string) $value;

	switch ( $def['type'] ) {
		case 'textarea':
		case 'lines':
			$rows = isset( $def['rows'] ) ? (int) $def['rows'] : ( 'lines' === $def['type'] ? 5 : 4 );
			printf( '<textarea class="widefat" id="%1$s" name="%2$s" rows="%3$d">%4$s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) $rows, esc_textarea( $value ) );
			break;

		case 'checkbox':
			printf( '<input type="hidden" name="%1$s" value="0"><label><input type="checkbox" id="%2$s" name="%1$s" value="1" %3$s> %4$s</label>', esc_attr( $name ), esc_attr( $id ), checked( '1', $value, false ), esc_html( isset( $def['text'] ) ? $def['text'] : __( 'Yes', 'medtrade' ) ) );
			break;

		case 'select':
			printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $def['options'] as $opt_value => $opt_label ) {
				printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $opt_value ), selected( $opt_value, $value, false ), esc_html( $opt_label ) );
			}
			echo '</select>';
			break;

		case 'number':
			printf( '<input type="number" min="0" step="1" class="small-text" id="%1$s" name="%2$s" value="%3$s">', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
			break;

		case 'image':
			$preview = $value ? medtrade_image_url( $value, 'medium' ) : '';
			printf(
				'<div class="mt-image%6$s"><input type="hidden" class="mt-image__id" id="%1$s" name="%2$s" value="%3$s"><span class="mt-image__preview">%5$s</span><button type="button" class="button mt-image__pick">%4$s</button> <button type="button" class="button-link mt-image__remove">%7$s</button></div>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				esc_html__( 'Choose from Media Library', 'medtrade' ),
				$preview ? '<img src="' . esc_url( $preview ) . '" alt="">' : '',
				$preview ? ' has-image' : '',
				esc_html__( 'Remove', 'medtrade' )
			);
			break;

		case 'icon':
			printf(
				'<span class="mt-icon"><input type="text" class="regular-text mt-icon__input" id="%1$s" name="%2$s" value="%3$s" placeholder="e.g. heart-pulse"> <a href="https://lucide.dev/icons/" target="_blank" rel="noopener noreferrer">%4$s</a></span>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				esc_html__( 'Browse icons', 'medtrade' )
			);
			break;

		case 'url':
		case 'text':
		default:
			printf( '<input type="text" class="widefat" id="%1$s" name="%2$s" value="%3$s">', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
			break;
	}
}

/**
 * Render a repeater (sortable list of rows).
 *
 * @param string $name  Base input name.
 * @param string $key   Field key.
 * @param array  $def   Definition.
 * @param array  $rows  Rows.
 */
function medtrade_render_repeater( $name, $key, $def, $rows ) {
	echo '<div class="mt-repeater" data-key="' . esc_attr( $key ) . '">';
	echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="">';
	echo '<ol class="mt-repeater__rows">';
	foreach ( array_values( $rows ) as $i => $row ) {
		medtrade_render_repeater_row( $name, $key, $def, $row, (string) $i );
	}
	echo '</ol>';

	echo '<script type="text/html" class="mt-repeater__template">';
	ob_start();
	medtrade_render_repeater_row( $name, $key, $def, array(), '__i__' );
	echo str_replace( '</script', '<\/script', ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup escaped in the row renderer.
	echo '</script>';

	printf( '<button type="button" class="button mt-repeater__add">%s</button>', esc_html( isset( $def['add_label'] ) ? $def['add_label'] : __( 'Add item', 'medtrade' ) ) );
	echo '</div>';
}

/**
 * Render one repeater row.
 *
 * @param string $name  Base input name.
 * @param string $key   Field key.
 * @param array  $def   Definition.
 * @param array  $row   Row values.
 * @param string $index Row index.
 */
function medtrade_render_repeater_row( $name, $key, $def, $row, $index ) {
	echo '<li class="mt-row">';
	echo '<span class="mt-row__handle dashicons dashicons-menu" title="' . esc_attr__( 'Drag to reorder', 'medtrade' ) . '"></span>';
	echo '<div class="mt-row__fields">';
	foreach ( $def['sub'] as $sub_key => $sub_def ) {
		$id    = 'mt-' . $key . '-' . $index . '-' . $sub_key;
		$value = isset( $row[ $sub_key ] ) ? $row[ $sub_key ] : ( isset( $sub_def['default'] ) ? $sub_def['default'] : '' );
		echo '<div class="mt-subfield mt-subfield--' . esc_attr( $sub_def['type'] ) . '">';
		echo '<label class="mt-subfield__label" for="' . esc_attr( $id ) . '">' . esc_html( $sub_def['label'] ) . '</label>';
		medtrade_render_input( $name . '[' . $index . '][' . $sub_key . ']', $id, $sub_def, $value );
		echo '</div>';
	}
	echo '</div>';
	echo '<button type="button" class="button-link mt-row__remove" aria-label="' . esc_attr__( 'Remove item', 'medtrade' ) . '"><span class="dashicons dashicons-trash"></span></button>';
	echo '</li>';
}

/**
 * Save section fields.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 */
function medtrade_save_fields( $post_id, $post ) {
	if ( ! isset( $_POST['medtrade_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['medtrade_fields_nonce'] ) ), 'medtrade_save_fields' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$rendered = isset( $_POST['medtrade_groups'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['medtrade_groups'] ) ) : array();
	$input    = isset( $_POST['medtrade_fields'] ) ? (array) $_POST['medtrade_fields'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.

	// Only save groups that were on screen; the template may have changed in this same request.
	$all = medtrade_field_groups();
	foreach ( $rendered as $group_id ) {
		if ( ! isset( $all[ $group_id ] ) ) {
			continue;
		}
		foreach ( $all[ $group_id ]['fields'] as $key => $def ) {
			if ( ! array_key_exists( $key, $input ) ) {
				continue;
			}
			$value = medtrade_sanitize_value( $input[ $key ], $def ); // Each type unslashes its own value.
			update_post_meta( $post_id, '_mt_' . $key, $value );
		}
	}
}
add_action( 'save_post', 'medtrade_save_fields', 10, 2 );

/**
 * Admin assets for the section editor.
 *
 * @param string $hook Current admin page.
 */
function medtrade_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, array( 'page', 'solution', 'post' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'medtrade-admin-fields', MEDTRADE_URI . '/css/admin-fields.css', array(), MEDTRADE_VERSION );
	wp_enqueue_script( 'medtrade-admin-fields', MEDTRADE_URI . '/js/admin-fields.js', array( 'jquery', 'jquery-ui-sortable' ), MEDTRADE_VERSION, true );
	wp_localize_script(
		'medtrade-admin-fields',
		'medtradeFields',
		array(
			'chooseImage' => __( 'Choose image', 'medtrade' ),
			'useImage'    => __( 'Use this image', 'medtrade' ),
			'confirm'     => __( 'Remove this item?', 'medtrade' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'medtrade_admin_assets' );
