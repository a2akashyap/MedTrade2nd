<?php
/**
 * Template helpers shared by every template.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

/**
 * Allowed inline HTML for short editable text (titles, labels).
 *
 * @return array
 */
function medtrade_inline_tags() {
	return array(
		'em'     => array(),
		'strong' => array(),
		'b'      => array(),
		'i'      => array(),
		'br'     => array(),
		'small'  => array(),
		'span'   => array( 'class' => true ),
		'a'      => array(
			'href'   => true,
			'class'  => true,
			'target' => true,
			'rel'    => true,
		),
	);
}

/**
 * Sanitize/escape a short text that may contain inline HTML.
 *
 * @param string $text Text.
 * @return string
 */
function medtrade_inline( $text ) {
	return wp_kses( (string) $text, medtrade_inline_tags() );
}

/**
 * Lucide icon placeholder (replaced by an inline SVG in the browser).
 *
 * @param string $name  Lucide icon name, e.g. "arrow-right".
 * @param string $class CSS classes.
 * @return string
 */
function medtrade_icon( $name, $class = 'icon' ) {
	$name = sanitize_html_class( $name );
	if ( '' === $name ) {
		return '';
	}
	return sprintf( '<i data-lucide="%1$s" class="%2$s" aria-hidden="true"></i>', esc_attr( $name ), esc_attr( $class ) );
}

/**
 * Turn a stored link into a full URL.
 *
 * Root-relative values ("/contact/") are resolved against the site URL, so content
 * keeps working when the site moves (e.g. from localhost/med-trade to the live domain).
 *
 * @param string $value Stored link.
 * @return string Unescaped URL.
 */
function medtrade_url( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( '#' === $value[0] ) {
		return $value;
	}
	if ( '/' === $value[0] && ( ! isset( $value[1] ) || '/' !== $value[1] ) ) {
		return home_url( $value );
	}
	return $value;
}

/**
 * URL of a page by its path, falling back to a pretty URL when the page is missing.
 *
 * @param string $path Page path, e.g. "contact".
 * @return string
 */
function medtrade_page_url( $path ) {
	static $cache = array();
	if ( ! isset( $cache[ $path ] ) ) {
		$page           = get_page_by_path( $path );
		$cache[ $path ] = $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
	}
	return $cache[ $path ];
}

/**
 * Render an image from the Media Library (attachment ID or "stock:<key>").
 *
 * Attachments are output with wp_get_attachment_image(), so they get srcset/sizes.
 *
 * @param int|string $src  Attachment ID, "stock:<key>" or a same-site URL.
 * @param array      $args {
 *     @type string $size  Registered image size.
 *     @type int    $width Largest width the image is displayed at (builds the sizes attribute).
 *     @type string $alt   Alt text. Empty uses the attachment's own alt text when $use_alt is true.
 *     @type bool   $use_alt Fall back to the Media Library alt text (false for decorative images).
 *     @type array  $attr  Extra attributes (class, loading, fetchpriority, width, height, data-*).
 * }
 * @return string
 */
function medtrade_image( $src, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'size'    => 'medtrade-card',
			'width'   => 1200,
			'alt'     => '',
			'use_alt' => false,
			'attr'    => array(),
		)
	);
	$attr = $args['attr'];
	if ( ! isset( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}
	if ( isset( $attr['fetchpriority'] ) ) {
		$attr['decoding'] = 'async';
	}

	$src = medtrade_resolve_image( $src );

	if ( is_int( $src ) ) {
		$alt = $args['alt'];
		if ( '' === $alt && $args['use_alt'] ) {
			$alt = (string) get_post_meta( $src, '_wp_attachment_image_alt', true );
		}
		$attr['alt'] = $alt;
		if ( 'eager' === $attr['loading'] && isset( $attr['fetchpriority'] ) ) {
			unset( $attr['loading'] ); // Let WordPress omit lazy loading for the LCP image.
		}
		if ( $args['width'] && ! isset( $attr['sizes'] ) ) {
			$w             = (int) $args['width'];
			$attr['sizes'] = "(max-width: {$w}px) 100vw, {$w}px";
		}
		unset( $attr['width'], $attr['height'] ); // WordPress adds the real dimensions.
		return wp_get_attachment_image( $src, $args['size'], false, $attr );
	}

	if ( '' === $src ) {
		return '';
	}

	$html = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $args['alt'] ) . '"';
	foreach ( $attr as $name => $value ) {
		if ( null === $value || false === $value ) {
			continue;
		}
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
	return $html . '>';
}

/**
 * Hero image for the current page: featured image first, then the hero image field.
 *
 * @param int    $post_id  Post ID.
 * @param string $fallback Fallback (attachment ID or "stock:<key>").
 * @return int|string Attachment ID, local URL or ''.
 */
function medtrade_hero_image_src( $post_id, $fallback = '' ) {
	$thumb = get_post_thumbnail_id( $post_id );
	if ( $thumb ) {
		return (int) $thumb;
	}
	$field = medtrade_resolve_image( medtrade_field( 'hero_image', $post_id ) );
	return $field ? $field : medtrade_resolve_image( $fallback );
}

/**
 * Split a block of text into paragraphs (blank line or newline separated).
 *
 * @param string $text  Text.
 * @param string $class Class for each <p>.
 * @return string
 */
