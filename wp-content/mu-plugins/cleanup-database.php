<?php
/*
Plugin Name: Database Cleanup Tool
Description: Safely drops unused non-ecommerce plugin tables and cleans up expired transients.
*/

defined('ABSPATH') || exit;

add_action('init', function() {
    global $wpdb;
    
    // Unused appointment plugin tables to safely drop
    $unused_tables = array(
        $wpdb->prefix . 'abp_staff',
        $wpdb->prefix . 'appointment_booking',
        $wpdb->prefix . 'appointment_services',
    );

    foreach ($unused_tables as $table) {
        $wpdb->query("DROP TABLE IF EXISTS `{$table}`");
    }

    // Clean up expired transients in options table
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_%' AND option_value < UNIX_TIMESTAMP()");
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_site_transient_timeout_%' AND option_value < UNIX_TIMESTAMP()");
});
