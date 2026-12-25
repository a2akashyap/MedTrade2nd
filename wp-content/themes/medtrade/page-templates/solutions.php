<?php
/**
 * Template Name: Solutions overview
 * Template Post Type: page
 *
 * Lists every published Solution as a card.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/page-hero' );

$medtrade_solutions = medtrade_get_solutions();
$medtrade_more      = medtrade_field( 'grid_link_text' );
?>

<section class="section" aria-label="<?php esc_attr_e( 'Solution areas', 'medtrade' ); ?>">
	<div class="container">
		<?php if ( $medtrade_solutions ) : ?>
			<div class="grid grid--3">
				<?php foreach ( $medtrade_solutions as $medtrade_i => $medtrade_s ) : ?>
					<a class="service-card reveal" data-delay="<?php echo esc_attr( medtrade_delay( $medtrade_i, 90, 3 ) ); ?>" href="<?php echo esc_url( get_permalink( $medtrade_s ) ); ?>">
						<span class="icon-tile"><?php echo medtrade_icon( medtrade_field( 'icon', $medtrade_s->ID ), 'icon icon--lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h2 class="service-card__title"><?php echo esc_html( get_the_title( $medtrade_s ) ); ?></h2>
						<p class="service-card__text"><?php echo medtrade_inline( medtrade_field( 'summary', $medtrade_s->ID ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
						<?php if ( $medtrade_more ) : ?>
							<span class="link-arrow"><?php echo esc_html( $medtrade_more ); ?> <?php echo medtrade_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php endif; ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No solutions have been published yet.', 'medtrade' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
if ( '0' !== (string) medtrade_field( 'show_process' ) ) {
	get_template_part( 'template-parts/process' );
}
medtrade_page_cta();
get_footer();
