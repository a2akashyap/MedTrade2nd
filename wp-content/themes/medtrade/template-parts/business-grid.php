<?php
/**
 * Three-column "business" cards (icon, title, text).
 *
 * $args['items']: rows with icon, title, text.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_items = isset( $args['items'] ) ? $args['items'] : array();
if ( ! $medtrade_items ) {
	return;
}
?>
<div class="grid grid--3 mt-section">
	<?php foreach ( $medtrade_items as $medtrade_i => $medtrade_item ) : ?>
		<article class="business reveal" data-delay="<?php echo esc_attr( medtrade_delay( $medtrade_i, 90, 3 ) ); ?>">
			<span class="icon-tile"><?php echo medtrade_icon( $medtrade_item['icon'], 'icon icon--lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<h3 class="business__title"><?php echo medtrade_inline( $medtrade_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
			<p class="business__text"><?php echo medtrade_inline( $medtrade_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		</article>
	<?php endforeach; ?>
</div>
