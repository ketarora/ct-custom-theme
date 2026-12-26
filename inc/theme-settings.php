<?php
/**
 * Theme Settings: Appearance > Theme Settings
 *
 * Logo, company details, contact numbers and social profiles. Saved as a
 * single option (ct_theme_options) and read through ct_custom_option().
 *
 * @package CT_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option keys and their defaults.
 */
function ct_custom_option_defaults() {
	return array(
		'logo'      => '',
		'company'   => '',
		'phone'     => '',
		'address'   => '',
		'fax'       => '',
		'facebook'  => '',
		'twitter'   => '',
		'linkedin'  => '',
		'pinterest' => '',
	);
}

/**
 * Read one theme option.
 *
 * @param string $key Option key.
 * @return string
 */
function ct_custom_option( $key ) {
	static $options = null;

	if ( null === $options ) {
		$saved   = get_option( 'ct_theme_options', array() );
		$options = wp_parse_args( is_array( $saved ) ? $saved : array(), ct_custom_option_defaults() );
	}

	return isset( $options[ $key ] ) ? (string) $options[ $key ] : '';
}

function ct_custom_settings_menu() {
	add_theme_page(
		__( 'Theme Settings', 'ct-custom' ),
		__( 'Theme Settings', 'ct-custom' ),
		'manage_options',
		'ct-theme-settings',
		'ct_custom_settings_page'
	);
}
add_action( 'admin_menu', 'ct_custom_settings_menu' );

function ct_custom_settings_init() {
	register_setting( 'ct_theme_settings', 'ct_theme_options', array(
		'type'              => 'array',
		'sanitize_callback' => 'ct_custom_sanitize_options',
	) );

	add_settings_section( 'ct_settings_contact', __( 'Contact Details', 'ct-custom' ), 'ct_custom_section_contact', 'ct-theme-settings' );

	$contact_fields = array(
		'logo'    => array( __( 'Logo', 'ct-custom' ), 'ct_custom_field_logo' ),
		'company' => array( __( 'Company Name', 'ct-custom' ), 'ct_custom_field_company' ),
		'phone'   => array( __( 'Phone Number', 'ct-custom' ), 'ct_custom_field_phone' ),
		'address' => array( __( 'Address', 'ct-custom' ), 'ct_custom_field_address' ),
		'fax'     => array( __( 'Fax Number', 'ct-custom' ), 'ct_custom_field_fax' ),
	);

	foreach ( $contact_fields as $key => $field ) {
		$args = 'logo' === $key ? array() : array( 'label_for' => 'ct_' . $key );
		add_settings_field( 'ct_' . $key, $field[0], $field[1], 'ct-theme-settings', 'ct_settings_contact', $args );
	}

	add_settings_section( 'ct_settings_social', __( 'Social Media', 'ct-custom' ), 'ct_custom_section_social', 'ct-theme-settings' );

	$social_fields = array(
		'facebook'  => __( 'Facebook URL', 'ct-custom' ),
		'twitter'   => __( 'Twitter URL', 'ct-custom' ),
		'linkedin'  => __( 'LinkedIn URL', 'ct-custom' ),
		'pinterest' => __( 'Pinterest URL', 'ct-custom' ),
	);

	foreach ( $social_fields as $key => $label ) {
		add_settings_field( 'ct_' . $key, $label, 'ct_custom_field_url', 'ct-theme-settings', 'ct_settings_social', array( 'key' => $key, 'label_for' => 'ct_' . $key ) );
	}
}
add_action( 'admin_init', 'ct_custom_settings_init' );

/**
 * Sanitize all submitted values.
 *
 * @param mixed $input Raw value.
 * @return array
 */
function ct_custom_sanitize_options( $input ) {
	$output = ct_custom_option_defaults();
	$input  = is_array( $input ) ? $input : array();

	$output['logo']     = isset( $input['logo'] ) ? esc_url_raw( trim( $input['logo'] ) ) : '';
	$output['company']  = isset( $input['company'] ) ? sanitize_text_field( $input['company'] ) : '';
	$output['phone']    = isset( $input['phone'] ) ? sanitize_text_field( $input['phone'] ) : '';
	$output['address']  = isset( $input['address'] ) ? sanitize_textarea_field( $input['address'] ) : '';
	$output['fax']      = isset( $input['fax'] ) ? sanitize_text_field( $input['fax'] ) : '';

	foreach ( array( 'facebook', 'twitter', 'linkedin', 'pinterest' ) as $network ) {
		$output[ $network ] = isset( $input[ $network ] ) ? esc_url_raw( trim( $input[ $network ] ), array( 'http', 'https' ) ) : '';
	}

	return $output;
}

