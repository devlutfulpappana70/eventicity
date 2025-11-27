<?php
/**
 * The template to display default site footer
 *
 * @package EVENTICITY
 * @since EVENTICITY 1.0.10
 */

?>
<footer class="footer_wrap footer_default
<?php
$eventicity_footer_scheme = eventicity_get_theme_option( 'footer_scheme' );
if ( ! empty( $eventicity_footer_scheme ) && ! eventicity_is_inherit( $eventicity_footer_scheme  ) ) {
	echo ' scheme_' . esc_attr( $eventicity_footer_scheme );
}
?>
				">
	<?php

	// Footer widgets area
	get_template_part( apply_filters( 'eventicity_filter_get_template_part', 'templates/footer-widgets' ) );

	// Logo
	get_template_part( apply_filters( 'eventicity_filter_get_template_part', 'templates/footer-logo' ) );

	// Socials
	get_template_part( apply_filters( 'eventicity_filter_get_template_part', 'templates/footer-socials' ) );

	// Copyright area
	get_template_part( apply_filters( 'eventicity_filter_get_template_part', 'templates/footer-copyright' ) );

	?>
</footer><!-- /.footer_wrap -->
