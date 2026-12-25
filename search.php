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
	<div class="container ct-page">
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
					ct_custom_post_summary();
				endwhile;
				?>
			</div>
			<?php ct_custom_pagination(); ?>
		<?php else : ?>
			<div class="ct-prose">
				<p><?php esc_html_e( 'No results matched your search. Try a different keyword.', 'ct-custom' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
