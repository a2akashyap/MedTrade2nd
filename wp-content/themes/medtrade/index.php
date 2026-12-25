<?php
/**
 * Fallback template: blog index, archives and search results.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();

$medtrade_hero_image = 'stock:diagnostic-imaging';

if ( is_search() ) {
	/* translators: %s: search query. */
	$medtrade_title = sprintf( __( 'Search results for “%s”', 'medtrade' ), get_search_query() );
	$medtrade_intro = '';
	$medtrade_brow  = __( 'Search', 'medtrade' );
} elseif ( is_archive() ) {
	$medtrade_title = wp_strip_all_tags( get_the_archive_title() );
	$medtrade_intro = wp_strip_all_tags( get_the_archive_description() );
	$medtrade_brow  = __( 'Archive', 'medtrade' );
} else {
	$medtrade_blog  = (int) get_option( 'page_for_posts' );
	$medtrade_title = $medtrade_blog ? get_the_title( $medtrade_blog ) : __( 'News', 'medtrade' );
	$medtrade_intro = $medtrade_blog ? medtrade_field( 'hero_intro', $medtrade_blog ) : '';
	$medtrade_brow  = $medtrade_blog ? medtrade_field( 'hero_eyebrow', $medtrade_blog ) : '';
	if ( $medtrade_blog ) {
		$medtrade_hero_image = medtrade_hero_image_src( $medtrade_blog, $medtrade_hero_image );
	}
}

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'eyebrow' => $medtrade_brow,
		'title'   => esc_html( $medtrade_title ),
		'intro'   => $medtrade_intro,
		'image'   => $medtrade_hero_image,
	)
);
?>
<section class="section">
	<div class="container">
		<?php if ( is_search() ) : ?>
			<div class="search-bar reveal"><?php get_search_form(); ?></div>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3<?php echo is_search() ? ' mt-section' : ''; ?>">
				<?php
				$medtrade_i = 0;
				while ( have_posts() ) :
					the_post();
					?>
					<a <?php post_class( 'service-card reveal' ); ?> data-delay="<?php echo esc_attr( medtrade_delay( $medtrade_i++, 90, 3 ) ); ?>" href="<?php the_permalink(); ?>">
						<?php if ( 'post' === get_post_type() ) : ?>
							<span class="eyebrow"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></span>
						<?php elseif ( 'solution' === get_post_type() ) : ?>
							<span class="icon-tile"><?php echo medtrade_icon( medtrade_field( 'icon', get_the_ID() ), 'icon icon--lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php endif; ?>
						<h2 class="service-card__title"><?php the_title(); ?></h2>
						<p class="service-card__text"><?php echo esc_html( wp_trim_words( 'solution' === get_post_type() ? medtrade_field( 'summary', get_the_ID() ) : get_the_excerpt(), 24 ) ); ?></p>
						<span class="link-arrow"><?php esc_html_e( 'Read more', 'medtrade' ); ?> <?php echo medtrade_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
				<?php endwhile; ?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => esc_html__( 'Previous', 'medtrade' ),
					'next_text' => esc_html__( 'Next', 'medtrade' ),
				)
			);
			?>
		<?php else : ?>
			<div class="container--narrow prose">
				<p><?php echo is_search() ? esc_html__( 'Nothing matched your search. Try different words.', 'medtrade' ) : esc_html__( 'Nothing has been published here yet.', 'medtrade' ); ?></p>
				<?php
				if ( ! is_search() ) {
					get_search_form();
				}
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
