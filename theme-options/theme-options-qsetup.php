<?php
/**
 * Quick Setup Section in the Theme Panel
 *
 * @package EVENTICITY
 * @since EVENTICITY 1.0.48
 */


// Load required styles and scripts for admin mode
if ( ! function_exists( 'eventicity_options_qsetup_add_scripts' ) ) {
	add_action("admin_enqueue_scripts", 'eventicity_options_qsetup_add_scripts');
	function eventicity_options_qsetup_add_scripts() {
		if ( ! EVENTICITY_THEME_FREE ) {
			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : false;
			if ( is_object( $screen ) && ! empty( $screen->id ) && false !== strpos($screen->id, 'page_trx_addons_theme_panel') ) {
				wp_enqueue_style( 'eventicity-fontello', eventicity_get_file_url( 'css/font-icons/css/fontello.css' ), array(), null );
				wp_enqueue_script( 'jquery-ui-tabs', false, array( 'jquery', 'jquery-ui-core' ), null, true );
				wp_enqueue_script( 'jquery-ui-accordion', false, array( 'jquery', 'jquery-ui-core' ), null, true );
				wp_enqueue_script( 'eventicity-options', eventicity_get_file_url( 'theme-options/theme-options.js' ), array( 'jquery' ), null, true );
				wp_localize_script( 'eventicity-options', 'eventicity_dependencies', eventicity_get_theme_dependencies() );
				wp_localize_script(	'eventicity-options', 'eventicity_options_vars', apply_filters(
					'eventicity_filter_options_vars', array(
						'max_load_fonts'            => eventicity_get_theme_setting( 'max_load_fonts' ),
						'save_only_changed_options' => eventicity_get_theme_setting( 'save_only_changed_options' ),
					)
				) );
			}
		}
	}
}


// Add step to the 'Quick Setup'
if ( ! function_exists( 'eventicity_options_qsetup_theme_panel_steps' ) ) {
	add_filter( 'trx_addons_filter_theme_panel_steps', 'eventicity_options_qsetup_theme_panel_steps' );
	function eventicity_options_qsetup_theme_panel_steps( $steps ) {
		if ( ! EVENTICITY_THEME_FREE ) {
			$steps = eventicity_array_merge( $steps, array( 'qsetup' => esc_html__( 'Start customizing your theme.', 'eventicity' ) ) );
		}
		return $steps;
	}
}


// Add tab link 'Quick Setup'
if ( ! function_exists( 'eventicity_options_qsetup_theme_panel_tabs' ) ) {
	add_filter( 'trx_addons_filter_theme_panel_tabs', 'eventicity_options_qsetup_theme_panel_tabs' );
	function eventicity_options_qsetup_theme_panel_tabs( $tabs ) {
		if ( ! EVENTICITY_THEME_FREE ) {
			eventicity_array_insert_after( $tabs, 'plugins', array( 'qsetup' => esc_html__( 'Quick Setup', 'eventicity' ) ) );
		}
		return $tabs;
	}
}

