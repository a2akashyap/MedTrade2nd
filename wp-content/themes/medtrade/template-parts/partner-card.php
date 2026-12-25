<?php
/**
 * Partner card (home page and Partnerships page).
 *
 * $args: item (label, name, text, link_text, link_url), feature (bool), heading (h2|h3), delay (int|null), scale (bool).
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_item    = wp_parse_args( isset( $args['item'] ) ? $args['item'] : array(), array( 'label' => '', 'name' => '', 'text' => '', 'link_text' => '', 'link_url' => '' ) );
$medtrade_feature = ! empty( $args['feature'] );
$medtrade_heading = ( isset( $args['heading'] ) && 'h2' === $args['heading'] ) ? 'h2' : 'h3';
$medtrade_attrs   = '';
if ( ! empty( $args['scale'] ) ) {
	$medtrade_attrs .= ' data-reveal="scale"';
}
if ( isset( $args['delay'] ) && null !== $args['delay'] ) {
	$medtrade_attrs .= ' data-delay="' . esc_attr( (int) $args['delay'] ) . '"';
}
?>
<article class="partner-card<?php echo $medtrade_feature ? ' partner-card--feature' : ''; ?> reveal"<?php echo $medtrade_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
	<?php if ( $medtrade_item['label'] ) : ?>
		<span class="<?php echo $medtrade_feature ? 'eyebrow' : 'badge badge--teal'; ?>"><?php echo medtrade_inline( $medtrade_item['label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<?php endif; ?>
	<<?php echo $medtrade_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="partner-card__name"><?php echo medtrade_inline( $medtrade_item['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></<?php echo $medtrade_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo medtrade_paragraphs( $medtrade_item['text'], 'partner-card__text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses in helper. ?>
	<?php if ( $medtrade_item['link_text'] && $medtrade_item['link_url'] ) : ?>
		<a class="link-arrow" href="<?php echo esc_url( medtrade_url( $medtrade_item['link_url'] ) ); ?>"><?php echo esc_html( $medtrade_item['link_text'] ); ?> <?php echo medtrade_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	<?php endif; ?>
</article>
