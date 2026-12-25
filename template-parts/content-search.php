<?php
/**
 * Template part for displaying results in search pages.
 *
 * @package CT_Custom
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ct-card' ); ?>>
	<h2 class="ct-card__title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
	<?php if ( 'post' === get_post_type() ) : ?>
		<p class="ct-card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<span aria-hidden="true">&middot;</span>
			<?php the_author(); ?>
		</p>
	<?php endif; ?>
	<p class="ct-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
	<a class="ct-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'ct-custom' ); ?></a>
</article>
