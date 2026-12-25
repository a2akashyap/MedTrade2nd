<?php
/**
 * Default page template: page hero + block editor content (legal pages and any new page).
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'image_fallback' => 'stock:diagnostic-imaging' ) );
	?>
	<section class="section">
		<div class="container container--narrow prose entry-content">
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'medtrade' ) . '">',
					'after'  => '</nav>',
				)
			);
			?>
		</div>
	</section>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<section class="section section--flush-top"><div class="container container--narrow">';
		comments_template();
		echo '</div></section>';
	}
endwhile;

medtrade_page_cta();
get_footer();
