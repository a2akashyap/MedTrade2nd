<?php
/**
 * "How we work" process steps (home page and Solutions page).
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_steps = medtrade_rows( 'process_steps' );
if ( ! $medtrade_steps ) {
	return;
}
?>
<section class="section section--alt" aria-labelledby="process-title">
	<div class="container">
		<?php
		medtrade_section_head(
			array(
				'eyebrow' => medtrade_field( 'process_eyebrow' ),
				'title'   => medtrade_field( 'process_title' ),
				'id'      => 'process-title',
				'center'  => true,
			)
		);
		?>
		<ol class="grid grid--4 mt-section">
			<?php foreach ( $medtrade_steps as $medtrade_i => $medtrade_step ) : ?>
				<li class="step reveal" data-delay="<?php echo esc_attr( medtrade_delay( $medtrade_i, 90 ) ); ?>">
					<div class="step__marker"><span class="step__icon"><?php echo medtrade_icon( $medtrade_step['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="step__line" aria-hidden="true"></span></div>
					<span class="step__num">
						<?php
						/* translators: %s: step number, e.g. 01. */
						echo esc_html( sprintf( __( 'STEP %s', 'medtrade' ), str_pad( (string) ( $medtrade_i + 1 ), 2, '0', STR_PAD_LEFT ) ) );
						?>
					</span>
					<h3 class="step__title"><?php echo medtrade_inline( $medtrade_step['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
					<p class="step__text"><?php echo medtrade_inline( $medtrade_step['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
