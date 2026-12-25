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
				<p><?php esc_html_e( 'Nothing found here yet.', 'ct-custom' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