// Add accent colors to the 'Quick Setup' section in the Theme Panel
if ( ! function_exists( 'eventicity_options_qsetup_add_accent_colors' ) ) {
	add_filter( 'eventicity_filter_qsetup_options', 'eventicity_options_qsetup_add_accent_colors' );
	function eventicity_options_qsetup_add_accent_colors( $options ) {
		return eventicity_array_merge(
			array(
				'colors_info'        => array(
					'title'    => esc_html__( 'Theme Colors', 'eventicity' ),
					'desc'     => '',
					'qsetup'   => esc_html__( 'General', 'eventicity' ),
					'type'     => 'info',
				),
				'colors_' . eventicity_get_scheme_color_name( 'text_link' ) => array(
					'title'    => esc_html__( 'Accent color 1', 'eventicity' ),
					'desc'     => wp_kses_data( __( "Color of the links", 'eventicity' ) ),
					'std'      => '',
					'val'      => eventicity_get_scheme_color( 'text_link' ),
					'qsetup'   => esc_html__( 'General', 'eventicity' ),
					'type'     => 'color',
				),
				'colors_' . eventicity_get_scheme_color_name( 'text_hover' ) => array(
					'title'    => esc_html__( 'Accent color 1 (hovered state)', 'eventicity' ),
					'desc'     => wp_kses_data( __( "Color of the hovered state of the links", 'eventicity' ) ),
					'std'      => '',
					'val'      => eventicity_get_scheme_color( 'text_hover' ),
					'qsetup'   => esc_html__( 'General', 'eventicity' ),
					'type'     => 'color',
				),
				'colors_' . eventicity_get_scheme_color_name( 'text_link2' )  => array(
					'title'    => esc_html__( 'Accent color 2', 'eventicity' ),
					'desc'     => wp_kses_data( __( "Color of the accented areas", 'eventicity' ) ),
					'std'      => '',
					'val'      => eventicity_get_scheme_color( 'text_link2' ),
					'qsetup'   => esc_html__( 'General', 'eventicity' ),
					'type'     => 'color',
				),
				'colors_' . eventicity_get_scheme_color_name( 'text_hover2' ) => array(
					'title'    => esc_html__( 'Accent color 2 (hovered state)', 'eventicity' ),
					'desc'     => wp_kses_data( __( "Color of the hovered state of the accented areas", 'eventicity' ) ),
					'std'      => '',
					'val'      => eventicity_get_scheme_color( 'text_hover2' ),
					'qsetup'   => esc_html__( 'General', 'eventicity' ),
					'type'     => 'color',
				),
				'colors_' . eventicity_get_scheme_color_name( 'text_link3' )  => array(
					'title'    => esc_html__( 'Accent color 3', 'eventicity' ),
					'desc'     => wp_kses_data( __( "Color of the another accented areas", 'eventicity' ) ),
					'std'      => '',
					'val'      => eventicity_get_scheme_color( 'text_link3' ),
					'qsetup'   => esc_html__( 'General', 'eventicity' ),
					'type'     => 'color',
				),
				'colors_' . eventicity_get_scheme_color_name( 'text_hover3' ) => array(
					'title'    => esc_html__( 'Accent color 3 (hovered state)', 'eventicity' ),
					'desc'     => wp_kses_data( __( "Color of the hovered state of the another accented areas", 'eventicity' ) ),
					'std'      => '',
					'val'      => eventicity_get_scheme_color( 'text_hover3' ),
					'qsetup'   => esc_html__( 'General', 'eventicity' ),
					'type'     => 'color',
				),
			),
			$options
		);
	}
}

// Display 'Quick Setup' section in the Theme Panel
if ( ! function_exists( 'eventicity_options_qsetup_theme_panel_section' ) ) {
	add_action( 'trx_addons_action_theme_panel_section', 'eventicity_options_qsetup_theme_panel_section', 10, 2);
	function eventicity_options_qsetup_theme_panel_section( $tab_id, $theme_info ) {
		if ( 'qsetup' !== $tab_id ) return;
		?>
		<div id="trx_addons_theme_panel_section_<?php echo esc_attr($tab_id); ?>" class="trx_addons_tabs_section">

			<?php do_action('trx_addons_action_theme_panel_section_start', $tab_id, $theme_info); ?>
			
			<div class="trx_addons_theme_panel_section_content trx_addons_theme_panel_qsetup">

				<?php do_action('trx_addons_action_theme_panel_before_section_title', $tab_id, $theme_info); ?>

				<h1 class="trx_addons_theme_panel_section_title">
					<?php esc_html_e( 'Quick Setup', 'eventicity' ); ?>
				</h1>

				<?php do_action('trx_addons_action_theme_panel_after_section_title', $tab_id, $theme_info); ?>
				
				<div class="trx_addons_theme_panel_section_description">
					<p>
						<?php
						echo wp_kses_data( __( 'Here you can customize the basic settings of your website.', 'eventicity' ) )
							. ' '
							. wp_kses_data( sprintf(
								__( 'For a detailed customization, go to %s.', 'eventicity' ),
								'<a href="' . esc_url(admin_url() . 'customize.php') . '">' . esc_html__( 'Customizer', 'eventicity' ) . '</a>'
								. ( EVENTICITY_THEME_FREE 
									? ''
									: ' ' . esc_html__( 'or', 'eventicity' ) . ' ' . '<a href="' . esc_url( get_admin_url( null, 'admin.php?page=trx_addons_theme_panel' ) ) . '">' . esc_html__( 'Theme Options', 'eventicity' ) . '</a>'
									)
								)
							);
						echo ' ' . wp_kses_data( __( "If you've imported the demo data, you may skip this step, since all the necessary settings have already been applied.", 'eventicity' ) );
						?>
					</p>
				</div>

				<?php
				do_action('trx_addons_action_theme_panel_before_qsetup', $tab_id, $theme_info);

				eventicity_options_qsetup_show();

				do_action('trx_addons_action_theme_panel_after_qsetup', $tab_id, $theme_info);

				do_action('trx_addons_action_theme_panel_after_section_data', $tab_id, $theme_info);
				?>

			</div>

			<?php do_action('trx_addons_action_theme_panel_section_end', $tab_id, $theme_info); ?>

		</div>
		<?php
	}
}


