<?php
/**
 * Comments template.
 *
 * @package CT_Custom
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="ct-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="ct-comments__title">
			<?php
			/* translators: %s: comment count */
			printf( esc_html( _n( '%s Comment', '%s Comments', get_comments_number(), 'ct-custom' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 40,
			) );
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="ct-comments__closed"><?php esc_html_e( 'Comments are closed.', 'ct-custom' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
