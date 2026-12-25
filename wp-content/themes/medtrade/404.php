<?php
/**
 * 404: page not found.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page-hero" style="min-height:70vh;display:flex;align-items:center">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Error 404', 'medtrade' ); ?></span>
		<h1 class="page-hero__title"><?php esc_html_e( 'We couldn’t find that page', 'medtrade' ); ?></h1>
		<p class="page-hero__intro"><?php esc_html_e( 'The link may be out of date. Try one of these instead.', 'medtrade' ); ?></p>
		<div class="btn-row">
			<a class="btn btn--inverse" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'medtrade' ); ?> <?php echo medtrade_icon( 'arrow-right', 'icon icon--nudge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a class="btn btn--outline-inverse" href="<?php echo esc_url( medtrade_page_url( 'solutions' ) ); ?>"><?php esc_html_e( 'View solutions', 'medtrade' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
