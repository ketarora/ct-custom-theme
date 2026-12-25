<?php
/**
 * Blog index / fallback template.
 *
 * @package CT_Custom
 */

get_header();
?>

<header class="ct-page-head">
	<div class="container">
		<?php ct_custom_breadcrumb(); ?>
		<h1 class="ct-page-title"><?php echo esc_html( is_home() && ! is_front_page() ? single_post_title( '', false ) : __( 'Latest posts', 'ct-custom' ) ); ?></h1>
	</div>
</header>

<main id="main" class="site-main">
	<div class="container ct-page">
		<?php if ( have_posts() ) : ?>
			<div class="ct-posts">
				<?php
				while ( have_posts() ) :
					the_post();
					ct_custom_post_summary();
				endwhile;
				?>
			</div>
			<?php ct_custom_pagination(); ?>
		<?php else : ?>
			<div class="ct-prose">
				<p><?php esc_html_e( 'No posts have been published yet.', 'ct-custom' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
