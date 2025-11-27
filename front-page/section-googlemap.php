<div class="front_page_section front_page_section_googlemap<?php
	$eventicity_scheme = eventicity_get_theme_option( 'front_page_googlemap_scheme' );
	if ( ! empty( $eventicity_scheme ) && ! eventicity_is_inherit( $eventicity_scheme ) ) {
		echo ' scheme_' . esc_attr( $eventicity_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( eventicity_get_theme_option( 'front_page_googlemap_paddings' ) );
	if ( eventicity_get_theme_option( 'front_page_googlemap_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$eventicity_css      = '';
		$eventicity_bg_image = eventicity_get_theme_option( 'front_page_googlemap_bg_image' );
		if ( ! empty( $eventicity_bg_image ) ) {
			$eventicity_css .= 'background-image: url(' . esc_url( eventicity_get_attachment_url( $eventicity_bg_image ) ) . ');';
		}
		if ( ! empty( $eventicity_css ) ) {
			echo ' style="' . esc_attr( $eventicity_css ) . '"';
		}
		?>
>
<?php
	// Add anchor
	$eventicity_anchor_icon = eventicity_get_theme_option( 'front_page_googlemap_anchor_icon' );
	$eventicity_anchor_text = eventicity_get_theme_option( 'front_page_googlemap_anchor_text' );
if ( ( ! empty( $eventicity_anchor_icon ) || ! empty( $eventicity_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_googlemap"'
									. ( ! empty( $eventicity_anchor_icon ) ? ' icon="' . esc_attr( $eventicity_anchor_icon ) . '"' : '' )
									. ( ! empty( $eventicity_anchor_text ) ? ' title="' . esc_attr( $eventicity_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_googlemap_inner
		<?php
		$eventicity_layout = eventicity_get_theme_option( 'front_page_googlemap_layout' );
		echo ' front_page_section_layout_' . esc_attr( $eventicity_layout );
		if ( eventicity_get_theme_option( 'front_page_googlemap_fullheight' ) ) {
			echo ' eventicity-full-height sc_layouts_flex sc_layouts_columns_middle';
		}
		?>
		"
			<?php
			$eventicity_css      = '';
			$eventicity_bg_mask  = eventicity_get_theme_option( 'front_page_googlemap_bg_mask' );
			$eventicity_bg_color_type = eventicity_get_theme_option( 'front_page_googlemap_bg_color_type' );
			if ( 'custom' == $eventicity_bg_color_type ) {
				$eventicity_bg_color = eventicity_get_theme_option( 'front_page_googlemap_bg_color' );
			} elseif ( 'scheme_bg_color' == $eventicity_bg_color_type ) {
				$eventicity_bg_color = eventicity_get_scheme_color( 'bg_color', $eventicity_scheme );
			} else {
				$eventicity_bg_color = '';
			}
			if ( ! empty( $eventicity_bg_color ) && $eventicity_bg_mask > 0 ) {
				$eventicity_css .= 'background-color: ' . esc_attr(
					1 == $eventicity_bg_mask ? $eventicity_bg_color : eventicity_hex2rgba( $eventicity_bg_color, $eventicity_bg_mask )
				) . ';';
			}
			if ( ! empty( $eventicity_css ) ) {
				echo ' style="' . esc_attr( $eventicity_css ) . '"';
			}
			?>
	>
		<div class="front_page_section_content_wrap front_page_section_googlemap_content_wrap
		<?php
		if ( 'fullwidth' != $eventicity_layout ) {
			echo ' content_wrap';
		}
		?>
		">
			<?php
			// Content wrap with title and description
			$eventicity_caption     = eventicity_get_theme_option( 'front_page_googlemap_caption' );
			$eventicity_description = eventicity_get_theme_option( 'front_page_googlemap_description' );
			if ( ! empty( $eventicity_caption ) || ! empty( $eventicity_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				if ( 'fullwidth' == $eventicity_layout ) {
					?>
					<div class="content_wrap">
					<?php
				}
					// Caption
				if ( ! empty( $eventicity_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<h2 class="front_page_section_caption front_page_section_googlemap_caption front_page_block_<?php echo ! empty( $eventicity_caption ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( $eventicity_caption, 'eventicity_kses_content' );
					?>
					</h2>
					<?php
				}

					// Description (text)
				if ( ! empty( $eventicity_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<div class="front_page_section_description front_page_section_googlemap_description front_page_block_<?php echo ! empty( $eventicity_description ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( wpautop( $eventicity_description ), 'eventicity_kses_content' );
					?>
					</div>
					<?php
				}
				if ( 'fullwidth' == $eventicity_layout ) {
					?>
					</div>
					<?php
				}
			}

			// Content (text)
			$eventicity_content = eventicity_get_theme_option( 'front_page_googlemap_content' );
			if ( ! empty( $eventicity_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				if ( 'columns' == $eventicity_layout ) {
					?>
					<div class="front_page_section_columns front_page_section_googlemap_columns columns_wrap">
						<div class="column-1_3">
					<?php
				} elseif ( 'fullwidth' == $eventicity_layout ) {
					?>
					<div class="content_wrap">
					<?php
				}

				?>
				<div class="front_page_section_content front_page_section_googlemap_content front_page_block_<?php echo ! empty( $eventicity_content ) ? 'filled' : 'empty'; ?>">
				<?php
					echo wp_kses( $eventicity_content, 'eventicity_kses_content' );
				?>
				</div>
				<?php

				if ( 'columns' == $eventicity_layout ) {
					?>
					</div><div class="column-2_3">
					<?php
				} elseif ( 'fullwidth' == $eventicity_layout ) {
					?>
					</div>
					<?php
				}
			}

			// Widgets output
			?>
			<div class="front_page_section_output front_page_section_googlemap_output">
				<?php
				if ( is_active_sidebar( 'front_page_googlemap_widgets' ) ) {
					dynamic_sidebar( 'front_page_googlemap_widgets' );
				} elseif ( current_user_can( 'edit_theme_options' ) ) {
					if ( ! eventicity_exists_trx_addons() ) {
						eventicity_customizer_need_trx_addons_message();
					} else {
						eventicity_customizer_need_widgets_message( 'front_page_googlemap_caption', 'ThemeREX Addons - Google map' );
					}
				}
				?>
			</div>
			<?php

			if ( 'columns' == $eventicity_layout && ( ! empty( $eventicity_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				</div></div>
				<?php
			}
			?>
		</div>
	</div>
</div>
