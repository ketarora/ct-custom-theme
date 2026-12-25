<?php
/**
 * Site header: top bar, logo and primary navigation.
 *
 * @package CT_Custom
 */

$ct_phone   = ct_custom_option( 'phone' );
$ct_logo    = ct_custom_option( 'logo' );
if ( ! $ct_logo && has_custom_logo() ) {
	$ct_logo = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
}
$ct_company = ct_custom_option( 'company' );
$ct_company = '' !== $ct_company ? $ct_company : get_bloginfo( 'name' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#ff6200">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'ct-custom' ); ?></a>

<div id="page" class="site">
	<div class="top-bar">
		<div class="container top-bar__inner">
			<div class="top-bar__contact">
				<?php if ( $ct_phone ) : ?>
					<span class="top-bar__label"><?php esc_html_e( 'Call us now!', 'ct-custom' ); ?></span>
					<a class="top-bar__phone" href="tel:<?php echo esc_attr( ct_custom_tel_href( $ct_phone ) ); ?>"><?php echo esc_html( $ct_phone ); ?></a>
				<?php else : ?>
					<span class="top-bar__label"><?php echo esc_html( $ct_company ); ?></span>
				<?php endif; ?>
			</div>
			<div class="top-bar__links">
				<a href="<?php echo esc_url( wp_login_url() ); ?>"><?php esc_html_e( 'Login', 'ct-custom' ); ?></a>
				<a class="top-bar__signup" href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( 'Sign Up', 'ct-custom' ); ?></a>
			</div>
		</div>
	</div>

	<header id="masthead" class="site-header">
		<div class="container site-header__inner">
			<a class="site-logo<?php echo $ct_logo ? '' : ' site-logo--text'; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php if ( $ct_logo ) : ?>
					<img src="<?php echo esc_url( $ct_logo ); ?>" alt="<?php echo esc_attr( $ct_company ); ?>">
				<?php else : ?>
					YOUR<span>LOGO</span>
				<?php endif; ?>
			</a>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'ct-custom' ); ?>">
				<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
					<span class="menu-toggle__bars" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'ct-custom' ); ?></span>
				</button>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'primary-menu',
					'container'      => false,
					'depth'          => 0,
				) );
				?>
			</nav>
		</div>
	</header>

	<div id="content" class="site-content">
