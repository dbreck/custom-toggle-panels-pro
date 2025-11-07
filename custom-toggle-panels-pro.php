<?php
/**
 * Plugin Name: Custom Toggle Panels Pro
 * Plugin URI: https://example.com/custom-toggle-panels-pro
 * Description: Advanced toggle panels with customizable colors and accordion functionality for WordPress
 * Version: 1.0.0
 * Author: Danny Breckenridge
 * Author URI: https://example.com
 * Text Domain: custom-toggle-panels-pro
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}

/**
 * Currently plugin version.
 */
define( 'CUSTOM_TOGGLE_PANELS_PRO_VERSION', '1.0.0' );
define( 'CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 */
function activate_custom_toggle_panels_pro() {
    require_once CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_DIR . 'includes/class-post-types.php';
    $plugin_post_types = new Custom_Toggle_Panels_Pro_Post_Types();
    $plugin_post_types->register_post_types();
    
    // Clear permalinks
    flush_rewrite_rules();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_custom_toggle_panels_pro() {
    // Clear permalinks
    flush_rewrite_rules();
}

register_activation_hook( __FILE__, 'activate_custom_toggle_panels_pro' );
register_deactivation_hook( __FILE__, 'deactivate_custom_toggle_panels_pro' );

/**
 * Load the required dependencies for this plugin.
 */
require_once CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_DIR . 'includes/class-post-types.php';
require_once CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_DIR . 'includes/class-shortcodes.php';
require_once CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_DIR . 'admin/class-admin.php';
require_once CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_DIR . 'public/class-public.php';

/**
 * Begins execution of the plugin.
 */
function run_custom_toggle_panels_pro() {
    // Initialize post types
    $plugin_post_types = new Custom_Toggle_Panels_Pro_Post_Types();
    $plugin_post_types->init();

    // Initialize shortcodes
    $plugin_shortcodes = new Custom_Toggle_Panels_Pro_Shortcodes();
    $plugin_shortcodes->init();

    // Initialize admin
    if ( is_admin() ) {
        $plugin_admin = new Custom_Toggle_Panels_Pro_Admin();
        $plugin_admin->init();
    }

    // Initialize public
    $plugin_public = new Custom_Toggle_Panels_Pro_Public();
    $plugin_public->init();
}
run_custom_toggle_panels_pro();

/**
 * Initialize RankMath integration after plugins are loaded
 * This ensures RankMath Pro is fully initialized before we check for it
 */
function custom_toggle_init_rankmath_integration() {
    // Load RankMath integration files
    require_once CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_DIR . 'includes/class-rankmath-integration.php';
    require_once CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_DIR . 'admin/class-rankmath-admin.php';

    // Initialize RankMath integration (auto-initializes via singleton)
    Custom_Toggle_RankMath_Integration::get_instance();

    // Initialize RankMath admin (admin only, auto-initializes via singleton)
    if ( is_admin() ) {
        Custom_Toggle_RankMath_Admin::get_instance();
    }
}
add_action( 'plugins_loaded', 'custom_toggle_init_rankmath_integration', 20 );
