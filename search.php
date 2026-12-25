<?php
/**
 * Search results.
 *
 * @package CT_Custom
 */

get_header();
?>

<header class="ct-page-head">
	<div class="container">
		<?php ct_custom_breadcrumb(); ?>
		<h1 class="ct-page-title">
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Results for “%s”', 'ct-custom' ), esc_html( get_search_query() ) );
			?>
		</h1>
	</div>
</header>

<main id="main" class="site-main">
	<div class="container ct-page<?php echo is_active_sidebar( 'sidebar-1' ) ? ' ct-layout' : ''; ?>">
		<div class="ct-layout__main">
			<?php get_search_form(); ?>

			<?php if ( have_posts() ) : ?>
				<p class="ct-result-count">
					<?php
					/* translators: %s: number of results */
					printf( esc_html( _n( '%s result found', '%s results found', $wp_query->found_posts, 'ct-custom' ) ), esc_html( number_format_i18n( $wp_query->found_posts ) ) );
					?>
				</p>
				<div class="ct-posts">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'search' );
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
