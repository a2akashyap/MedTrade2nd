<?php
/**
 * "Let's talk" call-to-action banner (content from the Customizer).
 *
 * $args['variant']: 'home' shows the address, the email address and the website;
 * the default shows an "Email us" button.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_variant = isset( $args['variant'] ) ? $args['variant'] : 'default';
$medtrade_id_attr = isset( $args['id'] ) ? $args['id'] : '';
$medtrade_email   = medtrade_opt( 'company_email' );
$medtrade_website = medtrade_opt( 'company_website' );
$medtrade_btn_url = medtrade_url( medtrade_opt( 'cta_btn_url' ) );
$medtrade_image   = medtrade_opt( 'cta_image' );

// Pages may override the heading and text; otherwise use the site-wide banner.
$medtrade_page_title = is_singular( 'page' ) ? medtrade_field( 'cta_title' ) : '';
$medtrade_page_intro = is_singular( 'page' ) ? medtrade_field( 'cta_intro' ) : '';
$medtrade_cta_title  = $medtrade_page_title ? $medtrade_page_title : medtrade_opt( 'cta_title' );
$medtrade_cta_intro  = $medtrade_page_title || $medtrade_page_intro ? $medtrade_page_intro : medtrade_opt( 'cta_intro' );
?>
<section class="section"<?php echo $medtrade_id_attr ? ' id="' . esc_attr( $medtrade_id_attr ) . '"' : ''; ?> aria-labelledby="cta-title">
	<div class="container">
		<div class="cta-banner reveal">
			<?php
			if ( $medtrade_image ) {
				echo medtrade_image( $medtrade_image, array( 'width' => 1600, 'attr' => array( 'class' => 'cta-banner__bg' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
			<div class="cta-banner__inner">
				<div class="cta-banner__text">
					<?php if ( medtrade_opt( 'cta_eyebrow' ) ) : ?>
						<span class="eyebrow"><?php echo esc_html( medtrade_opt( 'cta_eyebrow' ) ); ?></span>
					<?php endif; ?>
					<h2 class="cta-banner__title" id="cta-title"><?php echo medtrade_inline( $medtrade_cta_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<?php if ( $medtrade_cta_intro ) : ?>
						<p class="cta-banner__intro"><?php echo medtrade_inline( $medtrade_cta_intro ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
					<?php if ( 'home' === $medtrade_variant && medtrade_address_lines() ) : ?>
						<p class="hero__trust"><?php echo medtrade_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( implode( ', ', medtrade_address_lines() ) ); ?></p>
					<?php endif; ?>
				</div>
				<div class="btn-row">
					<?php if ( medtrade_opt( 'cta_btn_text' ) && $medtrade_btn_url ) : ?>
						<a class="btn btn--lg btn--inverse" href="<?php echo esc_url( $medtrade_btn_url ); ?>"><?php echo esc_html( medtrade_opt( 'cta_btn_text' ) ); ?> <?php echo medtrade_icon( 'arrow-right', 'icon icon--nudge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php endif; ?>
					<?php if ( $medtrade_email ) : ?>
						<a class="btn btn--lg btn--outline-inverse" href="mailto:<?php echo esc_attr( antispambot( $medtrade_email ) ); ?>"><?php echo medtrade_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo 'home' === $medtrade_variant ? esc_html( antispambot( $medtrade_email ) ) : esc_html( medtrade_opt( 'cta_email_text' ) ); ?></a>
					<?php endif; ?>
					<?php if ( 'home' === $medtrade_variant && $medtrade_website ) : ?>
						<a class="btn btn--lg btn--outline-inverse" href="<?php echo esc_url( $medtrade_website ); ?>" rel="noopener"><?php echo medtrade_icon( 'globe' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( preg_replace( '#^https?://(www\.)?#', '', untrailingslashit( $medtrade_website ) ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
