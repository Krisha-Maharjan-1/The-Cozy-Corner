<?php
/*
Plugin Name: Create Customer SQL View for phpMyAdmin
Description: Creates a clean SQL view 'custom_customers_view' in phpMyAdmin once.
*/

defined('ABSPATH') || exit;

add_action('init', function() {
    // Only run once per day to prevent database overhead on page loads
    if (get_transient('custom_customers_view_created')) {
        return;
    }

    global $wpdb;
    $table_users = $wpdb->prefix . 'users';
    $table_usermeta = $wpdb->prefix . 'usermeta';

    $sql = "CREATE OR REPLACE VIEW `custom_customers_view` AS
    SELECT 
        u.ID AS customer_id,
        u.user_login AS username,
        u.user_email AS email,
        u.user_registered AS registered_date,
        MAX(CASE WHEN um.meta_key = 'billing_first_name' THEN um.meta_value END) AS first_name,
        MAX(CASE WHEN um.meta_key = 'billing_last_name' THEN um.meta_value END) AS last_name,
        MAX(CASE WHEN um.meta_key = 'billing_phone' THEN um.meta_value END) AS phone,
        MAX(CASE WHEN um.meta_key = 'billing_address_1' THEN um.meta_value END) AS address,
        MAX(CASE WHEN um.meta_key = 'billing_city' THEN um.meta_value END) AS city
    FROM {$table_users} u
    LEFT JOIN {$table_usermeta} um ON u.ID = um.user_id
    GROUP BY u.ID;";

    @$wpdb->query($sql);
    set_transient('custom_customers_view_created', true, DAY_IN_SECONDS);
});
