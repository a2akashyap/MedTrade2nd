<?php
/**
 * Home: who we are.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_image = medtrade_field( 'about_image' );
$medtrade_note  = medtrade_field( 'about_note' );
?>
<section class="section" id="about" aria-labelledby="about-title">
	<div class="container split">
		<div class="about-media reveal" data-reveal="left">
			<?php if ( $medtrade_image ) : ?>
				<div class="media media--portrait">
					<?php
					echo medtrade_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$medtrade_image,
						array(
							'width' => 1000,
							'alt'   => medtrade_field( 'about_image_alt' ),
							'attr'  => array(
								'width'  => 1000,
								'height' => 1250,
							),
						)
					);
					?>
				</div>
			<?php endif; ?>
			<?php if ( $medtrade_note ) : ?>
				<p class="float-note"><span class="icon-tile icon-tile--sm"><?php echo medtrade_icon( 'handshake' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php echo medtrade_inline( $medtrade_note ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
		</div>
		<div class="stack stack--lg reveal" data-reveal="right" data-delay="100">
			<?php
			medtrade_section_head(
				array(
					'eyebrow' => medtrade_field( 'about_eyebrow' ),
					'title'   => medtrade_field( 'about_title' ),
					'id'      => 'about-title',
					'intro'   => medtrade_field( 'about_intro' ),
					'reveal'  => false,
				)
			);
			echo medtrade_paragraphs( medtrade_field( 'about_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses in helper.
			?>
			<?php if ( medtrade_field( 'motto_text' ) ) : ?>
				<div class="motto">
					<span class="eyebrow"><?php echo medtrade_inline( medtrade_field( 'motto_label' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<p class="motto__text"><?php echo medtrade_inline( medtrade_field( 'motto_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				</div>
			<?php endif; ?>
			<?php if ( medtrade_field( 'about_link_text' ) && medtrade_field( 'about_link_url' ) ) : ?>
				<a class="link-arrow" href="<?php echo esc_url( medtrade_url( medtrade_field( 'about_link_url' ) ) ); ?>"><?php echo esc_html( medtrade_field( 'about_link_text' ) ); ?> <?php echo medtrade_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
