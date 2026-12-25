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
		<div class="container ct-page">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ct-entry' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="ct-entry__media"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>

				<div class="ct-prose">
					<?php
					the_content();

					wp_link_pages( array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Pages', 'ct-custom' ) . '">',
						'after'  => '</nav>',
					) );
					?>
				</div>

				<?php the_tags( '<p class="ct-tags">', ' ', '</p>' ); ?>
			</article>

			<?php
			the_post_navigation( array(
				'prev_text' => '<span class="ct-nav-label">' . esc_html__( 'Previous', 'ct-custom' ) . '</span> %title',
				'next_text' => '<span class="ct-nav-label">' . esc_html__( 'Next', 'ct-custom' ) . '</span> %title',
			) );

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</main>
<?php endwhile; ?>

<?php
get_footer();
