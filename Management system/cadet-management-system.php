<?php
/**
 * Plugin Name: Cadet Management System
 * Description: A standalone management system for Cadet College Okara.
 * Version: 1.0.0
 * Author: Tech Pakistan
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'CD_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Includes
require_once CD_PLUGIN_DIR . 'includes/class-cd-db.php';
require_once CD_PLUGIN_DIR . 'includes/class-cd-dashboard.php';
require_once CD_PLUGIN_DIR . 'includes/class-cd-ajax.php';
require_once CD_PLUGIN_DIR . 'includes/class-cd-importer.php';
require_once CD_PLUGIN_DIR . 'includes/class-cd-auth.php';
require_once CD_PLUGIN_DIR . 'includes/class-cd-elementor.php';

// Activation Hook
register_activation_hook( __FILE__, array( 'CD_DB', 'create_tables' ) );

// Initialize
function cd_init() {
    new CD_Dashboard();
    new CD_Ajax();
    new CD_Auth();
}
add_action( 'plugins_loaded', 'cd_init' );
