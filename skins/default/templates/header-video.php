<?php
/**
 * The template to display the background video in the header
 *
 * @package EVENTICITY
 * @since EVENTICITY 1.0.14
 */
$eventicity_header_video = eventicity_get_header_video();
$eventicity_embed_video  = '';
if ( ! empty( $eventicity_header_video ) && ! eventicity_is_from_uploads( $eventicity_header_video ) ) {
	if ( eventicity_is_youtube_url( $eventicity_header_video ) && preg_match( '/[=\/]([^=\/]*)$/', $eventicity_header_video, $matches ) && ! empty( $matches[1] ) ) {
		?><div id="background_video" data-youtube-code="<?php echo esc_attr( $matches[1] ); ?>"></div>
		<?php
	} else {
		?>
		<div id="background_video"><?php eventicity_show_layout( eventicity_get_embed_video( $eventicity_header_video ) ); ?></div>
		<?php
	}
}
