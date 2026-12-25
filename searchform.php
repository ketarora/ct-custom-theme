<?php
/**
 * Search form.
 *
 * @package CT_Custom
 */

$ct_field_id = wp_unique_id( 'ct-search-' );
?>
<form role="search" method="get" class="ct-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $ct_field_id ); ?>"><?php esc_html_e( 'Search for:', 'ct-custom' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $ct_field_id ); ?>" class="ct-search__input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search the site…', 'ct-custom' ); ?>">
	<button type="submit" class="ct-search__submit" aria-label="<?php esc_attr_e( 'Search', 'ct-custom' ); ?>">
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4.2-4.2"/></svg>
	</button>
</form>
