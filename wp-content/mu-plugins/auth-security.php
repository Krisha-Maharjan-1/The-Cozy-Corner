<?php
/*
Plugin Name: Authentication & Authorization Security System
Description: Password validation, Role-Based Access Control, Custom My Account Menu, Checkout Auto-fill & Strict Nepal Phone (98/97) and Email Validation.
*/

defined('ABSPATH') || exit;

// 1. Customize My Account Menu Items (Remove Orders for Customers, Remove Downloads & Addresses for all)
add_filter('woocommerce_account_menu_items', function($items) {
    unset($items['downloads']);
    unset($items['edit-address']);
    unset($items['payment-methods']);

    // Remove Orders for regular Customers (Admins retain Orders & Customer Directory)
    if (!current_user_can('manage_options')) {
        unset($items['orders']);
    }

    return $items;
}, 99);

// 2. Override Dashboard Menu Link to Home Page site-wide
add_filter('woocommerce_get_account_endpoint_url', function($url, $endpoint, $value, $permalink) {
    if ($endpoint === 'dashboard') {
        return home_url('/');
    }
    return $url;
}, 999, 4);

add_filter('woocommerce_get_endpoint_url', function($url, $endpoint, $value, $permalink) {
    if ($endpoint === 'dashboard') {
        return home_url('/');
    }
    return $url;
}, 999, 4);

// 3. Inject JS Fallback to ensure Dashboard menu link points to Home Page
add_action('wp_footer', function() {
    if (is_account_page()) {
        ?>
        <script id="dashboard-redirect-fix">
            document.addEventListener('DOMContentLoaded', function() {
                var dashLinks = document.querySelectorAll('.woocommerce-MyAccount-navigation-link--dashboard a');
                dashLinks.forEach(function(el) {
                    el.href = "<?php echo esc_url(home_url('/')); ?>";
                });
            });
        </script>
        <?php
    }
}, 999);

// 4. AUTHENTICATION: Password & Input Security Validation on Registration Form
add_action('woocommerce_register_post', function($username, $email, $errors) {
    if (isset($_POST['password'])) {
        $password = $_POST['password'];
        
        if (strlen($password) < 8) {
            $errors->add('error', __('<strong>Authentication Error:</strong> Password must be at least 8 characters long.', 'woocommerce'));
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors->add('error', __('<strong>Authentication Error:</strong> Password must contain at least one uppercase letter (A-Z).', 'woocommerce'));
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors->add('error', __('<strong>Authentication Error:</strong> Password must contain at least one number (0-9).', 'woocommerce'));
        }
    }
    
    if (!is_email($email)) {
        $errors->add('error', __('<strong>Authentication Error:</strong> Please enter a valid email address.', 'woocommerce'));
    }

    if (preg_match('/[^a-zA-Z0-9_\-\.@]/', $username)) {
        $errors->add('error', __('<strong>Authentication Error:</strong> Username contains invalid characters.', 'woocommerce'));
    }
}, 10, 3);

// 5. AUTHORIZATION: Force 'Customer' Role on New Registrations & Log Security Timestamp
add_action('woocommerce_created_customer', function($customer_id) {
    $user = get_user_by('id', $customer_id);
    if ($user) {
        $user->set_role('customer');
        update_user_meta($customer_id, '_auth_verified', 'yes');
        update_user_meta($customer_id, '_auth_time', current_time('mysql'));
    }
});

// 6. AUTHORIZATION: Role-Based Redirects after Login / Registration
add_filter('woocommerce_login_redirect', function($redirect, $user) {
    if (in_array('administrator', (array)$user->roles)) {
        return wc_get_page_permalink('myaccount') . 'orders/'; // Redirect Admin to Orders Dashboard
    }
    return wc_get_page_permalink('myaccount'); // Redirect Customers to My Account
}, 10, 2);

add_filter('woocommerce_registration_redirect', function($redirect) {
    return wc_get_page_permalink('myaccount');
});

// 7. AUTHORIZATION: WP-Admin Access Guard for Non-Admins
add_action('admin_init', function() {
    if (defined('DOING_AJAX') && DOING_AJAX) {
        return;
    }
    if (!current_user_can('administrator') && !current_user_can('manage_options')) {
        wp_redirect(wc_get_page_permalink('myaccount'));
        exit;
    }
});

// 8. RENDER CLEAR NOTICE ON LOGIN & REGISTER PAGE FOR GUESTS
add_action('woocommerce_before_customer_login_form', function() {
    echo '<div class="alert alert-info p-3 mb-4 text-center" style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; border-radius: 8px; font-weight: 600; font-size: 15px;">';
    echo 'ℹ️ Please register or log in to your account for further processes.';
    echo '</div>';
}, 5);