// Display options
if ( ! function_exists( 'eventicity_options_qsetup_show' ) ) {
	function eventicity_options_qsetup_show() {
		$tabs_titles  = array();
		$tabs_content = array();
		$options      = apply_filters( 'eventicity_filter_qsetup_options', eventicity_storage_get( 'options' ) );
		// Show fields
		$cnt = 0;
		foreach ( $options as $k => $v ) {
			if ( empty( $v['qsetup'] ) ) {
				continue;
			}
			if ( is_bool( $v['qsetup'] ) ) {
				$v['qsetup'] = esc_html__( 'General', 'eventicity' );
			}
			if ( ! isset( $tabs_titles[ $v['qsetup'] ] ) ) {
				$tabs_titles[ $v['qsetup'] ]  = $v['qsetup'];
				$tabs_content[ $v['qsetup'] ] = '';
			}
			if ( 'info' !== $v['type'] ) {
				$cnt++;
				if ( ! empty( $v['class'] ) ) {
					$v['class'] = str_replace( array( 'eventicity_column-1_2', 'eventicity_new_row' ), '', $v['class'] );
				}
				$v['class'] = ( ! empty( $v['class'] ) ? $v['class'] . ' ' : '' ) . 'eventicity_column-1_2' . ( $cnt % 2 == 1 ? ' eventicity_new_row' : '' );
			} else {
				$cnt = 0;
			}
			$tabs_content[ $v['qsetup'] ] .= eventicity_options_show_field( $k, $v );
		}
		if ( count( $tabs_titles ) > 0 ) {
			?>
			<div class="eventicity_options eventicity_options_qsetup">
				<form action="<?php echo esc_url( get_admin_url( null, 'admin.php?page=trx_addons_theme_panel' ) ); ?>" class="trx_addons_theme_panel_section_form" name="trx_addons_theme_panel_qsetup_form" method="post">
					<input type="hidden" name="qsetup_options_nonce" value="<?php echo esc_attr( wp_create_nonce( admin_url() ) ); ?>" />
					<?php
					if ( count( $tabs_titles ) > 1 ) {
						?>
						<div id="eventicity_options_tabs" class="eventicity_tabs">
							<ul>
								<?php
								$cnt = 0;
								foreach ( $tabs_titles as $k => $v ) {
									$cnt++;
									?>
									<li><a href="#eventicity_options_<?php echo esc_attr( $cnt ); ?>"><?php echo esc_html( $v ); ?></a></li>
									<?php
								}
								?>
							</ul>
							<?php
							$cnt = 0;
							foreach ( $tabs_content as $k => $v ) {
								$cnt++;
								?>
								<div id="eventicity_options_<?php echo esc_attr( $cnt ); ?>" class="eventicity_tabs_section eventicity_options_section">
									<?php eventicity_show_layout( $v ); ?>
								</div>
								<?php
							}
							?>
						</div>
						<?php
					} else {
						?>
						<div class="eventicity_options_section">
							<?php eventicity_show_layout( eventicity_array_get_first( $tabs_content, false ) ); ?>
						</div>
						<?php
					}
					?>
					<div class="eventicity_options_buttons trx_buttons">
						<a href="#" class="eventicity_options_button_submit trx_addons_button trx_addons_button_accent" tabindex="0"><?php esc_html_e( 'Save Options', 'eventicity' ); ?></a>
					</div>
				</form>
			</div>
			<?php
		}
	}
}


