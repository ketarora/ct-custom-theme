<?php
/**
 * Single post.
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
			<p class="ct-entry__meta">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span aria-hidden="true">&middot;</span>
				<?php the_author(); ?>
			</p>
		</div>
	</header>

	<main id="main" class="site-main">
		<div class="container ct-page<?php echo is_active_sidebar( 'sidebar-1' ) ? ' ct-layout' : ''; ?>">
			<div class="ct-layout__main">
				<?php
				get_template_part( 'template-parts/content', get_post_type() );

				the_post_navigation( array(
					'prev_text' => '<span class="ct-nav-label">' . esc_html__( 'Previous', 'ct-custom' ) . '</span> %title',
					'next_text' => '<span class="ct-nav-label">' . esc_html__( 'Next', 'ct-custom' ) . '</span> %title',
				) );

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</main>
<?php endwhile; ?>

<?php
get_footer();
