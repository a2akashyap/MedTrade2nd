<?php
/**
 * Template Name: Partnerships
 * Template Post Type: page
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/page-hero' );

$medtrade_partners = medtrade_rows( 'partners_items' );
?>

<?php if ( $medtrade_partners ) : ?>
	<section class="section" aria-label="<?php esc_attr_e( 'Our partners', 'medtrade' ); ?>">
		<div class="container grid grid--2" style="gap:24px">
			<?php
			foreach ( $medtrade_partners as $medtrade_i => $medtrade_partner ) {
				get_template_part(
					'template-parts/partner-card',
					null,
					array(
						'item'    => $medtrade_partner,
						'feature' => 0 === $medtrade_i,
						'heading' => 'h2',
						'delay'   => ( $medtrade_i > 0 && 0 === $medtrade_i % 2 ) ? 100 : null,
					)
				);
			}
			?>
		</div>
	</section>
<?php endif; ?>

<?php
medtrade_page_cta();
get_footer();
