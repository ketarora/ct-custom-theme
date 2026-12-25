<?php
/**
 * Template part for displaying posts.
 *
 * @package CT_Custom
 */

if ( is_singular() ) :
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'ct-entry' ); ?>>
		<?php ct_custom_post_thumbnail(); ?>

		<div class="entry-content ct-prose">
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
<?php else : ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'ct-card' ); ?>>
		<h2 class="ct-card__title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
		<p class="ct-card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<span aria-hidden="true">&middot;</span>
			<?php the_author(); ?>
		</p>
		<p class="ct-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="ct-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'ct-custom' ); ?></a>
	</article>
<?php
endif;
