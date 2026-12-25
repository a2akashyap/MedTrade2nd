<?php
/**
 * Home: partnerships. The first card is the large feature card.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_items = medtrade_rows( 'p_items' );
?>
<section class="section" id="partnerships" aria-labelledby="partners-title">
	<div class="container">
		<?php
		medtrade_section_head(
			array(
				'eyebrow'  => medtrade_field( 'p_eyebrow' ),
				'title'    => medtrade_field( 'p_title' ),
				'id'       => 'partners-title',
				'intro'    => medtrade_field( 'p_intro' ),
				'btn_text' => medtrade_field( 'p_btn_text' ),
				'btn_url'  => medtrade_field( 'p_btn_url' ),
			)
		);
		?>
		<?php if ( $medtrade_items ) : ?>
			<div class="grid grid--3 mt-section">
				<?php
				foreach ( $medtrade_items as $medtrade_i => $medtrade_item ) {
					get_template_part(
						'template-parts/partner-card',
						null,
						array(
							'item'    => $medtrade_item,
							'feature' => 0 === $medtrade_i,
							'scale'   => 0 !== $medtrade_i,
							'delay'   => 0 === $medtrade_i ? null : ( $medtrade_i - 1 ) * 90,
						)
					);
				}
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
