<?php
/**
 * Single solution: hero, body content from the editor and an enquiry sidebar.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$medtrade_id      = get_the_ID();
	$medtrade_image   = medtrade_solution_image( $medtrade_id );
	$medtrade_title   = medtrade_plain_title( $medtrade_id );
	$medtrade_sidebar = medtrade_field( 'sidebar_title', $medtrade_id );
	if ( '' === $medtrade_sidebar ) {
		/* translators: %s: solution name in lower case. */
		$medtrade_sidebar = sprintf( __( 'Talk to us about %s', 'medtrade' ), function_exists( 'mb_strtolower' ) ? mb_strtolower( $medtrade_title ) : strtolower( $medtrade_title ) );
	}
	$medtrade_contact = medtrade_url( medtrade_opt( 'cta_btn_url' ) );

	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => medtrade_field( 'hero_eyebrow', $medtrade_id ),
			'title'   => esc_html( get_the_title() ),
			'intro'   => medtrade_field( 'summary', $medtrade_id ),
			'image'   => $medtrade_image,
		)
	);
	?>
	<section class="section" aria-label="<?php esc_attr_e( 'Solution details', 'medtrade' ); ?>">
		<div class="container split split--wide-left split--top">
			<article class="prose reveal entry-content">
				<?php if ( $medtrade_image ) : ?>
					<div class="media media--wide">
						<?php
						echo medtrade_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							$medtrade_image,
							array(
								'width'   => 1200,
								'alt'     => medtrade_field( 'image_alt', $medtrade_id ),
								'use_alt' => true,
								'attr'  => array(
									'width'  => 1200,
									'height' => 750,
								),
							)
						);
						?>
					</div>
				<?php endif; ?>
				<?php the_content(); ?>
			</article>
			<aside class="reveal" data-delay="100">
				<div class="sidebar-card">
					<h2 class="sidebar-card__title"><?php echo medtrade_inline( $medtrade_sidebar ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<?php if ( medtrade_field( 'sidebar_text', $medtrade_id ) ) : ?>
						<p><?php echo medtrade_inline( medtrade_field( 'sidebar_text', $medtrade_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
					<?php if ( $medtrade_contact ) : ?>
						<a class="btn btn--accent" href="<?php echo esc_url( $medtrade_contact ); ?>"><?php echo esc_html( medtrade_opt( 'cta_btn_text' ) ); ?> <?php echo medtrade_icon( 'arrow-right', 'icon icon--nudge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php endif; ?>
					<?php
					$medtrade_others = array_filter(
						medtrade_get_solutions(),
						static function ( $s ) use ( $medtrade_id ) {
							return (int) $s->ID !== (int) $medtrade_id;
						}
					);
					?>
					<?php if ( $medtrade_others ) : ?>
						<ul class="sidebar-card__links" aria-label="<?php esc_attr_e( 'Other solutions', 'medtrade' ); ?>">
							<?php foreach ( $medtrade_others as $medtrade_other ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $medtrade_other ) ); ?>"><?php echo esc_html( get_the_title( $medtrade_other ) ); ?> <?php echo medtrade_icon( 'arrow-right', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/cta-banner' );
get_footer();
