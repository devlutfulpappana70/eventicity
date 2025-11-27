<?php
/* WPC Smart Quick View for WooCommerce support functions
------------------------------------------------------------------------------- */

// Theme init priorities:
// 9 - register other filters (for installer, etc.)
if (!function_exists('eventicity_quick_view_theme_setup9')) {
	add_action( 'after_setup_theme', 'eventicity_quick_view_theme_setup9', 9 );
	function eventicity_quick_view_theme_setup9() {
		if (eventicity_exists_quick_view()) {
			add_action( 'wp_enqueue_scripts', 'eventicity_quick_view_frontend_scripts', 1100 );
			add_filter( 'eventicity_filter_merge_styles', 'eventicity_quick_view_merge_styles' );
		}
		if (is_admin()) {
			add_filter( 'eventicity_filter_tgmpa_required_plugins',		'eventicity_quick_view_tgmpa_required_plugins' );
		}
	}
}

// Filter to add in the required plugins list
if ( !function_exists( 'eventicity_quick_view_tgmpa_required_plugins' ) ) {
	function eventicity_quick_view_tgmpa_required_plugins($list=array()) {
		if (eventicity_storage_isset( 'required_plugins', 'woocommerce' ) && eventicity_storage_get_array( 'required_plugins', 'woocommerce', 'install' ) !== false &&
			eventicity_storage_isset('required_plugins', 'woo-smart-quick-view') && eventicity_storage_get_array( 'required_plugins', 'woo-smart-quick-view', 'install' ) !== false) {
			$list[] = array(
				'name' 		=> eventicity_storage_get_array('required_plugins', 'woo-smart-quick-view', 'title'),
				'slug' 		=> 'woo-smart-quick-view',
				'required' 	=> false
			);
		}
		return $list;
	}
}

// Check if plugin installed and activated
if ( !function_exists( 'eventicity_exists_quick_view' ) ) {
	function eventicity_exists_quick_view() {
		return function_exists('woosq_init');
	}
}

// Enqueue custom scripts
if ( ! function_exists( 'eventicity_quick_view_frontend_scripts' ) ) {
	function eventicity_quick_view_frontend_scripts() {
		if ( eventicity_is_on( eventicity_get_theme_option( 'debug_mode' ) ) ) {
			$eventicity_url = eventicity_get_file_url( 'plugins/woo-smart-quick-view/woo-smart-quick-view.css' );
			if ( '' != $eventicity_url ) {
				wp_enqueue_style( 'eventicity-woo-smart-quick-view', $eventicity_url, array(), null );
			}
		}
	}
}

// Merge custom styles
if ( ! function_exists( 'eventicity_quick_view_merge_styles' ) ) {
	function eventicity_quick_view_merge_styles( $list ) {
		$list['plugins/woo-smart-quick-view/woo-smart-quick-view.css'] = true;
		return $list;
	}
}

// Add plugin-specific colors and fonts to the custom CSS
if ( eventicity_exists_quick_view() ) {
	require_once eventicity_get_file_dir( 'plugins/woo-smart-quick-view/woo-smart-quick-view-style.php' );
}


// One-click import support
//------------------------------------------------------------------------

// Check plugin in the required plugins
if ( !function_exists( 'eventicity_quick_view_importer_required_plugins' ) ) {
    if (is_admin()) add_filter( 'trx_addons_filter_importer_required_plugins',	'eventicity_quick_view_importer_required_plugins', 10, 2 );
    function eventicity_quick_view_importer_required_plugins($not_installed='', $list='') {
        if (strpos($list, 'woo-smart-quick-view')!==false && !eventicity_exists_quick_view() )
            $not_installed .= '<br>' . esc_html__('WPC Smart Quick View for WooCommerce', 'eventicity');
        return $not_installed;
    }
}

// Set plugin's specific importer options
if ( !function_exists( 'eventicity_quick_view_importer_set_options' ) ) {
    if (is_admin()) add_filter( 'trx_addons_filter_importer_options',	'eventicity_quick_view_importer_set_options' );
    function eventicity_quick_view_importer_set_options($options=array()) {
        if ( eventicity_exists_quick_view() && in_array('woo-smart-quick-view', $options['required_plugins']) ) {
            $options['additional_options'][] = 'woosq_%';
        }
        return $options;
    }
}