<?php
/**
 * Custom styling for the WordPress login and registration screens.
 *
 * @package CT_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue fonts and branded login overrides after WordPress login stylesheets.
 */
function ct_custom_login_assets() {
	wp_enqueue_style( 'ct-custom-fonts', get_template_directory_uri() . '/assets/css/fonts.css', array( 'login', 'buttons' ), CT_CUSTOM_VERSION );

	$logo_url = ct_custom_option( 'logo' );
	if ( ! $logo_url && has_custom_logo() ) {
		$logo_url = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
	}

	if ( $logo_url ) {
		$logo_css = sprintf(
			'.login .wp-login-logo a, .login h1 a {
				width: 240px;
				height: 52px;
				background-image: url(%s);
				background-size: contain;
				background-position: center;
				background-repeat: no-repeat;
				text-indent: -9999px;
				overflow: hidden;
				margin: 0 auto;
				display: block;
			}',
			esc_url_raw( $logo_url )
		);
	} else {
		$logo_css = '.login .wp-login-logo a, .login h1 a {
			width: auto;
			height: auto;
			margin: 0 auto;
			padding: 4px 0;
			background-image: none;
			text-indent: 0;
			color: #313131;
			font: 400 44px/1 "Bebas Neue", "Arial Narrow", Impact, sans-serif;
			letter-spacing: 1px;
			text-decoration: none;
			display: inline-block;
		}
		.login .wp-login-logo a .ct-login-accent, .login h1 a .ct-login-accent {
			color: #ff6200;
		}';
	}

	$css = '
		body.login {
			background: #f9f9f9;
			color: #595959;
			font-family: "Ubuntu", "Segoe UI", Arial, sans-serif;
			--wp-admin-theme-color: #ff6200;
			--wp-admin-theme-color-darker-10: #e55800;
		}
		body.login::before {
			content: "";
			position: fixed;
			top: 0;
			left: 0;
			right: 0;
			height: 4px;
			background: #ff6200;
			z-index: 100;
		}
		#login {
			width: 100%;
			max-width: 390px;
			padding: 6% 16px 32px;
		}
		.login .wp-login-logo,
		.login h1 {
			margin-bottom: 22px;
			text-align: center;
		}
		.login .wp-login-logo a:focus,
		.login h1 a:focus {
			box-shadow: none;
			outline: 2px solid #ff6200;
			outline-offset: 4px;
		}
		' . $logo_css . '
		.login form {
			margin-top: 0;
			padding: 28px;
			background: #ffffff;
			border: 1px solid #e4e4e4;
			box-shadow: 0 12px 30px rgba(0, 0, 0, .05);
		}
		.login form .input,
		.login input[type="text"],
		.login input[type="password"],
		.login input[type="email"] {
			height: 42px;
			padding: 0 13px;
			background: #f6f6f6;
			border: 1px solid #e4e4e4;
			border-radius: 0;
			box-shadow: none;
			color: #313131;
			font: 300 15px/1.3 "Ubuntu", "Segoe UI", Arial, sans-serif;
			transition: border-color .15s ease, background-color .15s ease, box-shadow .15s ease;
		}
		.login form .input:focus,
		.login input[type="text"]:focus,
		.login input[type="password"]:focus,
		.login input[type="email"]:focus {
			background: #ffffff;
			border-color: #ff6200;
			box-shadow: 0 0 0 3px rgba(255, 98, 0, .12);
		}
		.login label {
			color: #313131;
			font: 700 11px/1.4 "Open Sans", Arial, sans-serif;
			letter-spacing: .5px;
			text-transform: uppercase;
		}
		.login .forgetmenot label {
			font-weight: 400;
			font-size: 13px;
			text-transform: none;
			letter-spacing: 0;
		}
		.login input[type="checkbox"]:checked::before {
			filter: hue-rotate(155deg) saturate(2.5);
		}
		.wp-core-ui.login .button-primary,
		body.login #wp-submit {
			background: #ff6200;
			border-color: #ff6200;
			border-radius: 0;
			min-height: 40px;
			padding: 0 22px;
			font: 700 11px/1 "Open Sans", Arial, sans-serif;
			letter-spacing: 1px;
			text-transform: uppercase;
			text-shadow: none;
			box-shadow: none;
			transition: background-color .15s ease, border-color .15s ease;
		}
		.wp-core-ui.login .button-primary:hover,
		.wp-core-ui.login .button-primary:focus,
		body.login #wp-submit:hover,
		body.login #wp-submit:focus {
			background: #e55800;
			border-color: #e55800;
			box-shadow: none;
		}
		.login .wp-hide-pw .dashicons,
		.wp-core-ui.login .button-secondary {
			color: #ff6200;
		}
		.login .message,
		.login .notice-info,
		.login .success {
			border-left: 4px solid #ff6200;
			box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
		}
		.login #login_error {
			border-left: 4px solid #d63638;
			box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
		}
		.login #nav,
		.login #backtoblog {
			text-align: center;
		}
		.login #nav a:hover,
		.login #backtoblog a:hover,
		.login h1 a:hover {
			color: #ff6200;
		}
	';

	wp_add_inline_style( 'ct-custom-fonts', $css );
}
add_action( 'login_enqueue_scripts', 'ct_custom_login_assets', 20 );

/**
 * Link the login logo back to the site homepage.
 */
add_filter( 'login_headerurl', function () {
	return home_url( '/' );
} );

/**
 * Render matching two-tone YOUR LOGO markup when no image logo is uploaded.
 */
add_filter( 'login_headertext', function () {
	$logo_url = ct_custom_option( 'logo' );
	if ( $logo_url || has_custom_logo() ) {
		$company = ct_custom_option( 'company' );
		return '' !== $company ? $company : get_bloginfo( 'name' );
	}
	return 'YOUR<span class="ct-login-accent">LOGO</span>';
} );
