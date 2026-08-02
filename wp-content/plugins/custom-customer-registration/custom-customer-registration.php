<?php
/*
Plugin Name: Custom Customer Registration Form
Description: A premium, modern customer registration form for WooCommerce using the shortcode [custom_customer_registration_form].
Version: 1.0.0
Author: Antigravity
Text Domain: custom-customer-registration
*/

defined('ABSPATH') || exit;

class Custom_Customer_Registration {

    public function __construct() {
        add_shortcode('custom_customer_registration_form', array($this, 'render_registration_form'));
        add_action('init', array($this, 'process_registration'));
    }

    /**
     * Render the HTML Form
     */
    public function render_registration_form() {
        if (is_user_logged_in()) {
            $current_user = wp_get_current_user();
            return '<div class="ccr-form-container">
                <h2 class="ccr-form-title">Already Registered</h2>
                <div class="ccr-success-msg">You are currently logged in as <strong>' . esc_html($current_user->display_name) . '</strong>.</div>
                <div class="ccr-login-link"><a href="' . esc_url(wp_logout_url(home_url())) . '">Logout</a> | <a href="' . esc_url(wc_get_page_permalink('myaccount')) . '">My Account</a></div>
            </div>';
        }

        ob_start();
        $this->output_inline_styles();

        $errors = isset($_GET['ccr_error']) ? explode(',', sanitize_text_field($_GET['ccr_error'])) : array();
        
        // Show errors
        if (!empty($errors)) {
            echo '<div class="ccr-error-msg">';
            foreach ($errors as $error_code) {
                echo '<p>' . esc_html($this->get_error_message_by_code($error_code)) . '</p>';
            }
            echo '</div>';
        }

        // Retrieve pre-filled fields if registration failed
        $first_name = isset($_GET['fname']) ? sanitize_text_field($_GET['fname']) : '';
        $last_name = isset($_GET['lname']) ? sanitize_text_field($_GET['lname']) : '';
        $username = isset($_GET['uname']) ? sanitize_text_field($_GET['uname']) : '';
        $email = isset($_GET['uemail']) ? sanitize_email($_GET['uemail']) : '';
        $phone = isset($_GET['uphone']) ? sanitize_text_field($_GET['uphone']) : '';
        ?>

        <div class="ccr-form-container">
            <h2 class="ccr-form-title">Create Account</h2>
            <form action="" method="POST" id="ccr-registration-form">
                <?php wp_nonce_field('ccr_register_action', 'ccr_register_nonce'); ?>
                
                <div class="ccr-form-row">
                    <div class="ccr-form-group">
                        <label class="ccr-label" for="ccr_first_name">First Name</label>
                        <input type="text" class="ccr-input" name="ccr_first_name" id="ccr_first_name" value="<?php echo esc_attr($first_name); ?>" required>
                    </div>
                    <div class="ccr-form-group">
                        <label class="ccr-label" for="ccr_last_name">Last Name</label>
                        <input type="text" class="ccr-input" name="ccr_last_name" id="ccr_last_name" value="<?php echo esc_attr($last_name); ?>" required>
                    </div>
                </div>

                <div class="ccr-form-group">
                    <label class="ccr-label" for="ccr_username">Username</label>
                    <input type="text" class="ccr-input" name="ccr_username" id="ccr_username" value="<?php echo esc_attr($username); ?>" required>
                </div>

                <div class="ccr-form-group">
                    <label class="ccr-label" for="ccr_email">Email Address</label>
                    <input type="email" class="ccr-input" name="ccr_email" id="ccr_email" value="<?php echo esc_attr($email); ?>" required>
                </div>

                <div class="ccr-form-group">
                    <label class="ccr-label" for="ccr_phone">Phone Number</label>
                    <input type="tel" class="ccr-input" name="ccr_phone" id="ccr_phone" value="<?php echo esc_attr($phone); ?>" required>
                </div>

                <div class="ccr-form-row">
                    <div class="ccr-form-group">
                        <label class="ccr-label" for="ccr_password">Password</label>
                        <input type="password" class="ccr-input" name="ccr_password" id="ccr_password" required minlength="6">
                    </div>
                    <div class="ccr-form-group">
                        <label class="ccr-label" for="ccr_confirm_password">Confirm Password</label>
                        <input type="password" class="ccr-input" name="ccr_confirm_password" id="ccr_confirm_password" required minlength="6">
                    </div>
                </div>

                <button type="submit" name="ccr_submit_registration" class="ccr-submit-btn">Register</button>
            </form>
            <div class="ccr-login-link">
                Already have an account? <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>">Sign In</a>
            </div>
        </div>

        <?php
        return ob_get_clean();
    }

    /**
     * Process Registration Post Request
     */
    public function process_registration() {
        if (!isset($_POST['ccr_submit_registration'])) {
            return;
        }

        // Nonce check
        if (!isset($_POST['ccr_register_nonce']) || !wp_verify_nonce($_POST['ccr_register_nonce'], 'ccr_register_action')) {
            wp_die('Security check failed');
        }

        // Sanitize and read input
        $first_name = sanitize_text_field($_POST['ccr_first_name']);
        $last_name  = sanitize_text_field($_POST['ccr_last_name']);
        $username   = sanitize_user($_POST['ccr_username']);
        $email      = sanitize_email($_POST['ccr_email']);
        $phone      = sanitize_text_field($_POST['ccr_phone']);
        $password   = $_POST['ccr_password'];
        $confirm_pw = $_POST['ccr_confirm_password'];

        $errors = array();

        // Server-side validation
        if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($phone) || empty($password) || empty($confirm_pw)) {
            $errors[] = 'empty_fields';
        }
        if (!is_email($email)) {
            $errors[] = 'invalid_email';
        }
        if (email_exists($email)) {
            $errors[] = 'email_exists';
        }
        if (username_exists($username)) {
            $errors[] = 'username_exists';
        }
        if (strlen($password) < 6) {
            $errors[] = 'password_too_short';
        }
        if ($password !== $confirm_pw) {
            $errors[] = 'password_mismatch';
        }

