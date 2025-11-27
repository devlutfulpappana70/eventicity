<?php
/**
 * The template 'Style 2' to displaying related posts
 *
 * @package EVENTICITY
 * @since EVENTICITY 1.0
 */

$eventicity_link        = get_permalink();
$eventicity_post_format = get_post_format();
$eventicity_post_format = empty( $eventicity_post_format ) ? 'standard' : str_replace( 'post-format-', '', $eventicity_post_format );
?><div id="post-<?php the_ID(); ?>" <?php post_class( 'related_item post_format_' . esc_attr( $eventicity_post_format ) ); ?> data-post-id="<?php the_ID(); ?>">
	<?php
	eventicity_show_post_featured(
		array(
			'thumb_ratio'   => '300:223',
			'thumb_size'    => apply_filters( 'eventicity_filter_related_thumb_size', eventicity_get_thumb_size( (int) eventicity_get_theme_option( 'related_posts' ) == 1 ? 'huge' : 'square' ) ),
		)
	);
	?>
	<div class="post_header entry-header">
		<?php
		if ( in_array( get_post_type(), array( 'post', 'attachment' ) ) ) {

			eventicity_show_post_meta(
				array(
					'components' => 'categories',
					'class'      => 'post_meta_categories',
				)
			);

		}
		?>
		<h6 class="post_title entry-title"><a href="<?php echo esc_url( $eventicity_link ); ?>"><?php
			if ( '' == get_the_title() ) {
				esc_html_e( '- No title -', 'eventicity' );
			} else {
				the_title();
			}
		?></a></h6>
	</div>
</div>
