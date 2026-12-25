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
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ct-entry' ); ?>>
				<div class="ct-prose">
					<?php
					the_content();

					wp_link_pages( array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Pages', 'ct-custom' ) . '">',
						'after'  => '</nav>',
					) );
					?>
				</div>
			</article>
		</div>
	</main>
<?php endwhile; ?>

<?php
get_footer();
