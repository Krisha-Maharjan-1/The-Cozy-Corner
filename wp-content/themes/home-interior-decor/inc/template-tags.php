<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package Home Interior Decor
 * @subpackage home_interior_decor
 */

/**
 * Returns true if a blog has more than 1 category.
 *
 * @return bool
 */
function home_interior_decor_categorized_blog() {
	$home_interior_decor_category_count = get_transient( 'home_interior_decor_categories' );

	if ( false === $home_interior_decor_category_count ) {
		// Create an array of all the categories that are attached to posts.
		$home_interior_decor_categories = get_categories( array(
			'fields'     => 'ids',
			'hide_empty' => 1,
			// We only need to know if there is more than one category.
			'number'     => 2,
		) );

		// Count the number of categories that are attached to the posts.
		$home_interior_decor_category_count = count( $home_interior_decor_categories );

		set_transient( 'home_interior_decor_categories', $home_interior_decor_category_count );
	}

	// Allow viewing case of 0 or 1 categories in post preview.
	if ( is_preview() ) {
		return true;
	}

	return $home_interior_decor_category_count > 1;
}

if ( ! function_exists( 'home_interior_decor_the_custom_logo' ) ) :
/**
 * Displays the optional custom logo.
 *
 * Does nothing if the custom logo is not available.
 *
 * @since Home Interior Decor
 */
function home_interior_decor_the_custom_logo() {
	if ( function_exists( 'the_custom_logo' ) ) {
		the_custom_logo();
	}
}
endif;

/**
 * Flush out the transients used in home_interior_decor_categorized_blog.
 */
function home_interior_decor_category_transient_flusher() {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	// Like, beat it. Dig?
	delete_transient( 'home_interior_decor_categories' );
}
add_action( 'edit_category', 'home_interior_decor_category_transient_flusher' );
add_action( 'save_post',     'home_interior_decor_category_transient_flusher' );