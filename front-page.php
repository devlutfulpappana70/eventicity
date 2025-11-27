<?php
/**
 * The Front Page template file.
 *
 * @package EVENTICITY
 * @since EVENTICITY 1.0.31
 */

get_header();

// If front-page is a static page
if ( get_option( 'show_on_front' ) == 'page' ) {

	// If Front Page Builder is enabled - display sections
	if ( eventicity_is_on( eventicity_get_theme_option( 'front_page_enabled', false ) ) ) {

		if ( have_posts() ) {
			the_post();
		}

		$eventicity_sections = eventicity_array_get_keys_by_value( eventicity_get_theme_option( 'front_page_sections' ) );
		if ( is_array( $eventicity_sections ) ) {
			foreach ( $eventicity_sections as $eventicity_section ) {
				get_template_part( apply_filters( 'eventicity_filter_get_template_part', 'front-page/section', $eventicity_section ), $eventicity_section );
			}
		}

		// Else if this page is a blog archive
	} elseif ( is_page_template( 'blog.php' ) ) {
		get_template_part( apply_filters( 'eventicity_filter_get_template_part', 'blog' ) );

		// Else - display a native page content
	} else {
		get_template_part( apply_filters( 'eventicity_filter_get_template_part', 'page' ) );
	}

	// Else get the template 'index.php' to show posts
} else {
	get_template_part( apply_filters( 'eventicity_filter_get_template_part', 'index' ) );
}

get_footer();
