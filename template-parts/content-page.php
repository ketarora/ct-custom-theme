<?php
/**
 * Template part for displaying page content in page.php.
 *
 * @package CT_Custom
 */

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
</article>
