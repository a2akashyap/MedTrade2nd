<?php
/**
 * Search form.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

$medtrade_search_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $medtrade_search_id ); ?>"><?php esc_html_e( 'Search for:', 'medtrade' ); ?></label>
	<div class="field__control">
		<?php echo medtrade_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<input type="search" class="input" id="<?php echo esc_attr( $medtrade_search_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search the site', 'medtrade' ); ?>">
	</div>
	<button type="submit" class="btn btn--accent"><?php esc_html_e( 'Search', 'medtrade' ); ?></button>
</form>
