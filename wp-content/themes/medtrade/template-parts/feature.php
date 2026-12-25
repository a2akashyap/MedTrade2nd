<?php
/**
 * One "feature" row (icon tile, title, text), used by the guarantee sections.
 *
 * $args: item (icon, title, text), delay (ms), reveal ('' or 'right').
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_item   = isset( $args['item'] ) ? $args['item'] : array();
$medtrade_delay  = isset( $args['delay'] ) ? (int) $args['delay'] : 0;
$medtrade_reveal = ! empty( $args['reveal'] ) ? ' data-reveal="' . esc_attr( $args['reveal'] ) . '"' : '';
if ( empty( $medtrade_item['title'] ) && empty( $medtrade_item['text'] ) ) {
	return;
}
?>
<div class="feature reveal"<?php echo $medtrade_reveal; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?> data-delay="<?php echo esc_attr( $medtrade_delay ); ?>">
	<span class="icon-tile icon-tile--sm"><?php echo medtrade_icon( $medtrade_item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<div>
		<h3 class="feature__title"><?php echo medtrade_inline( $medtrade_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
		<p class="feature__text"><?php echo medtrade_inline( $medtrade_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	</div>
</div>
