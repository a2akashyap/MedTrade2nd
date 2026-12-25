<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * Contact details (from the Customizer), the enquiry form and a map.
 *
 * @package Medtrade
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/page-hero' );

$medtrade_address   = medtrade_address_lines();
$medtrade_email     = medtrade_opt( 'company_email' );
$medtrade_phone     = medtrade_opt( 'company_phone' );
$medtrade_website   = medtrade_opt( 'company_website' );
$medtrade_map       = medtrade_field( 'map_query' );
$medtrade_sent      = isset( $_GET['enquiry'] ) && 'sent' === $_GET['enquiry']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$medtrade_error     = medtrade_enquiry_error_message();
$medtrade_topics    = medtrade_lines( 'form_topics' );
$medtrade_privacy   = get_privacy_policy_url() ? get_privacy_policy_url() : medtrade_page_url( 'privacy' );
$medtrade_consent   = str_replace( '{privacy_url}', esc_url( $medtrade_privacy ), medtrade_field( 'form_consent' ) );
$medtrade_solutions = '1' === (string) medtrade_field( 'form_solutions' ) ? medtrade_get_solutions() : array();
?>

<section class="section" aria-label="<?php esc_attr_e( 'Contact details and enquiry form', 'medtrade' ); ?>">
	<div class="container split split--top">
		<div class="stack stack--lg reveal">
			<?php if ( medtrade_field( 'details_eyebrow' ) ) : ?>
				<span class="eyebrow"><?php echo medtrade_inline( medtrade_field( 'details_eyebrow' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
			<h2 class="section-head__title"><?php echo medtrade_inline( medtrade_field( 'details_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<address class="stack">
				<?php if ( $medtrade_address ) : ?>
					<div class="contact-item">
						<span class="icon-tile icon-tile--sm"><?php echo medtrade_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div><p class="contact-item__label"><?php esc_html_e( 'Office', 'medtrade' ); ?></p><p class="contact-item__value"><?php echo implode( '<br>', array_map( 'esc_html', $medtrade_address ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></div>
					</div>
				<?php endif; ?>
				<?php if ( $medtrade_email ) : ?>
					<div class="contact-item">
						<span class="icon-tile icon-tile--sm"><?php echo medtrade_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div><p class="contact-item__label"><?php esc_html_e( 'Email', 'medtrade' ); ?></p><p class="contact-item__value"><a href="mailto:<?php echo esc_attr( antispambot( $medtrade_email ) ); ?>"><?php echo esc_html( antispambot( $medtrade_email ) ); ?></a></p></div>
					</div>
				<?php endif; ?>
				<?php if ( $medtrade_phone ) : ?>
					<div class="contact-item">
						<span class="icon-tile icon-tile--sm"><?php echo medtrade_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div><p class="contact-item__label"><?php esc_html_e( 'Phone', 'medtrade' ); ?></p><p class="contact-item__value"><a href="<?php echo esc_url( medtrade_tel( $medtrade_phone ) ); ?>"><?php echo esc_html( $medtrade_phone ); ?></a></p></div>
					</div>
				<?php endif; ?>
				<?php if ( $medtrade_website ) : ?>
					<div class="contact-item">
						<span class="icon-tile icon-tile--sm"><?php echo medtrade_icon( 'globe' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div><p class="contact-item__label"><?php esc_html_e( 'Website', 'medtrade' ); ?></p><p class="contact-item__value"><a href="<?php echo esc_url( $medtrade_website ); ?>"><?php echo esc_html( preg_replace( '#^https?://#', '', untrailingslashit( $medtrade_website ) ) ); ?></a></p></div>
					</div>
				<?php endif; ?>
			</address>
		</div>

		<div class="form-card reveal<?php echo $medtrade_sent ? ' is-sent' : ''; ?>" id="enquiry" data-delay="100">
			<form class="form js-validate" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate aria-label="<?php esc_attr_e( 'Enquiry form', 'medtrade' ); ?>">
				<input type="hidden" name="action" value="medtrade_enquiry">
				<?php wp_nonce_field( 'medtrade_enquiry', 'medtrade_enquiry_nonce' ); ?>
				<div class="visually-hidden" aria-hidden="true">
					<label for="company_website"><?php esc_html_e( 'Leave this field empty', 'medtrade' ); ?></label>
					<input type="text" id="company_website" name="company_website" tabindex="-1" autocomplete="off">
				</div>

				<p class="form-alert" role="alert"<?php echo $medtrade_error ? '' : ' hidden'; ?>><?php echo esc_html( $medtrade_error ); ?></p>

				<div class="grid grid--2">
					<div class="field">
						<label class="field__label" for="name"><?php esc_html_e( 'Full name', 'medtrade' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<input class="input" id="name" name="name" type="text" autocomplete="name" required maxlength="200" placeholder="<?php esc_attr_e( 'Your name', 'medtrade' ); ?>">
						<p class="field__error"><?php esc_html_e( 'Please enter your name.', 'medtrade' ); ?></p>
					</div>
					<div class="field">
						<label class="field__label" for="organisation"><?php esc_html_e( 'Organisation', 'medtrade' ); ?></label>
						<input class="input" id="organisation" name="organisation" type="text" autocomplete="organization" maxlength="200" placeholder="<?php esc_attr_e( 'Hospital, clinic or company', 'medtrade' ); ?>">
					</div>
				</div>
				<div class="grid grid--2">
					<div class="field">
						<label class="field__label" for="email"><?php esc_html_e( 'Email', 'medtrade' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<div class="field__control"><?php echo medtrade_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input class="input" id="email" name="email" type="email" autocomplete="email" required maxlength="200" placeholder="<?php esc_attr_e( 'you@organisation.com', 'medtrade' ); ?>"></div>
						<p class="field__error"><?php esc_html_e( 'Please enter a valid email address.', 'medtrade' ); ?></p>
					</div>
					<div class="field">
						<label class="field__label" for="phone"><?php esc_html_e( 'Phone', 'medtrade' ); ?></label>
						<div class="field__control"><?php echo medtrade_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input class="input" id="phone" name="phone" type="tel" autocomplete="tel" maxlength="50" placeholder="<?php esc_attr_e( 'Optional', 'medtrade' ); ?>"></div>
					</div>
				</div>
				<?php if ( $medtrade_solutions || $medtrade_topics ) : ?>
					<div class="field">
						<label class="field__label" for="interest"><?php esc_html_e( 'Enquiry about', 'medtrade' ); ?></label>
						<select class="select" id="interest" name="interest">
							<option value=""><?php esc_html_e( 'Choose one', 'medtrade' ); ?></option>
							<?php if ( $medtrade_solutions ) : ?>
								<optgroup label="<?php esc_attr_e( 'Solutions', 'medtrade' ); ?>">
									<?php foreach ( $medtrade_solutions as $medtrade_s ) : ?>
										<option><?php echo esc_html( medtrade_plain_title( $medtrade_s->ID ) ); ?></option>
									<?php endforeach; ?>
								</optgroup>
							<?php endif; ?>
							<?php if ( $medtrade_topics ) : ?>
								<optgroup label="<?php esc_attr_e( 'Business', 'medtrade' ); ?>">
									<?php foreach ( $medtrade_topics as $medtrade_topic ) : ?>
										<option><?php echo esc_html( wp_strip_all_tags( $medtrade_topic ) ); ?></option>
									<?php endforeach; ?>
								</optgroup>
							<?php endif; ?>
						</select>
					</div>
				<?php endif; ?>
				<div class="field">
					<label class="field__label" for="message"><?php esc_html_e( 'Message', 'medtrade' ); ?> <span class="req" aria-hidden="true">*</span></label>
					<textarea class="textarea" id="message" name="message" rows="5" required maxlength="5000" placeholder="<?php esc_attr_e( 'How can we help?', 'medtrade' ); ?>"></textarea>
					<p class="field__error"><?php esc_html_e( 'Please tell us how we can help.', 'medtrade' ); ?></p>
				</div>
				<div class="field">
					<label class="checkbox">
						<input type="checkbox" name="consent" value="1" required>
						<span class="checkbox__box" aria-hidden="true"></span>
						<span><?php echo medtrade_inline( $medtrade_consent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</label>
					<p class="field__error"><?php esc_html_e( 'Please confirm you agree to be contacted.', 'medtrade' ); ?></p>
				</div>
				<button class="btn btn--lg btn--accent btn--block" type="submit"><span class="js-submit-label"><?php echo esc_html( medtrade_field( 'form_button' ) ); ?></span> <?php echo medtrade_icon( 'send', 'icon icon--nudge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</form>
			<div class="form-success" role="status" aria-live="polite">
				<span class="form-success__icon"><?php echo medtrade_icon( 'check', 'icon icon--lg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2 class="section-head__title" style="font:var(--type-h3)"><?php echo medtrade_inline( medtrade_field( 'form_success_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<p><?php echo medtrade_inline( medtrade_field( 'form_success_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<button class="btn btn--secondary js-form-reset" type="button"><?php esc_html_e( 'Send another enquiry', 'medtrade' ); ?></button>
			</div>
		</div>
	</div>
</section>

<?php if ( $medtrade_map ) : ?>
	<section class="section section--flush-top" aria-label="<?php esc_attr_e( 'Map', 'medtrade' ); ?>">
		<div class="container">
			<div class="map reveal">
				<iframe title="<?php echo esc_attr( sprintf( /* translators: %s: location. */ __( 'Map showing %s', 'medtrade' ), wp_strip_all_tags( $medtrade_map ) ) ); ?>" src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( wp_strip_all_tags( html_entity_decode( $medtrade_map, ENT_QUOTES, 'UTF-8' ) ) ) . '&z=15&output=embed' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
medtrade_page_cta();
get_footer();