function ct_custom_section_contact() {
	echo '<p>' . esc_html__( 'Used in the header, footer and the "Reach Us" box on the homepage.', 'ct-custom' ) . '</p>';
}

function ct_custom_section_social() {
	echo '<p>' . esc_html__( 'Full profile URLs. Leave a field empty to hide its icon.', 'ct-custom' ) . '</p>';
}

function ct_custom_field_logo() {
	$logo = ct_custom_option( 'logo' );
	?>
	<div class="ct-logo-field">
		<div class="ct-logo-preview" id="ct-logo-preview">
			<?php if ( $logo ) : ?>
				<img src="<?php echo esc_url( $logo ); ?>" alt="" />
			<?php endif; ?>
		</div>
		<input type="hidden" id="ct_logo" name="ct_theme_options[logo]" value="<?php echo esc_attr( $logo ); ?>" />
		<p>
			<button type="button" class="button" id="ct-logo-select"><?php esc_html_e( 'Select Logo', 'ct-custom' ); ?></button>
			<button type="button" class="button-link" id="ct-logo-clear" <?php echo $logo ? '' : 'hidden'; ?>><?php esc_html_e( 'Remove', 'ct-custom' ); ?></button>
		</p>
		<p class="description"><?php esc_html_e( 'PNG with transparent background, about 80px tall.', 'ct-custom' ); ?></p>
	</div>
	<?php
}

function ct_custom_field_company() {
	printf( '<input type="text" id="ct_company" name="ct_theme_options[company]" class="regular-text" value="%s" />', esc_attr( ct_custom_option( 'company' ) ) );
}

function ct_custom_field_phone() {
	printf( '<input type="text" id="ct_phone" name="ct_theme_options[phone]" class="regular-text" value="%s" />', esc_attr( ct_custom_option( 'phone' ) ) );
}

function ct_custom_field_address() {
	printf( '<textarea id="ct_address" name="ct_theme_options[address]" rows="3" class="regular-text">%s</textarea>', esc_textarea( ct_custom_option( 'address' ) ) );
}

function ct_custom_field_fax() {
	printf( '<input type="text" id="ct_fax" name="ct_theme_options[fax]" class="regular-text" value="%s" />', esc_attr( ct_custom_option( 'fax' ) ) );
}

function ct_custom_field_url( $args ) {
	$key = $args['key'];
	printf(
		'<input type="url" id="ct_%1$s" name="ct_theme_options[%1$s]" class="regular-text" placeholder="https://" value="%2$s" />',
		esc_attr( $key ),
		esc_attr( ct_custom_option( $key ) )
	);
}

