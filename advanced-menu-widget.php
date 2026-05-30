<?php
/**
 * Plugin Name:       Advanced Menu Widget for Elementor
 * Description:       Adds a fully styleable Advanced Menu widget (vertical & horizontal layouts) to the Elementor editor.
 * Version:           1.0.0
 * Author:            Advanced Menu Widget
 * Text Domain:       advanced-menu-widget
 * Requires PHP:      7.4
 * Requires at least: 5.8
 * Elementor tested up to: 3.21.0
 * Elementor Pro tested up to: 3.21.0
 *
 * @package AdvancedMenuWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'AMW_VERSION', '1.0.0' );
define( 'AMW_PLUGIN_FILE', __FILE__ );
define( 'AMW_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AMW_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Verify Elementor is active and meets the minimum version.
 *
 * @return bool
 */
function amw_is_elementor_ready() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return false;
	}

	if ( ! defined( 'ELEMENTOR_VERSION' ) || version_compare( ELEMENTOR_VERSION, '3.5.0', '<' ) ) {
		return false;
	}

	return true;
}

/**
 * Show admin notice when Elementor is missing or outdated.
 */
function amw_admin_notice_missing_elementor() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	echo '<div class="notice notice-warning is-dismissible"><p>';
	echo esc_html__( 'Advanced Menu Widget requires Elementor 3.5.0 or higher to be installed and active.', 'advanced-menu-widget' );
	echo '</p></div>';
}

/**
 * Register the custom Elementor category for this widget.
 *
 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager instance.
 */
function amw_register_category( $elements_manager ) {
	$elements_manager->add_category(
		'advanced-menu-widget',
		array(
			'title' => esc_html__( 'Advanced Menu', 'advanced-menu-widget' ),
			'icon'  => 'eicon-menu-bar',
		)
	);
}

/**
 * Register widgets with Elementor's widgets manager.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 */
function amw_register_widgets( $widgets_manager ) {
	require_once AMW_PLUGIN_DIR . 'includes/widgets/class-advanced-menu-widget.php';
	$widgets_manager->register( new \AMW\Widgets\Advanced_Menu_Widget() );
}

/**
 * Bootstrap the plugin.
 */
function amw_bootstrap() {
	if ( ! amw_is_elementor_ready() ) {
		add_action( 'admin_notices', 'amw_admin_notice_missing_elementor' );
		return;
	}

	add_action( 'elementor/elements/categories_registered', 'amw_register_category' );
	add_action( 'elementor/widgets/register', 'amw_register_widgets' );

	// Register the structural stylesheet so get_style_depends() can enqueue it on demand.
	add_action( 'wp_enqueue_scripts', 'amw_register_assets' );
	add_action( 'elementor/editor/after_enqueue_styles', 'amw_register_assets' );
	add_action( 'elementor/preview/enqueue_styles', 'amw_register_assets' );
}
add_action( 'plugins_loaded', 'amw_bootstrap' );

/**
 * Register front-end / editor assets.
 */
function amw_register_assets() {
	wp_register_style(
		'amw-advanced-menu',
		AMW_PLUGIN_URL . 'assets/advanced-menu.css',
		array(),
		AMW_VERSION
	);
}