// Save quick setup options
if ( ! function_exists( 'eventicity_options_qsetup_save_options' ) ) {
	add_action( 'after_setup_theme', 'eventicity_options_qsetup_save_options', 4 );
	function eventicity_options_qsetup_save_options() {

		if ( ! isset( $_REQUEST['page'] ) || 'trx_addons_theme_panel' != $_REQUEST['page'] || '' == eventicity_get_value_gp( 'qsetup_options_nonce' ) ) {
			return;
		}

		// verify nonce
		if ( ! wp_verify_nonce( eventicity_get_value_gp( 'qsetup_options_nonce' ), admin_url() ) ) {
			trx_addons_set_admin_message( esc_html__( 'Bad security code! Options are not saved!', 'eventicity' ), 'error', true );
			return;
		}

		// Check permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			trx_addons_set_admin_message( esc_html__( 'Manage options is denied for the current user! Options are not saved!', 'eventicity' ), 'error', true );
			return;
		}

		// Prepare colors for Theme Options
		$scheme_storage = get_theme_mod( 'scheme_storage' );
		if ( empty( $scheme_storage ) ) {
			$scheme_storage = eventicity_get_scheme_storage();
		}
		if ( ! empty( $scheme_storage ) ) {
			$schemes = eventicity_unserialize( $scheme_storage );
			if ( is_array( $schemes ) ) {
				$main_scheme = eventicity_storage_get_array( 'schemes_sorted', 0 );
				$color_scheme = get_theme_mod( $main_scheme, eventicity_storage_get_array( 'options', $main_scheme, 'std' ) );
				if ( empty( $color_scheme ) ) {
					$color_scheme = eventicity_array_get_first( $schemes );
				}
				if ( ! empty( $schemes[ $color_scheme ] ) ) {
					$schemes_simple = eventicity_storage_get( 'schemes_simple' );
					// Get posted data and calculate substitutions
					$need_save = false;
					foreach ( $schemes[ $color_scheme ][ 'colors' ] as $k => $v ) {
						$v2 = eventicity_get_value_gp( "eventicity_options_field_colors_{$k}" );
						if ( ! empty( $v2 ) && $v != $v2 ) {
							$schemes[ $color_scheme ][ 'colors' ][ $k ] = $v2;
							$need_save = true;
							// Сalculate substitutions
							if ( isset( $schemes_simple[ $k ] ) && is_array( $schemes_simple[ $k ] ) ) {
								foreach ( $schemes_simple[ $k ] as $color => $level ) {
									$new_v2 = $v2;
									// Make color_value darker or lighter
									if ( 1 != $level ) {
										$hsb = eventicity_hex2hsb( $new_v2 );
										$hsb[ 'b' ] = min( 100, max( 0, $hsb[ 'b' ] * ( $hsb[ 'b' ] < 70 ? 2 - $level : $level ) ) );
										$new_v2 = eventicity_hsb2hex( $hsb );
									}
									$schemes[ $color_scheme ][ 'colors' ][ $color ] = $new_v2;
								}
							}
						}
					}
					// Put new values to the POST
					if ( $need_save ) {
						$_POST[ 'eventicity_options_field_scheme_storage' ] = serialize( $schemes );
					}
				}
			}
		}

		// Save options
		eventicity_options_update( null, 'eventicity_options_field_' );

		// Return result
		trx_addons_set_admin_message( esc_html__( 'Options are saved', 'eventicity' ), 'success', true );
		wp_redirect( get_admin_url( null, 'admin.php?page=trx_addons_theme_panel#trx_addons_theme_panel_section_qsetup' ) );
		exit();
	}
}
