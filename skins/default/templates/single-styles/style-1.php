<?php
/**
 * The "Style 1" template to display the post header of the single post or attachment:
 * featured image and title placed in the post header
 *
 * @package EVENTICITY
 * @since EVENTICITY 1.75.0
 */

if ( apply_filters( 'eventicity_filter_single_post_header', is_singular( 'post' ) || is_singular( 'attachment' ) ) ) {
	$eventicity_post_format = str_replace( 'post-format-', '', get_post_format() );
    $post_meta = in_array( $eventicity_post_format, array( 'video' ) ) ? get_post_meta( get_the_ID(), 'trx_addons_options', true ) : false;
    $video_autoplay = ! empty( $post_meta['video_autoplay'] )
        && ! empty( $post_meta['video_list'] )
        && is_array( $post_meta['video_list'] )
        && count( $post_meta['video_list'] ) == 1
        && ( ! empty( $post_meta['video_list'][0]['video_url'] ) || ! empty( $post_meta['video_list'][0]['video_embed'] ) );

    // Featured image
	ob_start();
	eventicity_show_post_featured_image( array(
		'thumb_bg'  => true,
		'popup'     => true,
        'class_avg' => in_array( $eventicity_post_format, array( 'video' ) )
            ? ( ! $video_autoplay
                ? 'content_wrap'
                : 'with_thumb post_featured_bg with_video with_video_autoplay'
            )
            : '',
        'autoplay'  => $video_autoplay,
        'post_meta' => $post_meta
	) );
	$eventicity_post_header = ob_get_contents();
	ob_end_clean();
	$eventicity_with_featured_image = eventicity_is_with_featured_image( $eventicity_post_header );

	// Post title and meta
	ob_start();
	eventicity_show_post_title_and_meta( array(
										'content_wrap'  => true,
										'share_type'    => 'list',
										'show_labels'   => true,
										'author_avatar' => $eventicity_with_featured_image,
										'add_spaces'    => true,
										)
									);
	$eventicity_post_header .= ob_get_contents();
	ob_end_clean();

	if ( strpos( $eventicity_post_header, 'post_featured' ) !== false
		|| strpos( $eventicity_post_header, 'post_title' ) !== false
		|| strpos( $eventicity_post_header, 'post_meta' ) !== false
	) {
        do_action( 'eventicity_action_before_post_header' );

        ?>
		<div class="post_header_wrap post_header_wrap_in_header post_header_wrap_style_<?php
			echo esc_attr( eventicity_get_theme_option( 'single_style' ) );
			if ( $eventicity_with_featured_image ) {
				echo ' with_featured_image';
			}
		?>">
			<?php
			eventicity_show_layout( $eventicity_post_header );
			?>
		</div>
		<?php
        do_action( 'eventicity_action_after_post_header' );

    }
}
