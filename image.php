<?php
/**
 * The template to display the attachment
 *
 * @package EVENTICITY
 * @since EVENTICITY 1.0
 */


get_header();

while ( have_posts() ) {
	the_post();

	// Display post's content
	get_template_part( apply_filters( 'eventicity_filter_get_template_part', 'templates/content', 'single-' . eventicity_get_theme_option( 'single_style' ) ), 'single-' . eventicity_get_theme_option( 'single_style' ) );

	// Parent post navigation.
	$eventicity_posts_navigation = eventicity_get_theme_option( 'posts_navigation' );
	if ( 'links' == $eventicity_posts_navigation ) {
		?>
		<div class="nav-links-single<?php
			if ( ! eventicity_is_off( eventicity_get_theme_option( 'posts_navigation_fixed' ) ) ) {
				echo ' nav-links-fixed fixed';
			}
		?>">
			<?php
			the_post_navigation( apply_filters( 'eventicity_filter_post_navigation_args', array(
					'prev_text' => '<span class="nav-arrow"></span>'
						. '<span class="meta-nav" aria-hidden="true">' . esc_html__( 'Published in', 'eventicity' ) . '</span> '
						. '<span class="screen-reader-text">' . esc_html__( 'Previous post:', 'eventicity' ) . '</span> '
						. '<h5 class="post-title">%title</h5>'
						. '<span class="post_date">%date</span>',
			), 'image' ) );
			?>
		</div>
		<?php
	}

	// Comments
	do_action( 'eventicity_action_before_comments' );
	comments_template();
	do_action( 'eventicity_action_after_comments' );
}

get_footer();
