<?php
/**
 * Template Name: Homepage
 *
 * @package CT_Custom
 */

get_header();

$content = get_the_content();
$form    = '';

// The contact form shortcode lives in the page content and is moved into the form column.
if ( preg_match( '/\[contact-form-7[^\]]*\]/', $content, $matches ) ) {
	$form    = $matches[0];
	$content = str_replace( $form, '', $content );
}

$company = ct_custom_option( 'company' );
$company = '' !== $company ? $company : get_bloginfo( 'name' );
$address = ct_custom_option( 'address' );
$phone   = ct_custom_option( 'phone' );
$fax     = ct_custom_option( 'fax' );
?>

<main id="main" class="site-main">
	<div class="container ct-home">
		<?php while ( have_posts() ) : the_post(); ?>

			<?php ct_custom_breadcrumb(); ?>

			<div class="ct-page-intro entry-content">
				<?php echo apply_filters( 'the_content', $content ); ?>
			</div>

			<div class="ct-contact">
				<section class="ct-contact__form" aria-labelledby="contact-us-title">
					<h2 id="contact-us-title" class="ct-section-title"><?php esc_html_e( 'Contact Us', 'ct-custom' ); ?></h2>

					<div class="ct-form">
						<?php
						if ( $form ) {
							echo do_shortcode( $form );
						} elseif ( current_user_can( 'manage_options' ) ) {
							echo '<p class="ct-form__notice">' . esc_html__( 'Add a Contact Form 7 shortcode to this page to show the form.', 'ct-custom' ) . '</p>';
						}
						?>
					</div>
				</section>

				<section class="ct-reach" aria-labelledby="reach-us-title">
					<h2 id="reach-us-title" class="ct-section-title"><?php esc_html_e( 'Reach Us', 'ct-custom' ); ?></h2>

					<div class="ct-reach__body">
						<?php if ( $company ) : ?>
							<p class="ct-reach__company"><?php echo esc_html( $company ); ?></p>
						<?php endif; ?>

						<?php if ( $address ) : ?>
							<p class="ct-reach__address"><?php echo nl2br( esc_html( $address ) ); ?></p>
						<?php endif; ?>

						<?php if ( $phone || $fax ) : ?>
							<p class="ct-reach__contact">
								<?php if ( $phone ) : ?>
									<?php esc_html_e( 'Phone:', 'ct-custom' ); ?>
									<a href="tel:<?php echo esc_attr( ct_custom_tel_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
									<button type="button" class="ct-copy-phone" data-copy-phone="<?php echo esc_attr( $phone ); ?>" aria-label="<?php esc_attr_e( 'Copy phone number', 'ct-custom' ); ?>" title="<?php esc_attr_e( 'Copy phone number', 'ct-custom' ); ?>">
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="9" y="9" width="11" height="11" rx="1"></rect><path d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"></path></svg>
										<span class="ct-copy-phone__tip" aria-live="polite"></span>
									</button>
									<br>
								<?php endif; ?>
								<?php if ( $fax ) : ?>
									<?php esc_html_e( 'Fax:', 'ct-custom' ); ?> <?php echo esc_html( $fax ); ?>
								<?php endif; ?>
							</p>
						<?php endif; ?>

						<?php ct_custom_social_links(); ?>
					</div>
				</section>
			</div>

		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
