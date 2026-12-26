<?php
/**
 * Template helpers: breadcrumb, social links, post cards, pagination.
 *
 * @package CT_Custom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Turn a phone number into a tel: value.
 *
 * @param string $phone Phone number.
 * @return string
 */
function ct_custom_tel_href( $phone ) {
	return preg_replace( '/[^0-9\+]/', '', (string) $phone );
}

/**
 * Breadcrumb trail as label/url pairs. An empty url marks the current page.
 *
 * @return array
 */
function ct_custom_breadcrumb_items() {
	$items = array(
		array( 'label' => __( 'Home', 'ct-custom' ), 'url' => home_url( '/' ) ),
	);

	if ( is_front_page() || is_page() ) {
		$page_id = get_queried_object_id();
		if ( $page_id ) {
			foreach ( array_reverse( get_post_ancestors( $page_id ) ) as $ancestor ) {
				$ancestor_label = get_post_meta( $ancestor, '_ct_breadcrumb_label', true );
				$items[]        = array(
					'label' => '' !== $ancestor_label ? $ancestor_label : get_the_title( $ancestor ),
					'url'   => get_permalink( $ancestor ),
				);
			}
			$current_label = get_post_meta( $page_id, '_ct_breadcrumb_label', true );
			$items[]       = array(
				'label' => '' !== $current_label ? $current_label : get_the_title( $page_id ),
				'url'   => '',
			);
		}
	} elseif ( is_single() ) {
		$cats = get_the_category();
		if ( $cats ) {
			$items[] = array( 'label' => $cats[0]->name, 'url' => get_category_link( $cats[0]->term_id ) );
		}
		$items[] = array( 'label' => get_the_title(), 'url' => '' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$items[] = array( 'label' => single_term_title( '', false ), 'url' => '' );
	} elseif ( is_search() ) {
		/* translators: %s: search query */
		$items[] = array( 'label' => sprintf( __( 'Search: %s', 'ct-custom' ), get_search_query() ), 'url' => '' );
	} elseif ( is_404() ) {
		$items[] = array( 'label' => __( 'Page not found', 'ct-custom' ), 'url' => '' );
	} elseif ( is_archive() ) {
		$items[] = array( 'label' => wp_strip_all_tags( get_the_archive_title() ), 'url' => '' );
	}
	return $items;
}

/**
 * Print the breadcrumb trail.
 */
function ct_custom_breadcrumb() {
	$items = ct_custom_breadcrumb_items();
	$last  = count( $items ) - 1;

	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'ct-custom' ) . '">';
	foreach ( $items as $i => $item ) {
		if ( $i > 0 ) {
			echo '<span class="breadcrumb__sep" aria-hidden="true">/</span>';
		}
		if ( '' !== $item['url'] && $i !== $last ) {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
		} else {
			echo '<span class="breadcrumb__current" aria-current="page">' . esc_html( $item['label'] ) . '</span>';
		}
	}
	echo '</nav>';
}

/**
 * Brand icons: Font Awesome Free (CC BY 4.0), https://fontawesome.com
 *
 * @return array
 */
function ct_custom_social_icons() {
	return array(
		'facebook'  => array(
			'label' => 'Facebook',
			'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" aria-hidden="true" focusable="false"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"/></svg>',
		),
		'twitter'   => array(
			'label' => 'Twitter',
			'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg>',
		),
		'linkedin'  => array(
			'label' => 'LinkedIn',
			'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" aria-hidden="true" focusable="false"><path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"/></svg>',
		),
		'pinterest' => array(
			'label' => 'Pinterest',
			'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" aria-hidden="true" focusable="false"><path d="M204 6.5C101.4 6.5 0 74.9 0 185.6 0 256 39.6 296 63.6 296c9.9 0 15.6-27.6 15.6-35.4 0-9.3-23.7-29.1-23.7-67.8 0-80.4 61.2-137.4 140.4-137.4 68.1 0 118.5 38.7 118.5 109.8 0 53.1-21.3 152.7-90.3 152.7-24.9 0-46.2-18-46.2-43.8 0-37.8 26.4-74.4 26.4-113.4 0-66.2-93.9-54.2-93.9 25.8 0 16.8 2.1 35.4 9.6 50.7-13.8 59.4-42 147.9-42 209.1 0 18.9 2.7 37.5 4.5 56.4 3.4 3.8 1.7 3.4 6.9 1.5 50.4-69 48.6-82.5 71.4-172.8 12.3 23.4 44.1 36 69.3 36 106.2 0 153.9-103.5 153.9-196.8C384 71.3 298.2 6.5 204 6.5z"/></svg>',
		),
	);
}

