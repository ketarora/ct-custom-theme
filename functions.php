<?php
/**
 * CT Custom functions and definitions
 *
 * @package CT_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CT_CUSTOM_VERSION', '1.3.0' );

if ( ! function_exists( 'ct_custom_setup' ) ) :
	function ct_custom_setup() {
		load_theme_textdomain( 'ct-custom', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'customize-selective-refresh-widgets' );

		add_theme_support( 'custom-logo', array(
			'height'      => 80,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		) );

		register_nav_menus( array(
			'primary' => esc_html__( 'Primary Menu', 'ct-custom' ),
		) );
	}
endif;
add_action( 'after_setup_theme', 'ct_custom_setup' );

/**
 * Register primary widget area.
 */
function ct_custom_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'ct-custom' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'ct-custom' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'ct_custom_widgets_init' );

/**
 * Front-end styles and scripts.
 */
function ct_custom_assets() {
	// The theme styles the contact form completely.
	wp_dequeue_style( 'contact-form-7' );

	wp_enqueue_style( 'ct-custom-fonts', get_template_directory_uri() . '/assets/css/fonts.css', array(), CT_CUSTOM_VERSION );
	wp_enqueue_style( 'ct-custom', get_stylesheet_uri(), array( 'ct-custom-fonts' ), CT_CUSTOM_VERSION );
	wp_enqueue_script( 'ct-custom-navigation', get_template_directory_uri() . '/js/navigation.js', array(), CT_CUSTOM_VERSION, true );
	wp_enqueue_script( 'ct-custom-site', get_template_directory_uri() . '/js/site.js', array(), CT_CUSTOM_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ct_custom_assets' );

/**
 * Preload the main font files and the logo so the first screen paints faster.
 */
function ct_custom_preload_assets() {
	$fonts = array( 'ubuntu-300.woff2', 'ubuntu-400.woff2', 'open-sans-400.woff2', 'open-sans-700.woff2', 'bebas-neue-400.woff2' );

	foreach ( $fonts as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_template_directory_uri() . '/assets/fonts/' . $font ) );
	}

	$logo = ct_custom_option( 'logo' );
	if ( ! $logo && has_custom_logo() ) {
		$logo = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
	}

	if ( $logo ) {
		printf( '<link rel="preload" href="%s" as="image">' . "\n", esc_url( $logo ) );
	}
}
add_action( 'wp_head', 'ct_custom_preload_assets', 1 );

/**
 * Head cleanup: no emoji script, no WordPress version meta tag.
 */
function ct_custom_head_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'ct_custom_head_cleanup' );

/**
 * Keep Contact Form 7 markup as written in the form template.
 * The homepage form uses CSS grid, so automatic <p> and <br> tags are unwanted.
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Shorter archive excerpts.
 */
add_filter( 'excerpt_length', function () {
	return 26;
} );

add_filter( 'excerpt_more', function () {
	return '&hellip;';
} );

require get_template_directory() . '/inc/custom-header.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/theme-settings.php';
require get_template_directory() . '/inc/login-branding.php';
