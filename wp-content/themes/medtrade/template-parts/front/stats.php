<?php
/**
 * Home: key figures band.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_stats = medtrade_rows( 'stats' );
if ( ! $medtrade_stats ) {
	return;
}
?>
<div class="stats-band">
	<div class="container">
		<dl class="stats reveal">
			<?php foreach ( $medtrade_stats as $medtrade_stat ) : ?>
				<?php $medtrade_num = (int) $medtrade_stat['number']; ?>
				<div class="stat">
					<dt class="visually-hidden"><?php echo esc_html( $medtrade_stat['label'] ? $medtrade_stat['label'] : $medtrade_stat['text'] ); ?></dt>
					<dd class="stat__num" style="margin:0"><span data-count="<?php echo esc_attr( $medtrade_num ); ?>"><?php echo esc_html( number_format( $medtrade_num ) ); ?></span><?php echo esc_html( $medtrade_stat['suffix'] ); ?></dd>
					<dd class="stat__label" style="margin:0"><?php echo medtrade_inline( $medtrade_stat['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</div>
