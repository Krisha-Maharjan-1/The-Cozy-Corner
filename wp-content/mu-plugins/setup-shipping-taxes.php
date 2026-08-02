<?php
/*
Plugin Name: Auto Setup Shipping & Taxes for Nepal
Description: Configures 13% VAT Tax rates and Shipping Zones for Inside Kathmandu Valley (Rs. 100) & Outside Valley (Rs. 250).
*/

defined('ABSPATH') || exit;

add_action('init', function() {
    if (get_transient('setup_shipping_taxes_completed')) {
        return;
    }

    // 1. Enable Taxes
    if (get_option('woocommerce_calc_taxes') !== 'yes') {
        update_option('woocommerce_calc_taxes', 'yes');
        update_option('woocommerce_prices_include_tax', 'no');
        update_option('woocommerce_tax_display_shop', 'excl');
        update_option('woocommerce_tax_display_cart', 'incl');
    }

    // 2. Add 13% VAT Tax Rate if not present
    global $wpdb;
    $tax_rate_table = $wpdb->prefix . 'woocommerce_tax_rates';
    
    if ($wpdb->get_var("SHOW TABLES LIKE '{$tax_rate_table}'") === $tax_rate_table) {
        $existing = $wpdb->get_var("SELECT tax_rate_id FROM {$tax_rate_table} WHERE tax_rate_name LIKE '%VAT%' OR tax_rate_country = 'NP'");
        
        if (!$existing) {
            $wpdb->insert(
                $tax_rate_table,
                array(
                    'tax_rate_country'  => 'NP',
                    'tax_rate_state'    => '',
                    'tax_rate'          => '13.0000',
                    'tax_rate_name'     => 'VAT (13%)',
                    'tax_rate_priority' => 1,
                    'tax_rate_compound' => 0,
                    'tax_rate_shipping' => 1,
                    'tax_rate_order'    => 0,
                    'tax_rate_class'    => ''
                )
            );
        }
    }

    // 3. Configure Shipping Zones if WC class is available
    if (class_exists('WC_Shipping_Zones')) {
        $zones = WC_Shipping_Zones::get_zones();
        $zone_names = array_map(function($z) { return $z['zone_name']; }, $zones);

        if (!in_array('Inside Kathmandu Valley', $zone_names)) {
            $zone_inside = new WC_Shipping_Zone();
            $zone_inside->set_zone_name('Inside Kathmandu Valley');
            $zone_inside->set_zone_order(1);
            $zone_inside->add_location('NP', 'country');
            $zone_inside->save();

            $instance_id = $zone_inside->add_shipping_method('flat_rate');
            update_option('woocommerce_flat_rate_' . $instance_id . '_settings', array(
                'title'      => 'Inside Kathmandu Valley Delivery',
                'cost'       => '100',
                'tax_status' => 'taxable'
            ));
        }

        if (!in_array('Outside Kathmandu Valley', $zone_names)) {
            $zone_outside = new WC_Shipping_Zone();
            $zone_outside->set_zone_name('Outside Kathmandu Valley');
            $zone_outside->set_zone_order(2);
            $zone_outside->add_location('NP', 'country');
            $zone_outside->save();

            $instance_id = $zone_outside->add_shipping_method('flat_rate');
            update_option('woocommerce_flat_rate_' . $instance_id . '_settings', array(
                'title'      => 'Outside Kathmandu Valley Delivery',
                'cost'       => '250',
                'tax_status' => 'taxable'
            ));
        }
    }

    set_transient('setup_shipping_taxes_completed', true, DAY_IN_SECONDS);
});
