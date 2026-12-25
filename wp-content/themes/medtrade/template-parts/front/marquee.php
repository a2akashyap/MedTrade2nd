<?php
/**
 * Home: scrolling ticker of solution areas.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_items = medtrade_lines( 'marquee_items' );
if ( ! $medtrade_items ) {
	foreach ( medtrade_get_solutions() as $medtrade_solution ) {
		$medtrade_items[] = esc_html( get_the_title( $medtrade_solution ) );
	}
}
if ( ! $medtrade_items ) {
	return;
}
?>
<div class="marquee" role="region" aria-label="<?php esc_attr_e( 'Our solution areas', 'medtrade' ); ?>">
	<div class="marquee__track">
		<?php for ( $medtrade_copy = 0; $medtrade_copy < 2; $medtrade_copy++ ) : // The second copy makes the loop seamless. ?>
			<ul class="marquee__group"<?php echo $medtrade_copy ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( $medtrade_items as $medtrade_item ) : ?>
					<li class="marquee__item"><?php echo medtrade_inline( $medtrade_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
</div>
