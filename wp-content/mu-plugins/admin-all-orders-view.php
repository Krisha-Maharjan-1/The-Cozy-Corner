<?php
/*
Plugin Name: Show All Customer Orders & Admin Management System
Description: Dedicated Admin Orders Search and Interactive Order Status Editor for WooCommerce.
*/

defined('ABSPATH') || exit;

// 1. Quick Order Status Change Handler
add_action('init', function() {
    if (isset($_GET['admin_change_status'], $_GET['order_id']) && current_user_can('manage_options')) {
        $order_id = absint($_GET['order_id']);
        $new_status = sanitize_text_field($_GET['admin_change_status']);
        $order = wc_get_order($order_id);
        if ($order) {
            $order->update_status($new_status, 'Status updated by Admin from frontend dashboard.');
            wp_redirect(remove_query_arg(array('admin_change_status', 'order_id')));
            exit;
        }
    }
});

// 2. Remove 'Order Again' button completely from WooCommerce view order screens
add_action('init', function() {
    remove_action('woocommerce_order_details_after_order_table', 'woocommerce_order_again_button');
});
add_filter('woocommerce_valid_order_statuses_for_order_again', '__return_empty_array');

// 3. Add 'Customer Directory' tab to My Account menu for Administrators
add_filter('woocommerce_account_menu_items', function($items) {
    if (current_user_can('manage_options')) {
        $new_items = array();
        foreach ($items as $key => $label) {
            $new_items[$key] = $label;
            if ($key === 'orders') {
                $new_items['admin-customers'] = __('Customer Directory', 'woocommerce');
            }
        }
        return $new_items;
    }
    return $items;
});

// 4. Register admin-customers endpoint & flush rewrite rules automatically
add_action('init', function() {
    add_rewrite_endpoint('admin-customers', EP_ROOT | EP_PAGES);
    if (!get_transient('admin_customers_endpoint_flushed_v2')) {
        flush_rewrite_rules();
        set_transient('admin_customers_endpoint_flushed_v2', true, DAY_IN_SECONDS);
    }
});

// 5. Ensure correct endpoint URL generation
add_filter('woocommerce_get_endpoint_url', function($url, $endpoint, $value, $permalink) {
    if ($endpoint === 'admin-customers') {
        $url = wc_get_page_permalink('myaccount') . 'admin-customers/';
    }
    return $url;
}, 10, 4);

// 6. Render Customer Directory Screen for Admin
add_action('woocommerce_account_admin-customers_endpoint', function() {
    if (!current_user_can('manage_options')) return;
    
    $customers = get_users(array('number' => 100));
    ?>
    <h3 class="mb-4" style="color: #0b192c; font-weight: 700; font-size: 24px;">👤 Registered Customer Directory</h3>
    <div class="table-responsive mb-4" style="width: 100%;">
        <table class="shop_table shop_table_responsive" style="width: 100%; border-collapse: collapse; border: 1px solid #cbd5e1; font-size: 15px; background: #fff;">
            <thead>
                <tr style="background: #0b192c; color: #fff;">
                    <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">ID</th>
                    <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Customer Name</th>
                    <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Email Address</th>
                    <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Phone Number</th>
                    <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">City / Location</th>
                    <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Registered Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $c): 
                    $uid = $c->ID;
                    $fname = get_user_meta($uid, 'billing_first_name', true) ?: $c->first_name;
                    $lname = get_user_meta($uid, 'billing_last_name', true) ?: $c->last_name;
                    $fullname = trim($fname . ' ' . $lname) ?: $c->display_name;
                    $phone = get_user_meta($uid, 'billing_phone', true) ?: 'N/A';
                    $city = get_user_meta($uid, 'billing_city', true) ?: 'N/A';
                ?>
                <tr style="border-bottom: 1px solid #e2e8f0; background: #ffffff;">
                    <td style="padding: 14px 16px; font-weight: bold; color: #0b192c;">#<?php echo esc_html($uid); ?></td>
                    <td style="padding: 14px 16px; font-weight: 600; color: #0f172a; font-size: 15px;"><strong><?php echo esc_html($fullname); ?></strong></td>
                    <td style="padding: 14px 16px; color: #334155;"><?php echo esc_html($c->user_email); ?></td>
                    <td style="padding: 14px 16px; color: #334155; font-weight: 500;"><?php echo esc_html($phone); ?></td>
                    <td style="padding: 14px 16px; color: #334155; font-weight: 500;"><?php echo esc_html($city); ?></td>
                    <td style="padding: 14px 16px; color: #64748b;"><?php echo esc_html(date('Y-m-d', strtotime($c->user_registered))); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
});

