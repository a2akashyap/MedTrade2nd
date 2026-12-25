<?php
/**
 * Site header.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_logo_light = medtrade_opt( 'logo_light' );
$medtrade_logo_dark  = medtrade_opt( 'logo_dark' );
$medtrade_cta_text   = medtrade_opt( 'header_cta_text' );
$medtrade_cta_url    = medtrade_url( medtrade_opt( 'header_cta_url' ) );
$medtrade_home_link  = is_front_page() ? '#top' : home_url( '/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
	<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'medtrade' ); ?></a>

	<header class="site-header">
		<div class="container site-header__inner">
			<a class="site-logo" href="<?php echo esc_url( $medtrade_home_link ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: site name. */ __( '%s home', 'medtrade' ), get_bloginfo( 'name' ) ) ); ?>">
				<?php if ( $medtrade_logo_light ) : ?>
					<img class="site-logo__img site-logo__img--light" src="<?php echo esc_url( $medtrade_logo_light ); ?>" alt="<?php echo esc_attr( medtrade_opt( 'company_name' ) ); ?>" width="177" height="43">
					<?php if ( $medtrade_logo_dark ) : ?>
						<img class="site-logo__img site-logo__img--dark" src="<?php echo esc_url( $medtrade_logo_dark ); ?>" alt="" aria-hidden="true" width="177" height="43">
					<?php endif; ?>
				<?php else : ?>
					<span class="wordmark"><?php bloginfo( 'name' ); ?></span>
				<?php endif; ?>
			</a>

			<nav class="nav" aria-label="<?php esc_attr_e( 'Primary', 'medtrade' ); ?>">
				<?php medtrade_menu( 'primary' ); ?>
			</nav>

			<div class="site-header__actions">
				<?php if ( $medtrade_cta_text && $medtrade_cta_url ) : ?>
					<a class="btn btn--sm btn--header" href="<?php echo esc_url( $medtrade_cta_url ); ?>"><?php echo esc_html( $medtrade_cta_text ); ?> <?php echo medtrade_icon( 'arrow-right', 'icon icon--nudge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
				<button class="icon-btn menu-toggle" type="button" aria-controls="mobile-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'medtrade' ); ?>">
					<span class="icon-open"><?php echo medtrade_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="icon-close"><?php echo medtrade_icon( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
			</div>
		</div>
		<nav class="mobile-nav" id="mobile-nav" aria-label="<?php esc_attr_e( 'Mobile', 'medtrade' ); ?>">
			<div class="mobile-nav__inner">
				<?php medtrade_mobile_menu(); ?>
			</div>
		</nav>
	</header>

	<main id="main">
