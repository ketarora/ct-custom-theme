<?php
/**
 * 404 template.
 *
 * @package CT_Custom
 */

get_header();
?>

<main id="main" class="site-main">
	<div class="container ct-page">
		<?php ct_custom_breadcrumb(); ?>

		<div class="ct-error">
			<p class="ct-error__code" aria-hidden="true">404</p>
			<h1 class="ct-error__title"><?php esc_html_e( 'Page not found', 'ct-custom' ); ?></h1>
			<p class="ct-error__text"><?php esc_html_e( 'The page you were looking for does not exist or has moved. Search the site or head back to the homepage.', 'ct-custom' ); ?></p>

			<?php get_search_form(); ?>

			<p class="ct-error__actions">
				<a class="ct-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'ct-custom' ); ?></a>
			</p>
		</div>
	</div>
</main>

<?php
get_footer();
