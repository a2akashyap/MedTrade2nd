<?php
/**
 * Inner-page hero: background image, breadcrumb, eyebrow, title and intro.
 *
 * Optional $args: eyebrow, title, intro, image (ID or URL), image_fallback.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_id      = get_queried_object_id();
$medtrade_eyebrow = isset( $args['eyebrow'] ) ? $args['eyebrow'] : medtrade_field( 'hero_eyebrow', $medtrade_id );
$medtrade_title   = isset( $args['title'] ) ? $args['title'] : '';
if ( '' === $medtrade_title ) {
	$medtrade_heading = $medtrade_id ? medtrade_field( 'hero_heading', $medtrade_id ) : '';
	$medtrade_title   = $medtrade_heading ? $medtrade_heading : esc_html( single_post_title( '', false ) );
}
$medtrade_intro = isset( $args['intro'] ) ? $args['intro'] : medtrade_field( 'hero_intro', $medtrade_id );
$medtrade_image = isset( $args['image'] ) ? $args['image'] : medtrade_hero_image_src( $medtrade_id, isset( $args['image_fallback'] ) ? $args['image_fallback'] : '' );
?>
<section class="page-hero">
	<?php
	if ( $medtrade_image ) {
		echo medtrade_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in medtrade_image().
			$medtrade_image,
			array(
				'size'  => 'medtrade-hero',
				'width' => 1800,
				'attr'  => array(
					'class'         => 'page-hero__bg',
					'data-parallax' => '0.15',
					'fetchpriority' => 'high',
					'loading'       => 'eager',
				),
			)
		);
	}
	?>
	<div class="container">
		<?php medtrade_breadcrumbs(); ?>
		<?php if ( $medtrade_eyebrow ) : ?>
			<span class="eyebrow reveal"><?php echo medtrade_inline( $medtrade_eyebrow ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<?php endif; ?>
		<h1 class="page-hero__title reveal" data-delay="80"><?php echo medtrade_inline( $medtrade_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
		<?php if ( $medtrade_intro ) : ?>
			<p class="page-hero__intro reveal" data-delay="160"><?php echo medtrade_inline( $medtrade_intro ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		<?php endif; ?>
	</div>
</section>
