<?php
/**
 * Home: what we do.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section section--alt" id="what-we-do" aria-labelledby="whatwedo-title">
	<div class="container">
		<?php
		medtrade_section_head(
			array(
				'eyebrow'  => medtrade_field( 'wwd_eyebrow' ),
				'title'    => medtrade_field( 'wwd_title' ),
				'id'       => 'whatwedo-title',
				'intro'    => medtrade_field( 'wwd_intro' ),
				'btn_text' => medtrade_field( 'wwd_btn_text' ),
				'btn_url'  => medtrade_field( 'wwd_btn_url' ),
			)
		);
		get_template_part( 'template-parts/business-grid', null, array( 'items' => medtrade_rows( 'wwd_items' ) ) );
		?>
	</div>
</section>
