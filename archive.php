<?php
/**
 * Archives: categories, tags, dates, authors.
 *
 * @package CT_Custom
 */

get_header();
?>

<header class="ct-page-head">
	<div class="container">
		<?php ct_custom_breadcrumb(); ?>
		<?php the_archive_title( '<h1 class="ct-page-title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="ct-entry__meta">', '</div>' ); ?>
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
