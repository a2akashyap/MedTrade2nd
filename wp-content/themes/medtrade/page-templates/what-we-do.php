<?php
/**
 * Template Name: What we do
 * Template Post Type: page
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/page-hero' );

$medtrade_brands = medtrade_rows( 'brands_items' );
?>

<section class="section" aria-labelledby="lines-title">
	<div class="container">
		<?php
		medtrade_section_head(
			array(
				'eyebrow' => medtrade_field( 'lines_eyebrow' ),
				'title'   => medtrade_field( 'lines_title' ),
				'id'      => 'lines-title',
			)
		);
		get_template_part( 'template-parts/business-grid', null, array( 'items' => medtrade_rows( 'lines_items' ) ) );
		?>
	</div>
</section>

<?php if ( $medtrade_brands || medtrade_field( 'brands_title' ) ) : ?>
	<section class="section section--alt" aria-labelledby="brands-title">
		<div class="container split">
			<?php
			medtrade_section_head(
				array(
					'eyebrow' => medtrade_field( 'brands_eyebrow' ),
					'title'   => medtrade_field( 'brands_title' ),
					'id'      => 'brands-title',
					'intro'   => medtrade_field( 'brands_intro' ),
				)
			);
			?>
			<div class="brand-row reveal" data-delay="100">
				<?php foreach ( $medtrade_brands as $medtrade_brand ) : ?>
					<p class="brand-name"><?php echo medtrade_inline( $medtrade_brand['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php if ( $medtrade_brand['sub'] ) : ?><small><?php echo medtrade_inline( $medtrade_brand['sub'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></small><?php endif; ?></p>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section" aria-labelledby="portfolio-title">
	<div class="container">
		<?php
		medtrade_section_head(
			array(
				'eyebrow' => medtrade_field( 'portfolio_eyebrow' ),
				'title'   => medtrade_field( 'portfolio_title' ),
				'id'      => 'portfolio-title',
				'intro'   => medtrade_field( 'portfolio_intro' ),
			)
		);
		get_template_part(
			'template-parts/icon-list',
			null,
			array(
				'items' => medtrade_rows( 'portfolio_items' ),
				'cols'  => 4,
				'step'  => 60,
			)
		);
		?>
	</div>
</section>

<?php if ( medtrade_field( 'highlight_title' ) ) : ?>
	<section class="section section--flush-top" aria-labelledby="incontinence-title">
		<div class="container">
			<div class="vm-card reveal" style="grid-template-columns:auto 1fr;align-items:center;gap:24px">
				<span class="icon-tile"><?php echo medtrade_icon( medtrade_field( 'highlight_icon' ), 'icon icon--lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div>
					<h2 class="vm-card__title" id="incontinence-title"><?php echo medtrade_inline( medtrade_field( 'highlight_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<?php if ( medtrade_field( 'highlight_text' ) ) : ?>
						<p><?php echo medtrade_inline( medtrade_field( 'highlight_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
medtrade_page_cta();
get_footer();
