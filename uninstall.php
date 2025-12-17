<?php
/**
 * Triggered on plugin uninstall.
 */

// Exit if accessed directly.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Delete plugin options, data, etc.

delete_option( 'club_volunteer_suite_options' ); // Example option.

global $wpdb;
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}club_volunteer_suite" ); // Example cleanup.