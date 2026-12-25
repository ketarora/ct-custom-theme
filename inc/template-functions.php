<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package CT_Custom
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function ct_custom_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'ct_custom_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function ct_custom_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'ct_custom_pingback_header' );

/**
 * Register a Breadcrumb Label meta box on pages so page breadcrumb text is editable without changing the page title.
 */
function ct_custom_add_breadcrumb_meta_box() {
	add_meta_box(
		'ct-breadcrumb-label',
		__( 'Breadcrumb Label', 'ct-custom' ),
		'ct_custom_render_breadcrumb_meta_box',
		'page',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'ct_custom_add_breadcrumb_meta_box' );

/**
 * Render the Breadcrumb Label meta box.
 *
 * @param WP_Post $post Current page object.
 */
function ct_custom_render_breadcrumb_meta_box( $post ) {
	$value = get_post_meta( $post->ID, '_ct_breadcrumb_label', true );
	wp_nonce_field( 'ct_custom_save_breadcrumb_label', 'ct_custom_breadcrumb_nonce' );
	?>
	<p>
		<label for="ct-breadcrumb-label-input" class="screen-reader-text"><?php esc_html_e( 'Custom breadcrumb label', 'ct-custom' ); ?></label>
		<input type="text" id="ct-breadcrumb-label-input" name="ct_breadcrumb_label" class="widefat" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( get_the_title( $post ) ); ?>" />
	</p>
	<p class="description"><?php esc_html_e( 'Optional short label shown in the breadcrumb trail instead of the page title.', 'ct-custom' ); ?></p>
	<?php
}

/**
 * Save or delete the page Breadcrumb Label meta value.
 *
 * @param int $post_id Saved post ID.
 */
function ct_custom_save_breadcrumb_meta_box( $post_id ) {
	if ( ! isset( $_POST['ct_custom_breadcrumb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ct_custom_breadcrumb_nonce'] ) ), 'ct_custom_save_breadcrumb_label' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$label = isset( $_POST['ct_breadcrumb_label'] ) ? sanitize_text_field( wp_unslash( $_POST['ct_breadcrumb_label'] ) ) : '';
	if ( '' !== $label ) {
		update_post_meta( $post_id, '_ct_breadcrumb_label', $label );
	} else {
		delete_post_meta( $post_id, '_ct_breadcrumb_label' );
	}
}
add_action( 'save_post_page', 'ct_custom_save_breadcrumb_meta_box' );
