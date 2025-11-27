<article <?php post_class( 'post_item_single post_item_404' ); ?>>
	<div class="post_content">
	<h1 class="page_title">
		<span> <?php esc_html_e( '4', 'eventicity' ); ?> </span>
		<img src="<?php echo esc_url( eventicity_get_file_url( '/images/realistic-coffee-cup-with-top-view.png' ) ); ?>" alt=" <?php esc_attr_e( '404', 'eventicity' ); ?>" >
		<span> <?php esc_html_e( '4', 'eventicity' ); ?> </span>	
	</h1>
		<div class="page_info">
			<h3 class="page_subtitle"><?php esc_html_e( 'Oops...', 'eventicity' ); ?></h3>
			<p class="page_description"><?php echo wp_kses( __( "We're sorry, but something went wrong.", 'eventicity' ), 'eventicity_kses_content' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="go_home theme_button"><?php esc_html_e( 'View Homepage', 'eventicity' ); ?></a>
		</div>
	</div>
</article>