<?php
/*
Plugin Name: Enable WooCommerce Registration
Description: Automatically enables customer registration and allows users to set their password directly on the form.
*/

defined('ABSPATH') || exit;

add_action('init', function() {
    if (get_transient('enable_registration_completed')) {
        return;
    }

    update_option('woocommerce_enable_myaccount_registration', 'yes');
    update_option('woocommerce_enable_signup_and_login_from_checkout', 'yes');
    update_option('woocommerce_registration_generate_password', 'no');

    set_transient('enable_registration_completed', true, DAY_IN_SECONDS);
});