function ct_custom_settings_assets( $hook ) {
	if ( 'appearance_page_ct-theme-settings' !== $hook ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script( 'ct-custom-theme-settings', get_template_directory_uri() . '/js/theme-settings.js', array( 'jquery' ), CT_CUSTOM_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'ct_custom_settings_assets' );

function ct_custom_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$logo    = ct_custom_option( 'logo' );
	$company = ct_custom_option( 'company' );
	$phone   = ct_custom_option( 'phone' );
	$address = ct_custom_option( 'address' );
	$fax     = ct_custom_option( 'fax' );
	?>
	<div class="wrap ct-admin-wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<style>
			.ct-admin-wrap { max-width: 1120px; }
			.ct-admin-grid { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 24px; align-items: start; margin-top: 18px; }
			.ct-admin-card { background: #fff; border: 1px solid #c3c4c7; padding: 20px 24px; }
			.ct-admin-card h2 { margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #f0f0f1; font-size: 16px; }
			.ct-logo-preview img { display: block; max-width: 240px; height: auto; margin-bottom: 8px; padding: 10px 12px; background: #f8f8f8; border: 1px solid #dcdcde; }
			.ct-preview-panel { position: sticky; top: 48px; background: #fff; border: 1px solid #c3c4c7; overflow: hidden; }
			.ct-preview-panel__head { padding: 12px 16px; background: #f6f7f7; border-bottom: 1px solid #dcdcde; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; color: #50575e; }
			.ct-preview-topbar { display: flex; justify-content: space-between; align-items: center; padding: 6px 16px; background: #ff6200; color: #fff; font-size: 12px; font-weight: 600; }
			.ct-preview-topbar__label { color: #b83400; }
			.ct-preview-header { padding: 14px 16px; background: #f9f9f9; border-bottom: 1px solid #ececec; }
			.ct-preview-header img { display: block; max-height: 30px; width: auto; }
			.ct-preview-wordmark { font-size: 24px; font-weight: 700; letter-spacing: 1px; color: #313131; }
			.ct-preview-wordmark span { color: #ff6200; }
			.ct-preview-body { padding: 16px; color: #595959; font-size: 13px; line-height: 1.5; }
			.ct-preview-title { margin: 0 0 8px; padding-bottom: 5px; border-bottom: 4px solid #555; color: #ff6200; font-size: 14px; font-weight: 600; text-transform: uppercase; }
			.ct-preview-company { margin: 0 0 4px; color: #313131; font-weight: 600; font-size: 14px; }
			.ct-preview-address, .ct-preview-contact { margin: 0; white-space: pre-line; }
			.ct-preview-contact { margin-top: 10px; }
			.ct-preview-social { display: flex; gap: 5px; margin: 14px 0 0; padding: 0; list-style: none; }
			.ct-preview-social li { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; background: #d0d0d0; color: #fff; font-size: 11px; font-weight: 700; text-transform: uppercase; }
			.ct-preview-social li.is-first { background: #373737; }
			.ct-preview-social li[hidden] { display: none; }
			@media (max-width: 1024px) { .ct-admin-grid { grid-template-columns: 1fr; } .ct-preview-panel { position: static; } }
		</style>
		<div class="ct-admin-grid">
			<form class="ct-admin-card" action="options.php" method="post">
				<?php
				settings_fields( 'ct_theme_settings' );
				do_settings_sections( 'ct-theme-settings' );
				submit_button();
				?>
			</form>
			<aside class="ct-preview-panel" aria-label="<?php esc_attr_e( 'Live header and Reach Us preview', 'ct-custom' ); ?>">
				<div class="ct-preview-panel__head"><?php esc_html_e( 'Live Preview', 'ct-custom' ); ?></div>
				<div class="ct-preview-topbar">
					<span class="ct-preview-topbar__label"><?php esc_html_e( 'Call us now!', 'ct-custom' ); ?></span>
					<span id="ct-prev-topbar-phone"><?php echo esc_html( $phone ? $phone : '000.000.0000' ); ?></span>
				</div>
				<div class="ct-preview-header" id="ct-prev-logo">
					<?php if ( $logo ) : ?>
						<img src="<?php echo esc_url( $logo ); ?>" alt="">
					<?php else : ?>
						<span class="ct-preview-wordmark">YOUR<span>LOGO</span></span>
					<?php endif; ?>
				</div>
				<div class="ct-preview-body">
					<p class="ct-preview-title"><?php esc_html_e( 'Reach Us', 'ct-custom' ); ?></p>
					<p class="ct-preview-company" id="ct-prev-company"><?php echo esc_html( $company ? $company : get_bloginfo( 'name' ) ); ?></p>
					<p class="ct-preview-address" id="ct-prev-address"><?php echo esc_html( $address ); ?></p>
					<p class="ct-preview-contact">
						<span id="ct-prev-phone"><?php echo $phone ? esc_html( 'Phone: ' . $phone ) : ''; ?></span><br>
						<span id="ct-prev-fax"><?php echo $fax ? esc_html( 'Fax: ' . $fax ) : ''; ?></span>
					</p>
					<ul class="ct-preview-social">
						<?php
						$badges = array( 'facebook' => 'f', 'twitter' => 't', 'linkedin' => 'in', 'pinterest' => 'p' );
						$first  = true;
						foreach ( $badges as $network => $glyph ) :
							$has = '' !== ct_custom_option( $network );
							?>
							<li class="<?php echo $first && $has ? 'is-first' : ''; ?>" data-network="<?php echo esc_attr( $network ); ?>" <?php echo $has ? '' : 'hidden'; ?>><?php echo esc_html( $glyph ); ?></li>
							<?php
							if ( $has ) {
								$first = false;
							}
						endforeach;
						?>
					</ul>
				</div>
			</aside>
		</div>
	</div>
	<?php
}
