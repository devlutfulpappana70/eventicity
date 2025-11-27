<?php
/**
 * The template to display the socials in the footer
 *
 * @package EVENTICITY
 * @since EVENTICITY 1.0.10
 */


// Socials
if ( eventicity_is_on( eventicity_get_theme_option( 'socials_in_footer' ) ) ) {
	$eventicity_output = eventicity_get_socials_links();
	if ( '' != $eventicity_output ) {
		?>
		<div class="footer_socials_wrap socials_wrap">
			<div class="footer_socials_inner">
				<?php eventicity_show_layout( $eventicity_output ); ?>
			</div>
		</div>
		<?php
	}
}
