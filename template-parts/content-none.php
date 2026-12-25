<?php
/**
 * Template part for displaying a message that posts cannot be found.
 *
 * @package CT_Custom
 */

?>
<div class="ct-prose">
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'No results matched your search. Try a different keyword.', 'ct-custom' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found here yet.', 'ct-custom' ); ?></p>
	<?php endif; ?>
</div>
