<?php
/**
 * Template Name: About
 * Template Post Type: page
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/page-hero' );

$medtrade_story_image = medtrade_field( 'story_image' );
$medtrade_levels      = medtrade_rows( 'org_levels' );
?>

<section class="section" aria-labelledby="story-title">
	<div class="container split split--top">
		<div class="stack reveal">
			<?php if ( medtrade_field( 'story_eyebrow' ) ) : ?>
				<span class="eyebrow"><?php echo medtrade_inline( medtrade_field( 'story_eyebrow' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
			<h2 class="section-head__title" id="story-title"><?php echo medtrade_inline( medtrade_field( 'story_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php echo medtrade_paragraphs( medtrade_field( 'story_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
		<?php if ( $medtrade_story_image ) : ?>
			<div class="media media--landscape reveal" data-delay="100">
				<?php
				echo medtrade_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					$medtrade_story_image,
					array(
						'width' => 1000,
						'alt'   => medtrade_field( 'story_image_alt' ),
						'attr'  => array(
							'width'  => 1000,
							'height' => 750,
						),
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section section--alt" aria-labelledby="success-title">
	<div class="container split split--top">
		<?php
		medtrade_section_head(
			array(
				'eyebrow' => medtrade_field( 'ach_eyebrow' ),
				'title'   => medtrade_field( 'ach_title' ),
				'id'      => 'success-title',
			)
		);
		?>
		<div class="stack reveal" data-delay="100">
			<?php echo medtrade_paragraphs( medtrade_field( 'ach_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>

<section class="section" aria-label="<?php esc_attr_e( 'Vision and mission', 'medtrade' ); ?>">
	<div class="container grid grid--2" style="gap:24px">
		<article class="vm-card vm-card--dark reveal">
			<span class="eyebrow"><?php echo medtrade_inline( medtrade_field( 'vision_eyebrow' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<h2 class="vm-card__title"><?php echo medtrade_inline( medtrade_field( 'vision_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<p style="font:var(--type-lead)"><?php echo medtrade_inline( medtrade_field( 'vision_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		</article>
		<article class="vm-card reveal" data-delay="100">
			<span class="eyebrow"><?php echo medtrade_inline( medtrade_field( 'mission_eyebrow' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<h2 class="vm-card__title"><?php echo medtrade_inline( medtrade_field( 'mission_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php echo medtrade_paragraphs( medtrade_field( 'mission_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</article>
	</div>
</section>

<section class="section section--alt" aria-labelledby="values-title">
	<div class="container">
		<?php
		medtrade_section_head(
			array(
				'eyebrow' => medtrade_field( 'values_eyebrow' ),
				'title'   => medtrade_field( 'values_title' ),
				'id'      => 'values-title',
				'center'  => true,
			)
		);
		get_template_part(
			'template-parts/icon-list',
			null,
			array(
				'items' => medtrade_rows( 'values_items' ),
				'cols'  => 3,
				'step'  => 80,
			)
		);
		?>
	</div>
</section>

<section class="section" aria-labelledby="org-title">
	<div class="container">
		<?php
		medtrade_section_head(
			array(
				'eyebrow' => medtrade_field( 'org_eyebrow' ),
				'title'   => medtrade_field( 'org_title' ),
				'id'      => 'org-title',
				'intro'   => medtrade_field( 'org_intro' ),
				'center'  => true,
			)
		);
		?>
		<?php if ( $medtrade_levels ) : ?>
			<div class="org mt-section reveal" role="list" aria-label="<?php esc_attr_e( 'Organisation structure', 'medtrade' ); ?>">
				<?php foreach ( $medtrade_levels as $medtrade_level ) : ?>
					<?php $medtrade_mod = in_array( $medtrade_level['style'], array( 'top', 'accent' ), true ) ? ' org__node--' . $medtrade_level['style'] : ''; ?>
					<div class="org__level" role="listitem">
						<?php foreach ( medtrade_split_lines( $medtrade_level['nodes'] ) as $medtrade_node ) : ?>
							<span class="org__node<?php echo esc_attr( $medtrade_mod ); ?>"><?php echo medtrade_inline( $medtrade_node ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
medtrade_page_cta();
get_footer();