function medtrade_paragraphs( $text, $class = '' ) {
	$text = trim( str_replace( "\r\n", "\n", (string) $text ) );
	if ( '' === $text ) {
		return '';
	}
	$parts = preg_split( '/\n\s*\n|\n/', $text );
	$out   = '';
	foreach ( $parts as $part ) {
		$part = trim( $part );
		if ( '' === $part ) {
			continue;
		}
		$out .= '<p' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . wp_kses_post( $part ) . '</p>' . "\n";
	}
	return $out;
}

/**
 * Staggered reveal delay for item $index in a grid of $cols columns.
 *
 * @param int $index Zero-based index.
 * @param int $step  Milliseconds between items.
 * @param int $cols  Items per row (0 = no wrap).
 * @return int
 */
function medtrade_delay( $index, $step = 90, $cols = 0 ) {
	return (int) ( ( $cols ? $index % $cols : $index ) * $step );
}

/**
 * Section heading block (eyebrow, title, intro and optional button).
 *
 * @param array $args Arguments.
 */
function medtrade_section_head( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'eyebrow'  => '',
			'title'    => '',
			'id'       => '',
			'intro'    => '',
			'btn_text' => '',
			'btn_url'  => '',
			'center'   => false,
			'reveal'   => true,
			'tag'      => 'h2',
		)
	);
	if ( '' === $args['title'] && '' === $args['eyebrow'] ) {
		return;
	}
	$classes = 'section-head' . ( $args['center'] ? ' section-head--center' : '' ) . ( $args['reveal'] ? ' reveal' : '' );
	$tag     = in_array( $args['tag'], array( 'h1', 'h2', 'h3' ), true ) ? $args['tag'] : 'h2';
	?>
	<div class="<?php echo esc_attr( $classes ); ?>">
		<div class="section-head__text">
			<?php if ( $args['eyebrow'] ) : ?>
				<span class="eyebrow"><?php echo medtrade_inline( $args['eyebrow'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
			<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- whitelisted above. ?> class="section-head__title"<?php echo $args['id'] ? ' id="' . esc_attr( $args['id'] ) . '"' : ''; ?>><?php echo medtrade_inline( $args['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $args['intro'] ) : ?>
				<p class="section-head__intro"><?php echo medtrade_inline( $args['intro'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $args['btn_text'] && $args['btn_url'] ) : ?>
			<a class="btn btn--secondary" href="<?php echo esc_url( medtrade_url( $args['btn_url'] ) ); ?>"><?php echo esc_html( $args['btn_text'] ); ?> <?php echo medtrade_icon( 'arrow-right', 'icon icon--nudge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Breadcrumb trail as [ [label, url], … ]. The last item has no URL.
 *
 * @return array
 */
function medtrade_breadcrumb_items() {
	$items = array( array( __( 'Home', 'medtrade' ), home_url( '/' ) ) );

	if ( is_singular( 'solution' ) ) {
		$solutions = get_page_by_path( 'solutions' );
		$items[]   = array( $solutions ? get_the_title( $solutions ) : __( 'Solutions', 'medtrade' ), medtrade_page_url( 'solutions' ) );
		$items[]   = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$items[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$items[] = array( get_the_title(), '' );
	} elseif ( is_singular( 'post' ) ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = array( get_the_title( $blog ), get_permalink( $blog ) );
		}
		$items[] = array( get_the_title(), '' );
	} elseif ( is_home() ) {
		$items[] = array( single_post_title( '', false ), '' );
	} elseif ( is_search() ) {
		$items[] = array( __( 'Search', 'medtrade' ), '' );
	} elseif ( is_archive() ) {
		$items[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	}

	return $items;
}

/**
 * Print the visible breadcrumb trail.
 */
function medtrade_breadcrumbs() {
	$items = medtrade_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'medtrade' ) . '"><ol>';
	foreach ( $items as $item ) {
		if ( $item[1] ) {
			printf( '<li><a href="%1$s">%2$s</a></li>' . PHP_EOL, esc_url( $item[1] ), esc_html( $item[0] ) );
		} else {
			printf( '<li><span aria-current="page">%s</span></li>' . PHP_EOL, esc_html( $item[0] ) );
		}
	}
	echo '</ol></nav>';
}

/**
 * Published solutions in menu order.
 *
 * @return WP_Post[]
 */
function medtrade_get_solutions() {
	static $solutions = null;
	if ( null === $solutions ) {
		$solutions = get_posts(
			array(
				'post_type'        => 'solution',
				'post_status'      => 'publish',
				'numberposts'      => 50,
				'orderby'          => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'suppress_filters' => false,
			)
		);
	}
	return $solutions;
}

/**
 * Image source for a solution (featured image, then the image URL field).
 *
 * @param int $post_id Solution ID.
 * @return int|string
 */
function medtrade_solution_image( $post_id ) {
	$thumb = get_post_thumbnail_id( $post_id );
	return $thumb ? (int) $thumb : medtrade_resolve_image( medtrade_field( 'image', $post_id ) );
}

/**
 * Plain-text title (for aria-labels), with entities decoded.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function medtrade_plain_title( $post_id ) {
	return wp_strip_all_tags( html_entity_decode( get_the_title( $post_id ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Print the call-to-action banner unless it is switched off for this page.
 */
function medtrade_page_cta() {
	if ( '0' !== (string) medtrade_field( 'show_cta' ) ) {
		get_template_part( 'template-parts/cta-banner' );
	}
}

/**
 * Phone link helper (keeps "+" and digits).
 *
 * @param string $phone Phone number.
 * @return string
 */
function medtrade_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}
