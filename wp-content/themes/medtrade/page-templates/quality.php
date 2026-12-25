<?php
/**
 * Template Name: Quality
 * Template Post Type: page
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/page-hero' );

$medtrade_points = medtrade_rows( 'qg_items' );
?>

<section class="section" aria-labelledby="policy-title">
	<div class="container split split--top">
		<?php
		medtrade_section_head(
			array(
				'eyebrow' => medtrade_field( 'policy_eyebrow' ),
				'title'   => medtrade_field( 'policy_title' ),
				'id'      => 'policy-title',
			)
		);
		?>
		<div class="stack reveal" data-delay="100">
			<?php echo medtrade_paragraphs( medtrade_field( 'policy_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>

<?php if ( $medtrade_points ) : ?>
	<section class="section section--dark" aria-labelledby="guarantee-title">
		<div class="container">
			<?php
			medtrade_section_head(
				array(
					'eyebrow' => medtrade_field( 'qg_eyebrow' ),
					'title'   => medtrade_field( 'qg_title' ),
					'id'      => 'guarantee-title',
				)
			);
			?>
			<div class="grid grid--2 mt-section" style="gap:0 48px">
				<?php
				foreach ( $medtrade_points as $medtrade_i => $medtrade_point ) {
					get_template_part(
						'template-parts/feature',
						null,
						array(
							'item'  => $medtrade_point,
							'delay' => medtrade_delay( $medtrade_i, 80, 2 ),
						)
					);
				}
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section" aria-labelledby="certs-title">
	<div class="container">
		<?php
		medtrade_section_head(
			array(
				'eyebrow' => medtrade_field( 'comp_eyebrow' ),
				'title'   => medtrade_field( 'comp_title' ),
				'id'      => 'certs-title',
			)
		);
		get_template_part(
			'template-parts/icon-list',
			null,
			array(
				'items' => medtrade_rows( 'comp_items' ),
				'cols'  => 3,
				'step'  => 80,
			)
		);
		?>
	</div>
</section>

<?php
medtrade_page_cta();
get_footer();
