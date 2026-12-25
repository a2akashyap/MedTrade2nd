<?php
/**
 * Home: quality standards.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_standards = medtrade_lines( 'q_standards' );
?>
<section class="section section--dark" id="quality" aria-labelledby="quality-title">
	<div class="container split">
		<?php
		medtrade_section_head(
			array(
				'eyebrow' => medtrade_field( 'q_eyebrow' ),
				'title'   => medtrade_field( 'q_title' ),
				'id'      => 'quality-title',
				'intro'   => medtrade_field( 'q_intro' ),
			)
		);
		?>
		<div class="stack reveal" data-delay="100">
			<?php if ( $medtrade_standards ) : ?>
				<ul class="standards" aria-label="<?php esc_attr_e( 'Standards referenced in our solutions', 'medtrade' ); ?>">
					<?php foreach ( $medtrade_standards as $medtrade_standard ) : ?>
						<li class="standard"><?php echo medtrade_icon( 'badge-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo medtrade_inline( $medtrade_standard ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( medtrade_field( 'q_btn_text' ) && medtrade_field( 'q_btn_url' ) ) : ?>
				<div class="btn-row"><a class="btn btn--outline-inverse" href="<?php echo esc_url( medtrade_url( medtrade_field( 'q_btn_url' ) ) ); ?>"><?php echo esc_html( medtrade_field( 'q_btn_text' ) ); ?> <?php echo medtrade_icon( 'arrow-right', 'icon icon--nudge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div>
			<?php endif; ?>
		</div>
	</div>
</section>