// 9. AUTHENTICATION REQUIREMENT FOR ADD TO CART
add_filter('woocommerce_add_to_cart_validation', function($passed, $product_id, $quantity) {
    if (!is_user_logged_in()) {
        wp_safe_redirect(wc_get_page_permalink('myaccount'));
        exit;
    }
    return $passed;
}, 10, 3);

// Override catalog loop add-to-cart link for logged-out users to direct to My Account
add_filter('woocommerce_loop_add_to_cart_link', function($button_html, $product, $args) {
    if (!is_user_logged_in() && $product) {
        $myaccount_url = wc_get_page_permalink('myaccount');
        return sprintf(
            '<a href="%s" class="button add_to_cart_button" style="background: #0b192c; color: #fff; padding: 8px 16px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 13px; display: inline-block;">🛒 Add to Cart</a>',
            esc_url($myaccount_url)
        );
    }
    return $button_html;
}, 20, 3);

// 10. CHECKOUT: Make Phone & Email Compulsory in Billing Fields
add_filter('woocommerce_billing_fields', function($fields) {
    if (isset($fields['billing_phone'])) {
        $fields['billing_phone']['required'] = true;
        $fields['billing_phone']['label'] = __('Phone Number', 'woocommerce');
    }
    if (isset($fields['billing_email'])) {
        $fields['billing_email']['required'] = true;
    }
    return $fields;
}, 999);

add_filter('woocommerce_default_address_fields', function($fields) {
    if (isset($fields['phone'])) {
        $fields['phone']['required'] = true;
    }
    return $fields;
}, 999);

// 11. CHECKOUT: Auto-fill Customer Email, First Name, Last Name, Phone
add_filter('woocommerce_checkout_get_value', function($value, $input) {
    if (!is_user_logged_in()) return $value;

    $user = wp_get_current_user();
    if (!$user || !$user->ID) return $value;

    if ($input === 'billing_first_name' && empty($value)) {
        return get_user_meta($user->ID, 'billing_first_name', true) ?: $user->first_name;
    }
    if ($input === 'billing_last_name' && empty($value)) {
        return get_user_meta($user->ID, 'billing_last_name', true) ?: $user->last_name;
    }
    if ($input === 'billing_email' && empty($value)) {
        return get_user_meta($user->ID, 'billing_email', true) ?: $user->user_email;
    }
    if ($input === 'billing_phone' && empty($value)) {
        return get_user_meta($user->ID, 'billing_phone', true);
    }

    return $value;
}, 999, 2);

// 12. SERVER-SIDE CHECKOUT VALIDATION (Strict PHP Check for Phone & Email)
add_action('woocommerce_checkout_process', function() {
    // 1. Phone Validation (Required, exactly 10 digits, starting with 98 or 97)
    $phone_raw = isset($_POST['billing_phone']) ? sanitize_text_field($_POST['billing_phone']) : '';
    $phone_clean = preg_replace('/[^0-9]/', '', $phone_raw);

    if (empty($phone_clean)) {
        wc_add_notice(__('<strong>Phone Error:</strong> Phone number is required to place an order.', 'woocommerce'), 'error');
    } elseif (strlen($phone_clean) !== 10) {
        wc_add_notice(__('<strong>Phone Error:</strong> Phone number must be exactly 10 digits.', 'woocommerce'), 'error');
    } elseif (!preg_match('/^(98|97)[0-9]{8}$/', $phone_clean)) {
        wc_add_notice(__('<strong>Phone Error:</strong> Phone number must be a valid 10-digit Nepal mobile number starting with 98 or 97 (e.g., 98XXXXXXXX or 97XXXXXXXX). Numbers like 0000000000 are not allowed.', 'woocommerce'), 'error');
    }

    // 2. Email Validation (Required, valid email format)
    $email = isset($_POST['billing_email']) ? sanitize_email($_POST['billing_email']) : '';

    if (empty($email)) {
        wc_add_notice(__('<strong>Email Error:</strong> Email address is required to place an order.', 'woocommerce'), 'error');
    } elseif (!is_email($email)) {
        wc_add_notice(__('<strong>Email Error:</strong> Please enter a valid email address.', 'woocommerce'), 'error');
    }
});

