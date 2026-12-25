<?php
/**
 * Home: solutions carousel (one slide per published Solution).
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_solutions = medtrade_get_solutions();
if ( ! $medtrade_solutions ) {
	return;
}
$medtrade_total    = count( $medtrade_solutions );
$medtrade_autoplay = absint( medtrade_field( 'sol_autoplay' ) );
$medtrade_pad      = static function ( $n ) {
	return str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
};
?>
<section class="section sc-section" id="solutions" aria-labelledby="solutions-title">
	<div class="container">
		<?php
		medtrade_section_head(
			array(
				'eyebrow'  => medtrade_field( 'sol_eyebrow' ),
				'title'    => medtrade_field( 'sol_title' ),
				'id'       => 'solutions-title',
				'intro'    => medtrade_field( 'sol_intro' ),
				'btn_text' => medtrade_field( 'sol_btn_text' ),
				'btn_url'  => medtrade_field( 'sol_btn_url' ),
			)
		);
		?>
		<div class="sc mt-section" data-autoplay="<?php echo esc_attr( $medtrade_autoplay ? $medtrade_autoplay : 6000 ); ?>" role="region" aria-roledescription="carousel" aria-label="<?php echo esc_attr( wp_strip_all_tags( medtrade_field( 'sol_eyebrow' ) ) ); ?>">
			<div class="sc__info reveal" data-reveal="left" data-delay="100">
				<p class="sc__count" aria-hidden="true"><span class="sc__current">01</span><span>/ <?php echo esc_html( $medtrade_pad( $medtrade_total ) ); ?></span></p>
				<div class="sc__texts" aria-live="off">
					<?php foreach ( $medtrade_solutions as $medtrade_i => $medtrade_s ) : ?>
						<?php $medtrade_chips = medtrade_lines( 'chips', $medtrade_s->ID ); ?>
						<div class="sc__text<?php echo 0 === $medtrade_i ? ' is-active' : ''; ?>">
							<span class="icon-tile"><?php echo medtrade_icon( medtrade_field( 'icon', $medtrade_s->ID ), 'icon icon--lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3 class="sc__title"><?php echo esc_html( get_the_title( $medtrade_s ) ); ?></h3>
							<p class="sc__desc"><?php echo medtrade_inline( medtrade_field( 'summary', $medtrade_s->ID ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							<?php if ( $medtrade_chips ) : ?>
								<ul class="chips" aria-label="<?php esc_attr_e( 'Highlights', 'medtrade' ); ?>">
									<?php foreach ( $medtrade_chips as $medtrade_chip ) : ?>
										<li class="chip"><?php echo medtrade_inline( $medtrade_chip ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<a class="link-arrow" href="<?php echo esc_url( get_permalink( $medtrade_s ) ); ?>"><?php esc_html_e( 'View solution', 'medtrade' ); ?> <?php echo medtrade_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="sc__controls">
					<div class="sc__arrows">
						<button class="sc__btn sc__btn--prev" type="button" aria-label="<?php esc_attr_e( 'Previous solution', 'medtrade' ); ?>"><?php echo medtrade_icon( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						<button class="sc__btn sc__btn--next" type="button" aria-label="<?php esc_attr_e( 'Next solution', 'medtrade' ); ?>"><?php echo medtrade_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
					</div>
					<ul class="sc__dots" aria-label="<?php esc_attr_e( 'Choose a solution', 'medtrade' ); ?>">
						<?php foreach ( $medtrade_solutions as $medtrade_i => $medtrade_s ) : ?>
							<li><button class="sc__dot" type="button" aria-label="<?php echo esc_attr( medtrade_plain_title( $medtrade_s->ID ) ); ?>"<?php echo 0 === $medtrade_i ? ' aria-current="true"' : ''; ?>></button></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="sc__bottom">
					<button class="sc__btn sc__btn--toggle" type="button" aria-label="<?php esc_attr_e( 'Pause slideshow', 'medtrade' ); ?>"><span class="icon-pause"><?php echo medtrade_icon( 'pause' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="icon-play"><?php echo medtrade_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></button>
					<div class="sc__progress" aria-hidden="true"><span></span></div>
				</div>
			</div>
			<div class="sc__viewport reveal" data-reveal="right">
				<ul class="sc__track">
					<?php foreach ( $medtrade_solutions as $medtrade_i => $medtrade_s ) : ?>
						<?php
						$medtrade_label = sprintf(
							/* translators: 1: slide number, 2: total, 3: solution title. */
							__( '%1$d of %2$d: %3$s', 'medtrade' ),
							$medtrade_i + 1,
							$medtrade_total,
							medtrade_plain_title( $medtrade_s->ID )
						);
						$medtrade_tag   = medtrade_field( 'tag', $medtrade_s->ID );
						?>
						<li class="sc__slide<?php echo 0 === $medtrade_i ? ' is-active' : ''; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( $medtrade_label ); ?>">
							<?php
							echo medtrade_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								medtrade_solution_image( $medtrade_s->ID ),
								array(
									'width' => 1200,
									'attr'  => array(
										'loading'   => $medtrade_i < 3 ? 'eager' : 'lazy',
										'draggable' => 'false',
									),
								)
							);
							?>
							<span class="sc__num" aria-hidden="true"><?php echo esc_html( $medtrade_pad( $medtrade_i + 1 ) ); ?></span>
							<span class="sc__badge" aria-hidden="true"><?php echo medtrade_icon( medtrade_field( 'icon', $medtrade_s->ID ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<div class="sc__cap"><span class="sc__cap-title"><?php echo esc_html( get_the_title( $medtrade_s ) ); ?></span><?php if ( $medtrade_tag ) : ?><span class="sc__cap-tag"><?php echo esc_html( $medtrade_tag ); ?></span><?php endif; ?></div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>
