<?php
/**
 * Single blog post.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => get_the_date(),
			'title'   => esc_html( get_the_title() ),
			'intro'   => has_excerpt() ? get_the_excerpt() : '',
			'image'   => has_post_thumbnail() ? (int) get_post_thumbnail_id() : 'stock:diagnostic-imaging',
		)
	);
	?>
	<section class="section">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'container container--narrow prose entry-content' ); ?>>
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'medtrade' ) . '">',
					'after'  => '</nav>',
				)
			);
			?>
			<?php if ( has_category() || has_tag() ) : ?>
				<p class="post-meta">
					<?php
					the_category( ', ' );
					the_tags( has_category() ? ' · ' : '', ', ' );
					?>
				</p>
			<?php endif; ?>
		</article>
	</section>

	<div class="container container--narrow">
		<?php
		the_post_navigation(
			array(
				'prev_text' => '<span class="eyebrow">' . esc_html__( 'Previous', 'medtrade' ) . '</span> %title',
				'next_text' => '<span class="eyebrow">' . esc_html__( 'Next', 'medtrade' ) . '</span> %title',
			)
		);
		?>
	</div>

	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<section class="section"><div class="container container--narrow">';
		comments_template();
		echo '</div></section>';
	}
endwhile;

get_template_part( 'template-parts/cta-banner' );
get_footer();