// 13. CLIENT-SIDE (JS) REAL-TIME VALIDATION & ERROR MESSAGING SCRIPT
add_action('wp_footer', function() {
    ?>
    <script id="cozy-checkout-validation-script">
        document.addEventListener('DOMContentLoaded', function() {
            var phoneInput = document.getElementById('billing_phone');
            var emailInput = document.getElementById('billing_email');

            // 1. Setup Phone Input Validation UI
            if (phoneInput) {
                phoneInput.setAttribute('maxlength', '10');
                phoneInput.setAttribute('placeholder', '98XXXXXXXX or 97XXXXXXXX');
                phoneInput.required = true;

                // Fix Label Text
                var phoneLabel = document.querySelector('label[for="billing_phone"]');
                if (phoneLabel) {
                    phoneLabel.innerHTML = 'Phone Number <abbr class="required" title="required" style="color: #dc2626;">*</abbr>';
                }

                // Error Message Container
                var phoneError = document.createElement('div');
                phoneError.id = 'cozy-phone-error-msg';
                phoneError.style.cssText = 'color: #dc2626; font-size: 13px; font-weight: 600; margin-top: 4px; display: none;';
                phoneError.textContent = '❌ Must be exactly 10 digits starting with 98 or 97 (e.g. 98XXXXXXXX).';
                phoneInput.parentNode.appendChild(phoneError);

                function validatePhoneField() {
                    var val = phoneInput.value.replace(/[^0-9]/g, '').slice(0, 10);
                    phoneInput.value = val;

                    var isValid = /^(98|97)[0-9]{8}$/.test(val);
                    if (val.length > 0 && !isValid) {
                        phoneInput.style.borderColor = '#dc2626';
                        phoneInput.style.backgroundColor = '#fef2f2';
                        phoneError.style.display = 'block';
                        return false;
                    } else {
                        phoneInput.style.borderColor = val.length === 10 && isValid ? '#10b981' : '';
                        phoneInput.style.backgroundColor = '';
                        phoneError.style.display = 'none';
                        return isValid;
                    }
                }

                phoneInput.addEventListener('input', validatePhoneField);
                phoneInput.addEventListener('blur', validatePhoneField);
            }

            // 2. Setup Email Input Validation UI
            if (emailInput) {
                emailInput.required = true;

                var emailError = document.createElement('div');
                emailError.id = 'cozy-email-error-msg';
                emailError.style.cssText = 'color: #dc2626; font-size: 13px; font-weight: 600; margin-top: 4px; display: none;';
                emailError.textContent = '❌ Please enter a valid email address.';
                emailInput.parentNode.appendChild(emailError);

                function validateEmailField() {
                    var val = emailInput.value.trim();
                    var isValid = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(val);
                    if (val.length > 0 && !isValid) {
                        emailInput.style.borderColor = '#dc2626';
                        emailInput.style.backgroundColor = '#fef2f2';
                        emailError.style.display = 'block';
                        return false;
                    } else {
                        emailInput.style.borderColor = val.length > 0 && isValid ? '#10b981' : '';
                        emailInput.style.backgroundColor = '';
                        emailError.style.display = 'none';
                        return isValid;
                    }
                }

                emailInput.addEventListener('input', validateEmailField);
                emailInput.addEventListener('blur', validateEmailField);
            }

            // 3. Prevent Checkout Form Submission if Phone or Email is Invalid
            var form = document.querySelector('form.woocommerce-checkout');
            if (form) {
                form.addEventListener('submit', function(e) {
                    var phoneVal = phoneInput ? phoneInput.value.replace(/[^0-9]/g, '') : '';
                    var emailVal = emailInput ? emailInput.value.trim() : '';

                    var isPhoneValid = /^(98|97)[0-9]{8}$/.test(phoneVal);
                    var isEmailValid = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(emailVal);

                    if (!isPhoneValid || !isEmailValid) {
                        if (!isPhoneValid && phoneInput) {
                            phoneInput.style.borderColor = '#dc2626';
                            phoneInput.style.backgroundColor = '#fef2f2';
                            var pErr = document.getElementById('cozy-phone-error-msg');
                            if (pErr) pErr.style.display = 'block';
                            phoneInput.focus();
                        }
                        if (!isEmailValid && emailInput) {
                            emailInput.style.borderColor = '#dc2626';
                            emailInput.style.backgroundColor = '#fef2f2';
                            var eErr = document.getElementById('cozy-email-error-msg');
                            if (eErr) eErr.style.display = 'block';
                        }

                        e.preventDefault();
                        e.stopPropagation();
                        return false;
                    }
                }, true);
            }
        });
    </script>
    <?php
}, 999);
