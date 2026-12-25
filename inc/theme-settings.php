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
		add_settings_field( 'ct_' . $key, $field[0], $field[1], 'ct-theme-settings', 'ct_settings_contact', array( 'label_for' => 'ct_' . $key ) );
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
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<style>.ct-logo-preview img{display:block;max-width:240px;height:auto;margin-bottom:8px;padding:10px 12px;background:#f8f8f8;border:1px solid #dcdcde;}</style>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'ct_theme_settings' );
			do_settings_sections( 'ct-theme-settings' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