// 7. Render Admin Orders Metrics Cards + Search Bar + Orders Table (ONLY FOR ADMINS)
add_action('woocommerce_account_orders_endpoint', function() {
    if (!current_user_can('manage_options')) {
        return; // Regular Customers use WooCommerce native orders template for their personal orders!
    }

    $search_val = isset($_GET['admin_order_search']) ? trim(sanitize_text_field($_GET['admin_order_search'])) : '';
    $status_val = isset($_GET['admin_order_status']) ? sanitize_text_field($_GET['admin_order_status']) : '';
    $status_val = str_replace('wc-', '', $status_val);

    // Calculate Active Orders Count and Total Revenue
    $all_active_orders = wc_get_orders(array(
        'limit'  => -1,
        'status' => array('wc-processing', 'wc-completed', 'wc-pending', 'wc-on-hold', 'processing', 'completed', 'pending', 'on-hold')
    ));

    $total_revenue = 0;
    $total_orders_count = count($all_active_orders);

    foreach ($all_active_orders as $o) {
        if ($o->get_status() === 'completed') {
            $total_revenue += floatval($o->get_total());
        }
    }

    ?>
    <style>
        .woocommerce-MyAccount-content > .woocommerce-message--info,
        .woocommerce-MyAccount-content > .woocommerce-info,
        .woocommerce-MyAccount-content > p:not(.admin-orders-search-bar *),
        .woocommerce-MyAccount-content table:not(.admin-custom-orders-table),
        .order-again,
        a.order-again,
        p.order-again,
        .style-print-invoice {
            display: none !important;
        }
    </style>

    <!-- 📊 TOTAL ORDERS & TOTAL REVENUE SUMMARY CARDS -->
    <div class="row mb-4">
        <div class="col-md-6 col-12 mb-2">
            <div class="p-3 text-center" style="background: #0b192c; color: #fff; border-radius: 8px;">
                <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85;">Total Orders</div>
                <div style="font-size: 22px; font-weight: bold; margin-top: 4px;"><?php echo esc_html($total_orders_count); ?> Orders</div>
            </div>
        </div>
        <div class="col-md-6 col-12 mb-2">
            <div class="p-3 text-center" style="background: #0f766e; color: #fff; border-radius: 8px;">
                <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85;">Total Revenue</div>
                <div style="font-size: 22px; font-weight: bold; margin-top: 4px;">Rs <?php echo number_format($total_revenue, 2); ?></div>
            </div>
        </div>
    </div>

    <!-- 🔍 SEARCH BAR -->
    <div class="admin-orders-search-bar p-3 mb-4" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px;">
        <form method="get" action="" class="d-flex flex-wrap align-items-center gap-2">
            <div style="flex: 1; min-width: 220px;">
                <input type="text" name="admin_order_search" value="<?php echo esc_attr($search_val); ?>" 
                       placeholder="🔍 Search Customer Name..." 
                       class="form-control" style="border: 1px solid #cbd5e1; padding: 8px 12px; border-radius: 6px; width: 100%; background: #fff;" />
            </div>

            <div style="min-width: 150px;">
                <select name="admin_order_status" class="form-select" style="border: 1px solid #cbd5e1; padding: 8px 12px; border-radius: 6px; width: 100%; background: #fff;">
                    <option value="">Status: Active Orders</option>
                    <option value="completed" <?php selected($status_val, 'completed'); ?>>Completed</option>
                    <option value="processing" <?php selected($status_val, 'processing'); ?>>Processing</option>
                    <option value="pending" <?php selected($status_val, 'pending'); ?>>Pending</option>
                    <option value="on-hold" <?php selected($status_val, 'on-hold'); ?>>On Hold</option>
                    <option value="cancelled" <?php selected($status_val, 'cancelled'); ?>>Cancelled</option>
                </select>
            </div>

            <div>
                <button type="submit" class="button" style="background: #0b192c; color: #fff; padding: 9px 18px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer;">
                    FILTER ORDERS
                </button>

                <?php if (!empty($search_val) || !empty($status_val)): ?>
                    <a href="<?php echo esc_url(remove_query_arg(array('admin_order_search', 'admin_order_status'))); ?>" 
                       class="button" style="background: #64748b; color: #fff; padding: 9px 14px; border-radius: 6px; text-decoration: none; margin-left: 4px; display: inline-block;">
                       Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <?php
    // Query Orders directly
    global $wpdb;

    $query_args = array(
        'limit'   => -1,
        'orderby' => 'date',
        'order'   => 'DESC',
    );

    if (!empty($status_val)) {
        $query_args['status'] = array('wc-' . $status_val, $status_val);
    } else {
        // Exclude cancelled orders by default unless specifically selected in filter
        $query_args['status'] = array('wc-processing', 'wc-completed', 'wc-pending', 'wc-on-hold', 'processing', 'completed', 'pending', 'on-hold');
    }

    if (!empty($search_val)) {
        $words = array_filter(explode(' ', $search_val));
        $like_conditions = array();
        foreach ($words as $word) {
            $like_conditions[] = $wpdb->prepare("meta_value LIKE %s", '%' . $wpdb->esc_like($word) . '%');
        }
        $like_sql = implode(' OR ', $like_conditions);

        // Search postmeta
        $ids_meta = $wpdb->get_col(
            "SELECT DISTINCT post_id FROM {$wpdb->postmeta} 
             WHERE meta_key IN ('_billing_first_name', '_billing_last_name', 'billing_first_name', 'billing_last_name') 
             AND ({$like_sql})"
        );

        // Search HPOS meta
        $ids_hpos = array();
        $hpos_table = $wpdb->prefix . 'wc_orders_meta';
        if ($wpdb->get_var("SHOW TABLES LIKE '{$hpos_table}'") === $hpos_table) {
            $ids_hpos = $wpdb->get_col(
                "SELECT DISTINCT order_id FROM {$hpos_table} 
                 WHERE meta_key IN ('billing_first_name', 'billing_last_name') 
                 AND ({$like_sql})"
            );
        }

        // Search users & usermeta
        $user_ids = $wpdb->get_col(
            "SELECT DISTINCT user_id FROM {$wpdb->usermeta} 
             WHERE meta_key IN ('first_name', 'last_name', 'billing_first_name', 'billing_last_name') 
             AND ({$like_sql})"
        );
        $ids_user = array();
        if (!empty($user_ids)) {
            $in_users = implode(',', array_map('intval', $user_ids));
            $ids_user = $wpdb->get_col("SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_customer_user' AND meta_value IN ({$in_users})");
        }

        $matching_ids = array_unique(array_merge($ids_meta, $ids_hpos, $ids_user));

        if (!empty($matching_ids)) {
            $query_args['post__in'] = array_map('intval', $matching_ids);
        } else {
            $query_args['post__in'] = array(0);
        }
    }

    $orders = wc_get_orders($query_args);

    if (!empty($orders) && count($orders) > 0 && $orders[0]->get_id() != 0) : ?>
        <div class="table-responsive mb-4" style="width: 100%;">
            <table class="woocommerce-orders-table shop_table shop_table_responsive admin-custom-orders-table" style="width: 100%; border-collapse: collapse; border: 1px solid #cbd5e1; font-size: 15px; background: #fff;">
                <thead>
                    <tr style="background: #0b192c; color: #ffffff;">
                        <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">ORDER ID</th>
                        <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">CUSTOMER NAME</th>
                        <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">DATE</th>
                        <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">STATUS</th>
                        <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">TOTAL</th>
                        <th style="padding: 14px 16px; color: #fff; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order) :
                        if (!$order || !is_a($order, 'WC_Order')) continue;
                        $order_id = $order->get_id();
                        $customer_name = trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name());
                        if (empty($customer_name)) {
                            $customer_name = $order->get_formatted_billing_full_name() ?: 'Guest Customer';
                        }
                        $date = wc_format_datetime($order->get_date_created());
                        $status = $order->get_status();
                        $total = $order->get_formatted_order_total();
                        $view_url = $order->get_view_order_url();
                    ?>
                    <tr style="border-bottom: 1px solid #e2e8f0; background: #ffffff;">
                        <td style="padding: 14px 16px; font-weight: bold; color: #0b192c;">
                            <a href="<?php echo esc_url($view_url); ?>">#<?php echo esc_html($order_id); ?></a>
                        </td>
                        <td style="padding: 14px 16px; font-weight: 600; color: #0f172a; font-size: 15px;">
                            <?php echo esc_html($customer_name); ?>
                        </td>
                        <td style="padding: 14px 16px; color: #64748b;">
                            <?php echo esc_html($date); ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <select onchange="if(confirm('Change order #' + <?php echo $order_id; ?> + ' status to ' + this.options[this.selectedIndex].text + '?')) { location.href='?admin_change_status=' + this.value + '&order_id=<?php echo $order_id; ?>'; }" 
                                    style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 10px; font-weight: 600; font-size: 13px; cursor: pointer; background: #f8fafc; color: #0f172a;">
                                <option value="processing" <?php selected($status, 'processing'); ?>>Processing</option>
                                <option value="completed" <?php selected($status, 'completed'); ?>>Completed</option>
                                <option value="pending" <?php selected($status, 'pending'); ?>>Pending</option>
                                <option value="on-hold" <?php selected($status, 'on-hold'); ?>>On Hold</option>
                                <option value="cancelled" <?php selected($status, 'cancelled'); ?>>Cancelled</option>
                            </select>
                        </td>
                        <td style="padding: 14px 16px; font-weight: 600; color: #0f172a;">
                            <?php echo wp_kses_post($total); ?>
                        </td>
                        <td style="padding: 14px 16px;">
                            <a href="<?php echo esc_url($view_url); ?>" class="button view" style="background: #0b192c; color: #fff; padding: 6px 14px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold; display: inline-block;">
                                VIEW
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else : ?>
        <div class="alert alert-info p-3 mb-4" style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; border-radius: 6px;">
            ℹ️ No matching active customer orders found.
        </div>
    <?php endif;
}, 1);

// 8. Allow Administrators to VIEW any customer's order details without error
add_filter('woocommerce_can_view_order', function($can_view, $order_id) {
    if (current_user_can('manage_options')) {
        return true;
    }
    return $can_view;
}, 10, 2);

add_filter('user_has_cap', function($allcaps, $caps, $args) {
    if (isset($args[0]) && $args[0] === 'view_order' && current_user_can('manage_options')) {
        $allcaps['view_order'] = true;
    }
    return $allcaps;
}, 10, 3);
