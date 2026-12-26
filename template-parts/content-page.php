<?php
/**
 * Template part for displaying page content in page.php.
 *
 * @package CT_Custom
 */

$child_pages = get_pages( array(
	'parent'      => get_the_ID(),
	'exclude'     => array( (int) get_option( 'page_on_front' ) ),
	'sort_column' => 'menu_order,post_title',
) );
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

	<?php if ( ! empty( $child_pages ) ) : ?>
		<nav class="ct-subpages" aria-label="<?php esc_attr_e( 'In this section', 'ct-custom' ); ?>">
			<h2 class="ct-subpages__heading"><?php esc_html_e( 'In this section', 'ct-custom' ); ?></h2>
			<div class="ct-subpages__grid">
				<?php foreach ( $child_pages as $child ) : ?>
					<?php
					$summary = has_excerpt( $child->ID ) ? get_the_excerpt( $child ) : wp_trim_words( wp_strip_all_tags( $child->post_content ), 18 );
					?>
					<a class="ct-subpage-card" href="<?php echo esc_url( get_permalink( $child->ID ) ); ?>">
						<span class="ct-subpage-card__title"><?php echo esc_html( get_the_title( $child->ID ) ); ?></span>
						<?php if ( $summary ) : ?>
							<span class="ct-subpage-card__desc"><?php echo esc_html( $summary ); ?></span>
						<?php endif; ?>
						<span class="ct-subpage-card__more" aria-hidden="true"><?php esc_html_e( 'Explore', 'ct-custom' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</nav>
	<?php endif; ?>
</article>
