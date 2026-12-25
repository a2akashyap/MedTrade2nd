<?php
/**
 * Home: hero.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_id    = get_queried_object_id();
$medtrade_image = medtrade_hero_image_src( $medtrade_id );
$medtrade_cards = medtrade_rows( 'hero_cards' );
$medtrade_btns  = array(
	array( medtrade_field( 'hero_btn1_text' ), medtrade_field( 'hero_btn1_url' ), 'btn btn--lg btn--inverse', true ),
	array( medtrade_field( 'hero_btn2_text' ), medtrade_field( 'hero_btn2_url' ), 'btn btn--lg btn--outline-inverse', false ),
);
?>
<section class="hero" id="top" aria-labelledby="hero-title">
	<div class="hero__media" data-parallax="0.25">
		<?php
		echo medtrade_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			$medtrade_image,
			array(
				'size'  => 'medtrade-hero',
				'width' => 2000,
				'attr'  => array(
					'class'         => 'hero__bg',
					'fetchpriority' => 'high',
					'loading'       => 'eager',
				),
			)
		);
		?>
	</div>
	<div class="hero__glow" aria-hidden="true"></div>
	<div class="container hero__grid">
		<div class="hero__content">
			<?php if ( medtrade_field( 'hero_badge' ) ) : ?>
				<span class="badge badge--inverse reveal"><span class="hero-pulse" aria-hidden="true"></span> <?php echo medtrade_inline( medtrade_field( 'hero_badge' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
			<h1 class="hero__title reveal" id="hero-title" data-delay="100"><?php echo medtrade_inline( medtrade_field( 'hero_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
			<?php if ( medtrade_field( 'hero_lead' ) ) : ?>
				<p class="hero__lead reveal" data-delay="450"><?php echo medtrade_inline( medtrade_field( 'hero_lead' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
			<div class="btn-row reveal" data-delay="550">
				<?php foreach ( $medtrade_btns as $medtrade_btn ) : ?>
					<?php if ( $medtrade_btn[0] && $medtrade_btn[1] ) : ?>
						<a class="<?php echo esc_attr( $medtrade_btn[2] ); ?>" href="<?php echo esc_url( medtrade_url( $medtrade_btn[1] ) ); ?>"><?php echo esc_html( $medtrade_btn[0] ); ?><?php echo $medtrade_btn[3] ? ' ' . medtrade_icon( 'arrow-right', 'icon icon--nudge' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<?php if ( medtrade_field( 'hero_trust' ) ) : ?>
				<p class="hero__trust reveal" data-delay="650"><?php echo medtrade_icon( 'shield-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo medtrade_inline( medtrade_field( 'hero_trust' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $medtrade_cards ) : ?>
			<div class="hero__cards" aria-label="<?php esc_attr_e( 'Highlights', 'medtrade' ); ?>">
				<?php foreach ( $medtrade_cards as $medtrade_i => $medtrade_card ) : ?>
					<?php $medtrade_tag = $medtrade_card['url'] ? 'a' : 'div'; ?>
					<<?php echo $medtrade_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="hero-card reveal" data-reveal="right" data-delay="<?php echo esc_attr( 500 + $medtrade_i * 150 ); ?>"<?php echo $medtrade_card['url'] ? ' href="' . esc_url( medtrade_url( $medtrade_card['url'] ) ) . '"' : ''; ?>>
						<span class="icon-tile icon-tile--sm"><?php echo medtrade_icon( $medtrade_card['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><span class="hero-card__title"><?php echo medtrade_inline( $medtrade_card['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="hero-card__text"><?php echo medtrade_inline( $medtrade_card['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></span>
					</<?php echo $medtrade_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<a class="hero__scroll" href="#about"><?php esc_html_e( 'Scroll', 'medtrade' ); ?> <?php echo medtrade_icon( 'arrow-down', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
</section>
