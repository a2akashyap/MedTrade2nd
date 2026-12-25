<?php
/**
 * Grid of icon + label tiles (values, product categories, compliance items).
 *
 * $args: items (icon, text), cols (3|4), step (ms between items), first_delay (bool: add data-delay="0").
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_items = isset( $args['items'] ) ? $args['items'] : array();
$medtrade_cols  = isset( $args['cols'] ) ? (int) $args['cols'] : 3;
$medtrade_step  = isset( $args['step'] ) ? (int) $args['step'] : 80;
if ( ! $medtrade_items ) {
	return;
}
?>
<ul class="grid grid--<?php echo esc_attr( $medtrade_cols ); ?> mt-section">
	<?php foreach ( $medtrade_items as $medtrade_i => $medtrade_item ) : ?>
		<li class="cat-item reveal" data-delay="<?php echo esc_attr( medtrade_delay( $medtrade_i, $medtrade_step, $medtrade_cols ) ); ?>"><span class="icon-tile icon-tile--sm"><?php echo medtrade_icon( $medtrade_item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php echo medtrade_inline( $medtrade_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
	<?php endforeach; ?>
</ul>
