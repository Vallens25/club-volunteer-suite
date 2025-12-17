<?php
/**
 * Plugin Name: Club Volunteer Suite
 * Plugin URI: https://yourwebsite.com/plugin-uri
 * Description: This is a WordPress plugin for managing club volunteer tasks and schedules.
 * Version: 1.0.0
 * Author: Vallens25
 * Author URI: https://yourwebsite.com
 * License: GPL2
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants.
define( 'CLUB_VOLUNTEER_SUITE_VERSION', '1.0.0' );
define( 'CLUB_VOLUNTEER_SUITE_DIR', plugin_dir_path( __FILE__ ) );
define( 'CLUB_VOLUNTEER_SUITE_URL', plugin_dir_url( __FILE__ ) );

// Include necessary files.
require_once CLUB_VOLUNTEER_SUITE_DIR . 'includes/class-club-volunteer-suite.php';

// Activation and deactivation hooks.
register_activation_hook( __FILE__, [ 'Club_Volunteer_Suite', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'Club_Volunteer_Suite', 'deactivate' ] );

// Initialize the plugin.
add_action( 'plugins_loaded', [ 'Club_Volunteer_Suite', 'init' ] );