        // Redirect back with errors if validation failed
        if (!empty($errors)) {
            $query_args = array(
                'ccr_error' => implode(',', $errors),
                'fname'     => $first_name,
                'lname'     => $last_name,
                'uname'     => $username,
                'uemail'    => $email,
                'uphone'    => $phone,
            );
            $redirect_back = add_query_arg($query_args, wp_get_referer());
            wp_safe_redirect($redirect_back);
            exit;
        }

        // Insert new customer user
        $user_data = array(
            'user_login' => $username,
            'user_pass'  => $password,
            'user_email' => $email,
            'first_name' => $first_name,
            'last_name'  => $last_name,
            'role'       => 'customer',
        );

        $user_id = wp_insert_user($user_data);

        if (is_wp_error($user_id)) {
            $query_args = array(
                'ccr_error' => 'wp_insert_error',
            );
            $redirect_back = add_query_arg($query_args, wp_get_referer());
            wp_safe_redirect($redirect_back);
            exit;
        }

        // Save billing details in user meta for WooCommerce pre-fill
        update_user_meta($user_id, 'billing_first_name', $first_name);
        update_user_meta($user_id, 'billing_last_name', $last_name);
        update_user_meta($user_id, 'billing_phone', $phone);
        update_user_meta($user_id, 'billing_email', $email);

        // Auto login the new customer
        wp_clear_auth_cookie();
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id);

        // Redirect customer to the checkout page if items are in cart, otherwise to My Account
        $redirect_url = wc_get_checkout_url();
        if (!$redirect_url || WC()->cart->is_empty()) {
            $redirect_url = wc_get_page_permalink('myaccount');
        }
        
        wp_safe_redirect($redirect_url);
        exit;
    }

    /**
     * Map error codes to human-readable strings
     */
    private function get_error_message_by_code($code) {
        $messages = array(
            'empty_fields'       => 'All fields are required.',
            'invalid_email'      => 'Please enter a valid email address.',
            'email_exists'       => 'This email address is already registered.',
            'username_exists'    => 'This username is already taken.',
            'password_too_short' => 'Password must be at least 6 characters long.',
            'password_mismatch'  => 'Passwords do not match.',
            'wp_insert_error'    => 'Failed to create user. Please try again.',
        );
        return isset($messages[$code]) ? $messages[$code] : 'An unknown error occurred.';
    }

    /**
     * Styles for Custom Registration
     */
    private function output_inline_styles() {
        ?>
        <style>
            .ccr-form-container {
                max-width: 500px;
                margin: 40px auto;
                padding: 35px;
                background: #ffffff;
                border-radius: 16px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                border: 1px solid rgba(0, 0, 0, 0.05);
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            }
            .ccr-form-title {
                font-size: 26px;
                font-weight: 700;
                color: #1e293b;
                margin-bottom: 25px;
                text-align: center;
            }
            .ccr-form-group {
                margin-bottom: 20px;
                text-align: left;
            }
            .ccr-form-row {
                display: flex;
                gap: 15px;
            }
            .ccr-form-row .ccr-form-group {
                flex: 1;
            }
            .ccr-label {
                display: block;
                font-size: 14px;
                font-weight: 600;
                color: #475569;
                margin-bottom: 8px;
            }
            .ccr-input {
                width: 100% !important;
                padding: 12px 16px !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 8px !important;
                font-size: 15px !important;
                color: #334155 !important;
                background-color: #f8fafc !important;
                transition: all 0.25s ease-in-out !important;
                box-sizing: border-box !important;
            }
            .ccr-input:focus {
                outline: none !important;
                border-color: #3b82f6 !important;
                background-color: #ffffff !important;
                box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
            }
            .ccr-submit-btn {
                width: 100%;
                padding: 14px;
                background-color: #3b82f6;
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: background-color 0.25s, transform 0.1s;
                margin-top: 10px;
            }
            .ccr-submit-btn:hover {
                background-color: #2563eb;
            }
            .ccr-submit-btn:active {
                transform: scale(0.98);
            }
            .ccr-error-msg {
                max-width: 500px;
                margin: 0 auto 20px auto;
                background-color: #fef2f2;
                border-left: 4px solid #ef4444;
                color: #991b1b;
                padding: 12px 16px;
                border-radius: 6px;
                font-size: 14px;
                line-height: 1.5;
                text-align: left;
            }
            .ccr-error-msg p {
                margin: 4px 0;
            }
            .ccr-success-msg {
                background-color: #f0fdf4;
                border-left: 4px solid #22c55e;
                color: #166534;
                padding: 12px 16px;
                border-radius: 6px;
                margin-bottom: 20px;
                font-size: 14px;
            }
            .ccr-login-link {
                text-align: center;
                margin-top: 20px;
                font-size: 14px;
                color: #64748b;
            }
            .ccr-login-link a {
                color: #3b82f6;
                text-decoration: none;
                font-weight: 600;
            }
            .ccr-login-link a:hover {
                text-decoration: underline;
            }
            @media (max-width: 480px) {
                .ccr-form-row {
                    flex-direction: column;
                    gap: 0;
                }
            }
        </style>
        <?php
    }
}

new Custom_Customer_Registration();