/**
 * Print the social icon list using the URLs from Theme Settings.
 */
function ct_custom_social_links() {
	$html = '';

	foreach ( ct_custom_social_icons() as $key => $icon ) {
		$url = esc_url( ct_custom_option( $key ) );

		if ( ! $url ) {
			continue;
		}

		$html .= sprintf(
			'<li><a class="ct-social__link ct-social__link--%1$s" href="%2$s" target="_blank" rel="noopener noreferrer" aria-label="%3$s">%4$s</a></li>',
			esc_attr( $key ),
			$url,
			esc_attr( $icon['label'] ),
			$icon['svg']
		);
	}

	if ( $html ) {
		echo '<ul class="ct-social">' . $html . '</ul>';
	}
}

/**
 * Post card used on the blog, archives and search results.
 */
function ct_custom_post_summary() {
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'ct-card' ); ?>>
		<h2 class="ct-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="ct-card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<span aria-hidden="true">&middot;</span>
			<?php the_author(); ?>
		</p>
		<p class="ct-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="ct-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'ct-custom' ); ?></a>
	</article>
	<?php
}

/**
 * Call to action band shown above the footer on every page except the front page.
 */
function ct_custom_cta() {
	$phone   = ct_custom_option( 'phone' );
	$company = ct_custom_option( 'company' );
	$company = '' !== $company ? $company : get_bloginfo( 'name' );
	?>
	<section class="ct-cta" aria-labelledby="ct-cta-title">
		<div class="container ct-cta__inner">
			<div class="ct-cta__copy">
				<p class="ct-cta__kicker"><?php esc_html_e( 'Let us work together', 'ct-custom' ); ?></p>
				<h2 id="ct-cta-title" class="ct-cta__title"><?php esc_html_e( 'Have a project in mind?', 'ct-custom' ); ?> <span><?php esc_html_e( 'Let us talk.', 'ct-custom' ); ?></span></h2>
				<p class="ct-cta__text"><?php esc_html_e( 'Tell us what you need. A real person from our team will get back to you within one business day.', 'ct-custom' ); ?></p>
			</div>
			<div class="ct-cta__side">
				<?php if ( $phone ) : ?>
					<p class="ct-cta__label"><?php esc_html_e( 'Prefer to call?', 'ct-custom' ); ?></p>
					<a class="ct-cta__phone" href="tel:<?php echo esc_attr( ct_custom_tel_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
				<?php endif; ?>
				<p class="ct-cta__actions">
					<a class="ct-btn ct-btn--light" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Get in touch', 'ct-custom' ); ?></a>
				</p>
				<?php ct_custom_social_links(); ?>
				<?php if ( $company ) : ?>
					<p class="ct-cta__company"><?php echo esc_html( $company ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Numbered pagination.
 */
function ct_custom_pagination() {
	the_posts_pagination( array(
		'mid_size'           => 1,
		'prev_text'          => __( 'Previous', 'ct-custom' ),
		'next_text'          => __( 'Next', 'ct-custom' ),
		'screen_reader_text' => __( 'Posts navigation', 'ct-custom' ),
	) );
}

if ( ! function_exists( 'ct_custom_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function ct_custom_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf(
			/* translators: %s: post date. */
			esc_html_x( 'Posted on %s', 'post date', 'ct-custom' ),
			'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
		);

		echo '<span class="posted-on">' . $posted_on . '</span>'; // WPCS: XSS OK.
	}
endif;

if ( ! function_exists( 'ct_custom_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function ct_custom_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'ct-custom' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // WPCS: XSS OK.
	}
endif;

if ( ! function_exists( 'ct_custom_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function ct_custom_entry_footer() {
		if ( 'post' === get_post_type() ) {
			$categories_list = get_the_category_list( esc_html__( ', ', 'ct-custom' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'ct-custom' ) . '</span>', $categories_list ); // WPCS: XSS OK.
			}

			$tags_list = get_the_tag_list( '<p class="ct-tags">', ' ', '</p>' );
			if ( $tags_list ) {
				echo $tags_list; // WPCS: XSS OK.
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'ct-custom' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					get_the_title()
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'ct-custom' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				get_the_title()
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'ct_custom_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 */
	function ct_custom_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>
			<figure class="ct-entry__media">
				<?php the_post_thumbnail( 'large' ); ?>
			</figure>
		<?php else : ?>
			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
				the_post_thumbnail( 'medium', array(
					'alt' => the_title_attribute( array(
						'echo' => false,
					) ),
				) );
				?>
			</a>
			<?php
		endif;
	}
endif;
