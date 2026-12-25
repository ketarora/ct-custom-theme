<?php
/**
 * Default page template.
 *
 * @package CT_Custom
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<header class="ct-page-head">
		<div class="container">
			<?php ct_custom_breadcrumb(); ?>
			<?php the_title( '<h1 class="ct-page-title">', '</h1>' ); ?>
		</div>
	</header>

	<main id="main" class="site-main">
		<div class="container ct-page">
			<?php get_template_part( 'template-parts/content', 'page' ); ?>
		</div>
	</main>
<?php endwhile; ?>

<?php
get_footer();
