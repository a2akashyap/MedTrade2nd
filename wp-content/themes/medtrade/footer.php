<?php
/**
 * Site footer.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_email   = medtrade_opt( 'company_email' );
$medtrade_phone   = medtrade_opt( 'company_phone' );
$medtrade_website = medtrade_opt( 'company_website' );
$medtrade_address = medtrade_address_lines();
$medtrade_tagline = medtrade_opt( 'footer_tagline' );
$medtrade_motto   = medtrade_opt( 'footer_motto' );
?>
	</main>

	<footer class="site-footer">
		<div class="container site-footer__grid">
			<div class="site-footer__brand">
				<?php $medtrade_footer_logo = medtrade_opt( 'logo_light' ); ?>
				<a class="<?php echo $medtrade_footer_logo ? 'site-footer__logo' : 'wordmark wordmark--inverse'; ?>" href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: site name. */ __( '%s home', 'medtrade' ), get_bloginfo( 'name' ) ) ); ?>">
					<?php if ( $medtrade_footer_logo ) : ?>
						<img src="<?php echo esc_url( $medtrade_footer_logo ); ?>" alt="<?php echo esc_attr( medtrade_opt( 'company_name' ) ); ?>" width="177" height="43" loading="lazy">
					<?php else : ?>
						<?php bloginfo( 'name' ); ?>
					<?php endif; ?>
				</a>
				<?php if ( $medtrade_tagline ) : ?>
					<p><?php echo esc_html( $medtrade_tagline ); ?></p>
				<?php endif; ?>
				<?php if ( $medtrade_motto ) : ?>
					<p><em><?php echo esc_html( $medtrade_motto ); ?></em></p>
				<?php endif; ?>
			</div>

			<nav aria-labelledby="footer-company">
				<h2 class="site-footer__heading" id="footer-company"><?php esc_html_e( 'Company', 'medtrade' ); ?></h2>
				<?php medtrade_menu( 'footer_company' ); ?>
			</nav>

			<nav aria-labelledby="footer-solutions">
				<h2 class="site-footer__heading" id="footer-solutions"><?php esc_html_e( 'Solutions', 'medtrade' ); ?></h2>
				<?php medtrade_menu( 'footer_solutions' ); ?>
			</nav>

			<div>
				<h2 class="site-footer__heading"><?php esc_html_e( 'Contact', 'medtrade' ); ?></h2>
				<address>
					<ul class="site-footer__contact">
						<?php if ( $medtrade_address ) : ?>
							<li><?php echo medtrade_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( medtrade_opt( 'company_name' ) ); ?><?php foreach ( $medtrade_address as $medtrade_line ) : ?><br><?php echo esc_html( $medtrade_line ); ?><?php endforeach; ?></span></li>
						<?php endif; ?>
						<?php if ( $medtrade_phone ) : ?>
							<li><?php echo medtrade_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="<?php echo esc_url( medtrade_tel( $medtrade_phone ) ); ?>"><?php echo esc_html( $medtrade_phone ); ?></a></li>
						<?php endif; ?>
						<?php if ( $medtrade_email ) : ?>
							<li><?php echo medtrade_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="mailto:<?php echo esc_attr( antispambot( $medtrade_email ) ); ?>"><?php echo esc_html( antispambot( $medtrade_email ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( $medtrade_website ) : ?>
							<li><?php echo medtrade_icon( 'globe' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="<?php echo esc_url( $medtrade_website ); ?>"><?php echo esc_html( preg_replace( '#^https?://#', '', untrailingslashit( $medtrade_website ) ) ); ?></a></li>
						<?php endif; ?>
					</ul>
				</address>
			</div>
		</div>

		<div class="container site-footer__bottom">
			<p>&copy; <span class="js-year"><?php echo esc_html( wp_date( 'Y' ) ); ?></span> <?php echo esc_html( medtrade_opt( 'footer_copyright' ) ); ?></p>
			<?php medtrade_menu( 'footer_legal' ); ?>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
