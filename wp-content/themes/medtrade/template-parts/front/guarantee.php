<?php
/**
 * Home: our guarantee (sticky heading + image, list of points).
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_items = medtrade_rows( 'g_items' );
$medtrade_image = medtrade_field( 'g_image' );
?>
<section class="section section--dark" aria-labelledby="why-title">
	<div class="container split split--top split--sticky">
		<div class="stack stack--lg">
			<?php
			medtrade_section_head(
				array(
					'eyebrow' => medtrade_field( 'g_eyebrow' ),
					'title'   => medtrade_field( 'g_title' ),
					'id'      => 'why-title',
					'intro'   => medtrade_field( 'g_intro' ),
				)
			);
			?>
			<?php if ( $medtrade_image ) : ?>
				<div class="media media--wide reveal" data-delay="100">
					<?php
					echo medtrade_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$medtrade_image,
						array(
							'width' => 1000,
							'alt'   => medtrade_field( 'g_image_alt' ),
							'attr'  => array(
								'width'  => 1000,
								'height' => 625,
							),
						)
					);
					?>
				</div>
			<?php endif; ?>
		</div>
		<div>
			<?php
			foreach ( $medtrade_items as $medtrade_i => $medtrade_item ) {
				get_template_part(
					'template-parts/feature',
					null,
					array(
						'item'   => $medtrade_item,
						'delay'  => $medtrade_i * 70,
						'reveal' => 'right',
					)
				);
			}
			?>
		</div>
	</div>
</section>
