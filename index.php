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
	<div class="container ct-page<?php echo is_active_sidebar( 'sidebar-1' ) ? ' ct-layout' : ''; ?>">
		<div class="ct-layout__main">
			<?php if ( have_posts() ) : ?>
				<div class="ct-posts">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;
					?>
				</div>
				<?php ct_custom_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</main>

<?php
get_footer();
